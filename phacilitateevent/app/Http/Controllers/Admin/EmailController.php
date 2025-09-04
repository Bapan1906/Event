<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use App\Models\Event;
use App\Models\Category;
use App\Models\Customer;
use App\Mail\CustomerEmail;


class EmailController extends Controller
{
    public function emailDisp(Request $request)
    {
        //$data = session()->all();
        //echo '<pre>'; print_r($data);

        $pageHeader = "Email Management";
        $data = session()->all();

        //echo '<pre>'; print_r($data);
        if (session()->has('event_id')) {
            $events = null;
            $eventId = session('event_id');
            $customers = Customer::where('status', 1)->where('event_id', $eventId)->get();
        
        }else{
        
            $eventId = null;
            $events = Event::where('event_status', 1)->get();
            $customers = Customer::where('status', 1)->get();
        }
        $categories = Category::where('status', 1)->get();
        // dd($customers);
        
        return view('admin.email_manage.add_email', compact('pageHeader', 'events', 'eventId', 'categories', 'customers'));
    }

    public function sendEmail(Request $request)
    {
        $customerId = $request->input('customerId');
        $mailBody = $request->input('mailBody');
        $mail_subject = $request->input('mail_subject');
        $event_id = $request->input('event_id');
        $category_id = $request->input('category_id');


        
    
        // Retrieve customer data from $customerId
        $eventOne = Event::where('event_id', $event_id)->first();
        $customer = Customer::where('id', $customerId)->first();

        if(is_null($customer)) {
            return response()->json(['message' => 'Customer not found'], 404);
        }
        else
        {
            $customerEmail = $customer->email;
            $customerName = $customer->full_name;
            $customerAmount = $customer->amount;

            $eventName = $eventOne->event_name;
            //$eventAddress = $eventOne->event_address;
            
            if($eventOne->event_start_date <= $eventOne->event_end_date)
            {
                $event_end_date = $eventOne->event_end_date;   
            }
            else{
                $event_end_date = $eventOne->event_start_date;
            }

            $replace = [
                '[EVENT_NAME]' => $eventName,
                '[AMOUNT]' => $customerAmount,
                '[ADDRESS]' => $eventOne->event_address,
                '[EVENT_START_DATE]' => date("jS F", strtotime($eventOne->event_start_date)),
                '[EVENT_END_DATE]' => date("jS F", strtotime($event_end_date)),
                '[YEAR]' => date('Y'),
            ];
            $newMailBody = str_replace(array_keys($replace), $replace, $mailBody);

            
            //return response()->json(['message' => $newMailBody]);
            //exit();
            
            Mail::to($customerEmail)->cc('neonate.tanmoy@gmail.com')->send(new CustomerEmail($customerName, $newMailBody, $mail_subject, $eventName));

            return response()->json(['message' => 'Email sent successfully']);
        }
    }

    public function fetchEmail(Request $request)
    {
        $cat_id = $request->input('cat_id');
        $event_id = $request->input('event_id');

        $customers = Customer::where('status', 1)
                                ->where('category_id', $cat_id)
                                ->where('event_id', $event_id)
                                ->get();
        $disp = '';
        $disp.='<div class="col" style="background-color:#FFF; padding:5px 2px 2px 5px;">';
        $disp.='<table class="table datatable hover" id="list-table-page22">';
        $disp.='<thead>
                        <tr>
                          <th><input type="checkbox" name="checkAll" id="checkAll" onclick="chip();"></th>
                          <th scope="col">Customer name</th>
                          <th scope="col">Email</th>
                         
                        </tr>
                      </thead>
                      <tbody>';
        if($customers->isNotEmpty())
        {
            foreach($customers as $cust)
            {
                $disp.='<tr>';
                    $disp.='<td><input type="checkbox" name="all_user[]" value="'.$cust->id.'"></td>';
                    $disp.='<td>'.ucfirst($cust->full_name).'</td>';
                    $disp.='<td>'.$cust->email.'</td>';
                $disp.='</tr>';
            }
        }
        else
        {
            $disp.='<tr><td colspan="3">No record Found</td></tr>';
        }
        $disp.='</tbody>';
        $disp.='</table>';
        $disp.='</div>';
        $disp.='<br/> &nbsp;
                        <button type="button" class="btn btn-success" onclick="mailPop();">Submit</button>';

        
        echo $disp;
    }
    
    /*
    public function emailFacilityAdd(Request $request)
    {
        $pageHeader = "Add Email";
        $data = session()->all();

        return view('admin.email_manage.add_email', compact('pageHeader')); // Pass the categories to the view
    }

    public function store(Request $request)
    {
        $validateData = $request->validate([
                'event_name' => 'required',
                'event_details' => 'required',
                'event_image' => 'nullable|file|mimes:jpeg,png,jpg|max:2048'
            ], [
                'event_name.required' => 'Please Enter Event Name',
                'event_details.required' => 'Please Enter Event Details',
            ]);
        $event = new Event();

        if($request->file('event_image') !='')
        {
            $filename = time() . "." . $request->file('event_image')->getClientOriginalExtension();
            $path = public_path() . '/storage/uploads/events';
            if (!File::exists($path)) {
                File::makeDirectory($path, 0777, true, true);
            }

            $request->file('event_image')->move($path, $filename);
        
            $event->event_name = $request->input('event_name');
            $event->event_details = $request->input('event_details');
            $event->event_image = $filename;
            $event->save();
        }
        else
        {
            $event->event_name = $request->input('event_name');
            $event->event_details = $request->input('event_details');
            $event->save();
        }

        return redirect()->route('event.index')->with('message', 'Event added successfully');

    }

    public function edit($event_id)
    {
        $pageHeader = "Edit Event";
        $eventOne = Event::findOrFail($event_id);
        //echo '<pre>'; print_r($eventOne); exit();

        return view('admin.event.edit_event', compact('pageHeader', 'eventOne'));
    }

    public function update(Request $request, $event_id)
    {
        $validateData = $request->validate([
                'event_name' => 'required',
                'event_details' => 'required',
                'event_iamge' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
            ], [
                'event_name.required' => 'Please Enter Event Name',
                'event_details.required' => 'Please Enter Event Details',
            ]);

        $event = Event::findOrFail($event_id);
        $event->event_name = $request->input('event_name');
        $event->event_details = $request->input('event_details');

        if($request->hasfile('event_image'))
        {
            $filename = time() . "." . $request->file('event_image')->getClientOriginalExtension();
            $path = public_path() . '/storage/uploads/events';
            
            $request->file('event_image')->move($path, $filename);
            
            $event->event_image = $filename;
        }
        
        $event->save();
    
        return redirect()->route('event.index')->with('message', 'Event updated successfully');
    }
    
    public function delete($event_id)
    {
        $event = Event::findOrFail($event_id);
        $event->is_delete = 1;
        $event->save();
        return redirect()->route('event.index')->with('message', 'Event deleted successfully');
    }

    public function eventStatus(Request $request)
    {
        $status = $request->input('stat');
        $eventId = $request->input('eventId');
        //echo $status; exit();
        $event = Event::findOrFail($eventId);
        $event->event_status = $status;
        $event->save();
        return 1;
    }
    */
    


    
}
