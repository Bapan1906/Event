<?php



namespace App\Http\Controllers\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Mail\OTPMail; 

class PasswordController extends Controller

{

    public function forget()
    {
        return view('admin.forget');
    }

    public function reset()
    {
        return view('admin.reset');
    }

  
    public function showForgotPasswordForm()
    {
        return view('admin.forgetpass.email');
    }


    public function sendOTP(Request $request)
    {
        $email = $request->input('email');
        
        $user = User::where('email', $email)->first();

        if (!$user) {
            return redirect()->route('forgot-password')->with('error', 'Email not found.');
        }

        $otp = '';
        for ($i = 0; $i < 6; $i++) {
            $otp .= mt_rand(0, 9); 
        }
        $request->session()->put('otp', $otp);
        $request->session()->put('email', $email);
        Mail::to($email)->send(new OTPMail($otp));
        return view('admin.forgetpass.otp', ['otp' => $otp]);
    }


    public function verifyOtp(Request $request)
    {
        $email = $request->session()->get('email', '');
        $enteredOtp = trim((string) $request->otp);
        $sessionOtp = trim($request->session()->get('otp', ''));
        $user = User::where('email', $email)->first();
        
        if (!$user || $enteredOtp !== $sessionOtp) {
            return redirect()->back()->with('error', 'Invalid OTP.');
        }

        $request->session()->forget(['otp', 'email']);
        $request->session()->put('otp_verified_at', now());
        $request->session()->put('otp_verified', true);

        return redirect()->route('password-reset-form', ['email' => $email]);
    }

    public function showResetPasswordForm($email)
    {
        if ($this->isSessionExpired(request()) || !session()->has('otp_verified')) {
            session()->forget(['otp_verified_at', 'otp_verified', 'email']);
            return redirect()->route('unauthorized');
        }

        $user = User::where('email', $email)->first();

        if (!$user) {
            return redirect()->route('forgot-password')->with('error', 'User not found.');
        }

        return view('admin.forgetpass.reset_pass', compact('user'));
    }




    private function isSessionExpired(Request $request)
    {
        if ($request->session()->has('otp_verified_at')) {
            $otpVerifiedAt = $request->session()->get('otp_verified_at');
            $sessionDuration = 2;
            $expirationTime = $otpVerifiedAt->addMinutes($sessionDuration);

            if (now()->gt($expirationTime)) {
                return true;
            }

        }
        return false;
    }


    public function resetPassword(Request $request)
    {
        // Validate the request
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6|confirmed',
        ]);

        // Find the user by email
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return redirect()->route('forgot-password')->with('error', 'Email not found.');
        }

        // Hash the new password and update it in the database
        $user->password = Hash::make($request->password);
        $user->save();

        // Redirect to a success page or login page
        return redirect()->route('admin.login.post')->with('status', 'Password reset successfully. You can now log in with your new password.');
    }

}





