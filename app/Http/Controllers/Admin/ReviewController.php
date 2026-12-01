<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $reviews = Review::with([
            'customer',
            'creator.user',
            'order.service'
        ])
        ->when($request->search, function ($query, $search) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('customer', function ($customerQuery) use ($search) {
                    $customerQuery->where('name', 'like', "%{$search}%");
                })
                ->orWhereHas('order.service', function ($serviceQuery) use ($search) {
                    $serviceQuery->where('title', 'like', "%{$search}%");
                })
                ->orWhereHas('creator.user', function ($creatorQuery) use ($search) {
                    $creatorQuery->where('name', 'like', "%{$search}%");
                });
            });
        })
        ->when($request->rating, function ($query, $rating) {
            $query->where('rating', $rating);
        })
        ->latest()
        ->paginate(10);

        return view('admin.reviews.index', compact('reviews'));
    }
}