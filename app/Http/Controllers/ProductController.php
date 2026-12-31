<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function create()
    {
        return inertia('seller/Addproducts');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'category' => 'required|string',
            'description' => 'required|string',
        ]);

        $imageName = time() . '.' . $request->image->getClientOriginalExtension();
        $imagePath = public_path('img');

        if (! file_exists($imagePath)) {
            mkdir($imagePath, 0755, true);
        }

        $request->image->move($imagePath, $imageName);

        Product::create([
            'seller_id' => auth('seller')->id(),
            'name' => $validated['name'],
            'price' => $validated['price'],
            'image' => $imageName,
            'category' => $validated['category'],
            'description' => $validated['description'],
        ]);

        return redirect()
            ->route('seller.dashboard')
            ->with('message', 'Product added successfully!');
    }

    public function show(Product $product)
    {
        $product->load('seller');

        $keywords = explode(' ', $product->name);

        $similar = Product::query()
            ->where('id', '!=', $product->id)
            ->where(function ($query) use ($keywords) {
                foreach ($keywords as $word) {
                    $query->orWhere('name', 'LIKE', "%{$word}%");
                }
            })
            ->limit(8)
            ->get();

        $similar->load('seller');

        return response()->json([
            'product' => $product,
            'similar' => $similar,
        ]);
    }

    public function edit(Product $product)
    {
        // if ($product->seller_id !== auth('seller')->id()) {
        //     abort(403);
        // }

        return inertia('seller/EditProduct', [
            'product' => $product,
        ]);
    }

   public function update(Request $request, Product $product)
    {
        // if ($product->seller_id !== auth('seller')->id()) {
        //     abort(403);
        // }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'category' => 'required|string',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            // Delete the old file ONLY when a new image is uploaded
            $this->deleteImage($product->image);

            $imageName = time() . '.' . $request->image->getClientOriginalExtension();
            $imagePath = public_path('img');

            if (! file_exists($imagePath)) {
                mkdir($imagePath, 0755, true);
            }

            $request->image->move($imagePath, $imageName);
            $validated['image'] = $imageName;
        } else {
            // Keep the existing image in the database when no new file is chosen
            unset($validated['image']);
        }

        $product->update($validated);

        return redirect('/seller/dashboard')->with('message', 'Product updated successfully!');
    }

    public function destroy(Product $product)
    {
        Product::destroy($product->id);

        return redirect()
            ->route('seller.dashboard')
            ->with('message', 'Product deleted successfully!');
    }

    private function deleteImage(?string $image): void
    {
        if (! $image) {
            return;
        }

        $path = public_path('img/' . $image);

        if (file_exists($path)) {
            @unlink($path);
        }
    }
}
