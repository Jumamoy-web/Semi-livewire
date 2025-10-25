<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Post;

class PostForm extends Component
{
    public $title, $content, $author;

    protected $rules = [
        'title' => 'required|min:3',
        'content' => 'required',
        'author' => 'required'
    ];

    public function submit()
    {
        $this->validate();

        Post::create([
            'title' => $this->title,
            'content' => $this->content,
            'author' => $this->author
        ]);

        session()->flash('message', 'Post created successfully!');
        return redirect()->route('posts.index');
    }

    public function cancel()
    {
        return redirect()->route('posts.index');
    }

    public function render()
    {
        return view('livewire.post-form')
            ->layout('layouts.app'); // ✅ Same layout
    }
}
