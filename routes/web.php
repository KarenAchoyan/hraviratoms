<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

use App\Http\Controllers\TemplateController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\RsvpController;
use App\Http\Controllers\InvitationController;
use App\Http\Controllers\CustomerOrdersController;

Route::get('/', function () {
    return Inertia::render('Home');
});

// Template routes
Route::get('/api/templates', [TemplateController::class, 'index']);
Route::get('/api/templates/{id}', [TemplateController::class, 'show']);

// Order routes
Route::post('/api/orders', [OrderController::class, 'store']);

// RSVP routes
Route::post('/api/rsvps', [RsvpController::class, 'store']);

// Invitation check route for auto-refresh
Route::get('/api/invitation-check/{code}', function ($code) {
    $invitation = \App\Models\Invitation::where('unique_code', $code)
        ->where('is_active', true)
        ->first();
    
    if (!$invitation) {
        return response()->json(['error' => 'Invitation not found'], 404);
    }
    
    return response()->json([
        'updated_at' => $invitation->updated_at ? $invitation->updated_at->timestamp : null,
    ]);
});

Route::get('/invite/{id}', function ($id) {
    // First check if it's a custom_url
    $invitation = \App\Models\Invitation::where('custom_url', $id)
        ->where('is_active', true)
        ->with(['order.template', 'order.user'])
        ->first();
    
    // If not found by custom_url, check unique_code
    if (!$invitation) {
        $invitation = \App\Models\Invitation::where('unique_code', $id)
            ->where('is_active', true)
            ->with(['order.template', 'order.user'])
            ->first();
    }
    
    if ($invitation) {
        $template = $invitation->order->template;
        $templateId = str_replace('invite/', '', $template->path);
        
        $map = [
            '1' => 'Invitation1',
            '2' => 'Invitation2',
            '3' => 'Invitation3',
            '4' => 'Invitation4',
            '5' => 'Invitation5',
            '6' => 'Invitation6',
            '7' => 'Invitation7',
            '8' => 'Invitation8',
            '9' => 'Invitation9',
        ];
        
        $page = $map[$templateId] ?? 'Invitation';
        
        return Inertia::render($page, [
            'code' => (string) $templateId,
            'template' => $template,
            'invitation_code' => $invitation->unique_code,
            'invitation_data' => $invitation->data ?? null,
            'invitation_updated_at' => $invitation->updated_at ? $invitation->updated_at->timestamp : time(),
            'order_user_id' => $invitation->order->user_id,
        ]);
    }
    
    // Otherwise, treat as template ID (backward compatibility)
    $template = \App\Models\Template::where('path', 'invite/' . $id)->first();
    
    $map = [
        '1' => 'Invitation1',
        '2' => 'Invitation2',
        '3' => 'Invitation3',
        '4' => 'Invitation4',
        '5' => 'Invitation5',
        '6' => 'Invitation6',
        '7' => 'Invitation7',
        '8' => 'Invitation8',
        '9' => 'Invitation9',
    ];

    $page = $map[$id] ?? 'Invitation';

    return Inertia::render($page, [
        'code' => (string) $id,
        'template' => $template,
        'invitation_code' => null,
        'invitation_data' => null,
    ]);
});

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Customer orders routes
    Route::get('/my-orders', [CustomerOrdersController::class, 'index'])->name('customer.orders');
    Route::get('/my-orders/{id}', [CustomerOrdersController::class, 'show'])->name('customer.orders.show');
    
    // User invitation routes
    Route::get('/my-invitations', [InvitationController::class, 'myInvitations'])->name('my-invitations');
    Route::get('/invitation/{code}/responses', [InvitationController::class, 'show'])->name('invitation.responses');
    
    // Admin routes
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::resource('templates', \App\Http\Controllers\Admin\TemplateController::class)->except(['edit', 'update']);
        Route::resource('orders', \App\Http\Controllers\Admin\OrderController::class)->only(['index', 'show', 'edit', 'update']);
        Route::patch('orders/{id}/status', [\App\Http\Controllers\Admin\OrderController::class, 'updateStatus'])->name('orders.updateStatus');
        Route::delete('orders/{id}/image', [\App\Http\Controllers\Admin\OrderController::class, 'deleteImage'])->name('orders.deleteImage');
        Route::put('invitations/{id}/data', [\App\Http\Controllers\Admin\InvitationDataController::class, 'update'])->name('invitations.updateData');
        Route::delete('invitations/{id}/image', [\App\Http\Controllers\Admin\InvitationDataController::class, 'deleteImage'])->name('invitations.deleteImage');
        Route::get('rsvps', [\App\Http\Controllers\Admin\RsvpController::class, 'index'])->name('rsvps.index');
        Route::get('rsvps/template/{templateId}/user/{userId}', [\App\Http\Controllers\Admin\RsvpController::class, 'show'])->name('rsvps.show');
    });
});

require __DIR__.'/auth.php';
