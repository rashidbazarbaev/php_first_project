@extends('layouts.main_layout')
@section('content')
    <div>
        <form action="{{ route('cars.update', $car->id) }}" method="post" enctype="multipart/form-data">
            @csrf
            @method('patch')
            <div class="mb-3">
                <label for="brand" class="form-label">Brand</label>
                <input type="text" name="brand" class="form-control" id="brand" placeholder="Brand"
                       value="{{$car->brand}}">
            </div>
            <div class="mb-3">
                <label for="model" class="form-label">Model</label>
                <input type="text" name="model" class="form-control" id="model" placeholder="Model"
                       value="{{$car->model}}">
            </div>
            <div class="mb-3">
                <label for="year" class="form-label">Year</label>
                <input type="number" name="year" class="form-control" id="year" placeholder="Year"
                       value="{{$car->year}}">
            </div>
            <button type="submit" class="btn btn-success">Update</button>
            <a href="{{route('cars.index')}}" class="btn btn-primary">Back</a>
        </form>
    </div>
@endsection
