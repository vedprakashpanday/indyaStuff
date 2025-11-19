<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Razorpay\Api\Api;
use App\Http\Controllers\PayPalAjaxController;
use App\Http\Controllers\ProductController;

//User
Route::get('/', function () {
    $newarrivals=DB::table('product')
                ->orderBy('created_at','desc')
                ->limit('4')
                ->get();   

              $wishlistIds = DB::table('wishlists')
    ->where('user_id', session('id'))
    ->pluck('pro_id')
    ->toArray();
    
    return view('index',[
        'new'=>$newarrivals,
        'wishlists'=> $wishlistIds
    ]);
})->name('user.home');


Route::get('/pcart/{type}/{id}', function ($type,$id) {
    // Fetch product from DB
    $product = DB::table('product')->where('id','=' ,$id)->first();

    if (!$product) {
        return back()->with('error', 'Product not found!');
    }

    // Get cart from session or initialize empty
    $cart = session('products', []);

    // Ensure all existing items are arrays (not objects)
    $cart = array_map(fn($i) => (array) $i, $cart);

    $found = false;

    // Update quantity if product exists
    foreach ($cart as &$item) {
        if ($item['id'] == $id) {
            $item['qty'] = isset($item['qty']) ? $item['qty'] + 1 : 2;
            $found = true;
            break;
        }
    }
    unset($item); // 🧠 Important: break reference!

    // Add new product if not found
    if (!$found) {
        $newItem = (array) $product;
        $newItem['qty'] = 1;
        $cart[] = $newItem;
    }

    // Always reindex before saving
    $cart = array_values($cart);

    // Save to session
    session(['products' => $cart]);

    if($type=='cart'){
         
    return back()->with('success', 'Product added to cart!');
    //  return response()->json(['status' => 'success', 'message' => 'Product added to new!']);
    }

    else{
        //  session(['product' => $cart]);
       return response()->json(['status' => 'success']);
    }
});

Route::get('/cart/data', function () {
    return response()->json(session('products', []));
});

Route::post('/cart/update-qty', function (\Illuminate\Http\Request $request) {
   
    $total = $request->qty;
    $id = $request->id;

    $cart = session('products', []);

    $found = false;

    // Loop through existing cart to check if product exists
    foreach ($cart as &$item) {
        if ($item['id'] == $id) {
            // Increase quantity if found
            $item['qty'] = $total;
            $total=$item['qty'];
            $found = true;
            break;
        }
    }
    
session(['products' => $cart]);

    return response()->json(['success' => true, 'qty' => $total,'cart'=>$cart]);
})->name('cart.updateqty');


Route::post('/cart/update-total', function (\Illuminate\Http\Request $request) {
    $total = $request->total ?? 0;

    session(['cart_total' => $total]);

    return response()->json(['success' => true, 'total' => $total]);
})->name('cart.updateTotal');

 
Route::post('/cart/update-item', function (\Illuminate\Http\Request $request) {
    $productId = $request->id; // product id sent from JS
    $cart = session('products', []);

    // 🔧 Normalize structure: make sure all are arrays
    $cart = array_map(function ($item) {
        return (array) $item;
    }, $cart);

    // 🧹 Filter out ALL items that match productId
    $cart = array_filter($cart, function ($item) use ($productId) {
        return isset($item['id']) && $item['id'] != $productId;
    });

    // 🔄 Reindex array to avoid index mismatch
    $cart = array_values($cart);

    // 💾 Save back to session
    session(['products' => $cart]);

    return response()->json([
        'success' => true,
        'removed_id' => $productId,
        'remaining' => $cart
    ]);
})->name('cart.updateitem');



Route::post('/cart/update-add', function (\Illuminate\Http\Request $request) {
    $mobile = $request->mobile; // product id sent from JS

    $user=DB::table('users')
                ->where('id','=',$mobile)                               
                ->first();

    return response()->json([
        'success' => true,
        'user'=> $user
    ]);
})->name('cart.updateadd');

// search
Route::get('/suggest', function (Illuminate\Http\Request $request) {
    $q = $request->get('q');

    $results = DB::table('product')
        ->where('pro_name', 'like', "%{$q}%")
        ->where('material', 'like', "%{$q}%")
        ->limit(5)        
        ->get(['pro_name','id','material']); // only send required fields

    return response()->json($results);
});




