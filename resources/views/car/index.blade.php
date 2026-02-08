@extends('layouts.main_layout')
@section('content')
    <div>
        <div>
            <a href="{{route('cars.create')}}" class="btn btn-success mb-3">Create</a>
        </div>
        @foreach($cars as $car)
            <div><a href="{{route('cars.show', $car->id)}}"> {{$car->id}}. {{$car->brand}}</a></div>
        @endforeach
    </div>
@endsection
