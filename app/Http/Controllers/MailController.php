<?php

namespace App\Http\Controllers;

use App\Models\Usermodel;
use App\Mail\WelcomeMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class MailController extends Controller
{
    public function sendMail($userId){

        $users = Usermodel::find($userId);

        $mailDetail = [
            'title' => 'Mail Title',
            'body' => 'Welcome to mail contain',
            'username' => $users->username,
        ];

        Mail::to($users->email)->send(new WelcomeMail($mailDetail));

        return redirect()->route('user.index');
    }
}
