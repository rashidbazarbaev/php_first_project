@extends('layouts.main_layout')
@section('content')
    <div>
        <div>
            <a href="{{route('persons.create')}}" class="btn btn-success mb-3">Create</a>
        </div>
        @foreach($persons as $person)
            <div><a href="{{route('persons.show', $person->id)}}"> {{$person->id}}. {{$person->name}}</a></div>
        @endforeach
    </div>
@endsection
