<?php

use Illuminate\Support\Facades\Schedule;

// Schedule telescope prune command to run daily
Schedule::command('telescope:prune --hours=48')->daily();
