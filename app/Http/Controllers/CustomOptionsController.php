<?php

namespace App\Http\Controllers;

use App\Models\custom_options;
use Illuminate\Http\Request;

class CustomOptionsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('custom-buket');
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
    public function show(custom_options $custom_options)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(custom_options $custom_options)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, custom_options $custom_options)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(custom_options $custom_options)
    {
        //
    }
}
