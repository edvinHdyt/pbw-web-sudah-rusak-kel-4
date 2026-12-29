<?php

namespace App\Filament\Resources;

use App\Enums\EnumsStatusTeknisi;
use App\Enums\EnumStatusOrder;
use App\Enums\EnumStatusConfirm;
use App\Enums\EnumStatusPayment;
use App\Filament\Resources\OrderResource\Pages;
use App\Models\Order;
use App\Models\StatusConfirmation;
use App\Models\User;
use App\Models\StatusTeknisi;
use App\Models\Teknisi;
use App\Models\Price;
use App\Models\StatusOrder;
use App\Models\StatusPayment;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Support\Enums\FontWeight;
use Filament\Tables;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Filament\Forms\Set;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static ?string $navigationIcon   = 'heroicon-o-clipboard-document-list';
    protected static ?string $navigationLabel  = 'Pesanan';
    protected static ?string $modelLabel       = 'Pesanan';
    protected static ?string $pluralModelLabel = 'Pesanan';
    protected static ?int $navigationSort = 3;

    protected static function isTeknisi(): bool
    {
        return auth()->user()?->roles->contains('nama_role', 'Teknisi') ?? false;
    }

    public static function canCreate(): bool
    {
        return ! self::isTeknisi();
    }

    public static function canDelete(Model $record): bool
    {
        return ! self::isTeknisi();
    }

    public static function canDeleteAny(): bool
    {
        return ! self::isTeknisi();
    }

    protected static function waNumber(?string $nomor): string
    {
        $nomor = preg_replace('/[^0-9]/', '', $nomor ?? '');

        if (str_starts_with($nomor, '0')) {
            return '62' . substr($nomor, 1);
        }

        return $nomor;
    }

    public static function form(Form $form): Form
    {
        $locked = fn () => self::isTeknisi();

        return $form->schema([
            Forms\Components\TextInput::make('nama_customers')
                ->label('Nama Customer')->required()->maxLength(20)
                ->disabled($locked),

            Forms\Components\TextInput::make('nomor_telpon')
                ->label('No Handphone')
                ->required()
                ->tel()
                ->regex('/^[0-9]+$/')
                ->minLength(10)
                ->maxLength(15)
                ->extraInputAttributes([
                    'inputmode' => 'numeric',
                    'oninput'   => "this.value = this.value.replace(/[^0-9]/g, '')",
                ])
                ->validationMessages([
                    'regex' => 'Nomor hanya boleh berisi angka.',
                ])
                ->visible(fn () => ! self::isTeknisi()),

            Forms\Components\Textarea::make('alamat')
            ->required()
            ->disabled($locked),

            Forms\Components\DatePicker::make('tanggal_order')
                ->label('Tanggal Order')
                ->default(now())
                ->required()
                ->minDate(fn (string $operation) => $operation === 'create' ? today() : null)
                ->disabled($locked),

            Forms\Components\Select::make('id_device')
                ->label('Device')
                ->relationship('device', 'model', fn (Builder $query) => $query->with(['merk', 'category']))
                ->getOptionLabelFromRecordUsing(fn ($record) =>
                        "{$record->model} - {$record->merk?->merk} - {$record->category?->first()?->nama_category}"
                    )

                ->required()
                ->disabled($locked),

            Forms\Components\Select::make('id_status')
                ->label('Status')
                ->options(fn (): array => StatusOrder::query()
                    ->orderBy('nama_status')
                    ->pluck('nama_status', 'id_status_order')
                    ->all()
                )
                ->default(fn (): ?string => StatusOrder::query()
                    ->where('nama_status', EnumStatusOrder::MENUNGGU_KONFIRMASI->value)
                    ->value('id_status_order')
                )
                ->selectablePlaceholder(false)
                ->required()
                ->dehydrated()
                ->live()
                ->disableOptionWhen(function (?string $state, string $label, Forms\Get $get): bool {
                    $idStatusConf = $get("id_conf_status");
                    $statusConf = StatusConfirmation::where('id_conf_status', $idStatusConf)
                    ->get()
                    ->first();

                    if($statusConf->status === EnumStatusConfirm::MENUNGGU_KONFIRMASI){
                        if($label == EnumStatusOrder::MENUNGGU_KONFIRMASI->value
                            || $label == EnumStatusOrder::PENGECEKAN->value){
                                return false;
                            }
                    }else if($statusConf->status == EnumStatusConfirm::DILANJUTKAN){
                        if($label == EnumStatusOrder::PROSES_SERVICE->value
                            || $label == EnumStatusOrder::SELESAI->value){
                                return false;
                            }
                    }else if($statusConf->status == EnumStatusConfirm::DIBATALKAN
                    && $label == EnumStatusOrder::DIBATALKAN->value){
                        return false;
                    }

                    return true;
                })
                ->afterStateUpdated(function (?string $state, Forms\Get $get, Forms\Set $set, $livewire): void {
                    if (blank($state)) {
                        return;
                    }

                    $menungguId = StatusOrder::query()
                        ->where('nama_status', EnumStatusOrder::MENUNGGU_KONFIRMASI->value)
                        ->value('id_status_order');

                    // Lewati pengecekan jika status yang dipilih adalah Menunggu Konfirmasi
                    if ((string) $state === (string) $menungguId) {
                        $set('id_status', $state);
                        return;
                    }

                    // Jika teknisi belum dipilih, kembalikan status lalu buka modal
                    if (blank($get('id_teknisi'))) {
                        $set('id_status', $menungguId);

                        $livewire->mountAction('pilihTeknisi', [
                            'target_status' => $state,
                        ]);
                    }
                })
                ->required(function (Forms\Get $get): bool {
                    $selectedStatus = $get('id_status');

                    if (blank($selectedStatus)) {
                        return false;
                    }

                    $menungguId = StatusOrder::query()
                        ->where('nama_status', EnumStatusOrder::MENUNGGU_KONFIRMASI->value)
                        ->value('id_status_order');

                    return (string) $selectedStatus !== (string) $menungguId;
                })
                ->validationMessages([
                    'required' => 'Pilih teknisi terlebih dahulu sebelum mengubah status.',
                ]),

            Forms\Components\Select::make('id_tipe_pengiriman')
                ->label('Tipe Pengiriman')
                ->relationship('ShippingType', 'nama_tipe_pengiriman')
                ->disabled($locked),

            Forms\Components\Select::make('id_teknisi')
                ->label('Teknisi')
                ->options(self::teknisiOptions())
                ->live()
                ->afterStateUpdated(function (?string $state, Set $set, ?Order $record): void {
                    if (blank($state)) {
                        $statusOrder = StatusOrder::where('nama_status', EnumStatusOrder::MENUNGGU_KONFIRMASI)->get()->first();
                        $set('id_status', $statusOrder->id_status_order);

                        // self::manipulateStatusTeknisi($state, EnumsStatusTeknisi::TERSEDIA);

                        return;
                    }

                    // self::manipulateStatusTeknisi($state, EnumsStatusTeknisi::TIDAK_TERSEDIA);

                })
                ->disabled(fn (?Order $record) => self::isTeknisiOptionDisable($record))
                ->disableOptionWhen(fn (string $value) => self::checkAvailabelTeknisi($value)),

            Forms\Components\Textarea::make('keluhan')
            ->required()
            ->disabled($locked),

            Forms\Components\Textarea::make('masalah_ditemukan')->label('Masalah Ditemukan'),

            Forms\Components\Select::make('id_conf_status')
                ->label('Konfirmasi Pelanggan')
                ->options(self::statusConfirmOptions())
                ->required()
                ->live()
                ->afterStateUpdated(function (?string $state, Set $set, ?Order $record): void {
                    if(blank($state)){
                        return;
                    }

                    $statusConf = StatusConfirmation::find($state);

                    $statusVal = $statusConf?->status instanceof \BackedEnum
                    ? $statusConf->status->value
                    : (string) $statusConf?->status;

                    if($statusConf->status == EnumStatusConfirm::DIBATALKAN
                    || str_contains(strtolower($statusVal), 'dibatalkan')){
                        $priceMaster = Price::query()->value('nominal_harga');
                        $statusOrder = StatusOrder::where('nama_status', EnumStatusOrder::DIBATALKAN)->get()->first();

                        $set('harga_akhir', $priceMaster);
                        $set('id_status', $statusOrder->id_status_order);
                    } else {
                        $set('harga_akhir', $record?->harga_akhir);
                        $set('id_status', $record?->id_status);
                    }
                })
                 ->default(fn (): ?string => StatusConfirmation::query()
                    ->where('status', EnumStatusConfirm::MENUNGGU_KONFIRMASI->value)
                    ->value('id_conf_status')
                )
                ->selectablePlaceholder(false)
                ->disabled($locked),
            Forms\Components\Select::make('id_status_bayar')
                ->label('Status Pembayaran')
                ->options(fn (): array => StatusPayment::query()
                    ->orderBy('status')
                    ->get()
                    ->mapWithKeys(fn (StatusPayment $record) => [
                        $record->id_status_bayar => $record->status instanceof \BackedEnum
                            ? $record->status->value
                            : (string) ($record->status ?? '-'),
                    ])
                    ->all()
                )
                ->default(fn (): ?string => StatusPayment::query()
                    ->where('status', EnumStatusPayment::BELUM_DIBAYAR->value)
                    ->value('id_status_bayar')
                )
                ->disabled()
                ->dehydrated()
                ->required()
                ->visible(fn () => ! self::isTeknisi()),

            Forms\Components\TextInput::make('harga_akhir')
                ->label('Harga Akhir')->numeric()->prefix('Rp')
                ->disabled($locked),
        ])->columns(1);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Stack::make([
                    Split::make([
                        Tables\Columns\ImageColumn::make('avatar')
                            ->circular()
                            ->grow(false)
                            ->defaultImageUrl(fn (Order $record) =>
                                'https://ui-avatars.com/api/?background=e5e7eb&color=111827&name='
                                . urlencode($record->nama_customers ?? '?')),

                        Stack::make([
                            Tables\Columns\TextColumn::make('nama_customers')
                                ->weight(FontWeight::Medium)
                                ->wrap()
                                ->searchable(),
                            Tables\Columns\TextColumn::make('tanggal_order')
                                ->date('d M Y')
                                ->size('xs')
                                ->color('gray'),
                        ]),

                        Tables\Columns\TextColumn::make('status.nama_status')
                            ->badge()
                            ->alignEnd()
                            ->grow(false)
                            ->searchable()
                            ->wrap()
                            ->alignment('end') // atau Alignment::End jika memakai enum Filament
                            ->extraAttributes(['class' => 'status-badge-wrap'])
                            ->color(fn (?string $state) => match (strtolower($state ?? '')) {
                                'menunggu konfirmasi' => 'warning',
                                'pengecekan'          => 'info',
                                'proses service'      => 'primary',
                                'selesai'             => 'success',
                                'dibatalkan'          => 'danger',
                                default               => 'gray',
                            }),
                    ]),

                    Tables\Columns\TextColumn::make('nomor_telpon')
                        ->icon('heroicon-m-phone')
                        ->url(fn (Order $record) => 'https://wa.me/' . self::waNumber($record->nomor_telpon)
                            . '?text=' . urlencode("Halo {$record->nama_customers}, ini dari tempat service mengenai pesanan Anda."))
                        ->openUrlInNewTab()
                        ->color('success')
                        ->visible(fn () => ! self::isTeknisi()),

                    Tables\Columns\TextColumn::make('no_resi')
                        ->label('No Resi')
                        ->icon('heroicon-m-hashtag')
                        ->copyable()
                        ->searchable(),
                     Tables\Columns\TextColumn::make('statusConfirmation.status')
                        ->badge()
                        ->grow(false)
                        ->color(fn (EnumStatusConfirm $state) => match ($state) {
                            EnumStatusConfirm::MENUNGGU_KONFIRMASI => 'info',
                            EnumStatusConfirm::DILANJUTKAN         => 'primary',
                            EnumStatusConfirm::DIBATALKAN          => 'danger',
                            default               => 'gray',
                        }),

                    Tables\Columns\TextColumn::make('device.model')
                        ->icon(fn (Order $record) => match (strtolower($record->device?->category?->nama_category ?? '')) {
                            'hp', 'handphone', 'smartphone' => 'heroicon-m-device-phone-mobile',
                            'laptop', 'notebook'            => 'heroicon-m-computer-desktop',
                            'tablet'                        => 'heroicon-m-device-tablet',
                            default                         => 'heroicon-m-cpu-chip',
                        })
                        ->formatStateUsing(fn ($state, Order $record) =>
                            "{$record->device?->model} - {$record->device?->merk?->merk} - {$record->device?->category?->nama_category}"
                        )
                        ->placeholder('-'),
                    Tables\Columns\TextColumn::make('alamat')
                        ->icon('heroicon-m-map-pin')
                        ->limit(30),
                    Tables\Columns\TextColumn::make('keluhan')
                        ->icon('heroicon-m-wrench-screwdriver')
                        ->words(5)
                        ->tooltip(fn (Order $record) => $record->keluhan),

                    Tables\Columns\SelectColumn::make('id_teknisi')
                        ->label('Teknisi yg handle')
                        ->options(self::teknisiOptions())
                        ->placeholder('Pilih teknisi')
                        ->getStateUsing(fn (Order $record): string => (string) ($record->id_teknisi ?? ''))
                        ->disabled(fn (Order $record) => self::isTeknisiOptionDisable($record))
                        ->disableOptionWhen(fn (string $value) => $value === "" || self::checkAvailabelTeknisi($value))
                        ->afterStateUpdated(fn(Order $record) => self::syncTeknisi($record)),
                ])
                ->space(2)
                ->extraAttributes(['class' => 'px-6']),
            ])
            ->contentGrid([
                'md' => 2,
                'xl' => 3,
            ])

            ->recordClasses(fn () => 'card-shine')
            ->actions([
                Tables\Actions\ViewAction::make()
                    ->label('Detail')
                    ->icon('heroicon-o-eye')
                    ->color('gray')
                    ->slideOver()
                    ->modalHeading(fn (Order $record) => 'Detail Pesanan #' . ($record->no_resi ?? $record->id_order))
                    ->modalCancelActionLabel('Tutup')
                    ->modalWidth('lg'),
                Tables\Actions\DeleteAction::make()
                    ->label('Hapus')
                    ->visible(fn () => ! self::isTeknisi())
                    ->after(fn(Order $record) => self::resetTeknisiStatus($record))
                    ->modalDescription('Apakah Anda yakin ingin melanjutkan?')
                    ->modalSubmitActionLabel('Ya, Hapus Data')
                    ->modalCancelActionLabel('Batal'),
                Tables\Actions\EditAction::make()->label('Ubah'),
            ])
            ->defaultSort('created_at', 'desc')
            ->paginated([6, 12, 24]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Section::make('Informasi Pelanggan')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('no_resi')
                            ->label('No. Resi')
                            ->icon('heroicon-m-hashtag')
                            ->copyable()
                            ->placeholder('-'),

                        TextEntry::make('tanggal_order')
                            ->label('Tanggal Order')
                            ->date('d M Y')
                            ->placeholder('-'),

                        TextEntry::make('nama_customers')
                            ->label('Nama Customer'),

                        TextEntry::make('nomor_telpon')
                            ->label('No. Handphone')
                            ->icon('heroicon-m-phone')
                            ->color('success')
                            ->url(fn (Order $record) => 'https://wa.me/' . self::waNumber($record->nomor_telpon)
                                . '?text=' . urlencode("Halo {$record->nama_customers}, ini dari tempat service mengenai pesanan Anda."))
                            ->openUrlInNewTab()
                            ->visible(fn () => ! self::isTeknisi()),

                        TextEntry::make('alamat')
                            ->label('Alamat Lengkap')
                            ->icon('heroicon-m-map-pin')
                            ->columnSpanFull()
                            ->placeholder('-'),
                    ]),

                Section::make('Perangkat & Keluhan')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('device.model')
                            ->label('Device')
                            ->icon('heroicon-m-cpu-chip')
                            ->formatStateUsing(fn ($state, Order $record) => trim(implode(' - ', array_filter([
                                $record->device?->model,
                                $record->device?->merk?->merk,
                                $record->device?->category?->nama_category,
                            ]))) ?: '-')
                            ->columnSpanFull(),

                        TextEntry::make('ShippingType.nama_tipe_pengiriman')
                            ->label('Tipe Pengiriman')
                            ->placeholder('-'),

                        TextEntry::make('teknisi.nama')
                            ->label('Teknisi')
                            ->placeholder('Belum ditugaskan'),

                        TextEntry::make('keluhan')
                            ->label('Keluhan Lengkap')
                            ->columnSpanFull()
                            ->placeholder('-'),

                        TextEntry::make('masalah_ditemukan')
                            ->label('Masalah Ditemukan')
                            ->columnSpanFull()
                            ->placeholder('Belum diisi teknisi'),
                    ]),

                Section::make('Status & Biaya')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('status.nama_status')
                            ->label('Status Pengerjaan')
                            ->badge()
                            ->color(fn (?string $state) => match (strtolower($state ?? '')) {
                                'menunggu konfirmasi' => 'warning',
                                'pengecekan'          => 'info',
                                'proses service'      => 'primary',
                                'selesai'             => 'success',
                                'dibatalkan'          => 'danger',
                                default               => 'gray',
                            })
                            ->placeholder('-'),

                        TextEntry::make('statusConfirmation.status')
                            ->label('Konfirmasi Pelanggan')
                            ->badge()
                            ->formatStateUsing(fn ($state) => $state instanceof \BackedEnum ? $state->value : ($state ?? '-'))
                            ->color(fn (?\App\Enums\EnumStatusConfirm $state) => match ($state) {
                                \App\Enums\EnumStatusConfirm::MENUNGGU_KONFIRMASI => 'info',
                                \App\Enums\EnumStatusConfirm::DILANJUTKAN         => 'primary',
                                \App\Enums\EnumStatusConfirm::DIBATALKAN          => 'danger',
                                default                                           => 'gray',
                            })
                            ->placeholder('-'),

                        TextEntry::make('statusPayment.status')
                            ->label('Status Pembayaran')
                            ->badge()
                            ->color(fn (?\App\Enums\EnumStatusPayment $state) => match ($state) {
                                \App\Enums\EnumStatusPayment::BELUM_DIBAYAR     => 'danger',
                                \App\Enums\EnumStatusPayment::LUNAS             => 'info',
                                default                                         => 'gray',
                            })
                            ->visible(fn () => ! self::isTeknisi()),

                        TextEntry::make('harga_akhir')
                            ->label('Harga Akhir')
                            ->money('IDR')
                            ->placeholder('Belum ditentukan')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    protected static function teknisiOptions(): array
    {
        return User::whereHas('roles', fn ($q) => $q->where('nama_role', 'Teknisi'))
            ->pluck('nama', 'id_user')
            ->all();
    }

    private static function statusConfirmOptions(): array
    {
        $statusData = StatusConfirmation::get()
            ->pluck('status', 'id_conf_status')
            ->all();
        $status = array_map(fn ($data) => $data->value, $statusData );
        return $status;
    }

    private static function checkAvailabelTeknisi(string $value):bool
    {
        $teknisi = Teknisi::with('statusTeknisi')
        ->get()->all();
        $teknisiData = Teknisi::where('id_user', $value)->get();

        $unavaliableTeknisi = [];

        foreach($teknisi as $key => $val){
            if ($val->statusTeknisi->status == EnumsStatusTeknisi::TIDAK_TERSEDIA){
                array_push($unavaliableTeknisi, $val->id_user);
            }
        }

        return in_array($value, $unavaliableTeknisi);
    }

    private static function isTeknisiOptionDisable(?Order $order):bool
    {
        $isDisabled = false;

        if($order){
            $statusOrder = $order->status()->get()->first();

            if(self::isTeknisi() || $statusOrder->nama_status == EnumStatusOrder::SELESAI->value ||  $statusOrder->nama_status == EnumStatusOrder::DIBATALKAN->value){
                $isDisabled = true;
            }
        } else {
            if(self::isTeknisi()){
                $isDisabled = true;
            }
        }

        return $isDisabled;
    }

    private static function manipulateStatusTeknisi(string $id, EnumsStatusTeknisi $status):void
    {
        if ($id){
            $statusTeknisi = StatusTeknisi::where('status', $status)->first();
            $teknisi = Teknisi::where('id_user', $id)->first();
            $teknisi->id_status_teknisi = $statusTeknisi->id_status_teknisi;
            $teknisi->save();
        }
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();

        return self::isTeknisi()
            ? $query->where('id_teknisi', auth()->user()->id_user)
            : $query;
    }


    public static function syncTeknisi(Order $order):void
    {
        if($order->id_teknisi){
            $statusOrder = $order->status()->get()->first();

            if($statusOrder != null && $statusOrder->nama_status == EnumStatusOrder::SELESAI->value || $statusOrder->nama_status == EnumStatusOrder::DIBATALKAN->value){
                $statusTeknisi = StatusTeknisi::where('status', EnumsStatusTeknisi::TERSEDIA)->first();
                $teknisi = Teknisi::where('id_user', $order->id_teknisi)->first();
                $teknisi->id_status_teknisi =  $statusTeknisi->id_status_teknisi;
                $teknisi->save();
            } else {
                $statusTeknisi = StatusTeknisi::where('status', EnumsStatusTeknisi::TIDAK_TERSEDIA)->first();
                $teknisi = Teknisi::where('id_user', $order->id_teknisi)->first();
                $teknisi->id_status_teknisi =  $statusTeknisi->id_status_teknisi;
                $teknisi->save();
            }
        }
    }

    public static function resetTeknisiStatus(Order $order):void
    {
        $idTeknisi = $order->id_teknisi;

        if($idTeknisi){
            self::manipulateStatusTeknisi($idTeknisi, EnumsStatusTeknisi::TERSEDIA);
        }
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListOrder::route('/'),
            'create' => Pages\CreateOrder::route('/create'),
            'edit'   => Pages\EditOrder::route('/{record}/edit'),
        ];
    }
}
