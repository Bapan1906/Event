<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Role;
use Illuminate\Support\Facades\Auth;
use Session;

class LoginController extends Controller
{
    public $loginAttempt;

    public function login()
    {
        return view('admin.login');
    }

    public function index()
    {
        // Session::flush();
        $this->loginAttempt = (Session::get('attempt')) ? Session::get('attempt') : 0;
        return view('pages.admin.auth.index')->with('login_attempt', $this->loginAttempt);
    }

    public function loginPost(Request $request)
    {
        //dd($request);

        // Validate the form data

        $this->validate($request, [
            'email'    => 'required|email',

            'password' => 'required|min:6'

        ]);

        // Attempt to log the user in

        $loginData = [

            'email'    => $request->email,
            'password' => $request->password

        ];

        if (Auth::attempt($loginData)) {

            $user = Auth::user();
            // print_r($loginData);
            // exit;


            // Dynamically get the maximum role ID from the roles table
            $maxRoleId = Role::max('id') ?? 0;

            // Allow login only if role_id is valid ( <= maxRoleId)
            if ($user->role_id > $maxRoleId) {
                Auth::logout();
                return redirect()->back()->with([
                    'message' => [
                        'result' => 'error',
                        'msg'    => 'User Not Found'
                    ]
                ]);
            }

            // Fetch the role information based on user's role_id
            $role = Role::find($user->role_id);

            // Store role information in the session
            session([
                'role_id'   => $user->role_id,
                'is_admin'  => $user->is_admin ?? 0,
                'title'     => $role->title ?? '',
                'name'      => $user->name,
                'user_id'   => $user->id
            ]);

            if ($user->event_id > 0) {
                session(['event_id' => $user->event_id]);
            }

            // dd(session()->all());
            return redirect()->route('admin.dashboard');

        } else {

            $this->loginAttempt = $request->login_attempt;

            if ($this->loginAttempt >= 3) {

                return redirect()->intended(route('admin.forgetpassword'))->with([
                    "message" => [
                        "result" => "error",
                        "msg"    => "Too many login attempts."
                    ]
                ]);
            }

            $this->loginAttempt++;
        }

        // if unsuccessful, then redirect back to the login with the form data

        return redirect()

            ->back()

            ->withInput($request->only('email'))

            ->with([

                "message" => [

                    "result" => "error",

                    "msg"    => "Invalid credentials"
                ],

                "attempt" => $this->loginAttempt
            ]);
    }

    public function logOut()
    {
        Session::flush();

        Auth::logout();
        
        return redirect()->route('admin.login');
    }


}
