<?php

namespace App\Livewire\Admin;

use App\Models\Course;
use Livewire\Component;
use Livewire\WithPagination;

class CourseManager extends Component
{
    use WithPagination;

    public string $search = '';

    // Form fields
    public ?int $editingId  = null;
    public string $title       = '';
    public string $description = '';
    public string $instructor  = '';
    public int $capacity       = 30;

    public bool $showForm = false;

    protected array $rules = [
        'title'       => 'required|string|max:255',
        'description' => 'nullable|string',
        'instructor'  => 'required|string|max:255',
        'capacity'    => 'required|integer|min:1|max:500',
    ];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function openCreate(): void
    {
        $this->resetForm();
        $this->showForm = true;
    }

    public function openEdit(int $courseId): void
    {
        $course = Course::findOrFail($courseId);

        $this->editingId   = $course->id;
        $this->title       = $course->title;
        $this->description = $course->description ?? '';
        $this->instructor  = $course->instructor;
        $this->capacity    = $course->capacity;
        $this->showForm    = true;
    }

    public function save(): void
    {
        $this->validate();

        $data = [
            'title'       => $this->title,
            'description' => $this->description,
            'instructor'  => $this->instructor,
            'capacity'    => $this->capacity,
        ];

        if ($this->editingId) {
            Course::findOrFail($this->editingId)->update($data);
            $this->dispatch('notify', type: 'success', message: 'Course updated.');
        } else {
            Course::create($data);
            $this->dispatch('notify', type: 'success', message: 'Course created.');
        }

        $this->resetForm();
    }

    public function delete(int $courseId): void
    {
        Course::findOrFail($courseId)->delete();
        $this->dispatch('notify', type: 'success', message: 'Course deleted.');
    }

    private function resetForm(): void
    {
        $this->editingId   = null;
        $this->title       = '';
        $this->description = '';
        $this->instructor  = '';
        $this->capacity    = 30;
        $this->showForm    = false;
        $this->resetValidation();
    }

    public function render()
    {
        $courses = Course::query()
            ->when($this->search, fn($q) =>
                $q->where('title', 'like', "%{$this->search}%")
                  ->orWhere('instructor', 'like', "%{$this->search}%")
            )
            ->withCount('registrations')
            ->latest()
            ->paginate(10);

        return view('livewire.admin.course-manager', [
            'courses' => $courses,
        ]);
    }
}