<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Banner;
use Illuminate\Support\Facades\File;

class BannerController extends Controller
{
    public function index() 
    {
        $pageHeader = "Banner MANAGEMENT";
        return view('admin.banner.add', compact('pageHeader'));
    }

    public function add(Request $request)
    {
        if ($request->file('banner_image')) {
            $filename =  time() . "." . $request->file('banner_image')->getClientOriginalExtension();

            $path = public_path() . '/storage/uploads/banner';
            if (!File::exists($path)) {
                File::makeDirectory($path, 0777, true, true);
            }

            $request->file('banner_image')->move($path, $filename);
        } else {
            $filename = null;
        }

        $data = new Banner();
        $data->title = $request->title;
        $data->banner_image = $filename;
        $data->button_link = $request->button_link;
        $data->status = $request->status;
        $data->save();

        session()->flash('message', 'Banner successfully Created.');
        return redirect('/connect/banner/list');
    }

    public function list()
    {
        $data = DB::table('banners')->get();
        //dd($data);
        $pageHeader = "Banner MANAGEMENT";
        return view('admin.banner.list', compact('data', 'pageHeader'));
    }

    public function edit(Request $request, $id)
    {
        $banner = DB::table('banners')->find($id);
        //dd($data);
        $pageHeader = "Banner MANAGEMENT";
        return view('admin.banner.edit', compact('banner', 'pageHeader'));
    }

    public function update(Request $request, $id)
    {
        if ($id) {
            // Fetch Data
            $data2 = Banner::find($id);

            if ($request->file('banner_image')) {
                $filename =  time() . "." . $request->file('banner_image')->getClientOriginalExtension();
                $path = public_path() . '/storage/uploads/banner';
                $request->file('banner_image')->move($path, $filename);
            } else {
                $filename = $data2->banner_image;
            }
        } else {
            $data2 = new Banner();
            if ($request->file('banner_image')) {
                $filename =  time() . "." . $request->file('banner_image')->getClientOriginalExtension();
                $path = public_path() . '/storage/uploads/banner';
                $request->file('banner_image')->move($path, $filename);
            }
        }
        $insertData = [
            'title'     => $request->input('title'),
            'banner_image'    => $filename,
            'button_link' => $request->input('button_link'),
            'status'         => $request->input('status'),
            'updated_at'     => date('Y-m-d H:i:s'),
        ];
        //dd($insertData);
        $affected = DB::table('banners')->where('id', $id)->update($insertData);
        session()->flash('message', 'Banner successfully updated.');
        $pageHeader = "Banner MANAGEMENT";
        return redirect('/connect/banner/list');
    }

    public function delete($id)
    {
        $data = DB::table('banners')->find($id);
        if ($data) {
            $data = DB::table('banners')->delete($id);
            session()->flash('message', 'Banner successfully Deleted.');
            return redirect('/connect/banner/list');
        }
    }

    public function changeStatus($banner_id)
    {
        $banner = Banner::find($banner_id);
        $banner->status = $banner->status ? 0 : 1;
        $banner->save();
        session()->flash('message', 'Banner Status Changed Successfully.');
        return redirect('/connect/banner/list');

     }
}
