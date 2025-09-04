<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Models\Role; 

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Exception;



class RoleController extends Controller
{
    public function index()
    {
       
        $pageHeader = "Role MANAGEMENT";
        
        return view('admin.role.add', compact('pageHeader'));
    }

    // public function add(Request $request)
    // {
    //     // dd('hii!!!!!... i am here...');

    //     $eventId = session('event_id', 0);

    //     $validateData = $request->validate([
    //         'name' => 'required|string|max:255',

    //         Rule::unique('roles', 'title'),
    //     ], 
        
    //     [
    //         'name.required' => 'Please Enter Name',
    //         'name.unique'   => 'Data already exists in the database.',
    //     ]);

    //     $role = new Role();
    //     $role->title = $request->name;

    //     if (session()->has('event_id')) {
    //         $role->event_id = session('event_id');
    //     }

    //     $role->save();



    //     session()->flash('message', 'Role successfully Created.');
       
    //     return redirect('/connect/role/list');
    // }

    public function add(Request $request)
    {

        // NOT Allows same role name in multiple events.

        // $eventId = session('event_id', 0); // Default to 0 if session('event_id') is not set
        // $validatedData = $request->validate([
        //     'name' => [
        //         'required',
        //         'string',
        //         'max:255',
        //         Rule::unique('roles', 'title'), // Enforce unique title across all event_id
        //     ],
        // ], [
        //     'name.required' => 'Please Enter Name',
        //     'name.unique' => 'Data already exists in the database.', // Custom message
        // ]);

        // Allows same role name in multiple events.
        $eventId = session('event_id', 0);

            $validatedData = $request->validate([
                'name' => [
                    'required',
                    'string',
                    'max:255',
                    Rule::unique('roles', 'title')->where(function ($query) use ($eventId) {
                        return $query->where('event_id', $eventId);
                    }),
                ],
            ], [
                'name.required' => 'Please Enter Name',
                'name.unique' => 'This Role already exists for this event.',
            ]);


        $role = new Role();
        $role->title = $request->name;
        $role->event_id = $eventId;
        $role->save();

        session()->flash('message', 'Role successfully created.');
        return redirect('/connect/role/list');
    
    }

    public function list()
    {   
        // Logged-in as Super Admin
        if(session('role_id') == 1 && session('event_id') == 0){
            // Show all roles EXCEPT Super Admin (id = 1)
            $data = Role::where('id', '!=', 1)->get();
        }
        // Event-specific admin
        elseif (session()->has('event_id')) {
            $data = Role::where('event_id', session('event_id'))->get();
          
        }else{
            $data = Role::where('id', '!=', 1)->where('event_id', 0)->get();
        }
    
        $pageHeader = "Role Management";

        // dd($data);
        return view('admin.role.list', compact('data', 'pageHeader'));
    }
   
    public function delete($id)
    {
        $data = Role::find($id);
        // dd($data);
        if ($data) {
            $data->delete();
            session()->flash('message', 'Role successfully Deleted.');
            return redirect('/connect/role/list');
        }
    }

    public function edit($id)
    {
        $role = $data = Role::where('id', $id)
                        ->first();
        // dd($role);
        
        //echo '<pre>'; print_r($role); die;
        return view('admin.role.edit', compact('role'));
    }

