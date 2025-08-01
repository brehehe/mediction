<?php

namespace App\Livewire\Queue;

use Livewire\Component;

class QueueIndex extends Component
{
    public function render()
    {
        return view('livewire.queue.queue-index')->extends('layout.queue.app');
    }
}
