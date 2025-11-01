<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Mail;

class SendEmail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'send:email';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send Email Using Task Scheduler';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // $users = Usermodel::all();
        // foreach($users as $user){

        // }
        // Mail::to($users->email)->send(new SendEmail($userMail));
    }
}
