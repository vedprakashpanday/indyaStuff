<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Barryvdh\DomPDF\Facade\Pdf;

class UserController extends Controller
{
    public function login(Request $req)
{
    $req->validate([
        'email' => 'required|email',
        'password' => 'required|string|min:6',
    ]);

    $user = DB::table('users')->where('email', $req->email)->first();

    if ($user && Hash::check($req->password, $user->password)) {
        session([
            'name' => $user->name,
            'mobile' => $user->mobile,
            'id' => $user->id,
        ]);
        
        return redirect()->route('user.home')->with('success', 'Welcome ' . $user->name . '!');
    }
    else{
        // dd('enterd here');
    return redirect()->route('ulogin')->with('error', 'Email or Password Mismatch!');
    }
}

    public function register(Request $req)
{
    //  dd($req->all());
    $req->validate([
        'name' => 'required|string|max:255',
        'mobile' => 'required|digits:10|unique:users,mobile',
        'email' => 'required|email|unique:users,email',
        'address' => 'required|max:255',
        'gender' => 'required|in:male,female,other',
        'password' => 'required|string|min:6|same:cpassword',
        'cpassword' => 'required|string|min:6'
    ]);

    $userinsert=DB::table('users')->insert([
        'name' => $req->name,
        'mobile' => $req->mobile,
        'email' => $req->email,
        'address' => $req->address,
        'password' => bcrypt($req->password),
        'cpassword' => bcrypt($req->password),
        'gender' => $req->gender,
        'city' => $req->city,
        'pincode' => $req->pincode,
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    if($userinsert)
    {
        // $user = DB::table('users')
        //         ->where('mobile','=',$req->mobile)
        //         ->first();

        $user = DB::table('users')->where('email', $req->email)->first();
        session([
            'name' => $user->name,
            'mobile' => $user->mobile,
            'id' => $user->id,
        ]);

        return redirect()->route('user.home')->with('success', 'Welcome ' . $user->name . '!');
    }
    else
    {
       return redirect()->route('usign')->with('error', 'Something Went Wrong!');
    }

    // return redirect()->route('/login')->with('success', 'Registration successful! Please login.');
}
        
    
public function logout()
{
    session()->flush();
    return redirect('/')->with('success', 'Logged out successfully!');
}


public function recent($id)
{
    
    
    if(session()->get('id')||session()->get('t_id'))
        {
            if(session()->get('id')){
        $uid=session()->get('id');
            }
            else{
                $uid=session()->get('t_id');
            }
    }
    else
    {
        $t_id="user_".rand(1000,9999);
        session(['t_id'=>$t_id]);
        $uid=session()->get('t_id');
    }

    $rinsert=DB::table('rview')
                    ->insert([
                        'user_id'=>$uid,
                        'pro_id'=>$id,
                        'viewed_at'=>now()
                    ]);

                    return response()->json($uid);
}



// wish list

public function wishInsert(Request $req,$id)
{
$user=session('id');
$pro=$id;
$wish='wish_'.rand(1000,9999);

if($user){
$wish=DB::table('wishlists')->insert(
    [
'wish_id'=>$wish,
'pro_id'=>$pro,
'user_id'=>$user,
'created_at'=>now(),
'updated_at' => now()
    ]
    );

    if($wish)
    {
        session(['success' => '']);
       return response()->json([
    'success' => true,
    'message' => 'Product Added to WishList',
    'data' => $wish
]);
    }
    

}
else
{
    
  return response()->json([
    'success' => false,
    'message' =>'Sign in to save this item!',
    
]);
}
}
public function getwish()
{
    $user=session('id');
    $wish = DB::table('wishlists')
    ->leftJoin('users', 'users.id', '=', 'wishlists.user_id')
    ->leftJoin('product', 'product.id', '=', 'wishlists.pro_id')
    ->select(
        'product.id',
        'product.pro_name',
        'product.desc',
        'product.thumbnail',
        'product.new_cost',
        'wishlists.pro_id',
        DB::raw('MAX(wishlists.created_at) as latest')
    )
    ->where('users.id', '=', $user)
    ->groupBy('wishlists.pro_id', 'product.pro_name', 'product.desc', 'product.thumbnail', 'product.new_cost')
    ->orderBy('latest', 'DESC')
    ->get();

            return response()->json($wish);
}

public function wishremove($id)
{
    $id=$id;
    $wish=DB::table('wishlists')
            ->where('pro_id','=',$id)
            ->delete();

            return response()->json([
    'success' => true,
    'message' => 'Item removed From wishlist!',
    
]); 
}


public function getorder()
{
    $user=session('id');

  $orders = DB::table(DB::raw('`order`'))
    ->leftJoin('users', 'users.id', '=', 'order.user_id')
    ->select('order.*', 'users.name')
    ->where('users.id', '=',$user)
    ->orderBy('order.created_at', 'DESC')
    ->get();

// Collect all product IDs
$allProductIds = [];

foreach ($orders as $order) {
    $decoded = json_decode($order->pro_id, true);
    $ids = is_array($decoded) ? $decoded : [$order->pro_id];
    $allProductIds = array_merge($allProductIds, $ids);
}

// Fetch all those products in one query
$products = DB::table('product')
    ->whereIn('id', array_unique($allProductIds))
    ->get()
    ->keyBy('id');

// Attach product data to each order
foreach ($orders as $order) {
    $decoded = json_decode($order->pro_id, true);
    $ids = is_array($decoded) ? $decoded : [$order->pro_id];

    $order->products = collect($ids)
        ->map(fn($id) => $products->get($id))
        ->filter()
        ->values();
}

// Send response
return response()->json($orders);
}


public function getinvc(Request $req,$id)
{
    $user_id=session('id');
    $order_id = ltrim($req->order_id, '#');
   

    // Fetch order + product + user details
    $order = DB::table('order')
    ->leftJoin('users', 'users.id', '=', 'order.user_id')
    ->where('order.pro_id', $id)
    ->where('order.order_id', $order_id)
    ->select('order.*', 'users.name as customer_name', 'users.Address as customer_address')
    ->first();

    $proIds = json_decode($order->pro_id, true);

// If it's not an array, make it one
if (!is_array($proIds)) {
    $proIds = [$proIds];
}

    $products = DB::table('product')
        ->whereIn('id',$proIds)
        ->get();

    // Load Blade template
    $pdf = Pdf::loadView('invoice', compact('order', 'products'));

    // Return as downloadable file
   return response($pdf->output(), 200)
    ->header('Content-Type', 'application/pdf')
    ->header('Content-Disposition', 'attachment; filename="invoice-' . $order->order_id . '.pdf"');
}



public function getinvco(Request $req)
{
    $user_id = session('id');
    $order_id = ltrim($req->order_id, '#');
    $pro_id   = $req->pro_id ?? null; // 👈 this is sent only in product-wise download

    if ($pro_id) {
        // 🟩 CASE 1: Product-wise invoice
        $order = DB::table('order')
            ->leftJoin('users', 'users.id', '=', 'order.user_id')
            ->where('order.pro_id', $pro_id)
            ->where('order.order_id', $order_id)
            ->select('order.*', 'users.name as customer_name', 'users.Address as customer_address')
            ->first();

        if (!$order) {
            return response()->json(['error' => 'Order not found'], 404);
        }

        // fetch single product
        $product = DB::table('product')->where('id', $pro_id)->first();

        $products = collect([$product]);
        $quantities = [$pro_id => $order->quantity]; // store only this product's quantity
        $ispdf=false;
    } 
    else {
        // 🟦 CASE 2: Whole-order invoice
        $orders = DB::table('order')
            ->leftJoin('users', 'users.id', '=', 'order.user_id')
            ->where('order.order_id', $order_id)
            ->select('order.*', 'users.name as customer_name', 'users.Address as customer_address')
            ->get();

        if ($orders->isEmpty()) {
            return response()->json(['error' => 'Order not found'], 404);
        }

        $order = $orders->first();

        // collect products and quantities
        $productDetails = [];
        foreach ($orders as $ord) {
            $proIds = json_decode($ord->pro_id, true);
            if (is_array($proIds)) {
                foreach ($proIds as $id) {
                    $productDetails[$id] = $ord->quantity;
                }
            } else {
                $productDetails[$proIds] = $ord->quantity;
            }
        }

        $productIds = array_keys($productDetails);
        $products = DB::table('product')->whereIn('id', $productIds)->get();
        $quantities = $productDetails;
        $ispdf=true;
    }

    // 🧾 Generate PDF
    $pdf = Pdf::loadView('invoice', [
        'order' => $order,
        'products' => $products,
        'quantities' => $quantities,
        'isPdf' => $ispdf
    ]);

    return response($pdf->output(), 200)
        ->header('Content-Type', 'application/pdf')
        ->header('Content-Disposition', 'attachment; filename="invoice-' . $order->order_id . '.pdf"');
}

public function generatepop()
{
    $pdf = Pdf::loadView('pop');

return response($pdf->output(), 200)
    ->header('Content-Type', 'application/pdf')
    ->header('Content-Disposition', 'inline; filename="IndyaStuff-Privacy.pdf"');
}

}
