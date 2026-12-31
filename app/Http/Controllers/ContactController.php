<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Mail\Contact;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class ContactController extends Controller
{
    public function contact(Request $request)
    {
  
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'zip' => 'required|string|max:10',
            'service' => 'required|string|max:255',
            'message' => 'required|string|max:1000',
            'agree' => 'accepted',
        ]);

        

        $redirectUrl = $request->input('redirect_url', route('contact.submit'));
        if ($validator->fails()) {
            return redirect($redirectUrl)
                ->withErrors($validator)
                ->withInput();
        }

        $this->sendToCrm($request);

        Mail::to('f@edengc.com')->send(new Contact($request->all()));
        return redirect()->to(url()->previous() . '#custom-form')
            ->with('success', '✅ Thank you for contacting us. We will get back to you soon.');
    }

    // Send the lead to the CRM. A CRM problem must never block the form,
    // so failures are only logged.
    private function sendToCrm(Request $request)
    {
        $webhook = config('services.crm.website_form_webhook');

        if (empty($webhook)) {
            return;
        }

        try {
            $response = Http::timeout(8)->acceptJson()->post($webhook, [
                'first_name' => $request->input('first_name'),
                'last_name'  => $request->input('last_name'),
                'email'      => $request->input('email'),
                'phone'      => $request->input('phone'),
                'zip'        => $request->input('zip'),
                'service'    => $request->input('service'),
                'message'    => $request->input('message'),
                'page'       => url()->previous(),
            ]);

            if ($response->failed()) {
                Log::warning('Website form webhook answered ' . $response->status());
            }
        } catch (\Throwable $e) {
            Log::warning('Website form webhook failed: ' . $e->getMessage());
        }
    }
}
