<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class AdminController extends Controller
{

  // Admin Login 
 public function login(Request $req)
 {
    $req->validate([
      'email'=>'Required',
      'password'=>'required'
    ]);

    
 }

//  Admin login ends here

// Add category starts here

  public function addcat(Request $req)
 {
  $name = "cat_".rand(1000,9999);
   $insert = DB::table('category')->insert(
      [
      'cat_name'=>$req->cat_name,
      'cat_id'=> $name,
      'created_at'=>now(),
      'updated_at' => now()
    ]);

    if($insert)
    {
      return redirect('/cat')->with('success','Category Added Successfully!!');
    }
    else{
      echo "failed";
    }
 }

//  Add category ends here

// Show category

public function showcat(Request $req)
{
 $category = DB::table('category')->get();

 return view('admin.catdet',["category"=>$category]);
}


// send category

public function sendcat($source)
{
 $cat = DB::table('category')->get();

 if($source=='subcatp')
 {
 return view('admin.subcategory', ['category' => $cat]);
 }
 else{
   return response()->json($cat);
 }
}

// add subcategory

public function addsub(Request $req)
{
$sub = "sub_".rand(1000,9999);

// dd($req);
$insert = DB::table('subcategory')->insert(
  [
'cat_id'=> $req->category,
'sub_id'=>$sub,
'sub_name'=>$req->subcat,
'created_at'=>now(),
'updated_at'=>now()
  ]);

  if($insert)
  {
    return redirect("/subcat/subcatp")->with('success',"subcategory added successfully!!");
  }
}


// show subcategory

public function showsub()
{
  $sub = DB::table('subcategory')->get();

  $sub1 = DB::table('subcategory')->pluck('cat_id');
  $cat = DB::table('category')->whereIn('cat_id',$sub1)->get();

  
  return view
  ('admin.subdet',
  [
    'subcat'=>$sub,
    'cats'=>$cat
  ]
);
}

// Add end category
public function sendsubcat()
{
$cat = DB::table('category')->get();

 return view('admin.endcategory', ['category' => $cat]);

}

public function sendsub($cat_id)
{
$cat = DB::table('subcategory')->where('cat_id',$cat_id)->get();


 return response()->json($cat);

}

public function sendend($cat_id,$sub_id)
{
$cat = DB::table('endcategory')
            ->where('cat_id',$cat_id)
            ->where('sub_id',$sub_id)
            ->get();


 return response()->json($cat);

}

public function addend(Request $req)
{
  $end = "End_".rand(1000,9999);
  $user= DB::table('endcategory')->insert(
    [
      "cat_id"=>$req->category,
      "sub_id"=>$req->subcategory,
      "end_id"=>$end,
      "end_name"=>$req->endcategory,
      'created_at'=>now(),
      'updated_at'=>now()
    ]);

  if($user)
  {
    return redirect("/subcatend")->with('success',"Endcategory added successfully!!");
  }
}

public function addproduct(Request $req)
{

$images = $req->file('images');

    // 1️⃣ Validate inputs
    $req->validate([
        'sku_id'=>'required',
        'product_name'=>'required',
        'description'=>'required',
        'category'=>'required',
        'subcategory'=>'required',
        'endcategory'=>'required',
        'occasion'=>'required',
        'pre_order_stock'=>'required|integer',
        'measurement'=>'required|numeric',
        'ocost'=>'required|numeric',
        'ncost'=>'required|numeric',
        'color'=>'required',
        'blouse_piece'=>'required',
        'material'=>'required',
        'delivery_time'=>'required',
        'thumb'=>'required|image|mimes:jpeg,png,jpg,gif',
        'images.*' => 'required|image|mimes:jpeg,png,jpg,gif'
    ]);

    // 2️⃣ Upload thumbnail
    // dd($req->thumb);
    $imageName=Null;
    if($req->hasFile('thumb')){
        $imageName = time().'_thumb.'.$req->thumb->extension();
        $req->thumb->move(public_path('assets/images/product/thumb/'), $imageName);
    }




    // 3️⃣ Upload second image
 $uploadedImages = [];

if ($req->hasFile('images')) {
    foreach ($req->file('images') as $image) {
        $imageName1 = time().'_img_'.uniqid().'.'.$image->getClientOriginalExtension();
        $image->move(public_path('assets/images/product/images/'), $imageName1);
        $uploadedImages[] = $imageName1; // store uploaded file names
    }
}



    


    // 4️⃣ Insert into DB
    $product = DB::table('product')->insert([
        'sku_id' => $req->sku_id,
        'pro_name' => $req->product_name,
        'desc' => $req->description,
        'cat' => $req->category,
        'sub_cat' => $req->subcategory,
        'end_cat' => $req->endcategory,
        'occasion' => $req->occasion,
        'pre_order_stock' => $req->pre_order_stock,
        'measurement' => $req->measurement,
        'old_cost' => $req->ocost,
        'new_cost' => $req->ncost,
        'color' => $req->color,
        'blouse_piece' => $req->blouse_piece,
        'material' => $req->material,
        'delivery_time' => $req->delivery_time,
        'thumbnail' => $imageName,
        'images' => json_encode($uploadedImages),
        'created_at' => now(),
        'updated_at' => now()
    ]);

    // 5️⃣ Redirect with success
    if($product){
      // return $product;
        return redirect()->route('admin.product')->with('success','Product Added Successfully!');
    } else {
      // echo "something is wrong";
        return back()->with('error','Something went wrong!');
    }
}

}
