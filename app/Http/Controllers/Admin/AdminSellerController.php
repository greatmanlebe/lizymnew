<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Seller;
use App\Models\Product;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AdminSellerController extends Controller
{
    public function index()
    {
        $sellers = Seller::withCount('products')->get();

        return Inertia::render('admin/Sellers', [
            'sellers' => $sellers
        ]);
    }

public function show(Seller $seller)
{
    return Inertia::render('admin/SellerShow', [
        'seller'    => $seller,
        'documents' => $seller->documents()->get()
    ]);
}

    public function approve(Seller $seller)
    {
        $seller->update([
            'certification_status' => 'Certified'
        ]);

        return back();
    }

    public function reject(Seller $seller)
    {
        $seller->update([
            'certification_status' => 'Rejected'
        ]);

        return back();
    }

    public function setLevel(Request $request, Seller $seller)
    {
        $request->validate([
            'level' => 'required|in:verified,gold,platinum'
        ]);

        $seller->update([
            'certification_status' => $request->level
        ]);

        return back();
    }

    public function products(Seller $seller)
        {
            $products = $seller->products()
                ->select('id', 'name', 'price', 'image', 'category')
                ->get();

            return Inertia::render('admin/sellerproducts', [
                'seller' => $seller,
                'products' => $products,
            ]);
        }

        public function deleteProduct(Product $product)
        {
            $product->delete();

            return back()->with('message', 'Product deleted successfully.');
        }
        public function toggleFeatured(Product $product)
        {
            $product->featured = !$product->featured;

            $product->save();

            return back()
                ->with(
                    'message',
                    'Banner updated'
                );
        }
}