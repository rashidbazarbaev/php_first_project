@extends('layouts.main_layout')
@section('content')
    <div>
        <div>{{$person->id}}. {{$person->name}}</div>
        <div>Name: {{$person->name}}</div>
        <div>Surname: {{$person->surname}}</div>
        <div>Birth date: {{$person->birth_date}}</div>
        <div>Gender: {{$person->gender}}</div>
        <div>Nationality: {{$person->nationality}}</div>

    </div>
    <div>
        <a href="{{route('persons.index')}}" class="btn btn-primary mt-3">Back</a>
    </div>
    <div>
        <a href="{{route('persons.edit', $person->id)}}" class="btn btn-primary mt-3">Edit</a>
    </div>
    <div>
        <form action="{{route('persons.destroy', $person->id)}}" method="post">
            @csrf
            @method('delete')
            <input type="submit" value="Delete" class="btn btn-danger mt-3">
        </form>
    </div>
@endsection
