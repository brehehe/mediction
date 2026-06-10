<?php

use App\Livewire\Admin\Consultation\OnCall\AdminConsultationOnCallIndex;
use App\Models\User;
use Illuminate\Contracts\Console\Kernel;

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

// Login as first user
$user = User::first();
Auth::login($user);

$component = new AdminConsultationOnCallIndex;
$component->mount();

$view = $component->render();

echo $view->render();

echo $view->render();
