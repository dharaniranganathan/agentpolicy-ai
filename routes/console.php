<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('agentpolicy:send-renewal-reminders')
    ->dailyAt('08:00')
    ->withoutOverlapping();
