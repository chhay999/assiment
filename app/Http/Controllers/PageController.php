<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('pages.home');
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function services(): View
    {
        $services = Service::query()->get();

        return view('pages.services', [
            'services' => $services,
        ]);
    }

    // Show contact form to user
    public function contactForm(): View
    {
        return view('pages.contact_form');
    }

    // Accept contact form submission
    public function contact(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
            'subject' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        return to_route('pages.thank_you');
    }

    public function thankYou(): View
    {
        return view('pages.thank_you');
    }
}
