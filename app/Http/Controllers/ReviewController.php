<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Review;

class ReviewController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
            // Get all reviews, newest first
        $reviews = Review::latest()->get(); 

        // Send the data to the view
        return view('reviews.index', ['reviews' => $reviews]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('reviews.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
            // 1. Validate
        $validatedData = $request->validate([
            'movie_title' => 'required|string|max:255',
            'star_rating' => 'required|integer|between:1,5',
            'review_content' => 'required|string',
            'poster_url' => 'nullable|url|max:2048',
            'genre' => 'nullable|string|max:100', // <-- ADD THIS
            'year' => 'nullable|integer|digits:4|min:1888|max:' . (date('Y') + 1), // <-- ADD THIS
        ]);

        // 2. Create & Save
        Review::create($validatedData);

        // 3. Redirect (we'll send to the list page, which we build next)
        return redirect()->route('reviews.index')->with('success', 'Review added!');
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
    public function edit(Review $review)
    {
        return view('reviews.edit', ['review' => $review]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Review $review)
    {
            // 1. Validate
        $validatedData = $request->validate([
            'movie_title' => 'required|string|max:255',
            'star_rating' => 'required|integer|between:1,5',
            'review_content' => 'required|string',
            'poster_url' => 'nullable|url|max:2048',
            'genre' => 'nullable|string|max:100', // <-- ADD THIS
            'year' => 'nullable|integer|digits:4|min:1888|max:' . (date('Y') + 1), // <-- ADD THIS
        ]);

        // 2. Update
        $review->update($validatedData);

        // 3. Redirect
        return redirect()->route('reviews.index')->with('success', 'Review updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Review $review)
    {
            // 1. Delete
        $review->delete();

        // 2. Redirect
        return redirect()->route('reviews.index')->with('success', 'Review deleted!');
    }
}
