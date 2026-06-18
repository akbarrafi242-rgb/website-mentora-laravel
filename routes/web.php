<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', [AuthController::class, 'landing'])->name('home');

// Auth Routes (tanpa login)
Route::get('/register-mentor', [AuthController::class, 'showRegisterMentor'])->name('register-mentor');
Route::post('/register-mentor', [AuthController::class, 'registerMentor']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/test-packages', function() {
    return 'route works';
});

Route::get('/test-participants', function() {
    $user = \App\Models\User::find(19);
    $mentor = \App\Models\Mentor::where('user_id', 19)->first();
    $bookings = \App\Models\Booking::where('mentor_id', $mentor->id)->where('status', 'accepted')->with('user')->get();
    dd($bookings);
});

// Routes yang butuh login
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
    Route::get('/my-mentor', [AuthController::class, 'myMentor'])->name('my-mentor');
    Route::get('/schedule', [AuthController::class, 'schedule'])->name('schedule');
    Route::put('/schedule/{id}/cancel', [AuthController::class, 'cancelSession'])->name('schedule.cancel');
    Route::post('/schedule/{id}/set', [AuthController::class, 'setSchedule'])->name('schedule.set');
    Route::get('/profile/edit', [AuthController::class, 'editProfile'])->name('profile.edit');
    Route::put('/profile/update', [AuthController::class, 'updateProfile'])->name('profile.update');
    Route::delete('/profile/delete', [AuthController::class, 'deleteAccount'])->name('profile.delete');
    Route::post('/profile/delete', [AuthController::class, 'deleteAccount']);
    Route::get('/find-mentor', [AuthController::class, 'findMentor'])->name('find-mentor');
    Route::get('/history', [AuthController::class, 'history'])->name('history');
    Route::post('/schedule/{id}/set', [AuthController::class, 'setSchedule'])->name('schedule.set');
    Route::get('/user/chat/{bookingId}', [AuthController::class, 'userChat'])->name('user.chat');
    Route::post('/user/chat/{bookingId}', [AuthController::class, 'userChatSend'])->name('user.chat.send');
    
    // Mentor routes — taruh SEBELUM /mentor/{id}/book
    Route::get('/mentor/dashboard', [AuthController::class, 'mentorDashboard'])->name('mentor.dashboard');
    Route::get('/mentor/schedule', [AuthController::class, 'mentorSchedule'])->name('mentor.schedule');
    Route::get('/mentor/requests', [AuthController::class, 'mentorRequests'])->name('mentor.requests');
    Route::get('/mentor/packages', [AuthController::class, 'mentorPackages'])->name('mentor.packages');
    Route::post('/mentor/packages', [AuthController::class, 'mentorPackageStore'])->name('mentor.packages.store');
    Route::put('/mentor/packages/{id}', [AuthController::class, 'mentorPackageUpdate'])->name('mentor.packages.update');
    Route::delete('/mentor/packages/{id}', [AuthController::class, 'mentorPackageDelete'])->name('mentor.packages.delete');
    Route::get('/mentor/edit-profile', [AuthController::class, 'mentorEditProfile'])->name('mentor.edit-profile');
    Route::post('/mentor/edit-profile', [AuthController::class, 'mentorEditProfileSave'])->name('mentor.edit-profile.save');
    Route::delete('/mentor/delete-account', [AuthController::class, 'mentorDeleteAccount'])->name('mentor.delete-account');
    Route::get('/mentor/participants', [AuthController::class, 'mentorParticipants'])->name('mentor.participants');
    Route::get('/mentor/participants/{bookingId}/progress', [AuthController::class, 'mentorParticipantProgress'])->name('mentor.participant.progress');
    Route::get('/mentor/participants/{bookingId}/chat', [AuthController::class, 'mentorParticipantChat'])->name('mentor.participant.chat');
    Route::post('/mentor/participants/{bookingId}/chat', [AuthController::class, 'mentorParticipantChatSend'])->name('mentor.participant.chat.send');
    Route::get('/mentor/reviews', [AuthController::class, 'mentorReviews'])->name('mentor.reviews');

    // Booking — taruh SETELAH mentor routes yang spesifik
    Route::post('/mentor/{id}/book', [AuthController::class, 'bookMentor'])->name('mentor.book');
    Route::post('/booking/{id}/accept', [AuthController::class, 'acceptBooking'])->name('booking.accept');
    Route::post('/booking/{id}/decline', [AuthController::class, 'declineBooking'])->name('booking.decline');
    Route::post('/mentor/session/{id}/activate', [AuthController::class, 'activateSession'])->name('session.activate');
    Route::post('/mentor/session/{id}/complete', [AuthController::class, 'completeSession'])->name('session.complete');
    Route::post('/mentor/{id}/review', [AuthController::class, 'reviewStore'])->name('mentor.review');
}); 