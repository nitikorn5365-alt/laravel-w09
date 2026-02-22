<?php

namespace App\Http\Controllers;
use App\Models\Movie;
use App\Models\Distributor;
use Illuminate\Http\Request;

class MovieController extends Controller    
{
  public function index()
{
    $movies = Movie::with('distributor')->get();
    return view('movie.index', compact('movies'));
}
    public function create()
    {
        $distributors = Distributor::all();
        return view('movie.create', compact('distributors'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'mov_name_th' => 'required',
            'mov_year' => 'required|integer',
            'mov_budget' => 'required|numeric',
            'mov_income' => 'required|numeric',
            'mov_dtc_id' => 'required|exists:distributor,id',
        ]);

        $data = $request->only(['mov_name_th','mov_year','mov_budget','mov_income','mov_dtc_id']);
Movie::create($data);
        return redirect()->route('movie.index')->with('success', 'Movie created successfully.');
    }

    public function edit(Movie $movie)
    {
        $distributors = Distributor::all();
        return view('movie.edit', compact('movie', 'distributors'));
    }
    public function update(Request $request, Movie $movie)
{
    $request->validate([
        'mov_name_th' => 'required',
        'mov_year' => 'required|integer',
        'mov_budget' => 'required|numeric',
        'mov_income' => 'required|numeric',
        'mov_dtc_id' => 'required|exists:distributor,id',
    ]);

    $movie->update($request->all());

    return redirect()
        ->route('movie.edit', $movie->id)
        ->with('success', 'Movie updated successfully.');
}
    public function destroy(Movie $movie)
    {
        $movie->delete();
        return redirect()->route('movie.index')->with('success', 'Movie deleted successfully.');
    }
    public function show(Movie $movie)
    {
        $movie->load('distributor');
        return view('movie.show', compact('movie'));
    }
}