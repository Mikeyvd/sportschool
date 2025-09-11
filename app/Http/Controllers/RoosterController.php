<?php

namespace App\Http\Controllers;

use App\Models\Rooster;
use App\Models\Les;
use App\Models\Reservering;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoosterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
public function index()
{
    $lessen = Les::all();
    $rooster = Rooster::all();
    $reserveringen = Reservering::with('les')
        ->where('user_id', Auth::id())
        ->get();

    return view('roosters.index', compact('rooster', 'lessen', 'reserveringen'));
}



    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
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
    public function show(Rooster $rooster)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Rooster $rooster)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Rooster $rooster)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Rooster $rooster)
    {
        //
    }
}
