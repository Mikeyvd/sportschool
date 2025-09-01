<?php

namespace App\Http\Controllers;

use App\Models\Lessen;
use Illuminate\Http\Request;

class LessenController extends Controller
{
    /**
     * Display a listing of the resource.
     */
  public function index()
{
     $lessen = Lessen::all();
    return view('lessen.index', compact('lessen'));
}


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Lessen $lessen)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Lessen $lessen)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Lessen $lessen)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Lessen $lessen)
    {
        //
    }
}
