<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Creator;
use Illuminate\Http\Request;

class CreatorController extends Controller
{
    public function index(Request $request)
    {
        $creators = Creator::with('user')
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('display_name', 'like', "%{$search}%")
                      ->orWhere('profession', 'like', "%{$search}%")
                      ->orWhereHas('user', function ($userQuery) use ($search) {
                          $userQuery->where('name', 'like', "%{$search}%")
                                    ->orWhere('email', 'like', "%{$search}%");
                      });
                });
            })
            ->latest()
            ->paginate(10);

        return view('admin.creators.index', compact('creators'));
    }

    public function show($id)
    {
        $creator = Creator::with([
            'user',
            'services',
            'portofolios',
            'orders'
        ])->findOrFail($id);

        return view('admin.creators.show', compact('creator'));
    }
}