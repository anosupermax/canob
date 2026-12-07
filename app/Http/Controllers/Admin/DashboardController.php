<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total' => Enquiry::count(),
            'new' => Enquiry::where('status', 'new')->count(),
            'contacted' => Enquiry::where('status', 'contacted')->count(),
            'processing' => Enquiry::where('status', 'processing')->count(),
            'completed' => Enquiry::where('status', 'completed')->count(),
        ];

        $recentEnquiries = Enquiry::latest()->limit(5)->get();

        return view('admin.dashboard', compact('stats', 'recentEnquiries'));
    }
}