    public function update(Request $request, $id)
    {

        // dd('kkk');
        // Validate the incoming request data
        $request->validate([
            'name' => 'required|string|max:255',
        ]);
       // echo $id;
      
    
      
        $role = Role::findOrFail($id);
       
        $role->title = $request->name;
       
    
        // Save the role changes
        $role->save();
    
        

        
    
        session()->flash('message', 'Role successfully updated.');
    
        return redirect('/connect/role/list');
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

  

   


    // public function show($id, Request $request)
    // {
    //     $user = User::find($id);

    //     if (!$user) {
    //         return redirect()->back()->with('error', 'User not found');
    //     }

    //     $startMonth = $request->input('start_month');
    //     $startYear = $request->input('start_year');
    //     $endMonth = $request->input('end_month');
    //     $endYear = $request->input('end_year');
    //     $bookings = Booking::where('agent_id', $id)->get();

    //     if ($bookings->isEmpty()) {
    //         return redirect()->back()->with('error', 'No bookings found for the agent');
    //     }

    //     $agentName = $user->name;
    //     $agentID = $user->employeeID;
    //     $bookingDetails = [];
    //     $customerPaymentData = [];

    //     foreach ($bookings as $booking) {
        
    //         $customer = Customer::find($booking->customer_id);

    //         $bookingTransactionDetail = BookingTransactionDetail::where('booking_id', $booking->id)->first();

    //         $installmentTransactionDetails = InstallmentTransactionDetail::where('booking_id', $booking->id)
    //             ->where('status', 'paid')
    //             ->get();
        
    //         $prebookingDetails = PrebookingDetail::where('customer_id', $booking->customer_id)->first();
    //         $lockingAmount = $prebookingDetails ? $prebookingDetails->locking_amount : 0;

    //         $commissionAmount = SellerAgentCommisionDetail::where('booking_id', $booking->id)
    //             ->sum('commission_amount');

    //         $bookingDate = strtotime($booking->created_at);
    //         $startTimestamp = strtotime("$startYear-$startMonth-01");
    //         $endTimestamp = strtotime("last day of $endYear-$endMonth");

    //         // Check if booking date is within the specified range
    //         if ($startTimestamp <= $bookingDate && $bookingDate <= $endTimestamp) {
    //             $bookingDetails[] = [
    //                 'booking' => $booking,
    //                 'customer' => $customer,
    //                 'bookingTransactionDetail' => $bookingTransactionDetail,
    //                 'installmentTransactionDetails' => $installmentTransactionDetails,
    //                 'totalCommissionAmount' => $commissionAmount,
    //             ];

    //             $payments = [
    //                 [
    //                     'payment_date' => $prebookingDetails->created_at, 
    //                     'category' => 'Locking Amount',
    //                     'amount' => $lockingAmount,
    //                 ],
    //                 [
    //                     'payment_date' => $bookingTransactionDetail->created_at, 
    //                     'category' => 'Booking Amount',
    //                     'amount' => $bookingTransactionDetail->booking_amount,
    //                 ],
    //             ];

    //             foreach ($installmentTransactionDetails as $installment) {
    //                 $payments[] = [
    //                     'payment_date' => $installment->payment_update_date, 
    //                     'category' => 'EMI',
    //                     'amount' => $installment->installment_amount,
    //                 ];
    //             }

    //             $customerPaymentData[] = [
    //                 'customer_name' => $customer->full_name,
    //                 'customer_id' => $customer->id,
    //                 'booking_id' => $booking->id,
    //                 'payments' => $payments,
    //             ];
    //         }
    //     }

    //     $flattenedPayments = [];
    //     foreach ($customerPaymentData as $paymentData) {
    //         foreach ($paymentData['payments'] as $payment) {
    //             $flattenedPayments[] = array_merge(['customer_name' => $paymentData['customer_name'], 'booking_id' => $paymentData['booking_id'],'customer_id' => $paymentData['customer_id']], $payment);
    //         }
    //     }

    //     // Filter payments based on the date range
    //     $filteredPayments = array_filter($flattenedPayments, function ($payment) use ($startMonth, $startYear, $endMonth, $endYear) {
    //         $paymentDate = strtotime($payment['payment_date']);
    //         $startTimestamp = strtotime("$startYear-$startMonth-01");
    //         $endTimestamp = strtotime("last day of $endYear-$endMonth");

        
    //         return $startTimestamp <= $paymentDate && $paymentDate <= $endTimestamp;
    //     });

    //     usort($filteredPayments, function ($a, $b) {
    //         return strcmp($a['payment_date'], $b['payment_date']) ?: strcmp($a['category'], $b['category']);
    //     });

    //     return view('admin.user.voucher', compact('user', 'agentName', 'agentID', 'bookingDetails', 'filteredPayments', 'startMonth', 'startYear', 'endMonth', 'endYear'));
    // }
}