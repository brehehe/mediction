<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

// Login as first user
$user = App\Models\User::first();
Auth::login($user);

$component = new App\Livewire\Admin\Consultation\OnCall\AdminConsultationOnCallIndex();
$component->mount();

$view = $component->render();

echo $view->render();

echo $view->render();
