<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Mail\SendEmail;
use Illuminate\Support\Facades\Mail;

class EmailController extends Controller
{
    // public static function send($mail)
    // {
        // $data = [
        //     'recipient' => $mail,
        //     'email' => env('MAIL_USERNAME'),
        //     'from' => env('APP_NAME'),
        //     'subject' => 'Please confirm your email address',
        //     'body' => 'Your email body goes here.',
        // ];

        // Mail::send('mail.send-mail', $data, function($message) use ($data) {
        //     $message->to($data['recipient'])->from($data['email'], $data['from'])->subject($data['subject']);
        // });
    // }

    public function sendEmail()
    {
        try {
            $dataEmail = [
                'email' => 'icbpunvr2019@gmail.com',
                'ticket_code' => 'TH023844',
                'name' => 'GW',
            ];
            Mail::to('icbpunvr2019@gmail.com')->send(new SendEmail($dataEmail));
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()]);
        }
    }
}
