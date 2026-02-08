@extends('layouts.main_layout')
@section('content')
    <div>
        <div>{{$post->id}}. {{$post->title}}</div>
        <div>{{$post->content}}</div>
    </div>
    <div>
        <a href="{{route('posts.index')}}" class="btn btn-primary mt-3">Back</a>
    </div>
    <div>
        <a href="{{route('posts.edit', $post->id)}}" class="btn btn-primary mt-3">Edit</a>
    </div>
    <div>
        <form action="{{route('posts.destroy', $post->id)}}" method="post">
            @csrf
            @method('delete')
            <input type="submit" value="Delete" class="btn btn-danger mt-3">
        </form>
    </div>
@endsection
