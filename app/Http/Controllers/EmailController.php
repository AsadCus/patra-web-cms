<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Mail\SendEmail;
use Illuminate\Support\Facades\Mail;

class EmailController extends Controller
{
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
