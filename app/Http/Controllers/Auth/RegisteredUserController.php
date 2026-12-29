<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Roles;
use App\Models\User;
use App\Models\UserRoles;
use App\Models\Users;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use PhpParser\Node\Stmt\TryCatch;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request)
    {

        $request->validate([
            'nama'       => ['required', 'string', 'max:255'],
            'no_telpon' => ['required', 'string', 'max:20', 'regex:/^\+?[0-9]+$/', 'unique:users,no_telpon'],
            'email'      => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'alamat'     => ['required', 'string'],
            'password'   => ['required', 'confirmed', Rules\Password::defaults()],
        ], [
            'email.unique'      => 'Akun dengan email ini sudah terdaftar.',
        ]);

        try {
            $user = User::create([
                'nama' => $request->nama,
                'email' => $request->email,
                "alamat" => $request->alamat,
                "no_telpon" => $request->no_telpon,
                'password' => Hash::make($request->password),
            ]);

            $dataRole = Roles::where("nama_role", "admin")->get();
            $idRole = "";

            foreach ($dataRole as $key => $val) {
                $idRole = $val->id_roles;
            }

            UserRoles::create([
                'id_user' => $user->id_user,
                'id_role' => $idRole
            ]);

            event(new Registered($user));

            // Auth::login($user);

            // return redirect()->intended('/admin');
            return back()->with("message", [
                "title" => "Pendaftaran berhasil!",
                "subtitle" => "Akun anda sedang di cek oleh Super Admin, silahkan tunggu dan verifikasi email terlebih dahulu"
            ]);
        } catch (\Throwable $th) {
            return back()->with('error', $th->getMessage());
        }

    }
}
