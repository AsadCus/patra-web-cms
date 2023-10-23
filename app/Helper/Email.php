<?php
namespace App\Helpers;
 
use Illuminate\Support\Facades\Mail;
 
class Email
{
    public static function send($recipientEmail)
    {
        $mail_data = [
            'recipient' => $recipientEmail,
            'email' => 'saranawisesa@gmail.com',
            'from' => 'SARANAWISESA PROPERINDO',
            'subject' => 'Please confirm your email address',
            'body' => 'Your email body goes here.',
        ];

        Mail::send('admin.pages.email', $mail_data, function($message) use ($mail_data) {
            $message->to($mail_data['recipient'])
                ->from($mail_data['email'], $mail_data['from'])
                ->subject($mail_data['subject']);
        });
    }
}