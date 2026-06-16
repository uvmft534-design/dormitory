<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomepageController; 
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DormitoryController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ReportController;

/*
|--------------------------------------------------------------------------
| 1. PUBLIC ROUTES (Tamu)
|--------------------------------------------------------------------------
*/

Route::get('/', [HomepageController::class, 'viewhomepage'])->name('home'); 
Route::get('/homepage', [HomepageController::class, 'viewhomepage'])->name('homepage');

// Auth Guest
Route::post('/login', [LoginController::class, 'processLogin'])->name('login');
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout'); // Logout User

// Admin Login Route (Guest)
Route::prefix('admin')->group(function() {
    Route::get('/', function() { return redirect()->route('admin.login'); });
    Route::get('/login', [AuthController::class, 'showAdminLogin'])->name('admin.login');
    Route::post('/login', [AuthController::class, 'handleAdminLogin'])->name('admin.login.submit');
});


/*
|--------------------------------------------------------------------------
| 2. USER ROUTES (Mahasiswa Login)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard'); 
    
    // Booking & Payment
    Route::post('/dormitory/checkout', [DormitoryController::class, 'store'])->name('dormitory.checkout');
    Route::get('/payment/{id}', [HomepageController::class, 'viewpayment'])->name('payment.view');
    Route::post('/dormitory/initiate-payment', [DormitoryController::class, 'initiatePayment'])->name('payment.initiate');
    Route::post('/dormitory/process-payment', [DormitoryController::class, 'processPayment'])->name('process.payment');
    
    // Upload Bukti Bayar Booking Awal
    Route::get('/dormitory/payment/{id}/upload', [DormitoryController::class, 'showUploadPage'])->name('payment.upload');
    Route::post('/dormitory/payment/{id}/upload', [DormitoryController::class, 'handleUpload'])->name('payment.store_proof');
    Route::get('/dormitory/payment/{id}/verification', [DormitoryController::class, 'showVerificationPage'])->name('payment.verification');
    
    // Upload Bukti Bayar Tagihan Bulanan (Invoice)
    Route::post('/invoice/{id}/pay', [DormitoryController::class, 'payInvoice'])->name('invoice.pay');

    // Fitur Lainnya
    Route::get('/history', [DormitoryController::class, 'history'])->name('history');
    Route::post('/complaint', [DormitoryController::class, 'storeComplaint'])->name('complaint.store');
    Route::post('/exit-request', [DormitoryController::class, 'storeExitRequest'])->name('dormitory.exit_request');
});


/*
|--------------------------------------------------------------------------
| 3. ADMIN ROUTES (Super Admin)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:admin'])->prefix('admin')->group(function () {
    
    // Dashboard & Logout
    Route::get('/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::post('/logout', [AuthController::class, 'logoutAdmin'])->name('admin.logout'); // Pastikan ada fungsi logoutAdmin

    // 1. Verifikasi User
    Route::post('/user-verify/{id}', [AdminController::class, 'verifyUser'])->name('admin.user_verify');
    
    // 2. Verifikasi Booking Awal (Deposit)
    Route::post('/verify/{id}', [AdminController::class, 'verify'])->name('admin.verify');

    // 3. Verifikasi Tagihan Bulanan (Invoice) - INI YANG TADI ERROR
    Route::post('/invoice-verify/{id}', [AdminController::class, 'verifyInvoice'])->name('admin.invoice.verify');

    // 4. Verifikasi Keluar Asrama
    Route::get('/exit-requests', [AdminController::class, 'exitRequests'])->name('admin.exit_requests');
    Route::post('/exit-requests/{id}/approve', [AdminController::class, 'approveExit'])->name('admin.exit_approve');
    Route::post('/exit-requests/{id}/reject', [AdminController::class, 'rejectExit'])->name('admin.exit_reject');

    // 5. Update Status Pengaduan (INI JUGA PENTING)
    Route::post('/complaint-update/{id}', [AdminController::class, 'updateComplaint'])->name('admin.complaint.update');

    // 6. Manajemen Kamar (CRUD)
    Route::resource('rooms', RoomController::class);

    // 7. Laporan & Export
    Route::get('/report/pdf/{type}', [ReportController::class, 'exportPdf'])->name('admin.report.pdf');
    Route::get('/report/excel/{type}', [ReportController::class, 'exportExcel'])->name('admin.report.excel');

});


/*
|--------------------------------------------------------------------------
| 4. UTILITY ROUTES
|--------------------------------------------------------------------------
*/
// Pembersih Booking Nyangkut (Opsional)
Route::get('/clear-zombies', function() {
    $deleted = \App\Models\Booking::where('status', 'pending_payment')->delete();
    return "Berhasil menghapus $deleted booking nyangkut!";
});