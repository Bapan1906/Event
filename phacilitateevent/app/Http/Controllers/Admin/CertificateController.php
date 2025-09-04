<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Models\Role; 
use App\Models\Event; 
use App\Models\Certificate; 

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Exception;



class CertificateController extends Controller
{
    public function add()
    {
       
        $pageHeader = "Certificate MANAGEMENT";

        

        $events = Event::where('event_status', 1)
        ->where('is_delete', 0)
        ->get();
        
        
        return view('admin.certificate.add', compact('pageHeader', 'events'));
    }

    public function save(Request $request)
    {
        // dd('hii!!!!!... i am here...'); signature_position        
        $validateData = $request->validate([
            'event_id' => 'required',
            'name' => 'required|string|max:255',
            'title' => 'required',
            'signature_name' => 'required',
            'signature_position' => 'required',
            'body_header' => 'required',
            'body' => 'required',
            'address' => 'required',
            'certificate_image' =>  'required|file|mimes:jpeg,png,jpg|max:2048'
        ], [
            'event_id.required'             => 'Please Select Event',
            'name.required'                 => 'Please Enter Name',
            'title.required'                => 'Please Enter Title',
            'signature_name.required'       => 'Please Enter Signature Name',
            'signature_position.required'   => 'Please Enter Signature Position',
            'body_header.required'          => 'Please Enter Body Header',
            'body.required'                 => 'Please Enter Body',
            'address.required'              => 'Please Enter Address',
            'certificate_image.required'    => 'Please Choose An Image',
        ]);

        $certificate = new Certificate();


        $filename = time() . "." . $request->file('certificate_image')->getClientOriginalExtension();
        $path = public_path() . '/eventcode/template';
        if (!File::exists($path)) {
            File::makeDirectory($path, 0777, true, true);
        }

        $request->file('certificate_image')->move($path, $filename);

        $certificate->event_id = $request->event_id;
        $certificate->name = $request->name;
        $certificate->title = $request->title;
        $certificate->signature_name = $request->signature_name;
        $certificate->signature_position = $request->signature_position;
        $certificate->body_header = $request->body_header;
        $certificate->body = $request->body;
        $certificate->address = $request->address;
        $certificate->certificate_image = $filename;

        

        // dd($certificate);
        $certificate->save();



        session()->flash('message', 'Certificate successfully Created.');
       
        return redirect('/connect/certificate/list');
    }

    public function list()
    {
        if (session()->has('event_id')) {
            $data = Certificate::where('event_id', session('event_id'))->where('is_deleted', '0')->get();
          
        }else{

            $data = Certificate::where('is_deleted', '0')->get();
        }
    
        $pageHeader = "Certificate Management";

       
        // dd($data);
        
        return view('admin.certificate.list', compact('data', 'pageHeader'));
    }
   
    public function delete($id)
    {
        // dd('hiiikk');
        $certificate = Certificate::findOrFail($id);
        $certificate->is_deleted = '1';
        $certificate->save();
        return redirect()->route('certificate.list')->with('message', 'Certificate deleted successfully');
    }

    public function edit($id)
    {

        $events = Event::where('event_status', 1)
        ->where('is_delete', 0)
        ->get();

        $certificate = Certificate::where('id', $id)
                        ->first();
        // dd($certificate);
        
        
        return view('admin.certificate.edit', compact('certificate', 'events'));
    }

    public function update(Request $request, $id)
    {

        // dd($request->address);
        // Validate the incoming request data
        $validateData = $request->validate([
            'event_id' => 'required',
            'name' => 'required|string|max:255',
            'title' => 'required',
            'signature_name' => 'required',
            'signature_position' => 'required',
            'body_header' => 'required',
            'body' => 'required',
            'address' => 'required',
            'certificate_image' =>  'nullable|file|mimes:jpeg,png,jpg|max:2048'
        ], [
            'event_id.required'         => 'Please Select Event',
            'name.required'             => 'Please Enter Name',
            'title.required'            => 'Please Enter Title',
            'signature_name.required'   => 'Please Enter Signature Name',
            'signature_position.required' => 'Please Enter Signature Position',
            'body_header.required'      => 'Please Enter Body Header',
            'body.required'             => 'Please Enter Body',
            'address.required'          => 'Please Enter Address',
        ]);
       // echo $id;
      
    
      
        $certificate = Certificate::findOrFail($id);
       
        $certificate->event_id = $request->event_id;
        $certificate->name = $request->name;
        $certificate->title = $request->title;
        $certificate->signature_name = $request->signature_name;
        $certificate->signature_position = $request->signature_position;
        $certificate->body_header = $request->body_header;
        $certificate->body = $request->body;
        $certificate->address = $request->address;

        if($request->hasfile('certificate_image'))
        {
            $filename = time() . "." . $request->file('certificate_image')->getClientOriginalExtension();
            $path = public_path() . '/eventcode/template';
            
            $request->file('certificate_image')->move($path, $filename);
            
            $certificate->certificate_image = $filename;
        }

        // dd($certificate);
        $certificate->save();
    
        

        
    
        session()->flash('message', 'Certificate successfully updated.');
    
        return redirect('/connect/certificate/list');
    }

    public function toggleStatus(Request $request)
    {
        $cert_id = $request->input('cert_id');
        $certificate = Certificate::find($cert_id);

        if (!$certificate) {
            return response()->json(['status' => false]);
        }

        // Toggle the status
        if($certificate->status == '1'){
            $certificate->status = '0';
            $status = '0';
        }else {
            $certificate->status = '1';
            $status = '1';
        }
       
        $certificate->save();

        return response()->json(['status' => $status]);
    }


    // public function changeStatus($user_id)
    // {
    //     // dd("hi");
    //     $user = UserDetail::find($user_id);
    //     $user->status = $user->status ? 0 : 1;
    //     $user->save();
    //     session()->flash('message', 'UserDetail Status Changed Successfully.');
    //     return redirect('/connect/user/list');
    // }

  
}