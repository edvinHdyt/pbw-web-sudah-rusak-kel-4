<?php

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Http\Request;

// Modul Customer: Tracking & Landing page (tanpa login)
Route::get('/', [CustomerController::class, 'index'])->name('customer.index');
Route::post('/lacak-service/{id}', [CustomerController::class, 'update'])->name('customer.update');
Route::post('/lacak-service/{id}/midtrans-qris', [CustomerController::class, 'createMidtransQris'])->name('customer.midtrans.qris');
Route::post('/lacak-service/{id}/midtrans-snap', [CustomerController::class, 'createMidtransSnap'])->name('customer.midtrans.snap');
Route::get('/lacak-service/{id}/midtrans-status/{midtransOrderId}', [CustomerController::class, 'checkMidtransStatus'])->name('customer.midtrans.status');

Route::get('/dashboard', function () {
    return redirect()->intended('/admin');
})->name('dashboard');

Route::middleware(['auth, is_accepted'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Route::get('/_setup/migrate/{token}', function (Request $request, string $token) {
//     $expected = config('app.deploy_token');
//     abort_unless(is_string($expected) && $expected !== '' && hash_equals($expected, $token), 403);

//     try {
//         $exitMigrate = Artisan::call('migrate', ['--force' => true]);
//         $output = "=== MIGRATE (exit: {$exitMigrate}) ===\n" . Artisan::output();

//         if ($request->boolean('seed')) {
//             $exitSeed = Artisan::call('db:seed', ['--force' => true]);
//             $output .= "\n=== SEED (exit: {$exitSeed}) ===\n" . Artisan::output();
//         }

//         return response($output, 200)->header('Content-Type', 'text/plain; charset=UTF-8');
//     } catch (\Throwable $e) {
//         return response('ERROR: ' . $e->getMessage(), 500)
//             ->header('Content-Type', 'text/plain; charset=UTF-8');
//     }
// });

require __DIR__.'/auth.php';
