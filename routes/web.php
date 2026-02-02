<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\Admin\SearchController;
use App\Http\Controllers\User\ReviewController;
use App\Http\Controllers\Admin\ProfilController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\User\BookingController;
use App\Http\Controllers\User\PaymentController;

Route::post('/user/payments/{id}/force-update-sandbox', [PaymentController::class, 'forceUpdateSandbox'])->name('user.payments.force-update-sandbox');
Route::get('/user/payments/{id}/simulate-failure', [PaymentController::class, 'simulateFailure'])->name('user.payments.simulate.failure');
Route::get('/user/payments/{id}/simulate-success', [PaymentController::class, 'simulateSuccess'])->name('user.payments.simulate.success');

use App\Http\Controllers\User\ProfileController;
use App\Http\Controllers\Admin\AmenityController;
use App\Http\Controllers\Admin\PropertyController;
use App\Http\Controllers\Admin\MaintenanceController;
use App\Http\Controllers\User\PropertyViewController;
use App\Http\Controllers\User\UserDashboardController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Admin\ReviewManagementController;
use App\Http\Controllers\Admin\BookingManagementController;
use App\Http\Controllers\Admin\PaymentAccountController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\MidtransController;
use App\Http\Controllers\User\MaintenanceRequestController;
use App\Http\Controllers\User\NotificationController;
use App\Http\Controllers\User\SearchController as UserSearchController;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

Route::get('/userdashboard', function () {
    return view('user/dashboard'); // pastikan view ini ada di resources/views/userdashboard.blade.php
})->name('userdashboard');