Route::get('/sign', function () {
    return view('register');
})->name('usign');

Route::get('/login', function () {
    return view('login');
})->name('ulogin');

Route::get('/about', function () {
    return view('about'); 
});

Route::get('/blog', function () {
    return view('blog'); 
});

Route::get('/blogr', function () {
    return view('blogRead'); 
});

Route::get('/gallery', function () {
    return view('imagegallery'); 
});

Route::get('/vgallery', function () {
    return view('videoGallery'); 
});

Route::get('/crev', function () {
    return view('creview'); 
});

Route::get('/wpo', function () {
    return view('preorder'); 
});

Route::get('/cart', function () {
    return view('cart');
});

Route::get('/checkout', function () {
    return view('checkout');
});  

Route::get('/contact', function () {
    return view('contactus');
});

Route::get('/product/{id}', function ($id) {

    $pro_det=DB::table('product')
                ->where('id','=',$id)               
                ->get();
    return view('product-details',['details'=>$pro_det]); 
});

Route::get('/products/{term}/{type}/{value}', function ($term,$type,$value) {

   $query = DB::table('product')
    ->where(function($q) use ($term) {
        $q->where('pro_name', 'like', "%{$term}%")
          ->orWhere('material', 'like', "%{$term}%");
    });

if ($type === 'under') {
    $query->where('new_cost', '<', $value);
} elseif ($type === 'above') {
    $query->where('new_cost', '>', $value);
}

$products = $query->paginate(12);

    $wishlistIds = DB::table('wishlists')
    ->where('user_id', session('id'))
    ->pluck('pro_id')
    ->toArray();

    // You can return HTML or JSON (depends on how you want to render)
    if ($products->count() > 0) {
        return view('product', ['new'=>$products,'wishlists'=> $wishlistIds]);
    }
});

Route::get('/products/{type}', function (Illuminate\Http\Request $request,$type) {
    
    if($type=='new')
    {
         $newarrivals=DB::table('product')
                ->orderBy('created_at','desc')                
                ->paginate(10,['*'],'page');

            $wishlistIds = DB::table('wishlists')
    ->where('user_id', session('id'))
    ->pluck('pro_id')
    ->toArray();

                // return view('product',['new'=>$newarrivals]);
                  return view('product',[
        'new'=>$newarrivals,
        'wishlists'=> $wishlistIds
    ]);
    }
    else if($type=='cat')
    {
         $newarrivals=DB::table('product')
                ->orderBy('created_at','desc')                
                ->paginate(8,['*'],'page');

                
                $wishlistIds = DB::table('wishlists')
    ->where('user_id', session('id'))
    ->pluck('pro_id')
    ->toArray();

                // return view('product',['new'=>$newarrivals]);
                  return view('product',[
        'new'=>$newarrivals,
        'wishlists'=> $wishlistIds
    ]);
    }

    

      else if($type=='Silk' || $type=='silk')
    {
         $newarrivals=DB::table('product')
               ->where('material', 'LIKE', '%silk%')
                ->orderBy('created_at','desc')                
                ->paginate(8,['*'],'page');

                
                $wishlistIds = DB::table('wishlists')
    ->where('user_id', session('id'))
    ->pluck('pro_id')
    ->toArray();

                // return view('product',['new'=>$newarrivals]);
                  return view('product',[
        'new'=>$newarrivals,
        'wishlists'=> $wishlistIds
    ]);
    }
        else if($type=='Tussar Silk'|| $type=='tussar Silk')
    {
         $newarrivals=DB::table('product')
               ->where('material', 'LIKE', 'Tussar%')
                ->orderBy('created_at','desc')                
                ->paginate(8,['*'],'page');

                
                $wishlistIds = DB::table('wishlists')
    ->where('user_id', session('id'))
    ->pluck('pro_id')
    ->toArray();

                // return view('product',['new'=>$newarrivals]);
                  return view('product',[
        'new'=>$newarrivals,
        'wishlists'=> $wishlistIds
    ]);
    }
       else if($type=='Cotton' || $type=='cotton')
    {
         $newarrivals=DB::table('product')
               ->where('material', 'LIKE', '%Cotton%')
                ->orderBy('created_at','desc')                
                ->paginate(8,['*'],'page');

                
                $wishlistIds = DB::table('wishlists')
    ->where('user_id', session('id'))
    ->pluck('pro_id')
    ->toArray();

                // return view('product',['new'=>$newarrivals]);
                  return view('product',[
        'new'=>$newarrivals,
        'wishlists'=> $wishlistIds
    ]);
    }
    else if($type=='Linen')
    {
         $newarrivals=DB::table('product')
               ->where('material', 'LIKE', '%Linen%')
                ->orderBy('created_at','desc')                
                ->paginate(8,['*'],'page');

                
                $wishlistIds = DB::table('wishlists')
    ->where('user_id', session('id'))
    ->pluck('pro_id')
    ->toArray();

                // return view('product',['new'=>$newarrivals]);
                  return view('product',[
        'new'=>$newarrivals,
        'wishlists'=> $wishlistIds
    ]);
    }
    
});





