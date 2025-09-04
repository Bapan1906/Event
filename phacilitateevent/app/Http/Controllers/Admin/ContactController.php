<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Contact;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\UserEmail;
use App\Mail\AdminEmail;

class ContactController extends Controller
{
    public function add(Request $request)
    {
        $data = new Contact();
        $data->name = $request->name;
        $data->email = $request->email;
        $data->phone_number = $request->phone_number;
        $data->message = $request->message;
        $data->save();

        $data['mail_subject'] = "Thank You For Contacting Us";
        $data['type'] = "contact";
        $data['content'] = "Thank you for getting in touch! We appreciate you contacting us.";
        Mail::send(new UserEmail($data));

        $data['mail_subject_admin'] = " Contact Form successfully Received";
        $data['content_admin'] = "Someone contacted in INSTABEAUTY.  Please check below contact details.";
        Mail::send(new AdminEmail($data));

        session()->flash('message', 'Thank you for getting in touch! We appreciate you contacting us.');
        return redirect('/');
    }

    public function list()
    {
        $data = DB::table('contacts')->get();
        return view('admin.contact.list', compact('data'));
    }

    public function delete($id)
    {
        $data = DB::table('contacts')->find($id);
        if ($data) {
            $data = DB::table('contacts')->delete($id);
            session()->flash('message', 'Contact successfully Deleted.');
            return redirect('/connect/contact/list');
        }
    }
}
