<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CinemaController;
use App\Http\Controllers\PromoController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\TicketController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Di sini tempat lo daftar semua **route web** buat aplikasi lo.
| Route-route ini otomatis dimuat sama **RouteServiceProvider**,
| dan semuanya bakal dikasih ke grup middleware "web".
|
*/

Route::get('/', [MovieController::class, 'home'])-> name('home');

Route::get('/schedules/detail/{movie_id}', [MovieController::class, 'movieSchedule'])->name('schedules.detail');

//Route Untuk User
Route::middleware('isUser')->group(function(){
    Route::get('/schedules/{scheduleId}/hours/{hourId}',[ScheduleController::class,'showSeats'])->name('schedules.show_seats');

    Route::prefix('/tickets')->name('tickets.')->group(function(){
        Route::get('/',[TicketController::class, 'index'])->name('index');
        Route::post('/',[TicketController::class,'store'])->name('store');
        Route::get('/{ticketId}/order',[TicketController::class, 'orderPage'])->name('order');
        Route::post('/qrcode',[TicketController::class,'createQrcode'])->name('qrcode');
        Route::get('/{ticketId}/payment',[TicketController::class, 'paymentPage'])->name('payment');
        Route::patch('/{ticketId}/payment/status',[TicketController::class,'updateStatusPayment'])->name('payment.status');
        Route::get('/{ticketId}/payment/proof',[TicketController::class,'proofPayment'])->name('payment.proof');
        Route::get('/{ticketId}/pdf',[TicketController::class,'exportPdf'])->name('export_pdf');
    });
});



Route::get('/logout' ,[UserController::class, 'logout'])->name('logout');

