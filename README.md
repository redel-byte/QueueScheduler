# Laravel Scheduler & Queues - Live Coding Guide

##  Project Goal

Build a simple Laravel application that demonstrates:

* Task scheduling using Laravel Scheduler
* Background job processing using Queues

---

## ️ Prerequisites

Make sure you have installed:

* PHP (>= 8.2)
* Composer
* Laravel 12+
* Database (MySQL or SQLite)

---

##  Step 1 — Create Laravel Project

```bash
composer create-project laravel/laravel scheduler-queue-demo
cd scheduler-queue-demo

# For Laravel 12+, make sure you have the latest version
composer update
```

---

## ️ Step 2 — Configure Environment

Update your `.env` file:

```env
DB_CONNECTION=mysql
DB_DATABASE=your_database
DB_USERNAME=root
DB_PASSWORD=

QUEUE_CONNECTION=database
```

---

## ️ Step 3 — Setup Queue (Database Driver)

Generate jobs table:

```bash
php artisan queue:table
php artisan migrate
```

---

##  Step 4 — Create a Job

```bash
php artisan make:job SendEmailJob
```

Edit the job:

```php
public function handle()
{
    \Log::info("Email sent to user!");
}
```

---

##  Step 5 — Dispatch a Job

Test dispatching in a route:

```php
use App\Jobs\SendEmailJob;

Route::get('/test-job', function () {
    SendEmailJob::dispatch();
    return "Job dispatched!";
});
```

---

## ️ Step 6 — Run Queue Worker

```bash
php artisan queue:work
```

Visit:

```
http://localhost:8000/test-job
```

Check logs in:

```
storage/logs/laravel.log
```

---

##  Step 7 — Setup Scheduler

Open:

```
routes/console.php
```

Add:

```php
use Illuminate\Support\Facades\Schedule;
use App\Jobs\SendEmailJob;

Schedule::call(function () {
    \Log::info("Scheduler running...");
    SendEmailJob::dispatch();
})->everyMinute();
```

---

##  Step 8 — Run Scheduler

Run this command:

```bash
php artisan schedule:work
```

---

##  Step 9 — Full Flow Test

Now the system works like this:

1. Scheduler runs every minute
2. It dispatches a Job
3. Job goes into Queue
4. Worker processes the Job

---

##  Bonus — Realistic Example

Send jobs to multiple users:

```php
use App\Models\User;

User::chunk(100, function ($users) {
    foreach ($users as $user) {
        SendEmailJob::dispatch($user);
    }
});
```

---

## ️ Best Practices

* Never run heavy tasks in HTTP requests
* Always use queues for long operations
* Use chunk() for large datasets
* Monitor queue workers
* Handle failed jobs properly

---

##  Conclusion

You now understand:

* Scheduler = when tasks run
* Queue = how tasks run in background
* Worker = executes jobs

 This improves performance and scalability!
