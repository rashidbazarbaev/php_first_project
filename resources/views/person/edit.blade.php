@extends('layouts.main_layout')
@section('content')
    <div>
        <form action="{{ route('persons.update', $person->id) }}" method="post" enctype="multipart/form-data">
            @csrf
            @method('patch')
            <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <input type="text" name="name" class="form-control" id="name" placeholder="Name"
                       value="{{$person->name}}">
            </div>
            <div class="mb-3">
                <label for="surname" class="form-label">Surname</label>
                <input type="text" name="surname" class="form-control" id="surname" placeholder="Surname"
                       value="{{$person->surname}}">
            </div>
            <div class="mb-3">
                <label for="birth_date" class="form-label">Birth date</label>
                <input type="date" name="birth_date" class="form-control" id="birth_date" placeholder="Birth date"
                       value="{{$person->birth_date}}">
            </div>
            <div class="mb-3">
                <label for="gender" class="form-label">Gender</label>
                <input type="text" name="gender" class="form-control" id="gender" placeholder="Gender"
                       value="{{$person->gender}}">
            </div>
            <div class="mb-3">
                <label for="nationality" class="form-label">Nationality</label>
                <input type="text" name="nationality" class="form-control" id="nationality" placeholder="Nationality"
                       value="{{$person->nationality}}">
            </div>
            <button type="submit" class="btn btn-success">Update</button>
            <a href="{{route('persons.index')}}" class="btn btn-primary">Back</a>
        </form>
    </div>
@endsection
