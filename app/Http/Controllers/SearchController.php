<?php

namespace App\Http\Controllers;
use Inertia\Inertia;
use App\Models\Product;
use Illuminate\Http\Request;

class Searchcontroller extends Controller
{
     public function index(Request $request)
        {
            $search = $request->input('search');

            $products = Product::query()
                ->with('seller') // Eager load the seller relationship
                ->when($search, function ($query, $search) {
                    $query->where(function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                    });
                })
                ->get();
            return Inertia::render('Shop', [

                'products' => $products,
                'search' => $search,
            ]);
        }
            public function suggestions(Request $request)
            {
                $query = $request->query('query');

                if (!$query || strlen($query) < 2) {
                    return response()->json([]);
                }

                $results = Product::query()
    ->where('name', 'LIKE', "%{$query}%")
    ->select('id', 'name')
    ->get()
    ->unique('name')
    ->take(8)
    ->values();

                return response()->json($results);
            }



}
