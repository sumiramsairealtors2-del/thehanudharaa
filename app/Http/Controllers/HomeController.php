<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class HomeController extends Controller
{
    public function index()
    {
        $recentPosts = Post::published()->latest()->take(3)->get();
        $data = [
            'title' => 'The Hanudharaa — Residential Plots Kotda, Dholera SIR',
            'description' => 'The Hanudharaa offers premium plots in Kotda, Dholera SIR near the Ahmedabad-Bhavnagar Highway and Dholera SIR. Gated layout, wide roads.',
            'ogTitle' => 'The Hanudharaa – Plots in Kotda, Dholera SIR, Gujarat',
            'ogDescription' => 'The Hanudharaa offers gated residential plots in Dholera Smart City, Kotda, Gujarat. Near Dholera SIR. Highway-front. Book your site visit today.',
            'canonical' => 'https://thehanudharaa.com/',
            'ogImage' => asset('assets/img/banner.webp'),
            'twitterTitle' => 'The Hanudharaa Kotda Residential Plots in Kotda, Dholera SIR, Gujarat',
            'twitterDescription' => 'The Hanudharaa is a gated plots township in Kotda, Dholera SIR, Gujarat. On the Ahmedabad–Bhavnagar Highway, Near Dholera SIR. Plots from 113 sq. yards. Book a site visit.',
            'recentPosts' => $recentPosts,
        ];
        return view('welcome', $data);
    }

    public function terms()
    {
        return view('pages.terms', [
            'title' => 'Terms and Conditions — The Hanudharaa',
            'description' => 'Terms and conditions for The Hanudharaa residential plotted township in Kotda, Dholera SIR, Gujarat.',
        ]);
    }

    public function privacy()
    {
        return view('pages.privacy', [
            'title' => 'Privacy Policy — The Hanudharaa',
            'description' => 'Privacy policy for The Hanudharaa residential plotted township in Kotda, Dholera SIR, Gujarat.',
        ]);
    }

    public function disclaimer()
    {
        return view('pages.disclaimer', [
            'title' => 'Disclaimer — The Hanudharaa',
            'description' => 'Disclaimer for The Hanudharaa residential plotted township in Kotda, Dholera SIR, Gujarat.',
        ]);
    }

    public function contact()
    {
        $recentPosts = Post::published()->latest()->take(3)->get();
        return view('pages.contact', [
            'title' => 'Contact — The Hanudharaa',
            'description' => 'Contact The Hanudharaa for site visits and inquiries about residential plots in Kotda, Dholera SIR, Gujarat.',
            'recentPosts' => $recentPosts,
        ]);
    }
}
