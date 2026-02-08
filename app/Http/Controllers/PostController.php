<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use Illuminate\Http\Request;
use JetBrains\PhpStorm\NoReturn;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::all();
        return view('post.index', compact('posts'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('post.create', compact('categories'));
    }

    public function store()
    {
        $data = request()->validate([
            'title' => 'string',
            'content' => 'string',
            'image' => 'string',
            'category_id' => '',
        ]);
        Post::create($data);
        return redirect()->route('posts.index');
    }

    public function show(Post $post)
    {
        return view('post.show', compact('post'));
    }

    public function edit(Post $post)
    {
        $categories = Category::all();
        return view('post.edit', compact('post', 'categories'));
    }

    public function update(Post $post)
    {
        $data = request()->validate([
            'title' => 'string',
            'content' => 'string',
            'image' => 'string',
        ]);
        $post->update($data);
        return redirect()->route('posts.show', $post->id);
    }

    public function destroy(Post $post)
    {
        $post->delete();
        return redirect()->route('posts.index');
    }

    public function firstOrCreate()
    {
        $somePost = [
            'title' => 'added from phpStorm',
            'content' => 'added create from IDE',
            'image' => 'some.jpeg',
            'likes' => 813,
            'is_published' => 1,
        ];

        $Post = Post::firstOrCreate([
            'title' => 'zalupa from phpStorm',
        ], $somePost);
        dump($Post->content);
        dd('finished');
    }

    public function updateOrCreate()
    {
        $somePost = [
            'title' => 'added not from phpStorm',
            'content' => 'update create from IDE',
            'image' => 'update some.jpeg',
            'likes' => 813,
            'is_published' => 1,
        ];

        $post = Post::updateOrCreate([
            'title' => 'added not from phpStorm',
        ], $somePost);
        dump($post->content);
        dd('finished');
    }
}
