<?php

namespace App\Http\Controllers;
use Inertia\Inertia;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function edit(Product $product)
    {
        // Ensure only the owner can edit
        //if ($product->seller_id !== auth('seller')->id()) {
            //abort(403);
       // }

        return inertia('seller/EditProduct', [
            'product' => $product
        ]);
    }
  public function create()
        {
            return inertia('seller/Addproducts');
        }
    public function update(Request $request, Product $product)
    {
        //if ($product->seller_id !== auth('seller')->id()) {
         //   abort(403);
        //}

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'category' => 'required|string',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            // Remove old image if it exists
            if ($product->image && file_exists(public_path('img/' . $product->image))) {
                unlink(public_path('img/' . $product->image));
            }
            
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('img'), $imageName);
            $validated['image'] = $imageName;
        }

        $product->update($validated);

        return redirect('/seller/dashboard')->with('message', 'Product updated successfully!');
    }

    public function show(Product $product)
    {
        // Load seller for main product
        $product->load('seller');

        // Extract keywords
        $keywords = explode(' ', $product->name);

        // Fetch similar products
        $similar = Product::query()
            ->where('id', '!=', $product->id)
            ->where(function ($query) use ($keywords) {
                foreach ($keywords as $word) {
                    $query->orWhere('name', 'LIKE', "%{$word}%");
                }
            })
            ->limit(8)
            ->get();

        // Load seller for similar products
        $similar->load('seller');

        return response()->json([
            'product' => $product,
            'similar' => $similar,
        ]);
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

            $imagePath = base_path('img/');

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

        public function destroy(Product $product)
        {
            if ($product->seller_id !== auth('seller')->id()) {
                abort(403);
            }

            $imagePath = base_path('img/' . $product->image);

            if ($product->image && file_exists($imagePath)) {
                unlink($imagePath);
            }

            $product->delete();

            return back()
                ->with('message', 'Product deleted successfully!');
        }
}