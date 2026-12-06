<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CategoryResource\Pages;
use App\Models\Category;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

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

            Forms\Components\Textarea::make('deskripsi')
                ->label('Deskripsi')
                ->rows(6)
                ->columnSpanFull(),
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
                        ->label('Edit')
                        ->icon('heroicon-o-pencil-square')
                        ->color('primary')
                        ->link(),
                Tables\Actions\DeleteAction::make()
                        ->label('Delete')
                        ->icon('heroicon-o-trash')
                        ->color('danger')
                        ->link()
                        ->modalHeading('Hapus Kategori')
                        ->successNotificationTitle('Kategori berhasil dihapus'),

            ])
            ->actionsColumnLabel("Aksi")
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make()
                    ->modalHeading('Hapus Kategori')
                    ->modalDescription('Apakah Anda yakin ingin melanjutkan?')
                    ->modalSubmitActionLabel('Ya, Hapus Data')
                    ->modalCancelActionLabel('Batal')
                    ->successNotificationTitle('Kategori berhasil dihapus'),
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
