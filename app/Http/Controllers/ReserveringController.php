<?php

namespace App\Http\Controllers;

use App\Models\Reservering;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReserveringController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Alleen de reserveringen van de ingelogde gebruiker ophalen
        $reserveringen = Reservering::with('les')
            ->where('user_id', Auth::id())
            ->get();

        return view('reserveringen.index', compact('reserveringen'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'les_id' => 'required|exists:lessen,id',
        ]);

        Reservering::create([
            'user_id' => Auth::id(),
            'les_id' => $request->les_id,
        ]);

        return redirect()->back()->with('success', 'Reservering succesvol!');
    }
    

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Reservering $reservering)
    {
        // Alleen de eigenaar mag verwijderen
        if ($reservering->user_id !== Auth::id()) {
            abort(403);
        }

        $reservering->delete();

        return redirect()->back()->with('success', 'Reservering verwijderd!');
    }
}
