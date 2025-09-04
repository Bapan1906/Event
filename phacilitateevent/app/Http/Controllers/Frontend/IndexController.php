<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Section;
use App\Models\Partner;
use App\Models\Service;
use App\Models\Banner;
use App\Models\PageManagement;
use GuzzleHttp\Client;

class IndexController extends Controller
{
    public function index()
    {

       // $agent = Agent::where(['status' => 1])->get();
       $agent = array();
        $banner = Banner::where(['status' => 1])->first();
        $meta_home = PageManagement::where(['slug' => 'Home', 'status' => 1])->get();

        return view('frontend.index', compact( 'agent', 'banner', 'meta_home'));
    }

    
}
