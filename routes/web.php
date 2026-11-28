<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordChangeController;
use App\Http\Controllers\Customer\DashboardController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Halaman Publik / Landing Page
Route::get('/', function () {
    try {
        $templates = \App\Models\Template::where('is_active', true)->get();
    } catch (\Throwable $e) {
        $templates = collect();
    }

    return view('welcome', compact('templates'));
})->name('home');

// Demo Langsung Template Wedding Elegan
Route::get('/demo/wedding-elegance', function () {
    return view('invitations.template-royal-elegance', [
        'title' => 'Walimatul Ursy: Dimas & Anisa',
    ]);
})->name('demo.wedding');

// Rute Demo Interaktif untuk Seluruh Katalog Template
Route::get('/demo/{slug}', function (string $slug) {
    $template = \App\Models\Template::where('slug', $slug)->first();

    if ($template && ! empty($template->design_data)) {
        $html = trim((string) preg_replace('/^\s*<body[^>]*>|<\/body>\s*$/i', '', $template->design_data));
        $guestName = request()->query('to');
        $displayGuest = $guestName ? e($guestName) : 'Tamu Undangan Yang Berbahagia';
        $html = str_replace('{{guest_name}}', $displayGuest, $html);
        if ($guestName) {
            $html = str_replace('Tamu Undangan Yang Berbahagia', $displayGuest, $html);
        }

        return view('invitations.published', [
            'title' => 'Demo: ' . $template->name,
            'html' => $html,
            'css' => '',
            'metaData' => $template->meta_data ?? [
                'music' => [
                    'enabled' => true,
                    'autoplay' => true,
                    'url' => 'https://assets.mixkit.co/music/preview/mixkit-wedding-waltz-296.mp3',
                    'position' => 'bottom-right',
                ]
            ],
        ]);
    }

    abort(404, 'Template tidak ditemukan');
})->name('template.demo');

// Rute Publik Undangan (/u/{slug})
Route::get('/u/{slug}', function (string $slug) {
    $invitation = \App\Models\Invitation::where('slug', $slug)->first();

    if ($invitation && ! empty($invitation->published_html)) {
        $html = trim((string) preg_replace('/^\s*<body[^>]*>|<\/body>\s*$/i', '', $invitation->published_html));
        $guestName = request()->query('to');
        $displayGuest = $guestName ? e($guestName) : 'Tamu Undangan Yang Berbahagia';
        $html = str_replace('{{guest_name}}', $displayGuest, $html);
        if ($guestName) {
            $html = str_replace('Tamu Undangan Yang Berbahagia', $displayGuest, $html);
        }

        return view('invitations.published', [
            'title' => $invitation->title,
            'html' => $html,
            'css' => $invitation->published_css ?? '',
            'metaData' => $invitation->meta_data ?? [
                'music' => [
                    'enabled' => true,
                    'autoplay' => true,
                    'url' => 'https://assets.mixkit.co/music/preview/mixkit-wedding-waltz-296.mp3',
                    'position' => 'bottom-right',
                ]
            ],
        ]);
    }

    return view('invitations.template-royal-elegance', [
        'title' => $invitation ? $invitation->title : 'Undangan Pernikahan',
        'invitation' => $invitation,
    ]);
})->name('invitation.public');

// Rute Autentikasi Tamu (Guest)
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.attempt');
});

// Rute Terautentikasi Umum (Auth)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Rute Wajib Ganti Password
    Route::get('/password/change', [PasswordChangeController::class, 'showChangeForm'])->name('password.change');
    Route::post('/password/change', [PasswordChangeController::class, 'update'])->name('password.change.update');

    // Area Khusus Pelanggan (Host Acara)
    Route::middleware(['customer', 'password.changed'])->prefix('customer')->name('customer.')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::post('/guests', [DashboardController::class, 'storeGuest'])->name('guests.store');
        Route::post('/guests/bulk', [DashboardController::class, 'storeBulkGuests'])->name('guests.bulk');
        Route::patch('/guests/{guest}/toggle-sent', [DashboardController::class, 'toggleSent'])->name('guests.toggle-sent');
        Route::delete('/guests/{guest}', [DashboardController::class, 'destroyGuest'])->name('guests.destroy');
    });

    // Area Visual Editor Admin (GrapesJS)
    Route::middleware('admin')->prefix('admin/editor')->name('admin.editor')->group(function () {
        Route::get('/{invitation}', [\App\Http\Controllers\Admin\EditorController::class, 'edit'])->name('');
        Route::post('/{invitation}/save', [\App\Http\Controllers\Admin\EditorController::class, 'save'])->name('.save');
        Route::get('/{invitation}/assets', [\App\Http\Controllers\Admin\EditorController::class, 'getAssets'])->name('.assets');
        Route::post('/{invitation}/assets', [\App\Http\Controllers\Admin\EditorController::class, 'uploadAsset'])->name('.upload');
        Route::get('/{invitation}/versions/{version}', [\App\Http\Controllers\Admin\EditorController::class, 'loadVersion'])->name('.version');
    });
});
