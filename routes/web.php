<?php

use App\Console\Commands\GenerateReport;
use App\Jobs\ProcessImage;
use App\Jobs\SendEmailJob;
use Illuminate\Support\Facades\Route;
use App\Jobs\SendWelcomeEmail;
use App\Jobs\senEmails;
use Illuminate\Support\Facades\Artisan;

Route::get('/', function () {
    return view('welcome');
});
Route::get('report-generate', function () {
    Artisan::call('app:generate-report');
    return 'donne';
});
Route::get('/test-job/{user}', function ($user) {
    senEmails::dispatch($user);
    return "Job dispatched!";
});
