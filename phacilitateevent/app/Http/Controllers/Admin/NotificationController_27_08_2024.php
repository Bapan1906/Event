<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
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

        // Pass customers data to the view
        return view('admin.notifications.qr', ['customers' => $customers]);
    }

    public function sendEmail(Request $request)
    {
        // Retrieve data from the request
        $qrData = $request->input('qrData');
        $customerId = $request->input('customerId');
    
        // Retrieve customer data from $customerId
        $customer = Customer::where('qr_id', $customerId)->first();
        
        if (!$customer) {
            return response()->json(['message' => 'Customer not found'], 404);
        }
    
        $customerEmail = $customer->email;
        $customerName = $customer->full_name;
    
        // Send email with QR image attached
        Mail::to($customerEmail)->send(new QRCodeEmail($qrData, $customerName));
    
        return response()->json(['message' => 'Email sent successfully']);
    }
    

}
