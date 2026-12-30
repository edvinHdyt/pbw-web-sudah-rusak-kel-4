<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DeviceResource\Pages;
use App\Models\Device;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use App\Models\Order;
use Filament\Notifications\Notification;

class DeviceResource extends Resource
{
    protected static ?string $model = Device::class;
    protected static ?int $navigationSort = 4;
    protected static ?string $navigationGroup  = 'Menu Master';
    protected static ?string $navigationIcon = 'heroicon-o-computer-desktop';
    protected static ?string $navigationLabel = 'Perangkat Master';
    protected static ?string $pluralModelLabel = 'Daftar Perangkat';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('id_category')
                    ->relationship('category', 'nama_category')
                    ->required()
                    ->label('Kategori'),
                Forms\Components\Select::make('id_merk')
                    ->relationship('merk', 'merk')
                    ->required()
                    ->label('Merk'),
                Forms\Components\TextInput::make('model')
                    ->required()
                    ->maxLength(20)
                    ->label('Perangkat (Model)'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('model')
                    ->searchable()
                    ->sortable()
                    ->label('Perangkat (Model)'),
                Tables\Columns\TextColumn::make('merk.merk')
                    ->searchable()
                    ->sortable()
                    ->label('Merk'),
                Tables\Columns\TextColumn::make('category.nama_category')
                    ->searchable()
                    ->sortable()
                    ->label('Kategori'),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),

                Tables\Actions\DeleteAction::make()
                    ->label('Hapus')
                    ->modalDescription('Apakah Anda yakin ingin melanjutkan?')
                    ->modalSubmitActionLabel('Ya, Hapus Data')
                    ->modalCancelActionLabel('Batal')

                    // Cek apakah Device digunakan dalam Order
                    ->disabled(fn (Device $record) =>
                        Order::where('id_device', $record->getKey())->exists()
                    )
                    ->tooltip(fn (Device $record) =>
                        Order::where('id_device', $record->getKey())->exists()
                            ? 'Device tidak dapat dihapus karena sudah digunakan dalam Order.'
                            : 'Hapus Device'
                    )

                    // Validasi ulang sebelum penghapusan
                    ->before(function (Device $record, Tables\Actions\DeleteAction $action) {
                        if (Order::where('id_device', $record->getKey())->exists()) {
                            Notification::make()
                                ->danger()
                                ->title('Device tidak dapat dihapus')
                                ->body('Device ini masih digunakan dalam data Order.')
                                ->send();

                            $action->halt();
                        }
                    }),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDevices::route('/'),
            'create' => Pages\CreateDevice::route('/create'),
            'edit' => Pages\EditDevice::route('/{record}/edit'),
        ];
    }

    protected static function isSuperAdmin(): bool {
        return auth()->user()?->roles->contains('nama_role', 'Super Admin') ?? false;
    }

    public static function canViewAny(): bool  {
        return self::isSuperAdmin();
    }

}
