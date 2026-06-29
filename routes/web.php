<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\InternController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\WorkLogController;










Route::get('/', function(){

    return redirect('/dashboard');

});









Route::middleware(['auth'])->group(function(){







    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */

    Route::get(

        '/dashboard',

        [InternController::class,'dashboard']

    )->name(

        'dashboard'

    );














    /*
    |--------------------------------------------------------------------------
    | INTERNS + ANALYTICS
    |--------------------------------------------------------------------------
    */

    Route::middleware(

        'role:Admin'

    )->group(function(){





        Route::resource(

            'interns',

            InternController::class

        );








        Route::get(

            '/analytics',

            fn()=>view(

                'analytics.index'

            )

        )->name(

            'analytics'

        );

    });














    /*
    |--------------------------------------------------------------------------
    | TASKS
    |--------------------------------------------------------------------------
    */

    Route::middleware(

        'role:Admin,Supervisor,Intern'

    )->group(function(){





        Route::get(

            '/tasks',

            [TaskController::class,'index']

        )->name(

            'tasks.index'

        );








        Route::post(

            '/tasks',

            [TaskController::class,'store']

        )->name(

            'tasks.store'

        );








        Route::post(

            '/tasks/{task}/submit',

            [TaskController::class,'submit']

        )->name(

            'tasks.submit'

        );








        Route::put(

            '/tasks/{task}/approve',

            [TaskController::class,'approve']

        )->name(

            'tasks.approve'

        );








        Route::put(

            '/tasks/{task}/reject',

            [TaskController::class,'reject']

        )->name(

            'tasks.reject'

        );








        Route::post(

            '/tasks/{task}/feedback',

            [TaskController::class,'feedback']

        )->name(

            'tasks.feedback'

        );

    });














    /*
    |--------------------------------------------------------------------------
    | ATTENDANCE
    |--------------------------------------------------------------------------
    */

    Route::get(

        '/attendance',

        [AttendanceController::class,'index']

    )->name(

        'attendance.index'

    );








    Route::post(

        '/attendance/check-in',

        [AttendanceController::class,'checkIn']

    )->name(

        'attendance.checkin'

    );








    Route::post(

        '/attendance/check-out',

        [AttendanceController::class,'checkOut']

    )->name(

        'attendance.checkout'

    );














    /*
    |--------------------------------------------------------------------------
    | WORKLOGS
    |--------------------------------------------------------------------------
    */

    Route::get(

        '/worklogs',

        [WorkLogController::class,'index']

    )->name(

        'worklogs.index'

    );








    Route::post(

        '/worklogs',

        [WorkLogController::class,'store']

    )->name(

        'worklogs.store'

    );








    Route::get(

        '/worklogs/{worklog}/edit',

        [WorkLogController::class,'edit']

    )->name(

        'worklogs.edit'

    );








    Route::put(

        '/worklogs/{worklog}',

        [WorkLogController::class,'update']

    )->name(

        'worklogs.update'

    );








    Route::put(

        '/worklogs/{worklog}/approve',

        [WorkLogController::class,'approve']

    )->name(

        'worklogs.approve'

    );








    Route::put(

        '/worklogs/{worklog}/reject',

        [WorkLogController::class,'reject']

    )->name(

        'worklogs.reject'

    );














    /*
    |--------------------------------------------------------------------------
    | PROFILE
    |--------------------------------------------------------------------------
    */

    Route::get(

        '/profile',

        [ProfileController::class,'index']

    )->name(

        'profile'

    );








    Route::put(

        '/profile/update',

        [ProfileController::class,'update']

    )->name(

        'profile.update'

    );








    Route::put(

        '/profile/password',

        [ProfileController::class,'password']

    )->name(

        'profile.password'

    );














    /*
    |--------------------------------------------------------------------------
    | INTERN
    |--------------------------------------------------------------------------
    */

    Route::get(

        '/my-progress',

        [InternController::class,'myProgress']

    )->name(

        'my.progress'

    );














    /*
    |--------------------------------------------------------------------------
    | CERTIFICATE
    |--------------------------------------------------------------------------
    */

    Route::get(

        '/certificate',

        [InternController::class,'certificate']

    )->name(

        'certificate'

    );








    Route::post(

        '/certificate/request',

        [InternController::class,'requestCertificate']

    )->name(

        'certificate.request'

    );








    Route::get(
    '/certificate-requests',
    [InternController::class,'certificateRequests']
)->name('certificate.requests');



Route::put(
    '/certificate-approve/{user}',
    [InternController::class,'approveCertificate']
)->name('certificate.approve');







    Route::get(

        '/certificate/download',

        [InternController::class,'downloadCertificate']

    )->name(

        'certificate.download'

    );




});










require __DIR__.'/auth.php';