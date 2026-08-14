<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\EmailTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class EmailTemplateController extends Controller
{
    /**
     * Display a listing of the user's email templates.
     */
    public function index(): RedirectResponse
    {
        return redirect()->route('home', ['view' => 'templates']);
    }

    /**
     * Show the form for creating a new template.
     */
    public function create(): View
    {
        return view('templates.create');
    }

    /**
     * Store a newly created template in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title'   => 'required|string|max:255',
            'subject' => 'required|string|max:255',
            'body'    => 'required|string',
        ]);

        $validated['user_id'] = Auth::id();
        EmailTemplate::create($validated);

        return redirect()->route('templates.index')->with('status', 'Template created successfully');
    }

    /**
     * Show the form for editing the specified template.
     */
    public function edit(EmailTemplate $template): View
    {
        // Ensure the template belongs to the authenticated user
        $this->authorize('view', $template);
        return view('templates.edit', compact('template'));
    }

    /**
     * Update the specified template in storage.
     */
    public function update(Request $request, EmailTemplate $template): RedirectResponse
    {
        $this->authorize('update', $template);
        $validated = $request->validate([
            'title'   => 'required|string|max:255',
            'subject' => 'required|string|max:255',
            'body'    => 'required|string',
        ]);
        $template->update($validated);
        return redirect()->route('templates.index')->with('status', 'Template updated successfully');
    }

    /**
     * Remove the specified template from storage.
     */
    public function destroy(EmailTemplate $template): RedirectResponse
    {
        $this->authorize('delete', $template);
        $template->delete();
        return redirect()->route('templates.index')->with('status', 'Template deleted');
    }
}