Route::get('/', HomeController::class)->name('home');
Route::get('/detail-properties/{id}', [HomeController::class, 'DetailProperties'])->name('detail-properties');
Route::get('/faq', [HomeController::class, 'faq'])->name('faq');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::middleware('guest')->group(function () {
    Route::view('/register', 'register')->name('register');
    Route::post('/register', [AuthController::class, 'store']);

    Route::view('/login', 'login')->name('login');
    Route::post('/login', [AuthController::class, 'authenticate']);

    // Password Reset Routes
    Route::get('/forgot-password', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'showLinkRequestForm'])
        ->name('password.request');

    Route::post('/forgot-password', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'sendResetLinkEmail'])
        ->name('password.email');

    Route::get('/reset-password/{token}', [App\Http\Controllers\Auth\ResetPasswordController::class, 'showResetForm'])
        ->name('password.reset');

    Route::post('/reset-password', [App\Http\Controllers\Auth\ResetPasswordController::class, 'reset'])
        ->name('password.update');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/profile', [ProfilController::class, 'show'])->name('admin.profile.show');
    Route::get('/profile/edit', [ProfilController::class, 'edit'])->name('admin.profile.edit');
    Route::put('/profile/update', [ProfilController::class, 'update'])->name('admin.profile.update');
    Route::get('/profile/password/edit', [ProfilController::class, 'editPassword'])->name('profile.password.edit');
    Route::put('/profile/password/update', [ProfilController::class, 'updatePassword'])->name('profile.password.update');
    Route::get('/backup', [BackupController::class, 'backupDatabase'])->name('backup.download');
    // Add this route to your routes/web.php file inside the auth middleware group
    Route::get('/search', [SearchController::class, 'search'])->name('search');

    Route::middleware('superuser')->prefix('/admin')->name('admin.')->group(function () {

        Route::middleware('admin')->group(function () {
            Route::get('dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
            Route::get('panduan', [AdminDashboardController::class, 'panduan'])->name('panduan');
            // === Bookings ===
            Route::get('/bookings/{id}/confirm-destroy', [BookingManagementController::class, 'confirmDestroy'])->name('bookings.confirm-destroy');
            Route::resource('/bookings', BookingManagementController::class)->except('store', 'create');

            // === Properties ===
            Route::resource('/properties', PropertyController::class);

            // === Amenities ===
            Route::delete('/amenities/bulk-destroy', [AmenityController::class, 'bulkDestroy'])->name('amenities.bulk-destroy');
            Route::resource('/amenities', AmenityController::class);

            // === Payments ===
            Route::prefix('/payments')->name('payments.')->controller(App\Http\Controllers\Admin\PaymentVerificationController::class)->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/search', 'search')->name('search');

                // Payment account filter
                Route::get('/filter-by-account', 'filterByPaymentAccount')->name('filter-by-account');

                // Payment proof download
                Route::get('/{id}/download-proof', 'downloadProof')->name('download-proof');

                // Payment verification
                Route::get('/{id}/verify', 'verify')->name('verify');
                Route::post('/{id}/process-verification', 'processVerification')->name('process-verification');

                // Show payment detail
                Route::get('/{id}', 'show')->name('show');
            });

            // === Payment Accounts ===
            Route::prefix('/payment-accounts')->name('payment-accounts.')->controller(PaymentAccountController::class)->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::get('/statistics-payments', 'statistics')->name('statistics'); // Pindahkan ke sini (sebelum /{id})
                Route::post('/', 'store')->name('store');
                Route::get('/{id}', 'show')->name('show');
                Route::get('/{id}/edit', 'edit')->name('edit');
                Route::put('/{id}', 'update')->name('update');
                Route::delete('/{id}', 'destroy')->name('destroy');
                Route::patch('/{id}/toggle-active', 'toggleActive')->name('toggle-active');
            });

            Route::prefix('/reports')->name('reports.')->controller(ReportController::class)->group(function () {
                Route::get('/financial', 'financialReport')->name('financial');
                Route::get('/export-financial', 'exportFinancialCsv')->name('export.financial');
                Route::get('/export-financial-pdf', 'exportFinancialPdf')->name('export-financial-pdf');
                Route::get('/invoice/{id}', 'generateInvoice')->name('generate-invoice');
            });

            // === Reviews Management ===
            Route::prefix('/reviews')->name('reviews.')->controller(ReviewManagementController::class)->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/filter', 'filter')->name('filter');
                Route::get('/statistics', 'statistics')->name('statistics');
                Route::get('/export', 'export')->name('export');
                Route::get('/{id}', 'show')->name('show');
                Route::patch('/{id}/toggle-publish', 'togglePublish')->name('toggle-publish');
                Route::post('/{id}/respond', 'respond')->name('respond');
                Route::patch('/{id}/flag', 'flagReview')->name('flag');
                Route::delete('/{id}', 'destroy')->name('destroy');
            });

            // === User Management ===
            Route::prefix('/users')->name('users.')->controller(UserManagementController::class)->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::get('/{id}', 'show')->name('show');
                Route::get('/{id}/edit', 'edit')->name('edit');
                Route::put('/{id}', 'update')->name('update');
                Route::delete('/{id}', 'destroy')->name('destroy');
                Route::post('/{id}/send-reminder', 'sendReminder')->name('send-reminder');
                Route::post('/{id}/send-message', 'sendMessage')->name('send-message');
                Route::post('/{id}/toggle-status', 'toggleStatus')->name('toggle-status');
                Route::get('/export', 'exportUsers')->name('export-users');
            });

            // === System Settings ===
            Route::prefix('/settings')->name('settings.')->controller(App\Http\Controllers\Admin\SettingController::class)->group(function () {
                Route::get('/', 'index')->name('index');
                Route::post('/general', 'updateGeneral')->name('update-general');
                Route::post('/payment', 'updatePayment')->name('update-payment');
                Route::post('/booking', 'updateBooking')->name('update-booking');
                Route::get('/{id}/edit', 'edit')->name('edit');
                Route::put('/{id}', 'update')->name('update');
                Route::post('/', 'storeSetting')->name('store');
                Route::delete('/{id}', 'deleteSetting')->name('destroy');
            });

            // === Admin Notifications ===
            Route::prefix('/notifications')->name('notifications.')->controller(App\Http\Controllers\Admin\NotificationController::class)->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::post('/bulk', 'bulkNotify')->name('bulk-notify');
                Route::post('/mark-all-read', 'markAllAsRead')->name('mark-all-read');
                Route::delete('/{id}', 'destroy')->name('destroy');
            });
        });
    });
    Route::middleware('superuser')->prefix('/user')->name('user.')->group(function () {
        Route::get('user/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');
        Route::get('user/panduan', [UserDashboardController::class, 'panduan'])->name('panduan');

        Route::get('/search-result', [UserSearchController::class, 'search'])->name('search');
        Route::middleware('user')->group(function () {
            Route::get('/search', [UserSearchController::class, 'search'])->name('search');

            // Properties
            Route::prefix('properties')->name('properties.')->middleware(['auth'])->group(function () {
                Route::get('/', [PropertyViewController::class, 'index'])->name('index');
                Route::get('/featured', [PropertyViewController::class, 'featured'])->name('featured');
                Route::get('/quick-search', [PropertyViewController::class, 'quickSearch'])->name('quick-search');
                Route::get('/{id}', [PropertyViewController::class, 'show'])->name('show');
                Route::get('/{id}/availability', [PropertyViewController::class, 'availability'])->name('availability');
            });

            // Bookings
            Route::prefix('bookings')->name('bookings.')->middleware(['auth'])->group(function () {
                Route::get('/', [BookingController::class, 'index'])->name('index');
                Route::get('/create/{property_id}', [BookingController::class, 'create'])->name('create');
                Route::post('/store', [BookingController::class, 'store'])->name('store');
                Route::get('/{id}', [BookingController::class, 'show'])->name('show');

                // Cancel
                Route::post('/{id}/cancel', [BookingController::class, 'cancel'])->name('cancel');

                // Review
                Route::get('/{id}/review', [BookingController::class, 'showReviewForm'])->name('review-form');
                Route::post('/{id}/review', [BookingController::class, 'submitReview'])->name('submit-review');
            });


            // Tambahkan route ini di dalam group payments yang sudah ada
            Route::prefix('payments')->name('payments.')->middleware(['auth'])->group(function () {
                Route::get('/', [PaymentController::class, 'index'])->name('index');
                Route::get('/create/{bookingId}', [PaymentController::class, 'create'])->name('create');
                Route::post('/store/{bookingId}', [PaymentController::class, 'store'])->name('store');
                Route::get('/{id}', [PaymentController::class, 'show'])->name('show');


                // Invoice and Receipt PDF routes
                Route::get('/bookings/{bookingId}/invoice', [PaymentController::class, 'invoice'])->name('invoice');
                Route::get('/bookings/{bookingId}/invoice/download', [PaymentController::class, 'downloadPdf'])->name('download-pdf');
                Route::get('/{id}/receipt/download', [PaymentController::class, 'downloadReceipt'])->name('download-receipt');

                // Route untuk retry payment
                Route::post('/{paymentId}/retry', [PaymentController::class, 'retryPayment'])->name('retry');

                // Route untuk menampilkan halaman pembayaran Midtrans
                Route::get('/{paymentId}/midtrans/pay', [PaymentController::class, 'showMidtransPayment'])->name('midtrans.pay');

                // Route untuk callback dari Midtrans (finish, unfinish, error)
                Route::get('/midtrans/finish', [PaymentController::class, 'midtransFinish'])->name('midtrans.finish');
                Route::get('/midtrans/unfinish', [PaymentController::class, 'midtransUnfinish'])->name('midtrans.unfinish');
                Route::get('/midtrans/error', [PaymentController::class, 'midtransError'])->name('midtrans.error');

                // Check payment status
                Route::get('/{payment}/check-status', [PaymentController::class, 'checkStatus'])->name('check-status');
            });

            // === User Reviews ===
            Route::prefix('/reviews')->name('reviews.')->controller(ReviewController::class)->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::get('/{id}', 'show')->name('show');
                Route::get('/{id}/edit', 'edit')->name('edit');
                Route::put('/{id}', 'update')->name('update');
                Route::delete('/{id}', 'destroy')->name('destroy');
                Route::get('/property/{propertyId}', 'propertyReviews')->name('property');
                Route::get('/eligible-bookings', 'eligibleBookings')->name('eligible-bookings');
            });

            // === User Notifications ===
            Route::prefix('/notifications')->name('notifications.')->controller(NotificationController::class)->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/{id}', 'show')->name('show');
                Route::post('/{id}/mark-as-read', 'markAsRead')->name('mark-as-read');
                Route::post('/mark-all-read', 'markAllAsRead')->name('mark-all-read');
                Route::delete('/{id}', 'destroy')->name('destroy');
                Route::get('/unread-count', 'getUnreadCount')->name('unread-count');
            });

            // User Profile
            Route::prefix('/profile')->name('profile.')->controller(ProfileController::class)->group(function () {
                Route::get('/', 'index')->name('index');
                Route::post('/update', 'updateProfile')->name('update');
                Route::get('/change-password', 'changePasswordForm')->name('change-password');
                Route::post('/update-password', 'updatePassword')->name('update-password');
            });
        });
    });

});
// Route ini harus bisa diakses tanpa authentication karena dipanggil oleh Midtrans server
Route::post('/payments/midtrans/notification', [PaymentController::class, 'midtransNotification'])->name('user.payments.midtrans.notification');

