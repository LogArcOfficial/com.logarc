<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Faq;
use App\Models\Sponsor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FrontendController extends Controller
{

    public function index(): View
    {
        $sponsors = Sponsor::all();
        return view('landing', compact('sponsors'));
    }

    public function about(): View
    {
        return view('about');
    }

    public function contact(): View
    {
        $prefill = [
            'subject' => request('subject'),
            'tier' => request('tier'),
            'message' => $this->getPrefillMessage(request('subject'), request('tier'))
        ];
        $faqs = Faq::all();

        return view('contact', compact('prefill','faqs'));
    }

    private function getPrefillMessage(?string $subject, ?string $tier): ?string
    {
        if ($subject === 'sponsorship' && $tier === 'community') {
            return "Hi there! I'm interested in becoming a community sponsor for LogArc. I'd like to support this amazing open-source logging platform and help keep it free for developers everywhere. Could you please provide more information about the community sponsorship tier and how I can get started?";
        }

        if ($subject === 'sponsorship' && $tier === 'featured') {
            return "Hello! I'm interested in the featured sponsorship tier for LogArc. I'd like to learn more about the benefits and how this sponsorship can help promote my brand while supporting this valuable open-source project. Could you please share the details?";
        }

        if ($subject === 'sponsorship' && $tier === 'premium') {
            return "Hi! I'm interested in the premium sponsorship tier for LogArc. I'd like to discuss how this premium partnership can benefit both my organization and the LogArc community. Could you please provide information about the premium tier benefits and next steps?";
        }

        if ($subject === 'sponsorship') {
            return "Hi! I'm interested in sponsoring LogArc. I'd like to learn more about the different sponsorship tiers and how I can support this amazing open-source logging platform. Could you please provide information about the available options?";
        }

        if ($subject === 'integration') {
            return "Hello! I need help integrating LogArc into my application. I'd like to understand the best practices and get assistance with the setup process. Could you please provide guidance on integration?";
        }

        if ($subject === 'support') {
            return "Hi! I'm experiencing some technical issues with LogArc and need support. I'd appreciate any help you can provide to resolve these problems. Could you please assist me?";
        }

        if ($subject === 'partnership') {
            return "Hello! I'm interested in exploring partnership opportunities with LogArc. I believe we could create value together and I'd like to discuss potential collaboration. Could you please let me know how we can explore this further?";
        }

        return null;
    }

    public function contactStore(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
            'subject' => ['required', 'string', 'max:255'],
            'cf-turnstile-response' => ['required', Rule::turnstile()],
            ],
            [
                'cf-turnstile-response.required' => 'Please complete the security check.',
                'cf-turnstile-response.turnstile' => 'The security check failed. Please try again.',
            ]
        );
        try {
            Contact::create([
                'name' => $request->input('name'),
                'email' => $request->input('email'),
                'company' => $request->input('company'),
                'message' => $request->input('message'),
                'subject' => $request->input('subject'),
            ]);
        } catch (\Exception $exception) {
            return redirect()->route('contact')->with('error', 'There was an error sending your message. Please try again later.');
        }
        return redirect()->route('contact')->with('success', 'Your message has been sent successfully!');
    }

    public function sponsor(): View
    {
        return view('sponsor');
    }

    public function sponsors(): View
    {
        $sponsors = Sponsor::all();
        return view('sponsors', compact('sponsors'));
    }
}
