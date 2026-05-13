<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\BlogPost;
use Illuminate\Support\Facades\Storage;

class BlogComponent extends Component
{
    use WithFileUploads;

    public $title, $content, $image;

    protected $rules = [
        'title' => 'required|string|max:255',
        'content' => 'required|string|min:10',
        'image' => 'required|image|max:2048', // 1MB Max
    ];

    public function submit()
    {
        $this->validate();

     
        $paths = [];

        foreach (['image'] as $imageField) {
            if ($this->$imageField) {
                $paths[$imageField] = $this->$imageField->store('blog', 'public');
            } else {
                $paths[$imageField] = null;
            }
        }
        BlogPost::create([
            'user_id' => Auth::user()->id,
            'title' => $this->title,
            'content' => $this->content,
            'image' => $paths['image'],
        ]);

        $this->reset(['title', 'content', 'image']);
        session()->flash('success', 'Article posted successfully!');
    }

    public function render()
    {
        return view('livewire.blog-component', [
            'posts' => BlogPost::latest()->get(),
        ]);
    }
}

