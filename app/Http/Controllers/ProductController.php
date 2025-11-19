<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function ajaxSearch(Request $request)
{
    $query = $request->get('query');

    $results = collect();

    // Check in different columns
    $products = DB::table('product')
        ->where('pro_name', 'like', "%{$query}%")
        ->orWhere('desc', 'like', "%{$query}%")
        ->orWhere('material', 'like', "%{$query}%")
        ->orWhere('color', 'like', "%{$query}%")
        ->orWhere('new_cost', 'like', "%{$query}%")
        ->limit(3)
        ->get();

$html = '<ul class="list-unstyled m-0 p-2">';

if (count($products) > 0) {
    foreach ($products as $p) {
        // detect column match
        $matchType = '';
        if (stripos($p->pro_name, $query) !== false) $matchType = 'in Product Name';
        elseif (stripos($p->desc, $query) !== false) $matchType = 'in Description';
        elseif (stripos($p->material, $query) !== false) $matchType = 'in Material';
        elseif (stripos($p->color, $query) !== false) $matchType = 'in Color';
        elseif (stripos($p->price, $query) !== false) $matchType = 'in Price';

        $html .= "
            <li class='suggestion-item' data-material='{$p->material}'
                style='padding:8px 10px; cursor:pointer; border-bottom:1px solid #eee;'>
                <div class='text-truncate' style='max-width: 220px;'>
                    <strong>{$p->pro_name}</strong>
                </div>
                <small class='text-muted'>{$matchType}</small>
            </li>
        ";

       
    }
     $html .= '</ul><div class="px-3 py-2 text-muted d-flex align-items-center justify-content-center">See More</div>';
} else {
    $html .= "
    <li class='px-3 py-2 text-muted d-flex align-items-center justify-content-center'>No results found</li>
    
    ";
   
}




    return $html;
}


public function fullSearch(Request $request)
{
    $query = $request->get('query');

    $products = DB::table('product')
        ->where('pro_name', 'like', "%{$query}%")
        ->orWhere('desc', 'like', "%{$query}%")
        ->orWhere('material', 'like', "%{$query}%")
        ->orWhere('color', 'like', "%{$query}%")
        ->orWhere('new_cost', 'like', "%{$query}%")
        ->paginate(10);

    return view('search_results', compact('products', 'query'));
}

public function materialProducts($material)
{
    $products = DB::table('product')
        ->where('material', $material)
        ->paginate(10);

    return view('material_products', compact('products', 'material'));
}


public function searchByPrice(Request $request)
{
    $term = $request->term;
    $type = $request->type; // under / above
    $value = (int) $request->value;

    $query = DB::table('product')
        ->where('pro_name', 'like', "%{$term}%")
        ->orWhere('material', 'like', "%{$term}%");

    if ($type === 'under') {
        $query->where('new_cost', '<', $value);
    } elseif ($type === 'above') {
        $query->where('new_cost', '>', $value);
    }

    $products = $query->paginate('12');

    $wishlistIds = DB::table('wishlists')
    ->where('user_id', session('id'))
    ->pluck('pro_id')
    ->toArray();

    // You can return HTML or JSON (depends on how you want to render)
    if ($products->count() > 0) {
        return view('product', ['new'=>$products,'wishlists'=> $wishlistIds])->render();
    } else {
        $html = "<p class='text-muted p-3'>No products found matching your criteria.</p>";
    }

    return response($html);
}



}
