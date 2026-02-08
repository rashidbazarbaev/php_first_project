<?php

namespace App\Http\Controllers;

use App\Models\Person;
use App\Models\Post;
use Illuminate\Http\Request;

class PersonController extends Controller
{
    public function index()
    {
        $persons = Person::all();
        return view('person.index', compact('persons'));
    }

    public function create()
    {
        return view('person.create');
    }

    public function store()
    {
        $data = request()->validate([
            'name' => 'string',
            'surname' => 'string',
            'birth_date' => 'date',
            'gender' => 'string',
            'nationality' => 'string',
        ]);
        Person::create($data);
        return redirect()->route('persons.index');
    }

    public function show(Person $person)
    {
        return view('person.show', compact('person'));
    }

    public function edit(Person $person)
    {
        return view('person.edit', compact('person'));
    }

    public function update(Person $person)
    {
        $data = request()->validate([
            'name' => 'string',
            'surname' => 'string',
            'birth_date' => 'date',
            'gender' => 'string',
            'nationality' => 'string',
        ]);
        $person->update($data);
        return redirect()->route('persons.show', $person->id);
    }

    public function destroy(Person $person)
    {
        $person->delete();
        return redirect()->route('persons.index');
    }

}
