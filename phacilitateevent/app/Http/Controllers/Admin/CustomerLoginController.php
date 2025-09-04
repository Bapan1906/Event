<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Event;
use App\Models\Customer;
use Session;

class CustomerLoginController extends Controller
{
    public $loginAttempt;

    public function index()
    {
        return view('customer_login.customer_login_view');
    }

    public function loginPost(Request $request)
    {
        // Validation
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:8'
        ]);

        // Fetch customer by email
        $customer = Customer::where('email', $request->email)->first();

        if ($customer && Hash::check($request->password, $customer->password)) {
            if ($customer->status != 1) {
                return back()->withInput($request->only('email'))
                    ->with([
                        "message" => [
                            "result" => "error",
                            "msg" => "Your account is inactive. Please contact support."
                        ]
                    ]);
            }

            // Login customer
            Auth::login($customer);
            // dd($customer);
            

            // Store relevant info in session
            session()->put('name', $customer->full_name);
            session()->put('email', $customer->email);
            session()->put('customer_id', $customer->id);
            session()->put('event_id', $customer->event_id);
            session()->put('phone_no', $customer->phone_no);
            // dd(session()->all());
             

            // Fetch event_code using event_id from customers table
            $event = Event::where('event_id', $customer->event_id)->first();
            // dd($event);

            if ($event) {
                // Redirect to quiz with event code
                return redirect()->route('quiz.dashbiard.list', ['event_code' => $event->event_code]);
            } else {
                return redirect()->back()->with('error', 'Associated event not found.');
            }

        } else {
            return back()->withInput($request->only('email'))
                ->with([
                    "message" => [
                        "result" => "error",
                        "msg" => "Invalid email or password"
                    ],
                    "attempt" => $this->loginAttempt 
                ]);
        }
    }

    // For Logout.
    public function logout(Request $request)
    {
        Session::flush();
        Auth::logout();
        return redirect()->route('quiz.landing');
    }
}
