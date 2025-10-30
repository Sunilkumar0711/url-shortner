<?php

use Laravel\Jetstream\Rules\Role;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\SuperAdminController;
use App\Http\Controllers\ClientMemberController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {

        $user = Auth::user();

        if ($user->hasRole('SuperAdmin')) {
            return redirect()->route('super.dashboard');
        } elseif ($user->hasRole('Admin')) {
            return redirect()->route('admin.dashboard');
        } elseif ($user->hasRole('Member')) {
            return redirect()->route('member.dashboard');
        }


        return redirect()->url('');
    })->name('dashboard');
});






// Super Admin Routes
Route::middleware('role:SuperAdmin')->prefix('super-admin')->group(function () {
    // dd('Super Admin Dashboard');

    Route::get('dashboard', [SuperAdminController::class, 'index'])->name('super.dashboard');
    Route::get('invite-client', [SuperAdminController::class, 'invite'])->name('super.invite.client');
    Route::post('invite-client', [SuperAdminController::class, 'inviteStore'])->name('super.invite.client.post');
    Route::get('/clients/download', [SuperAdminController::class, 'download'])->name('clients.download');
});


// Client Admin Routes
Route::middleware('role:Admin')->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::get('/short-link', [AdminController::class, 'shortLink'])->name('admin.short.link');
    Route::post('/gen-short-link', [AdminController::class, 'shortLinkStore'])->name('admin.short.link.post');
    Route::get('/invite-member', [AdminController::class, 'invite'])->name('admin.invite.member');
    Route::post('/invite-member', [AdminController::class, 'inviteStore'])->name('admin.invite.member.post');
});
Route::get('/s/{slug}', [AdminController::class, 'redirectShortLink'])->name('short.redirect');

// Client Member Routes
Route::middleware('role:Member')->prefix('member')->group(function () {
    Route::get('dashboard', [ClientMemberController::class, 'index'])->name('member.dashboard');
    Route::get('/short-link', [ClientMemberController::class, 'shortLink'])->name('member.short.link');
    Route::post('/gen-short-link', [ClientMemberController::class, 'shortLinkStore'])->name('member.short.link.post');
});
