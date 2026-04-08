<?php

namespace App\Livewire;

use App\Models\Task;
use Livewire\Component;
use Livewire\Attributes\Validate;
use Livewire\Attributes\Computed;

class TaskSequencer extends Component
{
    public $currentTask;

    #[Validate('required|min:3|max:255')]
    public $newTaskTitle = '';

    #[Validate('required|min:5')]
    public $skipReason = '';

    public $showSkipModal = false;
    public $showHistory = false; // State to toggle the history view

    public function mount()
    {
        $this->loadNextTask();
    }

    public function loadNextTask()
    {
        $this->currentTask = Task::where('user_id', auth()->id())
            ->where('status', 'pending')
            ->orderBy('sort_order', 'asc')
            ->first();
    }

    public function addTask()
    {
        $this->validateOnly('newTaskTitle');

        $maxSort = Task::where('user_id', auth()->id())->max('sort_order') ?? 0;

        Task::create([
            'user_id' => auth()->id(),
            'title' => $this->newTaskTitle,
            'status' => 'pending',
            'sort_order' => $maxSort + 1,
        ]);

        $this->newTaskTitle = '';

        if (!$this->currentTask) {
            $this->loadNextTask();
        }
    }

    public function completeTask()
    {
        if ($this->currentTask) {
            $this->currentTask->update(['status' => 'completed']);
            $this->loadNextTask();
        }
    }

    public function skipTask()
    {
        $this->validateOnly('skipReason');

        if ($this->currentTask) {
            $this->currentTask->update([
                'status' => 'skipped',
                'skip_reason' => $this->skipReason
            ]);

            $this->skipReason = '';
            $this->showSkipModal = false;
            $this->loadNextTask();
        }
    }

    // This fetches the history ONLY when requested, saving database queries
    #[Computed]
    public function history()
    {
        return Task::where('user_id', auth()->id())
            ->whereIn('status', ['completed', 'skipped'])
            ->orderBy('updated_at', 'desc')
            ->take(15) // Limit to the last 15 tasks
            ->get();
    }

    public function render()
    {
        return view('livewire.task-sequencer');
    }
}
