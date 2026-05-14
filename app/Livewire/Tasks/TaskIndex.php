<?php

namespace App\Livewire\Tasks;

use Livewire\Component;

// #[Title('Task Index')]
class TaskIndex extends Component
{
    public function render()
    {
        return view('livewire.tasks.task-index')
            ->title('Task Index');
    }
}
