<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Beautician;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ContentController extends Controller
{
    public function index()
    {
        dd('I am here');
        $pageHeader = "Dashboard";
        return view('admin.dashboard', compact('pageHeader'));
    }

    public function logo(Request $request)
    {
        return view('logo-form');
    }

    public function upload(Request $request)
    {
        $filename = 'logo' . "." . $request->file('image')->getClientOriginalExtension();
        echo $filename ;
        echo $request->file('image')->storeAs('public/uploads',$filename);
    }

    public function edit($id, Request $request)
    {
        $data = DB::table('mobilehomeservice')->find($id);
        if(is_null($data)){
            return null ;
        }
        else{
           $data->title = $request['title'];
           $data->image = $request['image'];
           $data->description = $request['description'];
           $date->save();
           return $data;
        }
    }

    public function edit2($id, Request $request)
    {
        $data = DB::table('aesthetic_clinic_services')->find($id);
        if(is_null($data)){
        return null ;
        }
        else{
           $data->title = $request['title'];
           $data->image = $request['image'];
           $data->description = $request['description'];
           $date->save();
           return $data;
        }
    }

    public function edit3($id, Request $request)
    {
        $data = DB::table('mobilehomeservice')->find($id);
        if(is_null($data)){
            return null ;
        }
        else{
           $data->title = $request['title'];
           $data->image = $request['image'];
           $data->description = $request['description'];
           $date->save();
           return $data;
        }
    }

    public function edit4($id, Request $request)
    {
        $data = DB::table('mobilehomeservice')->find($id);
        if(is_null($data)){
            return null ;
        }
        else{
           $data->title = $request['title'];
           $data->image = $request['image'];
           $data->description = $request['description'];
           $date->save();
           return $data;
        }
    }

    public function edit5($id, Request $request)
    {
        $data = DB::table('mobilehomeservice')->find($id);
        if(is_null($data)){
            return null ;
        }
        else{
           $data->title = $request['title'];
           $data->image = $request['image'];
           $data->description = $request['description'];
           $date->save();
           return $data;
        }
    }
}
