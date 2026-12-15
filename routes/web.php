<?php

use Illuminate\Support\Facades\Route;
use App\Models\Page;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\PushSubscriptionController;
use App\Http\Controllers\ProjectInteractionController;
use App\Http\Controllers\NotificationController;

Route::get('/', [HomeController::class, 'index'])->name('home')->middleware('visitlog');

Route::get('/project/', [ProjectController::class, 'index'])->name('projectIndex')->middleware('visitlog');
Route::get('/project/tag/{tag}/{id}', [ProjectController::class, 'tag'])->name('projectTag')->middleware('visitlog');
Route::get('/project/qr/{uuid}', [ProjectController::class, 'qr'])->name('projectQr')->middleware('visitlog');
Route::get('/project/{uuid}', [ProjectController::class, 'info'])->name('projectInfo')->middleware('visitlog');

Route::middleware('auth')->group(function () {
    Route::post('/project/{uuid}/like', [ProjectInteractionController::class, 'toggleLike'])->name('projects.like');
    Route::post('/project/{uuid}/comments', [ProjectInteractionController::class, 'storeComment'])->name('comments.store');

    Route::get('/mentions/search', [ProjectInteractionController::class, 'searchMentions'])->name('mentions.search');

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');
});

Route::get('/member/', [MemberController::class, 'index'])->name('memberIndex')->middleware('visitlog');

Route::get('/gallery/', [GalleryController::class, 'index'])->name('galleryIndex')->middleware('visitlog');
Route::get('/gallery/{slug}', [GalleryController::class, 'info'])->name('galleryInfo')->middleware('visitlog');

Route::get('/about', [ContactController::class, 'index'])->name('about')->middleware('visitlog');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

Route::post('/push-subscriptions', [PushSubscriptionController::class, 'store'])->name('push.subscribe');
Route::delete('/push-subscriptions', [PushSubscriptionController::class, 'destroy'])->name('push.unsubscribe');

Route::post('/bot', [HomeController::class, 'bot'])->name('bot_post')->middleware('visitlog');
