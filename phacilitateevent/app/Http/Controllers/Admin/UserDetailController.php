<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Models\Event; 
use App\Models\Role; 
use App\Models\User; 
use App\Models\UserDetail;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Exception;
use App\Mail\NewUserMail; 
use App\Models\SellerAgentCommisionDetail;
use App\Models\Booking;
use App\Models\BookingTransactionDetail;
use App\Models\InstallmentTransactionDetail;
use App\Models\Customer;
use App\Models\PrebookingDetail;
class UserDetailController extends Controller
{
    // public function index()
    // {
    //     $page = DB::table('users')->get();
    //     $pageHeader = "UserDetail MANAGEMENT";

        

    //     if (session()->has('event_id')) {
    //         $eventId = session('event_id');
    //         $allRoles = Role::where('event_id', session('event_id'))->get();
            
    //       }else{
    //         $allRoles = Role::where('id', '!=', 1)->where('event_id', 0)->get();
    //       }

    //     $events = Event::where('is_delete', 0)->where('event_status', 1)->get();

    //     // dd($events);
        
    //     return view('admin.user.add', compact('page', 'pageHeader', 'allRoles', 'events'));
    // }
    
    public function index()
    {
        $page = DB::table('users')->get();
        $pageHeader = "UserDetail MANAGEMENT";

        if (session()->has('event_id')) {
            $eventId = session('event_id');

            if ($eventId == 0) {
                // Super Admin: show all roles except Super Admin
                $allRoles = Role::all();
            } else {
                // Event Admin: show roles only for that event
                $allRoles = Role::where('event_id', $eventId)->get();
            }
        } else {
            // Fallback: global roles only
            $allRoles = Role::all();
        }

        // Fetch all events (for dropdown)
        $events = Event::where('is_delete', 0)
                    ->where('event_status', 1)
                    ->get();

        return view('admin.user.add', compact('page', 'pageHeader', 'allRoles', 'events'));
    }


    public function add(Request $request)
    {
        $validateData = $request->validate([
                'event_id' => 'required',
                'role_id' => 'required',
                'name' => 'required',
                'email' => 'required|email|unique:users,email',
                'phone_number' => 'required|numeric|unique:users,phone_number',
                'address'   => 'required',
                'document_type' => 'required',
                'document_url' => 'required|file|mimes:jpeg,png,jpg,pdf|max:2048'
            ], [
                'event_id.required' => 'Please select Event',
                'role_id.required' => 'Please select Role',
                'name.required' => 'Please Enter Name',
                'email.required' => 'Please Enter Email',
                'phone_number.required' => 'Please Enter Phone',
                'address.required' => 'Please Enter Address',
                'document_type.required' => 'Document Type Required',
            ]);



        // Check if an admin already exists for the selected event
        if ($request->is_admin) {
            $existingAdmin = User::where('event_id', $request->event_id)
                                ->where('is_admin', 1)
                                ->first();

            if ($existingAdmin) {
                return back()
                    ->withInput()
                    ->withErrors(['is_admin' => 'Admin is already assigned for this event... please remove it first.']);
            }
        }

        //dd($request);
        $filename = time() . "." . $request->file('document_url')->getClientOriginalExtension();
        $path = public_path() . '/storage/uploads/user';
        if (!File::exists($path)) {
            File::makeDirectory($path, 0777, true, true);
        }

        $request->file('document_url')->move($path, $filename);

        $user = new User();
        $rand = self::randomPassword(); // Assuming this generates a unique value
        $user->name = $request->name;
        //$user->role_id = $request->name; // Is this assignment correct?
        $user->role_id = $request->role_id;
        $user->event_id = $request->event_id;
        $user->is_admin = $request->has('is_admin') ? "1" : "0";
        $user->email = $request->email;
        $user->phone_number = $request->phone_number;
        $user->status = $request->status;
        $user->password = Hash::make($user->phone_number);
        $user->employeeID = 'EV' . $rand;
        // dd($user);
        $user->save();

        $data = new UserDetail();
        $data->document_url = $filename;
        $data->document_type = $request->document_type;
        $data->user_key = $user->employeeID;
        $data->address = $request->address;

        $data->save();
        $userName = $request->name;
        // Mail::to($user->email)->send(new NewUserMail(['userName' => $userName]));
        session()->flash('message', 'UserDetail successfully Created.');
        // dd($data);
        return redirect('/connect/user/list');
    }

    public function list()
    {
        $data = User::join('user_details', 'users.employeeID', '=', 'user_details.user_key')
            ->join('roles', 'users.role_id', '=', 'roles.id')
            ->where('users.id', '!=', 1)
            ->get(['users.*', 'user_details.address', 'roles.title']);
    
        $pageHeader = "UserDetail Management";
        
        return view('admin.user.list', compact('data', 'pageHeader'));
    }
   
    public function delete($id)
    {
        $data = DB::table('users')->find($id);
        if ($data) {
            $data = DB::table('users')->delete($id);
            session()->flash('message', 'users successfully Deleted.');
            return redirect('/connect/user/list');
        }
    }

