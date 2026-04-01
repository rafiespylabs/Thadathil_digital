<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tbl_services;
use App\Models\Tbl_portfolios;
use App\Models\Tbl_blogs;
use App\Models\Tbl_studio_services;
use App\Mail\ContactEnquiryMail;
use Illuminate\Support\Facades\Mail;

class FrontendController extends Controller
{
    public function index()
    {
        $services = Tbl_services::orderBy('sort_order', 'asc')->get();
        $portfolios = Tbl_portfolios::with('category')->orderBy('sort_order', 'asc')->get();
        $blogs = Tbl_blogs::take(3)->orderBy('created_at', 'desc')->get();
        return view('frontend.index', [
            'services' => $services,
            'portfolios' => $portfolios,
            'blogs' => $blogs,
        ]);
    }
    public function about()
    {
        return view('frontend.about');
    }
    public function services()
    {
        return view('frontend.services');
    }
    public function portfolio()
    {
        $portfolios = Tbl_portfolios::with('category')->orderBy('sort_order', 'asc')->get();
        return view('frontend.portfolio', [
            'portfolios' => $portfolios,
        ]);
    }
    public function blogs()
    {
        $blogs = Tbl_blogs::orderBy('created_at', 'desc')->get();
        return view('frontend.blogs', [
            'blogs' => $blogs,
        ]);
    }
    public function contactus()
    {
        return view('frontend.contactus');
    }
    public function studioServiceKochi()
    {
        $studio_services = Tbl_studio_services::orderBy('created_at', 'Asc')->get();
        return view('frontend.studio-service-kochi', [
            'studio_services' => $studio_services,
        ]);
    }
    public function terms_conditions()
    {
        return view('frontend.terms_conditions');
    }
    public function serviceDetails($slug)
    {
        $services = Tbl_services::orderBy('sort_order', 'asc')
            ->where('slug', '!=', $slug)
            ->get();
        $service = Tbl_services::where('slug', $slug)->firstOrFail();
        return view('frontend.service-details', [
            'service' => $service,
            'services' => $services,
        ]);
    }
    public function privacy_policy()
    {
        return view('frontend.privacy_policy');
    }
    public function blogDetails($slug)
    {
        $blog = Tbl_blogs::where('slug', $slug)->firstOrFail();
        return view('frontend.blog-details', [
            'blog' => $blog,
        ]);
    }
    public function sitemap()
    {
        $services = Tbl_services::orderBy('sort_order', 'asc')->get();
        return view('frontend.sitemap', [
            'services' => $services,
        ]);
    }
    public function sendEqnuiry(Request $request)
    {
        $validated = $request->validate([
            'fname' => ['required'],
            'lname' => ['required'],
            'email' => ['required', 'email'],
            'phone' => ['required'],
            'service' => ['required'],
            'message' => ['required'],
        ]);

        Mail::to('rafiespylabs@gmail.com')
            ->send(new ContactEnquiryMail($validated));

        return response()->json(['status' => 'success', 'message' => 'Thank you for reaching out to us. We have received your enquiry and will get back to you shortly.']);
    }
    public function studioEnquiry()
    {
        $validated = request()->validate([
            'fname' => ['required'],
            'lname' => ['required'],
            'email' => ['required', 'email'],
            'phone' => ['required'],
            'service' => ['required'],
            'message' => ['required'],
        ]);
        Mail::to('rafiespylabs+1@gmail.com')
            ->send(new ContactEnquiryMail($validated));

        return response()->json(['status' => 'success', 'message' => 'Thank you for reaching out to us. We have received your enquiry and will get back to you shortly.']);
    }

}
