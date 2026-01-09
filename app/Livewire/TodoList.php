<?php

namespace App\Livewire;

use Livewire\Component;

class TodoList extends Component
{
    // Public properties
    public $todos = [];
    public $title = '';
    public $description = '';
    public $editingIndex = null;
    public $filter = 'all';
    
    // Modal properties
    public $showDeleteModal = false;
    public $todoToDelete = null;
    
    // Appreciation modal properties
    public $showAppreciationModal = false;
    public $completedTodoTitle = '';

    // Validation rules
    protected function rules()
    {
        return [
            'title' => 'required|min:3|max:255',
            'description' => 'nullable|max:500',
        ];
    }

    protected function messages()
    {
        return [
            'title.required' => 'Title wajib diisi!',
            'title.min' => 'Title minimal 3 karakter!',
            'title.max' => 'Title maksimal 255 karakter!',
            'description.max' => 'Description maksimal 500 karakter!',
        ];
    }

    public function mount()
    {
        // Initialize with some sample todos
        $this->todos = [
            [
                'id' => uniqid(),
                'title' => 'Selamat Datang di Todo List! 🎉',
                'description' => 'Klik edit untuk mengubah atau centang untuk menyelesaikan todo ini',
                'is_completed' => false,
                'created_at' => now()->format('d M Y H:i')
            ],
            [
                'id' => uniqid(),
                'title' => 'Belajar Laravel Livewire',
                'description' => 'Livewire membuat reactive component jadi sangat mudah!',
                'is_completed' => false,
                'created_at' => now()->format('d M Y H:i')
            ],
        ];
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function save()
    {
        $this->validate();

        if ($this->editingIndex !== null) {
            // Update existing todo
            $this->todos[$this->editingIndex]['title'] = $this->title;
            $this->todos[$this->editingIndex]['description'] = $this->description;
        } else {
            // Create new todo
            $this->todos[] = [
                'id' => uniqid(),
                'title' => $this->title,
                'description' => $this->description,
                'is_completed' => false,
                'created_at' => now()->format('d M Y H:i')
            ];
        }

        $this->resetForm();
    }

    public function edit($index)
    {
        $this->editingIndex = $index;
        $this->title = $this->todos[$index]['title'];
        $this->description = $this->todos[$index]['description'];
    }

    public function confirmDelete($index)
    {
        $this->todoToDelete = $index;
        $this->showDeleteModal = true;
    }

    public function cancelDelete()
    {
        $this->showDeleteModal = false;
        $this->todoToDelete = null;
    }

    public function delete()
    {
        if ($this->todoToDelete !== null) {
            unset($this->todos[$this->todoToDelete]);
            $this->todos = array_values($this->todos); // Reindex array
            
            if ($this->editingIndex === $this->todoToDelete) {
                $this->resetForm();
            } elseif ($this->editingIndex !== null && $this->editingIndex > $this->todoToDelete) {
                $this->editingIndex--;
            }
        }
        
        $this->cancelDelete();
    }

    public function toggle($index)
    {
        $wasCompleted = $this->todos[$index]['is_completed'];
        $this->todos[$index]['is_completed'] = !$wasCompleted;
        
        // Show appreciation modal when marking as completed
        if (!$wasCompleted && $this->todos[$index]['is_completed']) {
            $this->completedTodoTitle = $this->todos[$index]['title'];
            $this->showAppreciationModal = true;
        }
    }

    public function closeAppreciationModal()
    {
        $this->showAppreciationModal = false;
        $this->completedTodoTitle = '';
    }

    public function resetForm()
    {
        $this->title = '';
        $this->description = '';
        $this->editingIndex = null;
        $this->resetValidation();
    }

    public function setFilter($filter)
    {
        $this->filter = $filter;
    }

    public function getFilteredTodosProperty()
    {
        return collect($this->todos)->filter(function ($todo) {
            if ($this->filter === 'active') {
                return !$todo['is_completed'];
            } elseif ($this->filter === 'completed') {
                return $todo['is_completed'];
            }
            return true; // 'all'
        })->values()->toArray();
    }

    public function render()
    {
        return view('livewire.todo-list')->layout('components.layouts.app');
    }
}
