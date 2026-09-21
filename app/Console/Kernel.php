<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected function schedule(Schedule $schedule)
    {
      //  $schedule->command('guiches:limpar')->everyMinute();
        $schedule->command('guiches:limpar')->everySecond();
         $schedule->command('usuarios:inativar')->daily();
    }

    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
 
    
}