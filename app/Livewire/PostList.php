<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Post;

class PostList extends Component
{
    public $posts;
    public $editingPost = null;
    public $title, $content, $author;

    public function mount()
    {
        $this->posts = Post::all();
    }

    public function delete($id)
    {
        Post::find($id)?->delete();
        $this->posts = Post::all();
    }

    public function edit($id)
    {
        $post = Post::findOrFail($id);
        $this->editingPost = $post->id;
        $this->title = $post->title;
        $this->content = $post->content;
        $this->author = $post->author;
    }

    public function updatePost()
    {
        $post = Post::find($this->editingPost);

        if ($post) {
            $post->update([
                'title' => $this->title,
                'content' => $this->content,
                'author' => $this->author,
            ]);

            $this->resetForm();
            $this->posts = Post::all();
            session()->flash('message', 'Post updated successfully!');
        }
    }

    public function cancelEdit()
    {
        $this->resetForm();
    }

    private function resetForm()
    {
        $this->editingPost = null;
        $this->title = '';
        $this->content = '';
        $this->author = '';
    }

    public function render()
    {
        return view('livewire.post-list')
            ->layout('layouts.app');
    }
}
