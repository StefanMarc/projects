<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Ad;
use App\Http\Requests\StoreAdRequest;
use App\Http\Requests\EditAdRequest;
use App\Http\Requests\DeleteAdRequest;
use App\Models\Category;

class AdController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = trim($request->input('search', ''));

        $ads = Ad::query()
            ->when(
                $search !== '',
                fn ($query) => $query->whereFullText(['title', 'description'], $search)
            )
            ->when(
                $request->input('category_id'),
                fn ($query) => $query->where('category_id', $request->category_id)
            )
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $categories = Category::all();
        return view('ads.index', compact('ads', 'categories', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('ads.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreAdRequest $request)
    {
        $validated = $request->validated();

        $ad = new Ad($validated);
        $ad->user_id = auth()->id();
        $ad->save();

        return redirect()->route('ads.index')
            ->with('message', 'Ad created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Ad $ad)
    {
        $messages = $ad->messages()->orderBy('created_at', 'desc')->get();
        $bids = $ad->bids()->orderBy('amount', 'desc')->get();
        return view('ads.show', compact('ad', 'bids', 'messages'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, Ad $ad)
    {
        $categories = Category::all();
        return view('ads.edit', compact('ad', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(EditAdRequest $request, Ad $ad)
    {
        $validated = $request->validated();
        $ad->update($validated);

        return redirect()->route('ads.index')
            ->with('message', 'Ad updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DeleteAdRequest $request, Ad $ad)
    {
        $ad->delete();

        return redirect()->route('ads.index')
            ->with('message', 'Ad deleted successfully!');
    }
}
