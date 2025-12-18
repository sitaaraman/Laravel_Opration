<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usermodel;

class LoginController extends Controller
{
    public function loginPage()
    {
        return view('crudbladefiles.login');
    }

    public function loginCheck(Request $request)
    {
        $user = Usermodel::all();

        foreach($user as $ud){
            if($ud->email == $request['email'] && $ud->password == $request['password']){
                auth()->login($ud);
                return redirect()->route('user.index');
            }
        }
        // return view('crudbladefiles.index', compact('user'));
        return redirect()->back()->with('Not Success', 'invalid email and password');
    }

    public function forgot()
    {
        return view('crudbladefiles.forgot');
    }

    public function newPassword(Request $request)
    {
        $alldata = Usermodel::all();
        foreach($alldata as $data){
            if($data->email == $request['email'] ){
                $data->password = $request['password'];
                $data->save();
            }
        }
        return view('crudbladefiles.login');
    }

    public function logout(Request $request)
    {
        // auth()->logout();
        $request->session()->invalidate();
        return redirect()->route('user.login');
    }

}
