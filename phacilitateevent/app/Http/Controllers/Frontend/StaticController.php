<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;

							  
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\PageManagement;

class StaticController extends Controller
{
    public function beforeafter()
    {
        $meta_home = DB::table('page_management')->where('slug', '=', 'before-after')->get();
        $item = DB::table('before_afters')->get();
        //dd($item);
        return view('frontend.beforeafter', compact('item', 'meta_home'));
    }

    public function form()
    {
        $meta_home = DB::table('page_management')->where('slug', '=', 'book-now')->get();
        return view('frontend.booknow', compact('meta_home'));
    }

     public function metaChat()
    {
        $meta_home = DB::table('page_management')->where('slug', '=', 'metachat')->get();
        return view('frontend.metachat', compact('meta_home'));
    }
    
    public function catalog()
    {
        $meta_home = DB::table('page_management')->where('slug', '=', 'catalog')->get();
        return view('frontend.catalog', compact('meta_home'));
    }
    
    public function financeOption()
    {
        $meta_home = DB::table('page_management')->where('slug', '=', 'finance-option')->get();
        return view('frontend.financeoption', compact('meta_home'));
    }

    public function contactForm()
    {
        $meta_home = DB::table('page_management')->where('slug', '=', 'contact-form')->get();
        return view('frontend.contact', compact('meta_home'));
    }

    public function staticContent(Request $request)
    {
         $slug = $request->slug; 
         $meta_home = DB::table('page_management')->where('slug', 'like', "%{$request->slug}%")->where('status', '=', 1)->get();
      
         // Fetch Data
        $static_content= PageManagement::query();
        if ($request->slug) {
            $static_content = $static_content->where('slug', 'like', "%{$request->slug}%");
            $page_management = $static_content->first();
           // dd($page_management);
        }
        else
        {
            return redirect('/');

        }
       
        return view('frontend.privacy',compact('page_management', 'meta_home'));
    }

}

