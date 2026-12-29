<?php

use App\Models\Message;

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminSellerController;
use App\Http\Controllers\Admin\AdminChatController;
use App\Http\Controllers\Admin\AdminDocumentController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\File;
use Inertia\Inertia;
use Illuminate\Http\Request;

use App\Models\Conversation;
use App\Models\Product;
use App\Models\Seller;

use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;

use App\Http\Controllers\ProductController;
use App\Http\Controllers\SearchController;

use App\Http\Controllers\Seller\SellerDocumentController;
use App\Http\Controllers\Seller\RegisterController as SellerRegister;
use App\Http\Controllers\Seller\LoginController as SellerLogin;
use App\Http\Controllers\Seller\SellerInboxController;

use App\Http\Controllers\ChatController;
/*
|--------------------------------------------------------------------------
| Application Routes
|--------------------------------------------------------------------------
*/



Route::get('/sw.js', function () {
    return response()
        ->file(public_path('build/sw.js'), [
            'Content-Type' => 'application/javascript',
            'Service-Worker-Allowed' => '/',
        ]);
})->name('service-worker');
Route::middleware([\App\Http\Middleware\SetLocale::class])->group(function () {
Route::get('/manifest.json', function () {

    return response()->json([
        'name' => 'LIZYM Marketplace',
        'short_name' => 'LIZYM',
        'description' => 'Buy and Sell on LIZYM',
        'start_url' => '/',
        'scope' => '/',
        'display' => 'standalone',
        'background_color' => '#ffffff',
        'theme_color' => '#2563eb',
        'orientation' => 'portrait',
        'icons' => [
            [
                'src' => '/pwa-192x192.png',
                'sizes' => '192x192',
                'type' => 'image/png',
            ],
            [
                'src' => '/pwa-512x512.png',
                'sizes' => '512x512',
                'type' => 'image/png',
            ],
            [
                'src' => '/pwa-512x512.png',
                'sizes' => '512x512',
                'type' => 'image/png',
                'purpose' => 'maskable',
            ],
        ],
    ]);
});
    /*
    |--------------------------------------------------------------------------
    | LANGUAGE SWITCHER
    |--------------------------------------------------------------------------
    */

    Route::get('/lang/{locale}', function (string $locale) {
        $available = ['en', 'fr'];

        if (! in_array($locale, $available, true)) {
            $locale = 'en';
        }

        session(['locale' => $locale]);
        app()->setLocale($locale);

        return back();
    })->name('lang.switch');

    /*
    |--------------------------------------------------------------------------
    | PUBLIC PAGES
    |--------------------------------------------------------------------------
    */

    Route::get('/', function () {
        return inertia('Shop', [
            'products' => Product::with('seller')->get(),
            'banners' => Product::query()
                ->where('featured', 1)
                ->with('seller')
                ->take(4)
                ->get(),
        ]);
    })->name('shop.index');

    Route::get('/home', fn () => inertia('Home'))->name('home');

    Route::get('/about', fn () => inertia('About'))->name('about');

    /*
    |--------------------------------------------------------------------------
    | BUYER AUTH
    |--------------------------------------------------------------------------
    */

    Route::get('/register', [RegisterController::class, 'show'])
        ->name('register');

    Route::post('/register', [RegisterController::class, 'register'])
        ->name('register.store');

    Route::get('/login', [LoginController::class, 'show'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'login'])
        ->name('login.store');

    /*
    |--------------------------------------------------------------------------
    | BUYER PROTECTED ROUTES
    |--------------------------------------------------------------------------
    */

    Route::middleware('auth:web')->group(function () {

        Route::get('/shop', function () {
            return inertia('Shop', [
                'products' => Product::with('seller')->get(),
                'banners' => Product::query()
                    ->where('featured', 1)
                    ->with('seller')
                    ->take(4)
                    ->get(),
            ]);
        })->name('shop');

        //  route name and URL
        Route::post('/checkout/mess', [ChatController::class, 'startChat'])
            ->name('checkout.start-chat');

        Route::get('/message/chats', function () {
            $buyer = auth('web')->user();

            $conversations = Conversation::with([
                'seller',
                'messages' => fn ($query) => $query->latest()->limit(1),
            ])
            ->where('buyer_id', $buyer->id)
            ->orderBy('updated_at', 'desc')
            ->get()
            ->map(function ($conversation) {
                $conversation->last_message = $conversation->messages->first();

                return $conversation;
            });

            return inertia('message/Chats', [
                'conversations' => $conversations,
                'buyer' => $buyer,
            ]);
        })->name('buyer.inbox');
    });

    /*
    |--------------------------------------------------------------------------
    | SELLER AUTH
    |--------------------------------------------------------------------------
    */

    Route::prefix('seller')->group(function () {

        Route::get('/register', [SellerRegister::class, 'show'])
            ->name('seller.register');

        Route::post('/register', [SellerRegister::class, 'register'])
            ->name('seller.register.store');

        Route::get('/login', [SellerLogin::class, 'show'])
            ->name('seller.login');

        Route::post('/login', [SellerLogin::class, 'login'])
            ->name('seller.login.store');

        /*
        |--------------------------------------------------------------------------
        | SELLER PROTECTED ROUTES
        |--------------------------------------------------------------------------
        */

        Route::middleware('auth:seller')->group(function () {

            Route::get('/dashboard', function () {
                return inertia('seller/Dashboard', [
                    'products' => Product::where('seller_id', auth('seller')->id())
                        ->latest()
                        ->get(),
                ]);
            })->name('seller.dashboard');

            // Seller banner and biography
            Route::post('/banner', [SellerRegister::class, 'updateBanner'])
                ->name('seller.banner.update');

            Route::post('/comment/update', [SellerRegister::class, 'updateComment'])
                ->name('seller.comment.update');

            /*
            |--------------------------------------------------------------------------
            | SELLER PRODUCTS
            |--------------------------------------------------------------------------
            */

            Route::get('/products/create', [ProductController::class, 'create'])
                ->name('products.create');

            Route::post('/products', [ProductController::class, 'store'])
                ->name('products.store');

            Route::get('/products/{product}/edit', [ProductController::class, 'edit'])
                ->name('products.edit');

            Route::put('/products/{product}', [ProductController::class, 'update'])
                ->name('products.update');

            Route::delete('/products/{product}', [ProductController::class, 'destroy'])
                ->name('products.destroy');

            /*
            |--------------------------------------------------------------------------
            | SELLER DOCUMENTS + INBOX
            |--------------------------------------------------------------------------
            */

            Route::get('/inbox', [SellerInboxController::class, 'index'])
                ->name('seller.inbox');

            Route::get('/documents', [SellerDocumentController::class, 'index'])
                ->name('seller.documents');

            Route::post('/documents', [SellerDocumentController::class, 'store'])
                ->name('seller.documents.store');
        });
    });

    /*
    |--------------------------------------------------------------------------
    | PUBLIC SELLER SHOP PAGE
    |--------------------------------------------------------------------------
    */

    Route::get('/shop/{seller}', function (Seller $seller) {
        return inertia('shop/Sellershop', [
            'seller' => $seller,
            'products' => Product::with('seller')
                ->where('seller_id', $seller->id)
                ->latest()
                ->get(),
        ]);
    })->name('seller.shop');

    /*
    |--------------------------------------------------------------------------
    | SHARED MESSAGE ROUTES
    |--------------------------------------------------------------------------
    */

Route::middleware(['web', 'auth:web,seller'])->group(function () {

    // Buyer starts chat from cart
    Route::post('/message/start', [ChatController::class, 'startChat'])
        ->name('chat.start');

    // Chat list (buyer + seller)
    Route::get('/message/chats', [ChatController::class, 'index'])
        ->name('chat.index');

    // Open one conversation
    Route::get('/message/{conversation}', [ChatController::class, 'show'])
        ->name('chat.show');

    // Send message — MUST match exactly what Vue posts
    Route::post('/message/{conversation}/message', [ChatController::class, 'send'])
        ->name('chat.send');
});

Route::middleware(['web', 'auth:web,seller'])->group(function () {

    // Buyer starts chat from cart
    Route::post('/message/start', [ChatController::class, 'startChat'])
        ->name('chat.start');

    // Chat list (buyer + seller)
    Route::get('/message/chats', [ChatController::class, 'index'])
        ->name('chat.index');

    // Open one conversation
    Route::get('/message/{conversation}', [ChatController::class, 'show'])
        ->name('chat.show');

    // Send message — MUST match exactly what Vue posts
    Route::post('/message/{conversation}/message', [ChatController::class, 'send'])
        ->name('chat.send');
});
    /*
    |--------------------------------------------------------------------------
    | MESSAGE REDIRECT
    |--------------------------------------------------------------------------
    */





        /* ------------------------------------------------------------------
        |  Smart redirect: /message
        * ------------------------------------------------------------------ */

        Route::get('/message', function () {

            if (auth('seller')->check()) {
                return redirect()->route('seller.inbox');
            }

            if (auth('web')->check()) {
                return redirect()->route('chat.index');
            }

            return redirect()->route('login');

        })->name('mychats');


        /* ------------------------------------------------------------------
        |  Main chat routes (buyer + seller)
        * ------------------------------------------------------------------ */

        Route::middleware(['web', 'auth:web,seller'])->group(function () {



            Route::post(
                '/message/{conversation}/read',
                [ChatController::class, 'markRead']
            )->name('chat.read');
            
            // Chat list
            Route::get('/message/chats', [ChatController::class, 'index'])
                ->name('chat.index');

            // Start chat from grouped cart
            Route::post('/message/start', [ChatController::class, 'startChat'])
                ->name('chat.start');

            // Open one conversation
            Route::get('/message/{conversation}', [ChatController::class, 'show'])
                ->name('chat.show');

            // Send a message
            Route::post('/message/{conversation}/message', [ChatController::class, 'send'])
                ->name('chat.send');

            // Mark all my unread messages as read (utility endpoint)
            Route::post('/messages/mark-read', function (Request $request) {

                $buyer  = auth('web')->user();
                $seller = auth('seller')->user();

                if (!$buyer && !$seller) {
                    abort(403);
                }

                $user = $buyer ?? $seller;
                $myId = $user->id;

                Message::whereHas('conversation', function ($query) use ($myId) {
                    $query->where('buyer_id', $myId)
                        ->orWhere('seller_id', $myId);
                })
                ->where('sender_id', '!=', $myId)
                ->where('is_read', 0)
                ->update(['is_read' => 1]);

                return back();

            })->name('messages.mark-read');
        });



    /*
    |--------------------------------------------------------------------------
    | ADMIN
    |--------------------------------------------------------------------------
    */

    Route::prefix('admin')->group(function () {

        Route::get('/login', [AdminAuthController::class, 'showLogin'])
            ->name('admin.login');

        Route::post('/login', [AdminAuthController::class, 'login'])
            ->name('admin.login.store');

        Route::middleware('admin')->group(function () {

            Route::get('/dashboard', [AdminDashboardController::class, 'index'])
                ->name('admin.dashboard');

            /*
            |--------------------------------------------------------------------------
            | ADMIN SELLERS
            |--------------------------------------------------------------------------
            */

            Route::get('/sellers', [AdminSellerController::class, 'index'])
                ->name('admin.sellers');

            Route::get('/sellers/{seller}', [AdminSellerController::class, 'show'])
                ->name('admin.sellers.show');

            Route::post('/sellers/{seller}/approve', [AdminSellerController::class, 'approve'])
                ->name('admin.sellers.approve');

            Route::post('/sellers/{seller}/reject', [AdminSellerController::class, 'reject'])
                ->name('admin.sellers.reject');

            Route::post('/sellers/{seller}/set-level', [AdminSellerController::class, 'setLevel'])
                ->name('admin.sellers.set-level');

            /*
            |--------------------------------------------------------------------------
            | ADMIN DOCUMENTS
            |--------------------------------------------------------------------------
            */

            Route::post('/documents/{document}/approve', [AdminDocumentController::class, 'approve'])
                ->name('admin.documents.approve');

            Route::post('/documents/{document}/reject', [AdminDocumentController::class, 'reject'])
                ->name('admin.documents.reject');

            /*
            |--------------------------------------------------------------------------
            | ADMIN PRODUCTS
            |--------------------------------------------------------------------------
            */

            Route::get('/sellers/{seller:slug}/products', [AdminSellerController::class, 'products'])
                ->name('admin.sellers.products');

            Route::delete('/products/{product}', [AdminSellerController::class, 'deleteProduct'])
                ->name('admin.products.destroy');

            Route::post('/products/{product}/feature', [AdminSellerController::class, 'toggleFeatured'])
                ->name('admin.products.feature');

            /*
            |--------------------------------------------------------------------------
            | ADMIN MESSAGES
            |--------------------------------------------------------------------------
            */

            Route::get('/chats', [AdminChatController::class, 'index'])
                ->name('admin.chats');

            Route::get('/chats/create', [AdminChatController::class, 'create'])
                ->name('admin.chats.create');

            Route::post('/chats/create', [AdminChatController::class, 'store'])
                ->name('admin.chats.store');

            Route::get('/chats/{conversation}', [AdminChatController::class, 'show'])
                ->name('admin.chats.show');

            Route::post('/chats/{conversation}/send', [AdminChatController::class, 'send'])
                ->name('admin.chats.send');
        });
    });

    /*
    |--------------------------------------------------------------------------
    | SEARCH + PRODUCT SHOW
    |--------------------------------------------------------------------------
    */

    Route::get('/search', [SearchController::class, 'index'])
        ->name('search');

    Route::get('/search/suggestions', [SearchController::class, 'suggestions'])
        ->name('search.suggestions');

    Route::get('/product/{product}', [ProductController::class, 'show'])
        ->name('products.show');

});

