<?php

namespace App\Http\Controllers;

use App\Models\AssignedEmail;
use App\Models\User;
use Illuminate\Http\Request;

class AssignedEmailController extends Controller
{
    /**
     * Display a listing of assigned emails.
     */
    public function index(Request $request)
    {
        $users = User::latest()->get();
        $assignedEmails = AssignedEmail::with(['user', 'mailHost'])->latest()->get();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'emails' => $assignedEmails,
            ]);
        }

        return view('assigned_emails.index', compact('users', 'assignedEmails'));
    }

    /**
     * Store a newly assigned email in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => ['nullable', 'exists:users,id'],
            'email' => ['required', 'email', 'max:255'],
            'sender_name' => ['nullable', 'string', 'max:255'],
            'mail_host_id' => ['nullable', 'integer'],
            'is_default' => ['nullable', 'boolean'],
        ]);

        $userId = $request->filled('user_id') ? $request->user_id : null;
        $isDefault = $request->boolean('is_default');
        $mailHostId = $request->filled('mail_host_id') ? (int) $request->mail_host_id : null;

        // If setting as default and user is assigned, un-default existing assigned emails for this user
        if ($isDefault && $userId) {
            AssignedEmail::where('user_id', $userId)->update(['is_default' => false]);
        }

        $assignedEmail = AssignedEmail::updateOrCreate(
            ['email' => strtolower(trim($request->email))],
            [
                'user_id' => $userId,
                'sender_name' => $request->sender_name ?: null,
                'mail_host_id' => $mailHostId,
                'is_default' => $isDefault,
            ]
        );

        $emailRecord = null;
        // Also save in direct emails table if it exists (NO sender name, NO user_id in emails, connection stored in users.email_id)
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('emails')) {
                $emailRecord = \App\Models\Email::updateOrCreate(
                    ['email' => strtolower(trim($request->email))],
                    [
                        'password' => $request->password ?: null,
                        'smtp_host' => $request->smtp_host ?: 'smtp.gmail.com',
                        'smtp_port' => $request->smtp_port ?: 587,
                        'smtp_encryption' => $request->smtp_encryption ?: 'tls',
                        'imap_host' => $request->imap_host ?: 'imap.gmail.com',
                        'imap_port' => $request->imap_port ?: 993,
                        'imap_encryption' => $request->imap_encryption ?: 'ssl',
                        'is_default' => $isDefault,
                        'is_active' => true,
                    ]
                );

                if ($userId && \Illuminate\Support\Facades\Schema::hasTable('users') && \Illuminate\Support\Facades\Schema::hasColumn('users', 'email_id')) {
                    \App\Models\User::where('id', $userId)->update(['email_id' => $emailRecord->id]);
                }
            }
        } catch (\Throwable $e) {
            // Ignore if table not yet migrated
        }

        $allEmails = collect();
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('emails')) {
                $allEmails = \App\Models\Email::with('user')->latest()->get();
            }
        } catch (\Throwable $e) {
        }

        if ($allEmails->isEmpty()) {
            $allEmails = AssignedEmail::with(['user', 'mailHost'])->latest()->get();
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Email address added successfully.',
                'email' => $emailRecord ?: $assignedEmail->load(['user', 'mailHost']),
                'emails' => $allEmails,
            ]);
        }

        return redirect()->to($request->input('redirect_to', '/?view=emails'))->with('status', 'Email address added successfully.');
    }

    /**
     * Bulk store email addresses from TSV / multiline paste.
     */
    public function bulkStore(Request $request)
    {
        $rows = [];
        if ($request->has('raw_data')) {
            $lines = preg_split('/\r\n|\r|\n/', trim($request->input('raw_data')));
            foreach ($lines as $line) {
                $line = trim($line);
                if (empty($line))
                    continue;

                $cols = preg_split('/[\t,]+/', $line);
                if (count($cols) < 2) {
                    $cols = preg_split('/\s{2,}/', $line);
                }

                $email = trim($cols[0] ?? '');
                // Basic email filter
                if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    // Maybe email is second column if ID was pasted first
                    if (isset($cols[1]) && filter_var(trim($cols[1]), FILTER_VALIDATE_EMAIL)) {
                        $email = trim($cols[1]);
                        $senderName = trim($cols[2] ?? '');
                    } else {
                        continue;
                    }
                } else {
                    $senderName = trim($cols[1] ?? '');
                }

                $mailHostId = null;
                if (isset($cols[2]) && is_numeric(trim($cols[2]))) {
                    $mailHostId = (int) trim($cols[2]);
                }

                $rows[] = [
                    'email' => strtolower($email),
                    'sender_name' => $senderName ?: null,
                    'mail_host_id' => $mailHostId,
                ];
            }
        } elseif ($request->has('rows') && is_array($request->input('rows'))) {
            $rows = $request->input('rows');
        }

        $imported = 0;
        foreach ($rows as $row) {
            if (empty($row['email']))
                continue;
            AssignedEmail::updateOrCreate(
                ['email' => strtolower(trim($row['email']))],
                [
                    'sender_name' => $row['sender_name'] ?? null,
                    'mail_host_id' => $row['mail_host_id'] ?? null,
                ]
            );
            $imported++;
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => "Successfully imported {$imported} email addresses.",
                'imported_count' => $imported,
                'emails' => AssignedEmail::with(['user', 'mailHost'])->latest()->get(),
            ]);
        }

        return redirect()->to($request->input('redirect_to', '/?view=emails'))->with('status', "Successfully imported {$imported} email addresses.");
    }

    /**
     * Remove the specified assigned email from storage.
     */
    public function destroy(Request $request, $id)
    {
        $emailAddress = null;
        if ($id instanceof AssignedEmail) {
            $emailAddress = $id->email;
            $id->delete();
        } else {
            $assignedEmail = AssignedEmail::find($id);
            if ($assignedEmail) {
                $emailAddress = $assignedEmail->email;
                $assignedEmail->delete();
            }
        }

        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('emails')) {
                $emailRow = is_numeric($id) ? \App\Models\Email::find($id) : null;
                if (!$emailRow && $emailAddress) {
                    $emailRow = \App\Models\Email::where('email', $emailAddress)->first();
                }
                if ($emailRow) {
                    $emailAddress = $emailAddress ?: $emailRow->email;
                    if (\Illuminate\Support\Facades\Schema::hasTable('users') && \Illuminate\Support\Facades\Schema::hasColumn('users', 'email_id')) {
                        \App\Models\User::where('email_id', $emailRow->id)->update(['email_id' => null]);
                    }
                    $emailRow->delete();
                }
                if ($emailAddress) {
                    \App\Models\Email::where('email', $emailAddress)->delete();
                }
            }
        } catch (\Throwable $e) {
        }

        $allEmails = collect();
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('emails')) {
                $allEmails = \App\Models\Email::with('user')->latest()->get();
            }
        } catch (\Throwable $e) {
        }

        if ($allEmails->isEmpty()) {
            $allEmails = AssignedEmail::with(['user', 'mailHost'])->latest()->get();
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Email address removed successfully.',
                'emails' => $allEmails,
            ]);
        }

        return redirect()->to($request->input('redirect_to', '/?view=emails'))->with('status', 'Email address removed successfully.');
    }
}
