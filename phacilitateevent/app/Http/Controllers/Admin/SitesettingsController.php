<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\File;

class SitesettingsController extends Controller
{
    public function index()
    {
        $data = SiteSetting::first();
        $pageHeader = "Site Setting MANAGEMENT";

        return view('admin.site_settings.index', compact('data', 'pageHeader'));
    }

    public function edit(Request $request)
    {
        $data = SiteSetting::first();
        
        if ($request->file('sitelogo')) {
            $path = public_path() . '/storage/uploads';
            if (!File::exists($path)) {
                File::makeDirectory($path, 0777, true, true);
            }
            
            // Generate a unique filename
            $filename = 'logo_' . time() . '.' . $request->file('sitelogo')->getClientOriginalExtension();
            
            // Move the uploaded file to the designated path
            $request->file('sitelogo')->move($path, $filename);
            
            // Delete the old logo file if it exists
            if ($data->sitelogo && File::exists($path . '/' . $data->sitelogo)) {
                File::delete($path . '/' . $data->sitelogo);
            }
        } else {
            $filename = $data->sitelogo;
        }
    
        SiteSetting::updateOrCreate(
            ['admin_email' => $request->admin_email, 'id' => 1],
            [
                'id' => 1,
                'sitename' => $request->sitename,
                'sitelogo' => $filename,
                'admin_phone' => $request->admin_phone,
                'admin_email' => $request->admin_email
            ]
        );
    
        return redirect()->route('sitesettings.index');
    }
}    