//UNTUK HALAMAN ADMIN
//membuat grup route dengan middleware, route yang hanya bisa diakses oleh admin
//prefix() : memberikan awalan path (/) awalan, /admin
Route::middleware('isAdmin')->prefix('/admin')->name('admin.')->group(function () {
Route::get('/tickets/chart', [TicketController::class, 'chartTicket'])->name('tickets.chart');
Route::get('/dashboard', function () {
return view('admin.dashboard');
    })->name('dashboard');

    //Crud Bioskop
    Route::prefix('/cinemas')->name('cinemas.')->group(function () {
    Route::get('/index', [CinemaController::class, "index"])->name('index');
    Route::get('/create', [CinemaController::class, "create"])->name('create');
    Route::post('/store', [CinemaController::class, "store"])->name('store');
    Route::get('/edit/{id}', [CinemaController::class, "edit"])->name('edit');
    Route::put('/update/{id}', [CinemaController::class, "update"])->name('update');
    Route::delete('/delete/{id}', [CinemaController::class, "destroy"])->name('delete');
    Route::get('/trash', [CinemaController::class, "trash"])->name('trash');
    Route::get('/export', [CinemaController::class, "export"])->name('export');
    Route::patch('/restore/{id}', [CinemaController::class, "restore"])->name('restore');
    Route::delete('/delete_Permanent/{id}', [CinemaController::class, "deletePermanent"])->name('delete_Permanent');
    Route::get('/datatables', [CinemaController::class, "datatables"])->name('datatables');
});


    //crud user
    Route::prefix('/users')->name('users.')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('istaf');
        Route::get('/create', [UserController::class, 'create'])->name('cstaf');
        Route::post('/store', [UserController::class, 'store'])->name('sstaf');
        Route::get('/edit/{id}', [UserController::class, 'edit'])->name('estaf');
        Route::put('/update/{id}', [UserController::class, 'update'])->name('ustaf');
        Route::delete('/delete/{id}', [UserController::class, 'destroy'])->name('dstaf');
        Route::get('/export', [UserController::class, 'export'])->name('export');
        Route::get('/trash', [UserController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [UserController::class, 'restore'])->name('restore');
        Route::delete('/deletePermanent/{id}', [UserController::class, 'deletePermanent'])->name('deletePermanent');
        Route::get('/datatables', [UserController::class, 'datatables'])->name('datatables');
    });
    
    //crud film
        Route::prefix('/movies')->name('movies.')->group(function(){
        Route::get('/chart', [MovieController::class, 'chart'])->name('chart');
        Route::get('/',[MovieController::class, 'index'])->name('index');
        Route::get('/create',[MovieController::class, 'create'])->name('create');
        Route::post('/store', [MovieController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [MovieController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [MovieController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [MovieController::class, 'destroy'])->name('destroy');
        Route::patch('/nonaktifkan/{movie}', [MovieController::class, 'nonaktifkan'])->name('nonaktifkan');
        Route::get('/export', [MovieController::class, 'export'])->name('export');
        Route::get('/trash', [MovieController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [MovieController::class, 'restore'])->name('restore');
        Route::delete('/deletePermanent/{id}', [MovieController::class, 'deletePermanent'])->name
        ('deletePermanent');
        Route::get('/datatables', [MovieController::class, 'datatables'])->name('datatables');
    });
});

//untuk halaman yang hanya bisa di akses ketika belum login
//jadi jika sudah login tidak bisa mengakses login dan signup lagi
Route::middleware(['isGuest'])->group(function () {
    Route::get('/login', function () {
        return view('auth.login');
    })->name('login');

        Route::get('/signup', function () {
        return view('auth.signup');
    })->name('signup');

    Route::post('/signup' ,
[UserController::class, 'register'
])->name('signup.send_data');

Route::post('/auth' ,
[UserController::class, 'authentication'
])->name('auth');

});

//Beranda
Route::get('/movies/active', [MovieController::class, 'homeMovies'])->name('home.movies.all');


Route::prefix('/staff')->name('staff.')->middleware('isStaff')->group(function () {
    Route::get('/dashboard', function () {
        return view('staff.dashboard');
    })->name('dashboard');

    //crud promo
    Route::prefix('/promos')->name('promos.')->group(function () {
        Route::get('/', [PromoController::class, 'index'])->name('index');
        Route::get('/create', [PromoController::class, 'create'])->name('create');
        Route::post('/store', [PromoController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [PromoController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [PromoController::class, 'update'])->name('update');
        Route::delete('/delete/{id}', [PromoController::class, 'destroy'])->name('delete');
        Route::get('/export', [PromoController::class, 'export'])->name('export');
        Route::get('/trash', [PromoController::class, 'trash'])->name('trash');
        Route::patch('/restore/{id}', [PromoController::class, 'restore'])->name('restore');
        Route::delete('/deletePermanent/{id}', [PromoController::class, 'deletePermanent'])->name('deletePermanent');
        Route::get('/datatables', [PromoController::class, 'datatables'])->name('datatables');
});

    //Jadwal Tayang
    Route::prefix('/schedules')->name('schedules.')->group(function () {
        Route::get('/', [ScheduleController::class, 'index'])->name('index');
        Route::post('/store', [ScheduleController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [ScheduleController::class, 'edit'])->name('edit');
        Route::patch('/update/{id}', [ScheduleController::class, 'update'])->name ('update');
        Route::delete('/delete/{id}', [ScheduleController::class, 'destroy'])->name ('destroy');
        Route::get('trash', [ScheduleController::class, 'trash'])->name('trash');
        Route::patch('restore/{id}', [ScheduleController::class, 'restore'])->name('restore');
        Route::delete('/delete_Permanent/{id}', [ScheduleController::class, 'deletePermanent'])->name('delete_Permanent');
        Route::get('/export', [ScheduleController::class, 'export'])->name('export');
        Route::get('/datatables', [ScheduleController::class, 'datatables'])->name('datatables');
    });
});

// menu "bioskop" pada navbar user
Route::get('/cinemas/list', [CinemaController::class, "cinemaList"])->name('cinemas.list');
Route::get('/cinemas/{cinema_id}/schedules', [CinemaController::class, "cinemaSchedules"])->name('cinemas.schedules');
