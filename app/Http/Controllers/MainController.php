<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Page;
use Illuminate\Support\Str;


class MainController extends Controller
{
  // HOME PAGE
    public function index()
    {
        // Load record where identifier = index
        $page = Page::where('identifier', 'home')
            ->first();

        // If not exists, fallback default
        if (!$page) {
            $page = (object) [
                'title' => '',
                'meta_title' => '',
                'meta_description' => '',
                'meta_keywords' => '',
                'meta_tags' => '',
                'content' => ''
            ];
        }

        // Load template if exists
        if (!empty($page->template) && view()->exists($page->template)) {
            return view($page->template, compact('page'));
        }

        // Else load default home page
        return view('index', compact('page'));
    }

    // Dynamic pages like /page/about, /page/contact
    public function show($slug)
    {
        $page = Page::where('slug', $slug)
            ->where('is_active', 1)
            ->firstOrFail();

        if (!empty($page->template) && view()->exists($page->template)) {
            return view($page->template, compact('page'));
        }

        return view('dynamic', compact('page'));
    }


    public function thankyou()
    {
        // Get thank you page if exists
        $page = Page::where('slug', 'thankyou')
            ->first();
            
        return view('thankyou', compact('page'));
    }
   
   
}