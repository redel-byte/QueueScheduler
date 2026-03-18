<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class RunDueEvents extends Command
{
    protected $signature = 'run:due-events';
    protected $description = 'Manually run due scheduled events';

    public function handle()
    {
        $this->info('Running due events...');
        
        // Get the console kernel
        $kernel = $this->laravel->make(\App\Console\Kernel::class);
        
        // Create a new schedule instance
        $schedule = $this->laravel->make(\Illuminate\Console\Scheduling\Schedule::class);
        
        // Call the schedule method using reflection
        $reflection = new \ReflectionClass($kernel);
        $method = $reflection->getMethod('schedule');
        $method->setAccessible(true);
        $method->invoke($kernel, $schedule);
        
        $events = $schedule->dueEvents($this->laravel);
        $this->info('Due events: ' . count($events));
        
        foreach ($events as $event) {
            $this->info('Running: ' . ($event->description ?: 'No description'));
            $event->run($this->laravel);
        }
        
        return 0;
    }
}
