<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserManagementResource\Pages;
use App\Models\StatusTeknisi;
use App\Models\Teknisi;
use App\Models\User;
use App\Models\Roles;
use App\Models\UserRoles;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Illuminate\Database\Eloquent\Model;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Hash;


class UserManagementResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'fas-users';
    protected static ?int $navigationSort = 1;

    protected static ?string $modelLabel = 'Pengguna';
    protected static ?string $pluralModelLabel = 'Daftar Pengguna';
    protected static ?string $navigartionLabel = 'Pengguna';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('nama')
                    ->required()
                    ->placeholder("Nama"),
                TextInput::make('email')
                    ->required()
                    ->email()
                    ->placeholder("Email"),
                TextInput::make('no_telpon')
                    ->label('No Handphone')
                    ->placeholder("No Handphone")
                    ->regex('/^\+?[0-9]{10,15}$/')
                    ->validationMessages([
                        'regex' => 'Nomor HP hanya boleh berisi angka (10–15 digit) dan boleh diawali tanda +.',
                    ]),
                TextInput::make('alamat')
                    ->required()
                    ->placeholder('Alamat'),
                Select::make('role_id')
                    ->relationship('roles', 'nama_role')
                    ->label('Role')
                    ->required(),
                TextInput::make('password')
                    ->label("Kata Sandi")
                    ->password()
                    ->confirmed()
                    ->revealable()
                    ->dehydrateStateUsing(fn($state)  => $state != "" ?Hash::make($state) : Hash::make("password"))
                    ->dehydrated(fn (?string $state): bool => filled($state))
                    ->required(fn (string $operation): bool => $operation === 'create')
                    ->placeholder('Kata Sandi')
                    ->default('password'),
                TextInput::make('password_confirmation')
                    ->label("Konfirmasi Kata Sandi")
                    ->password()
                    ->revealable()
                    ->dehydrated(false)
                    ->required(fn (string $operation): bool => $operation === 'create')
                    ->placeholder('Konfirmasi Kata Sandi')
                    ->default('password'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make("No")
                        ->rowIndex(),
                TextColumn::make("nama")
                        ->searchable(),
                TextColumn::make("no_telpon")
                        ->label("No Handphone")
                        ->searchable(),
                TextColumn::make("email")
                        ->searchable(),
                TextColumn::make("roles.nama_role")
                        ->label('Role')
                        ->badge()
                        ->color(fn(string $state): string => match($state){
                            'Super Admin' => 'info',
                            "Admin" => 'primary',
                            'Teknisi' => 'success'
                        })
                        ->searchable(),
            ])
            ->filters([
            ])
            ->emptyStateHeading('Belum ada data pengguna')
            ->searchPlaceholder('Cari Nama atau Role')
            ->actions([
                Tables\Actions\Action::make('acc')
                ->label('Terima') // atau ganti menjadi 'ACC'
                ->icon('heroicon-o-check-circle')
                ->color('success')
                ->visible(fn (User $record): bool => ! $record->is_accepted)
                ->authorize(function (User $record): bool {
                    $role = auth()->user()?->roles[0]->nama_role;

                    return ! $record->is_accepted && $role === 'Super Admin';
                })
                ->modalHeading('Terima Pengguna Baru')
                ->modalDescription(fn (User $record): string => "Pilih role untuk mengaktifkan akun {$record->nama}.")
                ->modalSubmitActionLabel('Simpan & Terima')
                ->modalSubmitAction(fn ($action) => $action->color('primary'))
                ->modalWidth('md')
                ->fillForm(fn (User $record): array => [
                    'id_role' => $record->id_role,
                ])
                ->form([
                    Forms\Components\Select::make('id_role')
                        ->label('Role')
                        ->relationship('roles', 'nama_role')
                        ->required()
                        ->native(false),
                ])
                ->action(function (array $data, User $record): void {
                    $record->forceFill([
                        'is_accepted' => true,
                    ])->save();

                    $userRoles = UserRoles::where("id_user", $record->id_user)
                    ->get()
                    ->first();
                    $userRoles->id_role = $data["id_role"][0];
                    $userRoles->save();

                    Notification::make()
                        ->title('Pengguna berhasil di-terima')
                        ->body("Role {$record->name} diperbarui dan akun kini aktif.")
                        ->success()
                        ->send();
                }),
                Tables\Actions\EditAction::make()
                                ->label('ubah'),
                Tables\Actions\DeleteAction::make()
                                ->label('hapus')
                                ->modalDescription('Apakah Anda yakin ingin melanjutkan?')
                                ->modalSubmitActionLabel('Ya, Hapus Data')
                                ->modalCancelActionLabel('Batal'),
            ])
            ->actionsColumnLabel("Aksi");
            // ->bulkActions([
            //     Tables\Actions\BulkActionGroup::make([
            //         Tables\Actions\DeleteBulkAction::make(),
            //     ]),
            // ]);
    }

   public static function syncTeknisi(User $user):void
   {
    if ($user->hasRole('Teknisi')){
        $defStatus = StatusTeknisi::where('status', 'Tersedia')->first();

        Teknisi::firstOrCreate(
            ['id_user' => $user->id_user],
            [
                'id_status_teknisi' => $defStatus?->id_status_teknisi
            ]
        );
    } else {
        Teknisi::where('id_user', $user->id)->delete();
    }
   }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUserManagement::route('/'),
            'create' => Pages\CreateUserManagement::route('/create'),
            'edit' => Pages\EditUserManagement::route('/{record}/edit'),
        ];
    }
}
