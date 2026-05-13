<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index()
    {
        $reviews = Review::with(['customer', 'booking'])->latest()->paginate(10);
        $averageRating = Review::avg('rating');
        $totalReviews = Review::count();
        $ratingCounts = [];
        for ($i = 1; $i <= 5; $i++) {
            $ratingCounts[$i] = Review::where('rating', $i)->count();
        }

        return view('admin.reviews.index', compact('reviews', 'averageRating', 'totalReviews', 'ratingCounts'));
    }

    public function destroy(Review $review)
    {
        $review->delete();
        return redirect()->route('admin.reviews.index')->with('success', 'Review deleted successfully.');
    }
}
