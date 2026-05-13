<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BlogPost;
use Illuminate\Support\Facades\Auth;

class BlogPostController extends Controller
{

    public function show() {
        return view('blog.blog-page',[
             'posts' => BlogPost::latest()->get(),
        ]);
    }
    public function open() {
        $this->open_form = true;
        session(['openblogform'=>true]);
       return back();
    }
    public function create(Request $request) {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string|min:10',
            'image' => 'required|image|max:2048',
        ]);


        $paths['image'] = $request->file('image')->store('blog', 'public');

        BlogPost::create([
            'user_id'=>Auth::user()->id,
            'title' => $validated['title'],
            'content' => $validated['content'],
            'image' => $paths['image'],
        ]);

        session(['openblogform'=>false]);
        return back()->with('success', 'Product saved successfully!'); 
    }
}
