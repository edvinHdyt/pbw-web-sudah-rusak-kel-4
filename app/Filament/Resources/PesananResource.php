<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PesananResource\Pages;
use App\Models\Order;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Support\Enums\FontWeight;
use Filament\Tables;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Table;

class PesananResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static ?string $navigationIcon   = 'heroicon-o-clipboard-document-list';
    protected static ?string $navigationLabel  = 'Pesanan';
    protected static ?string $modelLabel       = 'Pesanan';
    protected static ?string $pluralModelLabel = 'Pesanan';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('nama_customers')
                ->label('Nama Customer')->required()->maxLength(20),
            Forms\Components\TextInput::make('nomor_telpon')
                ->label('No Handphone')->required()->maxLength(20),
            Forms\Components\Textarea::make('alamat')->required(),
            Forms\Components\DatePicker::make('tanggal_order')
                ->label('Tanggal Order')->default(now())->required(),

            Forms\Components\Select::make('id_device')
                ->label('Device')->relationship('device', 'model')->required(),
            Forms\Components\Select::make('id_jenis_service')
                ->label('Jenis Service')->relationship('service', 'nama_service'),
            Forms\Components\Select::make('id_status')
                ->label('Status')->relationship('status', 'nama_status')->required(),
            Forms\Components\Select::make('id_tipe_pengiriman')
                ->label('Tipe Pengiriman')
                ->relationship('tipePengiriman', 'nama_tipe_pengiriman'),
            Forms\Components\Select::make('id_teknisi')
                ->label('Teknisi yang handle')
                ->options(self::teknisiOptions()),

            Forms\Components\Textarea::make('keluhan')->required(),
            Forms\Components\Textarea::make('masalah_ditemukan')->label('Masalah Ditemukan'),
            Forms\Components\TextInput::make('harga_akhir')
                ->label('Harga Akhir')->numeric()->prefix('Rp'),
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
                            ->color(fn (?string $state) => match (strtolower($state ?? '')) {
                                'menunggu'   => 'gray',
                                'pengecekan' => 'warning',
                                'selesai'    => 'success',
                                default      => 'gray',
                            }),
                    ]),

                    Tables\Columns\TextColumn::make('nomor_telpon')
                        ->icon('heroicon-m-phone'),
                    Tables\Columns\TextColumn::make('device.model')
                        ->icon('heroicon-m-device-phone-mobile')
                        ->placeholder('-'),
                    Tables\Columns\TextColumn::make('service.nama_service')
                        ->icon('heroicon-m-cog-6-tooth')
                        ->placeholder('-'),
                    Tables\Columns\TextColumn::make('alamat')
                        ->icon('heroicon-m-map-pin')
                        ->limit(30),
                    Tables\Columns\TextColumn::make('keluhan')
                        ->icon('heroicon-m-wrench-screwdriver')
                        ->limit(40),

                    Tables\Columns\SelectColumn::make('id_teknisi')
                        ->label('Teknisi yg handle')
                        ->options(self::teknisiOptions())
                        ->placeholder('Pilih teknisi'),
                ])->space(2),
            ])
            ->contentGrid([
                'md' => 2,
                'xl' => 3,
            ])
            ->actions([
                Tables\Actions\DeleteAction::make()->label('Hapus'),
                Tables\Actions\EditAction::make()->label('Edit'),
            ])
            ->defaultSort('created_at', 'desc')
            ->paginated([6, 12, 24]);
    }

    protected static function teknisiOptions(): array
    {
        return User::whereHas('roles', fn ($q) => $q->where('nama_role', 'Teknisi'))
            ->pluck('nama', 'id_user')
            ->all();
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListPesanans::route('/'),
            'create' => Pages\CreatePesanan::route('/create'),
            'edit'   => Pages\EditPesanan::route('/{record}/edit'),
        ];
    }
}