///////////////////
Route::match(['get', 'post'], '/_seed-volumes/{token}', function (Request $request, string $token) {
    abort_unless($token === 'my-secret-seed-token-2026', 403);

    // 1. Auto-fix nested /app/public/img/img if it exists
    $nestedImg = public_path('img/img');
    if (File::isDirectory($nestedImg)) {
        File::copyDirectory($nestedImg, public_path('img'));
        File::deleteDirectory($nestedImg);
    }

    if ($request->isMethod('post') && $request->hasFile('zip_file')) {
        $target = $request->input('target') === 'banners' ? 'banners' : 'img';
        $targetPath = public_path($target);
        $zipPath = $request->file('zip_file')->getRealPath();

        $zip = new \ZipArchive();
        if ($zip->open($zipPath) === true) {
            $zip->extractTo($targetPath);
            $zip->close();

            // Unwrap if ZIP contained a top-level folder with the same name
            $nested = $targetPath . '/' . $target;
            if (File::isDirectory($nested)) {
                File::copyDirectory($nested, $targetPath);
                File::deleteDirectory($nested);
            }

            return "Extracted successfully into public/{$target}! <a href=\"\">Back</a>";
        }
        return 'Failed to open ZIP file.';
    }

    $imgFiles = glob(public_path('img/*'));
    $bannerFiles = glob(public_path('banners/*'));

    return '
        <pre>public/img contents: ' . print_r($imgFiles, true) . '</pre>
        <pre>public/banners contents: ' . print_r($bannerFiles, true) . '</pre>
        <form method="POST" enctype="multipart/form-data" style="font-family:sans-serif;padding:40px;">
            <input type="hidden" name="_token" value="' . csrf_token() . '">
            <h3>Seed Wasmer Volume</h3>
            <p>
                <label>Target Folder:
                    <select name="target">
                        <option value="img">public/img</option>
                        <option value="banners">public/banners</option>
                    </select>
                </label>
            </p>
            <p><input type="file" name="zip_file" accept=".zip" required></p>
            <button type="submit">Upload & Extract</button>
        </form>
    ';
});
////