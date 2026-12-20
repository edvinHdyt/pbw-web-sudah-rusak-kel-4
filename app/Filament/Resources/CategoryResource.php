<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CategoryResource\Pages;
use App\Models\Category;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use App\Models\Device;
use Filament\Notifications\Notification;

class CategoryResource extends Resource
{
    protected static ?string $model = Category::class;

    protected static ?int $navigationSort = 2;
    protected static ?string $navigationIcon   = 'heroicon-o-list-bullet';
    protected static ?string $navigationGroup  = 'Menu Master';
    protected static ?string $navigationLabel  = 'Kategori Master';
    protected static ?string $modelLabel       = 'Kategori';
    protected static ?string $pluralModelLabel = 'Kategori Master';

    protected static function isSuperAdmin(): bool
    {
        return auth()->user()?->roles->contains('nama_role', 'Super Admin') ?? false;
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('nama_category')
                ->label('Kategori')
                ->required()
                ->maxLength(20)
                ->unique(ignoreRecord: true),

        ])->columns(1);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('no')
                    ->label('No')
                    ->rowIndex(),

                Tables\Columns\TextColumn::make('nama_category')
                    ->label('Kategori')
                    ->searchable()
                    ->sortable(),
            ])
            ->searchPlaceholder('Cari Kategori')
            ->actions([
                            Tables\Actions\EditAction::make()
                                ->label('Ubah')
                                ->icon('heroicon-o-pencil-square')
                                ->color('primary')
                                ->link(),

                            Tables\Actions\DeleteAction::make()
                                ->label('Hapus')
                                ->icon('heroicon-o-trash')
                                ->color('danger')
                                ->link()
                                ->modalHeading('Hapus Kategori')
                                ->successNotificationTitle('Kategori berhasil dihapus')

                                // Nonaktifkan tombol jika kategori sedang digunakan
                                ->disabled(fn (Category $record) =>
                                    Device::where('id_category', $record->getKey())->exists()
                                )
                                ->tooltip(fn (Category $record) =>
                                    Device::where('id_category', $record->getKey())->exists()
                                        ? 'Kategori tidak dapat dihapus karena sedang digunakan oleh Device.'
                                        : 'Hapus kategori'
                                )

                                // Validasi ulang sebelum penghapusan
                                ->before(function (Category $record, Tables\Actions\DeleteAction $action) {
                                    if (Device::where('id_category', $record->getKey())->exists()) {
                                        Notification::make()
                                            ->danger()
                                            ->title('Kategori tidak dapat dihapus')
                                            ->body('Kategori ini masih digunakan oleh Device.')
                                            ->send();

                                        $action->halt();
                                    }
                                }),
                            ])
            ->defaultSort('created_at', 'asc')
            ->paginated([5, 10, 25]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListCategories::route('/'),
            'create' => Pages\CreateCategory::route('/create'),
            'edit'   => Pages\EditCategory::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return self::isSuperAdmin();
    }
}
