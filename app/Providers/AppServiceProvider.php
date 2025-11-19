<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\DB;






class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
       View::composer('*',function($view){

         $u_id= 'user_'.rand(1000,9999);

               $recent = DB::table('rview')
                    ->leftJoin('product','product.id','=','rview.pro_id')
                    ->leftJoin('users','users.id','=','rview.user_id')
                    ->where(function($query) {
                        $query->where('rview.user_id', session('id'))
                            ->orWhere('rview.user_id', session('t_id'));
                    })
                    ->select('product.pro_name', 'product.material', 'product.new_cost', 'product.thumbnail', 'rview.pro_id')    
                    ->orderBy('viewed_at','DESC')
                    ->limit(4 )
                    ->get(); // ← this returns a collection (multiple rows)

                // ✅ Extract all pro_id values from the collection
                $suggest_id = $recent->pluck('pro_id')->toArray();
                   
                // ✅ Get materials for those product IDs
                $materials = DB::table('product')
                    ->whereIn('id', $suggest_id)
                    ->pluck('material')
                    ->filter()   // remove nulls
                    ->unique();  // remove duplicates                    
                    // ->first();
//  dd($materials);
                // ✅ Fetch other products having the same materials
                $suggest_item = DB::table('product')
                    ->select('product.*')
                    ->whereIn('material', $materials->toArray()) // convert Collection → array
                    ->limit(5)
                    ->get();

                    // dd($suggest_item);
                $cat=DB::table('category')           
            ->first();

    $cat_id=$cat->cat_id;

    $subcat=DB::table('subcategory')  
            ->where('cat_id','=',$cat_id)         
            ->get();

            $subs_ids = $subcat->pluck('sub_id');

    $endcat = DB::table('endcategory')
        ->whereIn('sub_id', $subs_ids)
        ->get();

 

         $view->with([
            'suggest'=>$suggest_item,
            'rviews'=> $recent,
             'cat'=>$cat,
        'sub'=>$subcat,
        'end'=>$endcat
        ]);
       });
    }
}
