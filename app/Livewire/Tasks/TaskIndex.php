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

    public function save()
    {
        Task::create([
            'user_id' => 1,
            'name' => $this->name,
        ]);

        return $this->redirect(route('tasks'));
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
