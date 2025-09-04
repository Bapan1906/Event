<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\Customer;
use App\Models\Event;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use App\Mail\QRCodeEmail;


class NotificationController extends Controller
{
    public function index()
    {
        $notifications = Notification::with('agent')->where('is_read', false)->get();
        return view('admin.notifications.index', compact('notifications'));
    }

    public function markAsRead(Notification $notification)
    {
        $notification->update(['is_read' => true]);
        return response()->json(['message' => 'Notification marked as read.']);
    }
    public function QR()
    {
        // Fetch customers with status 1
        $customers = Customer::where('status', 1)->get();

        $events = Event::where('event_status', 1)->get();
        $categories = Category::where('status', 1)->get();

        // Pass customers data to the view
        return view('admin.notifications.qr', ['customers' => $customers, 'events' => $events, 'categories'=>$categories]);
    }

    public function fetchCustomer(Request $request)
    {
        $eventId = $request->input('event_id');
        $categoryId = $request->input('category_id');

        $customers = Customer::where('event_id', $eventId)
                                ->where('category_id', $categoryId)
                                ->where('is_delete', 0)
                                ->get();
        //echo '<pre>'; print_r($customers); 
        $show = '';
        if($customers->isNotEmpty())
        {
            $show.= '<table class="table datatable table-hover">';
            $show.= '<thead>
                      <tr>
                        <th scope="col"><input type="checkbox" id="checkAll" onclick="checkMagic();"></th>
                        <th scope="col">Customer Name</th>
                        <th scope="col">Phone</th>
                        <th scope="col">Email</th>
                        <th scope="col">QR Code</th>
                        <th scope="col">Download</th>
                      </tr>
                    </thead>
                    <tbody>';
            foreach ($customers as $cust) {
                
                $show.= '<tr>';
                $show.= '<td><input type="checkbox" class="checkItem" id="cust_id" name="cust_id[]" value='.$cust->qr_id.'></td>';
                $show.= '<td>'.$cust->full_name.'</td>';
                $show.= '<td>'.$cust->phone_no.'</td>';
                $show.= '<td>'.$cust->email.'</td>';
                if($cust->qr_code!='')
                {
                    $show.= '<td><a href="javascript:void(0);" title="QR Code Generated"><i class="fa fa-check" aria-hidden="true"></i></a></td>';
                    $show.= '<td><a href="javascript:void(0);"><i class="fa fa-download" aria-hidden="true" onclick="downloadQRCode('.$cust->id.');"></i></a></td>';
                }
                else{
                    $show.= '<td>N/A</td>';   
                    $show.= '<td>&nbsp;</td>';
                }
                
                $show.= '</tr>';
            }
            $show.= '</tbody>';
            $show.= '</table>';
        }
        else
        {
            $show.='No record found';
        }

        echo $show;
    }

    public function QRSave(Request $request)
    {
        $qrData = $request->input('qrData');
        $customerQRId = $request->input('customerId');

        //$cust = Customer::findOrFail($customerQRId);
        /*
        $chkQR = DB::table('customers')
                        ->where('qr_id', $customerQRId)
                        ->first();
        if(!empty($chkQR->qr_code))
        {
            echo '';
        }
        else
        {
            */
            
            $cust = Customer::where('qr_id', $customerQRId)->firstOrFail();
            $cust->qr_code = $qrData;
            $cust->save();
            
            echo 'QR Code save successfully';
            
        //}
        
    }

    public function sendEmail(Request $request)
    {
        // Retrieve data from the request
        
        $customerQRId = $request->input('customerId');
        $oldMailBody = $request->input('mailBody');

        // Retrieve customer data from $customerId
        $customer = Customer::where('qr_id', $customerQRId)->first();

        $categories = Category::where('id', $customer->category_id)->first();

        $category_name = $categories->category_name;

        $user = User::where('name', 'admin')->first();
        
        if(is_null($customer)) {
            return response()->json(['message' => 'Customer not found'], 404);
        }

        $replace = [
                '[REG_NO]' => $customer->reg_id,
            ];
        $mailBody = str_replace(array_keys($replace), $replace, $oldMailBody);
        

        $customerEmail = $customer->email;
        $customerName = $customer->full_name;
        $qrData = $customer->qr_code;
        $adminEmail = $user->email;

        //$htmlBody = array();          
        /*
        $htmlBody = [
            'full_name' => $customerName,
            'email' => $customerEmail,
        ];
        */        
        // Send email with QR image attached
        //Mail::to($customerEmail)->send(new QRCodeEmail($qrData, $customerName));

        //Mail::to($customerEmail)->cc($adminEmail)->send(new QRCodeEmail($qrData, $customerName, $customerEmail, $category_name));

        Mail::to($customerEmail)->cc('neonate.tanmoy@gmail.com')->send(new QRCodeEmail($qrData, $customerName, $mailBody));

        
    
        return response()->json(['message' => 'Email sent successfully']);
        //return redirect()->route('admin.qr')->with('message', 'Event added successfully');
        
    }

}
