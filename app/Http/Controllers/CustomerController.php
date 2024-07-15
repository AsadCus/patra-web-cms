<?php

namespace App\Http\Controllers;

use App\Events\Omni;
use App\Models\Ticket;
use GuzzleHttp\Client;
use App\Models\Customer;
use Illuminate\Http\Request;
use App\Models\CustomerMessage;
use Illuminate\Support\Facades\Auth;
use GuzzleHttp\Exception\RequestException;

class CustomerController extends Controller
{
    public function chat(){
        $customers = Customer::all();
        $user = auth()->user();
        $tickets = Ticket::whereHas('ticketHistories', function ($query) use ($user) {
            if ($user->division_id !== null) {
                $query->where('division_id', $user->division_id);
            }
            $query->where('status', 1);
        })->where('type', 3)->latest()->get();
        return view('admin.pages.customers.chat', compact(
            'customers',
            'tickets',
        ));
    }

    public function getCustomers(){
        $customers = Customer::with(['customerMessages'])
                        ->orderByDesc(
                            CustomerMessage::select('created_at')
                                ->whereColumn('customer_id', 'customers.id')
                                ->orderByDesc('created_at')
                                ->limit(1)
                        )
                        ->get();

        return response()->json(['customers' => $customers]);
    }

    public function getMessage($customerId){
        $customer = Customer::with(['customerMessages' => function($query) {
            $query->with('user')->orderBy('created_at', 'ASC');
        }])->where('customer_id', $customerId)->first();

        return response()->json(['customer' => $customer]);
    }

    public function webhookCustomers(Request $request){
        $data = $request->all();
        event(new Omni($data));
        if ($request->has('room') && $request->has('id')) {
            $roomData = $request->input('room');

            $existingCustomer = Customer::where('customer_id', $roomData['id'])->first();

            if (!$existingCustomer) {
                $newCustomer = Customer::create([
                    'customer_id' => $roomData['id'],
                    'customer_id' => $roomData['id'],
                    'name' => $roomData['name'],
                    'description' => $roomData['description'],
                    'status' => $roomData['status'],
                    'channel' => $roomData['channel'],
                    'organization_id' => $roomData['organization_id'],
                    'account_uniq_id' => $roomData['account_uniq_id'],
                    'channel_integration_id' => $roomData['channel_integration_id'],
                    'avatar' => $roomData['avatar']['url'],
                    'resolved_at' => $roomData['resolved_at'],
                    'created_at' => now(),
                ]);
            } else {
                $newCustomer = $existingCustomer;
            }

            CustomerMessage::create([
                'customer_id' => $newCustomer->id,
                'customer_message_id' => $request['id'],
                'text' => $request['text'],
                'type' => $request['type'],
                'room_id' => $request['room_id'],
                'sender_id' => $request['sender_id'],
                'participant_id' => $request['participant_id'],
                'participant_type' => $request['participant_type'],
                'organization_id' => $request['organization_id'],
                'name' => $request['type'] === 'text' ? null : $request['file']['filename'],
                'url' => $request['type'] === 'text' ? null : $request['file']['url'],
                'status' => $request['status'],
            ]);

            return response()->json(['message' => 'Success'], 200);
        } else {
            return response()->json(['error' => 'Error'], 400);
        }
    }

    public function postMessage(Request $request, $customerId){
        $customer = Customer::where('customer_id', $customerId)->first();

        if($customer->channel == 'wa_cloud'){
            $url = 'https://service-chat.qontak.com/api/open/v1/messages/whatsapp';
        }elseif($customer->channel == 'telegram'){
            $url = 'https://service-chat.qontak.com/api/open/v1/messages/telegram';
        }elseif($customer->channel == 'instagram'){
            $url = 'https://service-chat.qontak.com/api/open/v1/messages/instagram';
        }

        $token = env('API_TOKEN');

        try {
            $client = new Client();
            $response = $client->post($url, [
                'headers' => [
                    'Authorization' => $token,
                    'Accept' => 'application/json',
                ],
                'json' => [
                    'room_id' => $customerId,
                    'type' => 'text',
                    'created_at' => now(),
                    'text' => $request['text'],
                ],
            ]);

            if ($customer->status == 'unassigned') {
                $customer->update([
                    'status' => 'assigned',
                ]);

                $url2 = 'https://service-chat.qontak.com/api/open/v1/rooms/' . $customerId . '/agents/' . auth()->user()->sender_id;

                $client->put($url2, [
                    'headers' => [
                        'Authorization' => $token,
                        'Accept' => 'application/json',
                    ],
                    'json' => [
                        'id' => $customerId,
                        'user_id' => auth()->user()->sender_id,
                    ],
                ]);
            }

            $responseData = json_decode($response->getBody(), true);

            $customerMessage = CustomerMessage::create([
                'customer_id' => $customer->id,
                'customer_message_id' => $responseData['data']['id'],
                'type' => $responseData['data']['type'],
                'room_id' => $responseData['data']['room_id'],
                'sender_id' => auth()->user()->sender_id,
                'participant_id' => $responseData['data']['participant_id'],
                'participant_type' => $responseData['data']['participant_type'],
                'organization_id' => $responseData['data']['organization_id'],
                'text' => $responseData['data']['text'],
                'read_at' => now(),
                'status' => $responseData['data']['status'],
                'created_by' => Auth::id(),
            ]);

            $customerMessage->load('user');

            return response()->json(['response' => $customerMessage]);

        } catch (RequestException $e) {
            echo $e->getMessage();
        }
    }

    public function putReadAt($customerId){
        $customer = Customer::with('customerMessages')->where('customer_id', $customerId)->first();
        $customer->customerMessages()->whereNull('read_at')->update(['read_at' => now()]);

        return response()->json(['message' => "Success"]);
    }


    public function putStatus($customerId){
        $url = 'https://service-chat.qontak.com/api/open/v1/rooms/' . $customerId . '/resolve';
        $token = env('API_TOKEN');

        $client = new Client();
        $response = $client->put($url, [
            'headers' => [
                'Authorization' => $token,
                'Accept' => 'application/json',
            ],
            'json' => [
                'id' => $customerId,
            ],
        ]);

        $customer = Customer::where('customer_id', $customerId)->first();
        $customer->update([
            'status' => 'resolved',
            'resolved_at' => now(),
        ]);

        return response()->json(['message' => $response]);
    }

    public function unreadMessagesCount()
    {
        $unreadMessagesCount = CustomerMessage::whereNull('read_at')->count();
        return response()->json(['count' => $unreadMessagesCount]);
    }
}
