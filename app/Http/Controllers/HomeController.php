<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEnquiryRequest;
use App\Models\Enquiry;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class HomeController extends Controller
{
    public function index()
    {
        return view('pages.home');
    }

    public function about()
    {
        return view('pages.about');
    }

    public function services()
    {
        return view('pages.services');
    }

    public function commitment()
    {
        return view('pages.commitment');
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function storeEnquiry(StoreEnquiryRequest $request)
    {
        $enquiry = Enquiry::create($request->validated());

        try {
            $adminEmail = SiteSetting::get('site_email') ?: config('mail.from.address');
            $fromAddress = config('mail.from.address');
            $fromName = config('app.name');

            Mail::raw(
                "New travel enquiry from the Canobs Global Travel and Tours website.\n\n"
                . "Name: {$enquiry->full_name}\n"
                . "Email: {$enquiry->email}\n"
                . "Phone: " . ($enquiry->phone ?: 'Not provided') . "\n"
                . "Destination: " . ($enquiry->preferred_country ?: 'Not specified') . "\n"
                . "Service needed: " . ($enquiry->preferred_course ?: 'Not specified') . "\n"
                . "Message: " . ($enquiry->message ?: 'No message') . "\n\n"
                . 'View this enquiry in the admin panel: ' . url('/admin/enquiries/' . $enquiry->id),
                function ($message) use ($adminEmail, $fromAddress, $fromName, $enquiry) {
                    $message->to($adminEmail)
                        ->subject('New Travel Enquiry from ' . $enquiry->full_name)
                        ->from($fromAddress, $fromName);
                }
            );
        } catch (\Throwable $e) {
            Log::error('Failed to send enquiry email: ' . $e->getMessage());
        }

        return redirect()
            ->route('contact')
            ->with('success', 'Thank you for your enquiry. Our travel team will get back to you shortly.');
    }

    public function privacy()
    {
        return view('pages.privacy');
    }

    public function terms()
    {
        return view('pages.terms');
    }
}
