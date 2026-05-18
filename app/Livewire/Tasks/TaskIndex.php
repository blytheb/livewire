<?php

namespace App\Livewire\Tasks;

use App\Models\Task;
use Livewire\Attributes\Rule;
use Livewire\Component;

// #[Title('Task Index')]
class TaskIndex extends Component
{
    public $tasks;

    #[Rule('required|string|max:10')]
    public $name;

    public function mount()
    {
        $this->tasks = Task::with('user')->get();
    }

    public function hydrate()
    {
        dd('ok');
    }

    public function boot()
    {
        $this->tasks = Task::with('user')->get();
    }

    public function updating() {}

    public function updated() {}

    public function rendering($view, $data)
    {
        $data['name'] = 'John Doe';
    }

    public function rendered($view, $html) {}

    public function dehydrate() {}

    public function save()
    {
        $this->validate();

        Task::create([
            'user_id' => 1,
            'name' => $this->name,
        ]);

        session()->flash('message', 'Task created successfully.');

        $this->dispatch('task-updated');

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
