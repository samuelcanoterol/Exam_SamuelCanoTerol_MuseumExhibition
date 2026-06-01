<?php

namespace App\Http\Controllers;

use App\Models\Museum;
use Illuminate\Http\Request;

class MuseumController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $museums = Museum::all();
        return view('museums.index', compact('museums'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('museums.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Museum::create($request->all());
        return redirect()->route('museums.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Museum $museum)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Museum $museum)
    {
        return view('museums.edit', compact('museum'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Museum $museum)
    {
        $museum->update($request->all());
        return redirect()->route('museums.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Museum $museum)
    {
        $museum->delete();
        return redirect()->route('museums.index');
    }
}
