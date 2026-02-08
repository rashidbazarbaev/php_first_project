@extends('layouts.main_layout')
@section('content')
    <div>
        <form action="{{ route('cars.store') }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label for="content" class="form-label">Brand</label>
                <input type="text" name="brand" class="form-control" id="brand" placeholder="Brand">
            </div>
            <div class="mb-3">
                <label for="model" class="form-label">Model</label>
                <input type="text" name="model" class="form-control" id="model" placeholder="Model">
            </div>
            <div class="mb-3">
                <label for="model" class="form-label">Year</label>
                <input type="number" name="year" class="form-control" id="model" placeholder="Year">
            </div>
            <button type="submit" class="btn btn-success">Create</button>
            <a href="{{route('posts.index')}}" class="btn btn-primary">Back</a>
        </form>
    </div>
@endsection