// Atau jika ingin semua dalam satu grup dengan middleware auth:
Route::middleware(['auth'])->group(function () {
    // Admin only routes
    Route::middleware(['admin'])->group(function () {
        Route::get('/admin', [ChatbotController::class, 'adminIndex'])->name('admin.chatbot.index');
        Route::get('/stats', [ChatbotController::class, 'getStats']);
        Route::delete('/notifications/{id}', [ChatbotController::class, 'deleteNotification'])->name('admin.chatbot.delete');
        Route::post('/test-message', [ChatbotController::class, 'testMessage'])->name('admin.chatbot.test-message');
        Route::post('/process-pending', [ChatbotController::class, 'processPending'])->name('admin.chatbot.process-pending');
        Route::post('/send-booking-reminder', [ChatbotController::class, 'sendBookingReminder']);
        Route::post('/send-booking-confirmed', [ChatbotController::class, 'sendBookingConfirmed']);
        Route::post('/resend-notification', [ChatbotController::class, 'resendNotification'])->name('admin.chatbot.resend');

        // Manual WhatsApp routes
        Route::post('admin/chatbot/manual-whatsapp', [ChatbotController::class, 'generateManualWhatsAppLink'])
            ->name('admin.chatbot.manual-whatsapp');
    });

    // User routes
    Route::get('/user/chatbot', [ChatbotController::class, 'userIndex'])->name('user.chatbot.index');
});