    // public function edit($id)
    // {
    //     $user = $data = User::select('users.*','user_details.document_url','user_details.document_type','user_details.address')
    //                     ->join('user_details', 'users.employeeID', '=', 'user_details.user_key')
    //                     ->where('users.id', $id)
    //                     ->first();
                        
    //     if (session()->has('event_id')) {
    //         $eventId = session('event_id');
    //         $allRoles = Role::where('event_id', session('event_id'))->get();
            
    //         }else{
    //         $allRoles = Role::where('id', '!=', 1)->where('event_id', 0)->get();
    //         }

    //     $events = Event::where('is_delete', 0)->where('event_status', 1)->get();
    //     //echo '<pre>'; print_r($user); die;
    //     return view('admin.user.edit', compact('user', 'allRoles', 'events'));
    // }

    public function edit($id)
    {
        $user = User::select('users.*', 'user_details.document_url', 'user_details.document_type', 'user_details.address')
            ->join('user_details', 'users.employeeID', '=', 'user_details.user_key')
            ->where('users.id', $id)
            ->first();

        // Proper role fetching based on session event_id
        if (session()->has('event_id')) {
            $eventId = session('event_id');

            if ($eventId == 0) {
                // Super Admin: show all roles
                $allRoles = Role::all();
            } else {
                // Event Admin: only roles for their event
                $allRoles = Role::where('event_id', $eventId)->get();
            }
        } else {
            // Fallback: global roles only
            $allRoles = Role::all();
        }

        // Events list for dropdown
        $events = Event::where('is_delete', 0)
                    ->where('event_status', 1)
                    ->get();

        return view('admin.user.edit', compact('user', 'allRoles', 'events'));
    }


    public function update(Request $request, $id)
    {

        $user = User::findOrFail($id);
        // Validate the incoming request data
        $request->validate([
            'event_id.required' => 'Please select Event',
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'. $user->id, // Exclude current user's email from unique check
            'phone_number' => 'required', // Exclude current user's phone_number from unique check
            'status' => 'required|boolean',
            'document_type' => 'required|in:Pan Card,Adhaar Card,Voter Id,Driving License',
            'address' => 'required|string',
        ]);
        // echo $id;
      
        if ($request->is_admin) {
            $existingAdmin = User::where('event_id', $request->event_id)
                                ->where('is_admin', 1)
                                ->first();

            if ($existingAdmin) {
                return back()
                    ->withInput()
                    ->withErrors(['is_admin' => 'Admin is already assigned for this event... please remove it first.']);
            }
        }
    
        // Find the user to be updated
       
        // print_r($request); 
        //echo '=====';
        //die;
        // Update user data
        $user->event_id = $request->event_id;
        $user->is_admin = $request->has('is_admin') ? "1" : "0";

        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone_number = $request->phone_number;
        $user->status = $request->status;
        $user->role_id = $request->role_id;
    
        // Save the user changes
        $user->save();
    
        // Handle document file upload (if provided)
        if ($request->hasFile('document_url')) 
        {
            $filename = time() . "." . $request->file('document_url')->getClientOriginalExtension();
            $path = public_path() . '/storage/uploads/user';
            if (!File::exists($path)) {
                File::makeDirectory($path, 0777, true, true);
            }
            $request->file('document_url')->move($path, $filename);
    
            // Update user detail data
            $userDetail = UserDetail::where('user_key', $user->employeeID)->first();
            if ($userDetail) {
                $userDetail->document_url = $filename;
                $userDetail->document_type = $request->document_type;
                $userDetail->address = $request->address;
                $userDetail->save();
            }
        }
        else
        {
            $userDetail = UserDetail::where('user_key', $user->employeeID)->first();
            if ($userDetail) {
                
                $userDetail->document_type = $request->document_type;
                $userDetail->address = $request->address;
                $userDetail->save();
            }
        }

        
    
        session()->flash('message', 'UserDetail successfully updated.');
    
        return redirect('/connect/user/list');
    }


    public function changeStatus($user_id)
    {
        // dd("hi");
        $user = UserDetail::find($user_id);
        $user->status = $user->status ? 0 : 1;
        $user->save();
        session()->flash('message', 'UserDetail Status Changed Successfully.');
        return redirect('/connect/user/list');
    }

    static function randomPassword()
    {
        //enforce min length 8
        // if($len < 8)
        $len = 4;
        //define character libraries - remove ambiguous characters like iIl|1 0oO
        $sets = array();
        $sets[] = '1234567890';


        $password = '';

        //append a character from each set - gets first 4 characters
        foreach ($sets as $set) {
            $password .= $set[array_rand(str_split($set))];
        }

        //use all characters to fill up to $len
        while (strlen($password) < $len) {
            //get a random set
            $randomSet = $sets[array_rand($sets)];

            //add a random char from the random set
            $password .= $randomSet[array_rand(str_split($randomSet))];
        }

        //shuffle the password string before returning!
        return str_shuffle($password);
    }

    public function showPasswordUpdateForm()
    {
        return view('admin.user.update_password');
    }

