<?php

namespace App\Http\Controllers\Seller;

use Inertia\Inertia;
use App\Http\Controllers\Controller;
use App\Models\Seller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    public function show()
    {
        return inertia('seller/register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'location' => 'required',
            'number' => 'required',
            'slug' => 'required|unique:sellers',
            'email' => 'required|email|unique:sellers,email',
            'password' => 'required|min:6'
        ]);

        $seller = Seller::create([
            'name' => $request->name,
            'email' => $request->email,
            'location' => $request->location,
            'number' => $request->number,
            'slug' => $request->slug,
            'password' => Hash::make($request->password),
            'certification_status' => 'pending',
        ]);

        Auth::guard('seller')->login($seller);

        return redirect('/seller/dashboard');
    }

    /**
     * Display the Dashboard.
     * We pass the SPECIFIC seller data and their products.
     */

 public function updateComment(Request $request)
    {
        $request->validate([
            'seller_id' => 'required|exists:sellers,id',
            'comment'   => 'nullable|string|max:1000',
        ]);

        Seller::where('id', $request->seller_id)->update([
            'comment' => $request->comment,
        ]);

        return back()->with('success', 'Comment updated successfully.');
    }
    public function updateBanner(Request $request)
        {
        $request->validate([
            'shop_banner' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120'
            ]
        ]);

            $seller = auth('seller')->user();

            $filename = time().
                '.'.
                $request->shop_banner
                    ->extension();

            $request->shop_banner->move(
                public_path('banners'),
                $filename
            );

            $seller->shop_banner = $filename;

            $seller->save();

            return back();
        }
}