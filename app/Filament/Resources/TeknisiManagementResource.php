<?php

namespace App\Filament\Resources;

use App\Enums\EnumsStatusTeknisi;
use App\Filament\Resources\TeknisiManagementResource\Pages;
use App\Models\StatusTeknisi;
use App\Models\Teknisi;
use Filament\Forms;
use Filament\Forms\Components\Select;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TeknisiManagementResource extends Resource
{
    protected static ?string $model = Teknisi::class;

    protected static ?string $navigationIcon = 'fas-user-gear';
    protected static ?int $navigationSort = 2;
    protected static ?string $modelLabel = 'Teknisi';
    protected static ?string $pluralModelLabel = 'Daftar Teknisi';
    protected static ?string $navigartionLabel = 'Teknisi';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('id_status_teknisi')
                    ->relationship('statusTeknisi', 'status')
                    ->getOptionLabelFromRecordUsing(fn(StatusTeknisi $record): string => $record->status->value)
                    ->label('Status')
                    ->required()
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('No')
                        ->rowIndex(),
                TextColumn::make('users.nama')
                        ->label('Nama')
                        ->searchable(),
                TextColumn::make('statusTeknisi.status')
                        ->label('Status')
                        ->badge()
                        ->color(fn(EnumsStatusTeknisi $state):string => match($state){
                            EnumsStatusTeknisi::TERSEDIA => 'primary',
                            EnumsStatusTeknisi::TIDAK_TERSEDIA => 'danger'
                        })
            ])
            ->filters([
                //
            ])
            ->emptyStateHeading('Belum ada data teknisi')
            ->searchPlaceholder('Cari Nama atau Status')
            ->actionsColumnLabel('Aksi')
            ->actions([
                Tables\Actions\EditAction::make()
                                ->label('ubah'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                                ->label('Hapus Semua'),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTeknisiManagement::route('/'),
            'edit' => Pages\EditTeknisiManagement::route('/{record}/edit'),
        ];
    }
}