    public function updatePassword(Request $request)
    {
   
        $validator = Validator::make($request->all(), [
            'current_password' => 'required',
            'new_password' => 'required|string|min:6|confirmed',
        ]);

        if ($validator->fails()) {
            session()->flash('validation_errors', $validator->errors()->all());
            return redirect('/connect/user/update-password');
        }
        $userId = auth()->user()->id;
        $user = User::findOrFail($userId);
        if (Hash::check($request->input('current_password'), $user->password)) {
        
            $user->password = Hash::make($request->input('new_password'));
            $user->save();

            session()->flash('message', 'Password Updated successfully');
            return redirect('/connect/user/update-password');
        } else {
            session()->flash('message', 'Current Password is incorrect');
            return redirect('/connect/user/update-password');
        }
    }

    public function toggleStatus(Request $request)
    {
        $userId = $request->input('user_id');
        $user = User::find($userId);

        if (!$user) {
            return response()->json(['status' => false]);
        }

        // Toggle the status
        $user->status = !$user->status;
        $user->save();

        return response()->json(['status' => $user->status]);
    }

    public function show($id, Request $request)
    {
        $user = User::find($id);

        if (!$user) {
            return redirect()->back()->with('error', 'User not found');
        }

        $startMonth = $request->input('start_month');
        $startYear = $request->input('start_year');
        $endMonth = $request->input('end_month');
        $endYear = $request->input('end_year');
        $bookings = Booking::where('agent_id', $id)->get();

        if ($bookings->isEmpty()) {
            return redirect()->back()->with('error', 'No bookings found for the agent');
        }

        $agentName = $user->name;
        $agentID = $user->employeeID;
        $bookingDetails = [];
        $customerPaymentData = [];

        foreach ($bookings as $booking) {
        
            $customer = Customer::find($booking->customer_id);

            $bookingTransactionDetail = BookingTransactionDetail::where('booking_id', $booking->id)->first();

            $installmentTransactionDetails = InstallmentTransactionDetail::where('booking_id', $booking->id)
                ->where('status', 'paid')
                ->get();
        
            $prebookingDetails = PrebookingDetail::where('customer_id', $booking->customer_id)->first();
            $lockingAmount = $prebookingDetails ? $prebookingDetails->locking_amount : 0;

            $commissionAmount = SellerAgentCommisionDetail::where('booking_id', $booking->id)
                ->sum('commission_amount');

            $bookingDate = strtotime($booking->created_at);
            $startTimestamp = strtotime("$startYear-$startMonth-01");
            $endTimestamp = strtotime("last day of $endYear-$endMonth");

            // Check if booking date is within the specified range
            if ($startTimestamp <= $bookingDate && $bookingDate <= $endTimestamp) {
                $bookingDetails[] = [
                    'booking' => $booking,
                    'customer' => $customer,
                    'bookingTransactionDetail' => $bookingTransactionDetail,
                    'installmentTransactionDetails' => $installmentTransactionDetails,
                    'totalCommissionAmount' => $commissionAmount,
                ];

                $payments = [
                    [
                        'payment_date' => $prebookingDetails->created_at, 
                        'category' => 'Locking Amount',
                        'amount' => $lockingAmount,
                    ],
                    [
                        'payment_date' => $bookingTransactionDetail->created_at, 
                        'category' => 'Booking Amount',
                        'amount' => $bookingTransactionDetail->booking_amount,
                    ],
                ];

                foreach ($installmentTransactionDetails as $installment) {
                    $payments[] = [
                        'payment_date' => $installment->payment_update_date, 
                        'category' => 'EMI',
                        'amount' => $installment->installment_amount,
                    ];
                }

                $customerPaymentData[] = [
                    'customer_name' => $customer->full_name,
                    'customer_id' => $customer->id,
                    'booking_id' => $booking->id,
                    'payments' => $payments,
                ];
            }
        }

        $flattenedPayments = [];
        foreach ($customerPaymentData as $paymentData) {
            foreach ($paymentData['payments'] as $payment) {
                $flattenedPayments[] = array_merge(['customer_name' => $paymentData['customer_name'], 'booking_id' => $paymentData['booking_id'],'customer_id' => $paymentData['customer_id']], $payment);
            }
        }

        // Filter payments based on the date range
        $filteredPayments = array_filter($flattenedPayments, function ($payment) use ($startMonth, $startYear, $endMonth, $endYear) {
            $paymentDate = strtotime($payment['payment_date']);
            $startTimestamp = strtotime("$startYear-$startMonth-01");
            $endTimestamp = strtotime("last day of $endYear-$endMonth");

        
            return $startTimestamp <= $paymentDate && $paymentDate <= $endTimestamp;
        });

        usort($filteredPayments, function ($a, $b) {
            return strcmp($a['payment_date'], $b['payment_date']) ?: strcmp($a['category'], $b['category']);
        });

        return view('admin.user.voucher', compact('user', 'agentName', 'agentID', 'bookingDetails', 'filteredPayments', 'startMonth', 'startYear', 'endMonth', 'endYear'));
    }
}