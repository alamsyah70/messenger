<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Chat\ChatController;
use App\Http\Controllers\Chat\ConversationController;
use App\Http\Controllers\Chat\MessageController;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/

// Route::get('/', function () {
//     return auth()->check()
//         ? redirect()->route('chat.index')
//         : redirect()->route('login');
// });

/*
|--------------------------------------------------------------------------
| GUEST ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    // Login
    Route::get('/login', [LoginController::class, 'create'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login.store');

    // Register
    Route::get('/register', [RegisterController::class, 'create'])
        ->name('register');

    Route::post('/register', [RegisterController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('register.store');

});

/*
|--------------------------------------------------------------------------
| AUTHENTICATED ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [LoginController::class, 'destroy'])
        ->name('logout');

    // Messenger
    Route::middleware('can:messenger.view')->group(function () {

    Route::get('/chat', [ChatController::class, 'index'])
        ->name('chat.index');
    
    Route::get('/chat/contact/{user}/open', [
        ConversationController::class,
            'open'
        ])->name('chat.open');
            
    Route::get('/chat/conversation/{conversation}', [
        ConversationController::class,
           'show'
        ])->name('chat.show');

    });

    Route::post(
        '/chat/conversation/{conversation}/messages',
        [MessageController::class, 'store']
    )->name('chat.messages.store');

    Route::post(
        '/chat/conversation/{conversation}/read',
        [MessageController::class, 'markRead']
    )->name('chat.messages.read');


    Route::post(
        '/chat/conversation/{conversation}/typing',
        [MessageController::class, 'typing']
    )
        ->middleware('throttle:120,1')
        ->name('chat.messages.typing');

    

    /*
    |--------------------------------------------------------------------------
    | USER PRESENCE
    |--------------------------------------------------------------------------
    */

    Route::post('/presence/heartbeat', function () {
        $user = auth()->user();

        $user->forceFill([
            'last_seen_at' => now(),
        ])->save();

        return response()->json([
            'success' => true,
            'user_id' => $user->id,
        ]);
    })->middleware('throttle:30,1')->name('presence.heartbeat');


    Route::get('/presence/status', function () {
        $currentUser = auth()->user();

        $users = User::query()
            ->where('id', '!=', $currentUser->id)
            ->when(
                !$currentUser->isGlobalUser(),
                fn ($query) => $query->where(
                    'branch_id',
                    $currentUser->branch_id
                )
            )
            ->get(['id', 'last_seen_at']);

        return response()->json([
            'users' => $users->map(function ($user) {
                return [
                    'id' => $user->id,
                    'online' => $user->last_seen_at
                        && $user->last_seen_at->gt(now()->subMinutes(2)),
                    'last_seen_at' => $user->last_seen_at,
                ];
            }),
        ]);
    })->middleware('throttle:60,1')->name('presence.status');


});
