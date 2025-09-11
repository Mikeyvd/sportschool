<?php

namespace App\Http\Controllers;

use App\Models\Les;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class LessenController extends Controller
{
    /**
     * Display a listing of the resource.
     */
  public function index()
{
     $lessen = Les::all();
    return view('lessen.index', compact('lessen'));
}


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
          return view('lessen.create');
    }

    /**
     * Store a newly created resource in storage.
     */
     public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'naam' => 'required|string|max:255',
            'omschrijving' => 'required|string',
            'datum' => 'required|date',
            'starttijd' => 'required',
            'eindtijd' => 'required',
            'max_deelnemers' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $les = new Les();
        $les->naam = $request->naam;
        $les->omschrijving = $request->omschrijving;
        $les->datum = $request->datum;
        $les->starttijd = $request->starttijd;
        $les->eindtijd = $request->eindtijd;
        $les->max_deelnemers = $request->max_deelnemers;
        $les->save();

        return redirect()->route('lessen.index')->with('success', 'Les succesvol toegevoegd.');
    }
   
    /**
     * Display the specified resource.
     */
public function show($id)
{
    $les = Les::with('reserveringen')->findOrFail($id);
    return view('lessen.show', compact('les'));
}



    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
           $les = Les::findOrFail($id);
        return view('lessen.edit', compact('les'));
    }

    /**
     * Update the specified resource in storage.
     */
       public function update(Request $request, $id)
    {
        $les = Les::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'naam' => 'required|string|max:255',
            'omschrijving' => 'required|string',
            'datum' => 'required|date',
            'starttijd' => 'required',
            'eindtijd' => 'required',
            'max_deelnemers' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $les->naam = $request->naam;
        $les->omschrijving = $request->omschrijving;
        $les->datum = $request->datum;
        $les->starttijd = $request->starttijd;
        $les->eindtijd = $request->eindtijd;
        $les->max_deelnemers = $request->max_deelnemers;
        $les->save();

        return redirect()->route('lessen.index')->with('success', 'Les succesvol bijgewerkt.');
    }

    /**
     * Remove the specified resource from storage.
     */
      public function destroy($id)
    {
        $les = Les::findOrFail($id);
        $les->delete();

        return redirect()->route('lessen.index')->with('success', 'Les succesvol verwijderd.');
    }
}
