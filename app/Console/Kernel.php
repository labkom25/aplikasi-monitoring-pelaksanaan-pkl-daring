<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

use Illuminate\Support\Facades\DB;

use Carbon\Carbon;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        // $schedule->command('inspire')->hourly();
        // $schedule->call(function () {
        //     $yesterday = Carbon::yesterday();
        //     $yesterdayFormat = Carbon::parse($yesterday)->format('Y-m-d');
        //     $createdAt = Carbon::parse($yesterdayFormat.' 23:59:59');

        //     $getCheckIns = DB::table('check_ins')->whereDate('created_at', $yesterday)->pluck('student_id')->all();

        //     $students = DB::table('students')->whereNotIn('id', $getCheckIns)->get();

        //     foreach($students as $student){
        //         DB::table('check_ins')->insert([
        //             'student_id' => $student->id,
        //             'description' => 'ABSENT',
        //             'created_at' => $createdAt,
        //             'updated_at' => $createdAt,
        //         ]);
        //     }
        // })->daily();
    }

    /**
     * Get the timezone that should be used by default for scheduled events.
     *
     * @return \DateTimeZone|string|null
     */
    protected function scheduleTimezone()
    {
        return 'Asia/Jakarta';
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}
