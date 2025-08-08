<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('run:defecta')->dailyAt('00:00')->withoutOverlapping();

Schedule::command('app:dead-stock-command')->everyTwoHours()->withoutOverlapping();
Schedule::command('app:import-stock-command')->everyTwoHours()->withoutOverlapping();
Schedule::command('app:purchase-command')->everyTwoHours()->withoutOverlapping();
Schedule::command('app:sale-command')->everyTwoHours()->withoutOverlapping();
Schedule::command('app:stock-opname-command')->everyTwoHours()->withoutOverlapping();
Schedule::command('report:transaction-product --dry-run')->everyTwoHours()->withoutOverlapping();
