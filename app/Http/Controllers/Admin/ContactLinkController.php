<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactLink;
use Illuminate\Http\Request;

class ContactLinkController extends Controller
{
    /**
     * Display all contact links
     */
    public function index()
    {
        $contactLinks = ContactLink::all();
        return view('admin.contact.index', compact('contactLinks'));
    }

    /**
     * Show form to create new contact link
     */
    public function create()
    {
        $platforms = $this->getPlatforms();
        return view('admin.contact.create', compact('platforms'));
    }

    /**
     * Store new contact link
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'platform' => 'required|string|max:255',
            'url' => 'required|string|max:255',
            'icon' => 'nullable|string|max:255',
            'is_active' => 'boolean'
        ]);

        ContactLink::create($validated);

        return redirect()->route('admin.contacts.index')
            ->with('success', 'Contact link created successfully!');
    }

    /**
     * Show form to edit contact link
     */
    public function edit(ContactLink $contact)
    {
        $platforms = $this->getPlatforms();
        return view('admin.contact.edit', compact('contact', 'platforms'));
    }

    /**
     * Update contact link
     */
    public function update(Request $request, ContactLink $contact)
    {
        $validated = $request->validate([
            'platform' => 'required|string|max:255',
            'url' => 'required|string|max:255',
            'icon' => 'nullable|string|max:255',
            'is_active' => 'boolean'
        ]);

        $contact->update($validated);

        return redirect()->route('admin.contacts.index')
            ->with('success', 'Contact link updated successfully!');
    }

    /**
     * Delete contact link
     */
    public function destroy(ContactLink $contact)
    {
        $contact->delete();

        return redirect()->route('admin.contacts.index')
            ->with('success', 'Contact link deleted successfully!');
    }

    /**
     * Get available platforms
     */
    private function getPlatforms()
    {
        return [
            'Email' => 'fas fa-envelope',
            'WhatsApp' => 'fab fa-whatsapp',
            'Instagram' => 'fab fa-instagram',
            'GitHub' => 'fab fa-github',
            'LinkedIn' => 'fab fa-linkedin',
            'Twitter' => 'fab fa-twitter',
            'Facebook' => 'fab fa-facebook',
            'YouTube' => 'fab fa-youtube',
            'Telegram' => 'fab fa-telegram',
        ];
    }
}