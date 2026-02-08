<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Post;
use Illuminate\Http\Request;

class CarsController extends Controller
{
    public function index()
    {
        $cars = Car::all();
        return view('car.index', compact('cars'));
    }

    public function create()
    {
        return view('car.create');
    }

    public function show(Car $car)
    {
        return view('car.show', compact('car'));
    }

    public function edit(Car $car){
        return view('car.edit', compact('car'));
    }

    public function store()
    {
        $data = request()->validate([
            'brand' => 'string',
            'model' => 'string',
            'year' => 'numeric',
        ]);
        Car::create($data);
        return redirect()->route('cars.index');
    }

    public function update(Car $car)
    {
        $data = request()->validate([
            'brand' => 'string',
            'model' => 'string',
            'year' => 'numeric',
        ]);
        $car->update($data);
        return redirect()->route('cars.show', $car->id);
    }

    public function destroy(Car $car)
    {
        $car->delete();
        return redirect()->route('cars.index');
    }
}

