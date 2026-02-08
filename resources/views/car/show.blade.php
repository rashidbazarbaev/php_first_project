@extends('layouts.main_layout')
@section('content')
    <div>
        <div>{{$car->id}}. Car</div>
        <div>Brand: {{$car->brand}}</div>
        <div>Model: {{$car->model}}</div>
        <div>Year: {{$car->year}}</div>
    </div>
    <div>
        <a href="{{route('cars.index')}}" class="btn btn-primary mt-3">Back</a>
    </div>
    <div>
        <a href="{{route('cars.edit', $car->id)}}" class="btn btn-primary mt-3">Edit</a>
    </div>
    <div>
        <form action="{{route('cars.destroy', $car->id)}}" method="post">
            @csrf
            @method('delete')
            <input type="submit" value="Delete" class="btn btn-danger mt-3">
        </form>
    </div>
@endsection

