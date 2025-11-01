<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usermodel;
use App\Models\UserOtp;
use App\Mail\WelcomeMail;
use App\Mail\OtpMail;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class UserController extends Controller
{
    public function index()
    {
        $users = Usermodel::all();
        return view('crudbladefiles.index', compact('users'));
    }

    public function create()
    {
        return view('crudbladefiles.create');
    }

    public function store(Request $request)
    {

        $validatedData = $request->validate([
            'username' => 'required|max:255',
            'email' => 'required|email|unique:users',
            'gender'=>'required',
            'dateofbirth'=>'required|before_or_equal:today',
            'phone_number'=>'required|numeric|digits:10',
            'courses'=>'required',
            'password' => 'required|min:8',
        ],[
            'username.required' => '* User Name Is Required',
            'email.required' => '* User Email Is Required',
            'gender.required' => '* Gender Is Required',
            'dateofbirth.required' => '* DOB Is Required',
            'dateofbirth.before_or_equal' => '* User DOB Must Be A Date Before Or Equal To Today',
            'phone_number.required' => '* Phone Number Is Reqired',
            'phone_number.numeric' => '* Only Enter Numeric Value',
            'courses.required' => '* Must Be A Select One Course',
            'password.required' => '* Password Is Reqired',
        ]);

        $userData = $request->all();
        $userData['profile_photo_path'] = '';

        if($request->hasFile('profile_photo_path')){
            $file = $request->file('profile_photo_path');
            $fileName = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('allimages/profilephoto'), $fileName);
            $userData['profile_photo_path'] = $fileName;
        }

        if($request->hobbies){
            $userData['hobbies'] = implode(",",$request->hobbies);
        }
            $userData['courses'] = implode(",",$request->courses);
            $userEmail= $request->email;
            $userData['slug'] = Str::slug($userEmail);

        $user = Usermodel::create($userData);

        // generate OTP
        $otp = rand(100000, 999999);
        

        UserOtp::create([
            'user_id' => $user->id, 
            'otp' => $otp,
            'expires_at' => Carbon::now()->addMinutes(10),
        ]);

        $mailOtpSend = [
            'title' => 'Email Verification OTP',
            'username' => $user->username,
            'otp' => $otp,
        ];
        // dd($mailOtpSend);
        Mail::to($user->email)->send(new OtpMail($mailOtpSend));

        return redirect()->route('user.verify.form')->with('status', 'OTP sent to your email.');
        // return redirect()->route('user.index');
    }

    public function verifyForm()
    {
        return view('crudbladefiles.verify');
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|digits:6',
        ]);

        $otpRecord = UserOtp::where('otp', $request->otp)
            ->where('expires_at', '>', Carbon::now())
            ->where('is_verified', false)
            ->first();

        if (!$otpRecord) {
            return back()->withErrors(['otp' => 'Invalid or expired OTP']);
        }

        $otpRecord->update(['is_verified' => true]);

        return redirect()->route('user.index')->with('success', 'Email verified successfully.');
    }

    public function show($uslug)
    {
        // $user = Usermodel::find($uid); 
        $user = Usermodel::where('slug', $uslug)->first();
        return view('crudbladefiles.show', compact('user'));
    }

    public function edit($uslug)
    {
        $user = Usermodel::where('slug', $uslug)->first();
        return view('crudbladefiles.edit', compact('user'));
    }

    public function update(Request $request, $uslug)
    {

        $validatedData = $request->validate([
            'username' => 'required|max:255',
            'email' => 'required|email|unique:users',
            'gender'=>'required',
            'dateofbirth'=>'required|before_or_equal:today',
            'phone_number'=>'required|numeric|digits:10',
            'courses'=>'required',
            'password' => 'required|min:8',
        ],[
            'username.required' => '* User Name Is Required',
            'email.required' => '* User Email Is Required',
            'gender.required' => '* Gender Is Required',
            'dateofbirth.required' => '* DOB Is Required',
            'dateofbirth.before_or_equal' => '* User DOB Must Be A Date Before Or Equal To Today',
            'phone_number.required' => '* Phone Number Is Reqired',
            'phone_number.numeric' => '* Only Enter Numeric Value',
            'courses.required' => '* Must Be A Select One Course',
            'password.required' => '* Password Is Reqired',
        ]);

        $userData = $request->all();
        $userData['profile_photo_path'] = $request['exist_profile_photo'];

        if($request->hasFile('profile_photo_path'))
        {
            $file = $request->file('profile_photo_path');
            $fileName = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('allimages/profilephoto'), $fileName);
            $userData['profile_photo_path'] = $fileName;
        }

        if($request->hobbies)
        {
            $userData['hobbies'] = implode(",",$request->hobbies);
        }
        $userData['courses'] = implode(",",$request->courses);
        $registration = Usermodel::where('slug', $uslug)->first();
        if ($registration) {
            $registration->update($userData); 
        }
        return redirect()->route('user.index');

     }

    public function destroy($uslug)
    {
        Usermodel::where('slug', $uslug)->delete();
        return redirect()->route('user.index');
    }

}
