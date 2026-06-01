<?php

namespace App\Http\Controllers;

use App\Models\Exhibition;
use App\Models\Museum;
use Illuminate\Http\Request;

class ExhibitionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $museums = Museum::all();
        $exhibitions = Exhibition::with('museum')
            ->when($request->museum_id, function($query) use ($request) {
                $query->where('museum_id', $request->museum_id);
            })
            ->orderBy('date')
            ->get();

        return view('exhibitions.index', compact('exhibitions', 'museums'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $museums = Museum::all();
        return view('exhibitions.create', compact('museums'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Exhibition::create($request->all());
        return redirect()->route('exhibitions.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Exhibition $exhibition)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Exhibition $exhibition)
    {
        $museums = Museum::all();
        return view('exhibitions.edit', compact('exhibition', 'museums'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Exhibition $exhibition)
    {
        $exhibition->update($request->all());
        return redirect()->route('exhibitions.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Exhibition $exhibition)
    {
        $exhibition->delete();
        return redirect()->route('exhibitions.index');
    }
}
