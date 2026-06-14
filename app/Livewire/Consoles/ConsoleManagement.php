<?php

namespace App\Livewire\Consoles;

use App\Models\Console;
use Livewire\Component;
use Livewire\WithPagination;

class ConsoleManagement extends Component
{
    use WithPagination;

    public $search = '';

    public $showCreateModal = false;

    public $showEditModal = false;

    public $editingConsole = null;

    // Form fields
    public $name = '';

    public $type = '';

    public $model = '';

    public $description = '';

    public $is_active = true;

    protected $rules = [
        'name' => 'required|string|max:255',
        'type' => 'required|string|max:255',
        'model' => 'nullable|string|max:255',
        'description' => 'nullable|string',
        'is_active' => 'boolean',
    ];

    public function mount()
    {
        // Load initial data
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function openCreateModal()
    {
        $this->resetForm();
        $this->showCreateModal = true;
    }

    public function openEditModal(Console $console)
    {
        $this->editingConsole = $console;
        $this->name = $console->name;
        $this->type = $console->type;
        $this->model = $console->model ?? '';
        $this->description = $console->description ?? '';
        $this->is_active = $console->is_active;
        $this->showEditModal = true;
    }

    public function closeModals()
    {
        $this->showCreateModal = false;
        $this->showEditModal = false;
        $this->editingConsole = null;
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->name = '';
        $this->type = '';
        $this->model = '';
        $this->description = '';
        $this->is_active = true;
    }

    public function createConsole()
    {
        $this->validate();

        Console::create([
            'name' => $this->name,
            'type' => $this->type,
            'model' => $this->model,
            'description' => $this->description,
            'is_active' => $this->is_active,
        ]);

        $this->closeModals();
        session()->flash('message', 'Console created successfully!');
    }

    public function updateConsole()
    {
        $this->validate();

        $this->editingConsole->update([
            'name' => $this->name,
            'type' => $this->type,
            'model' => $this->model,
            'description' => $this->description,
            'is_active' => $this->is_active,
        ]);

        $this->closeModals();
        session()->flash('message', 'Console updated successfully!');
    }

    public function deleteConsole(Console $console)
    {
        // Check if console has seats
        $seatsCount = $console->seats()->count();
        if ($seatsCount > 0) {
            session()->flash('error', 'Cannot delete console with associated seats! Please remove or reassign seats first.');

            return;
        }

        $console->delete();
        session()->flash('message', 'Console deleted successfully!');
    }

    public function toggleConsoleStatus(Console $console)
    {
        $console->update(['is_active' => ! $console->is_active]);
        $status = $console->is_active ? 'activated' : 'deactivated';
        session()->flash('message', "Console {$status} successfully!");
    }

    public function render()
    {
        $consoles = Console::when($this->search, function ($query) {
            $query
                ->where('name', 'like', '%'.$this->search.'%')
                ->orWhere('type', 'like', '%'.$this->search.'%')
                ->orWhere('model', 'like', '%'.$this->search.'%');
        })
            ->orderBy('type')
            ->orderBy('name')
            ->paginate(15);

        return view('livewire.consoles.console-management', [
            'consoles' => $consoles,
        ])->layout('components.layouts.sidebar');
    }
}
