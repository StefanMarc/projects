<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBidRequest;
use Illuminate\Http\Request;
use App\Models\Bid;
use App\Models\Ad;

class BidController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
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
    public function store(StoreBidRequest $request, Ad $ad)
    {
        $validated = $request->validated();

        $bid = new Bid($validated);
        $bid->user_id = auth()->id();
        $bid->ad_id = $ad->id;

        $bid->save();

        return redirect()->route('ads.show', $ad)
            ->with('message', 'Bid placed successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
