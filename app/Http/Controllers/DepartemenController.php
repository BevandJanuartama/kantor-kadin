<?php

namespace App\Http\Controllers;

use App\Models\departemen;
use Illuminate\Http\Request;

class DepartemenController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $departemens = departemen::all();
        return view('departemen.index', compact('departemens'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('departemen.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_departemen' => 'required',
            'supervisor' => 'required',
            'jumlah_staff' => 'required|integer|min:1',
        ]);

        departemen::create($request->all());

        return redirect()->route('departemen.index')->with('success', 'Departemen created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(departemen $departemen)
    {
        return view('departemen.show', compact('departemen'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(departemen $departemen)
    {
        return view('departemen.edit', compact('departemen'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, departemen $departemen)
    {
        $request->validate([
            'nama_departemen' => 'required',
            'supervisor' => 'required',
            'jumlah_staff' => 'required|integer|min:1',
        ]);

        $departemen->update($request->all());

        return redirect()->route('departemen.index')->with('success', 'Departemen updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(departemen $departemen)
    {
        $departemen->delete();

        return redirect()->route('departemen.index')->with('success', 'Departemen deleted successfully.');
    }
}
