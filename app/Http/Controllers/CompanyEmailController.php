<?php

namespace App\Http\Controllers;

use App\Models\CompanyEmail;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CompanyEmailController extends Controller
{
    /**
     * Display a listing of corporate email addresses.
     */
    public function index(): View
    {
        $companyEmails = CompanyEmail::with('users')->latest()->get();
        $users = User::orderBy('name')->get();

        return view('email_addresses.index', compact('companyEmails', 'users'));
    }

    /**
     * Store a newly created corporate email address and assign to users.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email'       => 'required|email|max:255|unique:company_emails,email',
            'sender_name' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:500',
            'is_active'   => 'nullable|boolean',
            'user_ids'    => 'nullable|array',
            'user_ids.*'  => 'exists:users,id',
        ]);

        $companyEmail = CompanyEmail::create([
            'email'       => strtolower($validated['email']),
            'sender_name' => $validated['sender_name'] ?? null,
            'description' => $validated['description'] ?? null,
            'is_active'   => $request->boolean('is_active', true),
        ]);

        if ($request->has('user_ids')) {
            $companyEmail->users()->sync($request->input('user_ids', []));
        }

        return redirect()->route('email-addresses.index')->with('status', 'Corporate Email Address created successfully.');
    }

    /**
     * Update the specified corporate email address.
     */
    public function update(Request $request, CompanyEmail $emailAddress): RedirectResponse
    {
        $validated = $request->validate([
            'email'       => 'required|email|max:255|unique:company_emails,email,' . $emailAddress->id,
            'sender_name' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:500',
            'is_active'   => 'nullable|boolean',
            'user_ids'    => 'nullable|array',
            'user_ids.*'  => 'exists:users,id',
        ]);

        $emailAddress->update([
            'email'       => strtolower($validated['email']),
            'sender_name' => $validated['sender_name'] ?? null,
            'description' => $validated['description'] ?? null,
            'is_active'   => $request->boolean('is_active'),
        ]);

        $emailAddress->users()->sync($request->input('user_ids', []));

        return redirect()->route('email-addresses.index')->with('status', 'Corporate Email Address updated successfully.');
    }

    /**
     * Toggle active/inactive status of the specified email address.
     */
    public function toggleActive(CompanyEmail $emailAddress): RedirectResponse
    {
        $emailAddress->is_active = !$emailAddress->is_active;
        $emailAddress->save();

        $statusText = $emailAddress->is_active ? 'activated' : 'deactivated (set to inactive)';

        return redirect()->route('email-addresses.index')->with('status', "Email address {$emailAddress->email} {$statusText} successfully.");
    }

    /**
     * Remove the specified corporate email address.
     */
    public function destroy(CompanyEmail $emailAddress): RedirectResponse
    {
        $emailAddress->delete();

        return redirect()->route('email-addresses.index')->with('status', 'Corporate Email Address deleted successfully.');
    }
}