// Admin
Route::get('/admin', function () {
    return view('admin.index');
});

Route::get('/A-product', function () {
    return view('admin.addproduct');
})->name('admin.product');

Route::get('/apro', function () {
    $p_details=DB::table('product')->get();
    return view('admin.pro-details',['pdetails'=>$p_details]);
});

Route::get('/l', function () {
    return view('admin.login');
});
Route::get('/cat', function () {
    return view('admin.category');
});
Route::get('/ssub', function () {
    return view('admin.subcategory');
});

Route::get('/end', function () {
    return view('admin.endcategory');
});

Route::get('/test', function () {
    return view('profile');
});

Route::get('/profile', function () {
    return view('profile');
});
Route::get('/pop', function () {
    return view('pop');
});

Route::view('/shipping-policy', 'sp')->name('sp');
Route::view('/refund-policy', 'rp')->name('rp');
Route::view('/terms', 'tos')->name('tos');

// Route::get('/sub', [UserController::class,'addsub']);



Route::controller(AdminController::class)->group(function(){

    Route::post('/alogin','login');

        Route::post('/addcat','addcat')->name('category');
        Route::get('/catdet','showcat')->name('scat');
        Route::get('/subcat/{source}','sendcat');

        Route::post('/addsub','addsub')->name('sub');
        Route::get('/subdet', 'showsub')->name('ssub');
        Route::get('/subcatend', 'sendsubcat');
        Route::get('/getsub/{cat_id}','sendsub');

        Route::get('/getsub/{cat_id}/{sub_id}','sendend');

        Route::post('/add-endcategory','addend');

        Route::post('/add_pro','addproduct');
});


Route::controller(UserController::class)->group(function(){

Route::post('/logout','logout')->name('logout');
Route::post('/ulogin','login')->name('loginu');
Route::post('/signup','register');
Route::post('/recent/{id}','recent')->name('recentv');
Route::get('/wish/{id}','wishInsert');
Route::get('/wish/remove/{id}','wishremove');
Route::get('/wish','getwish')->name('wish');
Route::post('/get-order','getorder')->name('getorder');
Route::get('/get-invc/{id}','getinvc')->name('getinvc');
Route::get('/get-invco','getinvco')->name('getinvco');
Route::get('/generatepop','generatepop')->name('pop');
});

// payment paypal


// Step 1: Create order (AJAX from button click)
Route::post('/paypal/create', [PayPalAjaxController::class, 'createOrder'])->name('paypal.create');

// Step 2: Capture order (AJAX after redirect)
Route::get('/paypal/capture', [PayPalAjaxController::class, 'captureOrder'])->name('paypal.capture');

// Optional success/cancel routes
Route::get('/paypal/success', [PayPalAjaxController::class, 'success'])->name('paypal.success');
Route::get('/paypal/cancel', [PayPalAjaxController::class, 'cancel'])->name('paypal.cancel');



Route::get('/ajax/search', [ProductController::class, 'ajaxSearch'])->name('ajax.search');
Route::get('/search', [ProductController::class, 'fullSearch'])->name('search.full');
// Route::get('/product/material/{material}', [ProductController::class, 'materialProducts']);
Route::get('/search-suggestions', [ProductController::class, 'searchSuggestions']);
Route::get('/search-by-price', [ProductController::class, 'searchByPrice']);

