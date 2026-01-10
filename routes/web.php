<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HalamanController;
use App\Http\Controllers\PelacakanController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\InvoiceController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [HalamanController::class, 'index']);
Route::get('/api/tracking/{id}', [PelacakanController::class, 'lacak']);

Route::get('/tentang', function () {
    return view('tentang');
})->name('tentang');

Route::get('/armada', function () {
    return view('armada');
})->name('armada');

Route::get('/layanan', function () {
    return view('layanan');
})->name('layanan');

Route::get('/tracking', function () {
    return view('tracking');
})->name('tracking');

// Generator Faktur (migrated static HTML -> Blade)
Route::get('/invoices/generator', [InvoiceController::class, 'generator'])->name('invoices.generator');

Route::get('/hubungi', function () {
    return view('hubungi');
})->name('hubungi');

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', function (Request $request) {
    $credentials = $request->only('email', 'password');
    if (auth()->attempt($credentials)) {
        return redirect('/admin');
    }
    return back()->withErrors(['email' => 'Invalid credentials']);
})->name('login.post');

Route::post('/logout', function () {
    auth()->logout();
    return redirect('/');
})->name('logout');

Route::post('/contact', [MessageController::class, 'store'])->name('contact.send');

Route::middleware('admin')->group(function () {
    Route::get('/admin', [App\Http\Controllers\AdminController::class, 'index'])->name('admin.index');
    Route::get('/admin/create', [App\Http\Controllers\AdminController::class, 'create'])->name('admin.create');
    Route::post('/admin', [App\Http\Controllers\AdminController::class, 'store'])->name('admin.store');
    Route::get('/admin/{pelacakan}/edit', [App\Http\Controllers\AdminController::class, 'edit'])->name('admin.edit');
    Route::put('/admin/{pelacakan}', [App\Http\Controllers\AdminController::class, 'update'])->name('admin.update');
    Route::delete('/admin/{pelacakan}', [App\Http\Controllers\AdminController::class, 'destroy'])->name('admin.destroy');

    // Invoices
    Route::get('/admin/invoices', [App\Http\Controllers\InvoiceController::class, 'index'])->name('admin.invoices.index');
    Route::get('/admin/invoices/create', [App\Http\Controllers\InvoiceController::class, 'create'])->name('admin.invoices.create');
    Route::post('/admin/invoices', [App\Http\Controllers\InvoiceController::class, 'store'])->name('admin.invoices.store');
    Route::get('/admin/invoices/{invoice}/edit', [App\Http\Controllers\InvoiceController::class, 'edit'])->name('admin.invoices.edit');
    Route::put('/admin/invoices/{invoice}', [App\Http\Controllers\InvoiceController::class, 'update'])->name('admin.invoices.update');
    Route::delete('/admin/invoices/{invoice}', [App\Http\Controllers\InvoiceController::class, 'destroy'])->name('admin.invoices.destroy');
    // Admin-accessible generator (replaces Kelola Invoices link)
    Route::get('/admin/invoices/generator', [App\Http\Controllers\InvoiceController::class, 'generator'])->name('admin.invoices.generator');
});
