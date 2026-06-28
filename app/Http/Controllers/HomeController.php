<?php

namespace App\Http\Controllers;

use App\Models\Membership;
use App\Models\Trainer;
use App\Models\Blog;
use App\Models\Lead;
use App\Models\Setting;
use App\Models\CmsSetting;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $memberships = Membership::where('status', 'active')->get();
        $trainers = Trainer::with('user')->orderBy('rating', 'desc')->take(4)->get();
        $blogs = Blog::where('status', 'published')->orderBy('created_at', 'desc')->take(3)->get();
        
        return view('front.home', compact('memberships', 'trainers', 'blogs'));
    }

    public function about()
    {
        return view('front.about');
    }

    public function plans()
    {
        $memberships = Membership::where('status', 'active')->get();
        return view('front.plans', compact('memberships'));
    }

    public function bmi()
    {
        return view('front.bmi');
    }

    public function trainers()
    {
        $trainers = Trainer::with('user')->orderBy('rating', 'desc')->get();
        return view('front.trainers', compact('trainers'));
    }

    public function blog()
    {
        $blogs = Blog::where('status', 'published')->orderBy('created_at', 'desc')->paginate(6);
        return view('front.blog', compact('blogs'));
    }

    public function blogDetail($slug)
    {
        $blog = Blog::where('slug', $slug)->firstOrFail();
        return view('front.blog-detail', compact('blog'));
    }

    public function contact()
    {
        return view('front.contact');
    }

    public function submitContact(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'source' => 'required|string|in:website,walk_in,call,social',
            'notes' => 'nullable|string',
        ]);

        Lead::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'source' => $request->source,
            'notes' => $request->notes,
            'status' => 'new',
        ]);

        return back()->with('success', 'Thank you! Your inquiry has been submitted. A trainer will contact you shortly.');
    }

    public function policies($type)
    {
        $allowed = ['terms', 'privacy', 'refund', 'cancellation', 'cookie'];
        if (!in_array($type, $allowed)) {
            abort(404);
        }

        $title = match($type) {
            'terms' => 'Terms & Conditions',
            'privacy' => 'Privacy Policy',
            'refund' => 'Refund Policy',
            'cancellation' => 'Cancellation Policy',
            'cookie' => 'Cookie Policy',
        };

        $content = CmsSetting::getVal($type . '_policy', 'This policy page is under review and will be updated shortly.');

        return view('front.policy', compact('title', 'content'));
    }
}
