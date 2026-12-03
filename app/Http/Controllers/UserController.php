<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class UserController extends Controller
{
    /**
     * Display a listing of the authenticated users.
     */
    public function index()
    {
        $users = User::with(['assignedEmails', 'emailAccount'])->latest()->get();
        $assignedEmails = collect(\App\Models\AssignedEmail::all());
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('emails')) {
                $emails = \App\Models\Email::all();
                foreach ($emails as $em) {
                    if (!$assignedEmails->contains('email', $em->email)) {
                        $assignedEmails->push($em);
                    }
                }
            }
        } catch (\Throwable $e) {
        }

        return view('users.index', compact('users', 'assignedEmails'));
    }

    /**
     * Store a newly created user in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'alpha_dash', 'max:255', 'unique:'.User::class],
            'email_id' => ['nullable', 'exists:emails,id'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $emailId = $request->filled('email_id') ? (int) $request->email_id : null;
        if (!$emailId && $request->filled('email')) {
            $em = \App\Models\Email::firstOrCreate(
                ['email' => strtolower(trim($request->email))],
                ['is_active' => true]
            );
            $emailId = $em->id;
        }

        $user = User::create([
            'name' => $request->name,
            'username' => strtolower($request->username),
            'email_id' => $emailId,
            'password' => Hash::make($request->password),
        ]);

        return redirect($request->input('redirect_to', route('users.index')))->with('status', 'User created successfully.');
    }
    /**
     * Update the specified user in storage.
     */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'alpha_dash', 'max:255', 'unique:users,username,'.$user->id],
            'email_id' => ['nullable', 'exists:emails,id'],
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
        ]);

        $user->name = $request->name;
        $user->username = strtolower($request->username);

        if ($request->has('email_id')) {
            $user->email_id = $request->filled('email_id') ? (int) $request->email_id : null;
        } elseif ($request->filled('email')) {
            $em = \App\Models\Email::firstOrCreate(
                ['email' => strtolower(trim($request->email))],
                ['is_active' => true]
            );
            $user->email_id = $em->id;
        }

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect($request->input('redirect_to', route('users.index')))->with('status', 'User updated successfully.');
    }

    /**
     * Assign or unassign corporate email addresses to the user.
     * Supports multiple assigned emails per user.
     */
    public function assignEmail(Request $request, User $user)
    {
        $request->validate([
            'email_ids' => ['nullable', 'array'],
            'emails' => ['nullable', 'array'],
            'assigned_email_id' => ['nullable'],
        ]);

        $targetEmails = [];

        if ($request->has('emails') && is_array($request->emails)) {
            $targetEmails = array_values(array_unique(array_filter(array_map('strtolower', array_map('trim', $request->emails)))));
        } elseif ($request->has('email_ids') && is_array($request->email_ids)) {
            $targetEmails = \App\Models\AssignedEmail::whereIn('id', $request->email_ids)
                ->pluck('email')
                ->map(fn($e) => strtolower(trim($e)))
                ->unique()
                ->values()
                ->toArray();
        } elseif ($request->filled('assigned_email_id')) {
            $emailRecord = \App\Models\AssignedEmail::find($request->assigned_email_id);
            if ($emailRecord) {
                $targetEmails = [strtolower(trim($emailRecord->email))];
            }
        }

        // Remove emails for this user that are not in targetEmails
        \App\Models\AssignedEmail::where('user_id', $user->id)
            ->whereNotIn('email', $targetEmails)
            ->delete();

        // Assign each target email to this user
        foreach ($targetEmails as $emailAddress) {
            if (empty($emailAddress))
                continue;

            $source = \App\Models\AssignedEmail::where('email', $emailAddress)
                ->whereNotNull('sender_name')
                ->first();

            \App\Models\AssignedEmail::firstOrCreate(
                [
                    'user_id' => $user->id,
                    'email' => $emailAddress,
                ],
                [
                    'sender_name' => $source?->sender_name ?? $user->name,
                    'mail_host_id' => $source?->mail_host_id,
                    'is_default' => count($targetEmails) === 1,
                ]
            );
        }

        // Save the email_id connection on users table (NO user_id in emails table)
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('emails') && \Illuminate\Support\Facades\Schema::hasColumn('users', 'email_id')) {
                if (!empty($targetEmails)) {
                    $firstTarget = $targetEmails[0];
                    $emailRecord = \App\Models\Email::firstOrCreate(
                        ['email' => $firstTarget],
                        ['is_active' => true]
                    );
                    $user->email_id = $emailRecord->id;
                } else {
                    $user->email_id = null;
                }
                $user->save();
            }
        } catch (\Throwable $e) {
        }

        $user->load(['assignedEmails', 'emailAccount']);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'User assigned emails updated successfully.',
                'assigned_emails' => $user->assignedEmails,
            ]);
        }

        return redirect()->back()->with('status', 'User assigned emails updated successfully.');
    }

    /**
     * Soft delete the specified user from storage.
     */
    public function destroy(User $user)
    {
        if (auth()->id() === $user->id) {
            return redirect()->back()->with('error', 'You cannot delete your own account.');
        }

        $user->is_deleted = true;
        $user->save();
        $user->delete(); // Perform soft delete (sets deleted_at)

        return redirect()->route('users.index')->with('status', 'User soft deleted successfully.');
    }
}
