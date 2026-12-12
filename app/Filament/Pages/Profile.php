<?php

namespace App\Filament\Pages;

use Filament\Notifications\Notification;
use Filament\Pages\Auth\EditProfile as BaseEditProfile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Livewire\WithFileUploads;

class Profile extends BaseEditProfile
{
    use WithFileUploads;

    protected static string $view = 'filament.pages.profile';

    public string $nama = '';
    public string $no_telpon = '';
    public string $email = '';
    public string $alamat = '';
    public $profil_pict = null;

    public string $current_password = '';
    public string $new_password = '';
    public string $new_password_confirmation = '';

    public static function isSimple(): bool
    {
        return false;
    }

    public function getHeading(): string
    {
        return 'Profil';
    }

    public function mount(): void
    {
        parent::mount();

        $user = auth()->user();

        if ($user) {
            $this->nama = (string) ($user->nama ?? '');
            $this->no_telpon = (string) ($user->no_telpon ?? '');
            $this->email = (string) ($user->email ?? '');
            $this->alamat = (string) ($user->alamat ?? '');
        }
    }

    public function saveProfile(): void
    {
        $user = auth()->user();

        if (! $user) {
            return;
        }

        $validated = $this->validate([
            'nama' => ['required', 'string', 'max:255'],
            'no_telpon' => ['nullable', 'string', 'max:20'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id_user, 'id_user'),
            ],
            'alamat' => ['nullable', 'string', 'max:1000'],
            'profil_pict' => ['nullable', 'image', 'max:2048'],
        ]);

        $photoUpdated = false;
        if ($this->profil_pict) {
            if (! empty($user->profil_pict) && Storage::disk('public')->exists($user->profil_pict)) {
                Storage::disk('public')->delete($user->profil_pict);
            }

            $path = $this->profil_pict->store('profile-pictures', 'public');
            $user->profil_pict = $path;
            $this->profil_pict = null;
            $photoUpdated = true;
        }

        $user->nama = $validated['nama'];
        $user->no_telpon = $validated['no_telpon'];
        $user->alamat = $validated['alamat'];

        if ($user->email !== $validated['email']) {
            $user->email = $validated['email'];
            $user->email_verified_at = null;
        }

        $user->save();

        Notification::make()
            ->title('Perubahan profil berhasil disimpan.')
            ->success()
            ->send();

        if ($photoUpdated) {
            $this->redirect(static::getUrl(), navigate: false);
        }
    }

    public function savePassword(): void
    {
        $user = auth()->user();

        if (! $user) {
            return;
        }

        $validated = $this->validate([
            'current_password' => ['required', 'current_password'],
            'new_password' => ['required', 'string', Password::defaults(), 'confirmed'],
        ]);

        $user->update([
            'password' => Hash::make($validated['new_password']),
        ]);

        $this->reset(['current_password', 'new_password', 'new_password_confirmation']);
        $this->dispatch('close-password-modal');

        Notification::make()
            ->title('Kata sandi berhasil diperbarui.')
            ->success()
            ->send();
    }
}
