<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MerkResource\Pages;
use App\Models\Merk;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use App\Models\Device;
use Filament\Notifications\Notification;

class MerkResource extends Resource
{
    protected static ?string $model = Merk::class;

    protected static ?int $navigationSort = 3;
    protected static ?string $navigationGroup = 'Menu Master';

    protected static ?string $navigationIcon = 'heroicon-o-tag';

    protected static ?string $navigationLabel = 'Merk Master';

    protected static ?string $modelLabel = 'Merk';

    protected static ?string $pluralModelLabel = 'Merk';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('merk')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true)
                    ->label('Merk')
                    ->placeholder('Masukkan nama merk'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('merk')
                    ->searchable()
                    ->sortable()
                    ->label('Merk'),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),

                Tables\Actions\DeleteAction::make()
                    ->label('Hapus')
                    ->modalHeading('Hapus Merk')
                    ->modalDescription('Apakah Anda yakin ingin melanjutkan?')
                    ->modalSubmitActionLabel('Ya, Hapus Data')
                    ->modalCancelActionLabel('Batal')

                    // Cek apakah merk sedang digunakan Device
                    ->disabled(fn (Merk $record) =>
                        Device::where('id_merk', $record->getKey())->exists()
                    )
                    ->tooltip(fn (Merk $record) =>
                        Device::where('id_merk', $record->getKey())->exists()
                            ? 'Merk tidak dapat dihapus karena sedang digunakan oleh Device.'
                            : 'Hapus merk'
                    )

                    // Pengamanan sebelum delete
                    ->before(function (Merk $record, Tables\Actions\DeleteAction $action) {
                        if (Device::where('id_merk', $record->getKey())->exists()) {
                            Notification::make()
                                ->danger()
                                ->title('Merk tidak dapat dihapus')
                                ->body('Merk ini masih digunakan oleh Device.')
                                ->send();

                            $action->halt();
                        }
                    }),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMerks::route('/'),
            'create' => Pages\CreateMerk::route('/create'),
            'edit' => Pages\EditMerk::route('/{record}/edit'),
        ];
    }


    protected static function isSuperAdmin(): bool {
        return auth()->user()?->roles->contains('nama_role', 'Super Admin') ?? false;
    }

    public static function canViewAny(): bool  {
        return self::isSuperAdmin();
    }
}
