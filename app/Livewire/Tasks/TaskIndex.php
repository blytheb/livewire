<?php

namespace App\Livewire\Tasks;

use App\Models\Task;
use Livewire\Component;

// #[Title('Task Index')]
class TaskIndex extends Component
{
    public $tasks;

    public $name;

    public function mount()
    {
        $this->tasks = Task::with('user')->get();
    }

    public function add()
    {
        dd($this->name);
    }

    public function render()
    {
        return view('livewire.tasks.task-index')
            ->title('Task Index')
            ->with([
                'button' => 'New Task',
            ]);
    }
}
