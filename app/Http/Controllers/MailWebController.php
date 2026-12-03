<?php

namespace App\Http\Controllers;

use App\Models\AssignedEmail;
use App\Models\Email;
use App\Models\EmailTemplate;
use App\Models\Mail;
use App\Models\MailHost;
use App\Models\User;
use App\Jobs\SendMailJob;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class MailWebController extends Controller
{
    /**
     * Render the main mail client workspace.
     */
    public function index(): View
    {
        $userId = Auth::id();
        $users = User::with(['assignedEmails', 'emailAccount'])->latest()->get();
        $templates = EmailTemplate::where('user_id', $userId)->latest()->get();

        $emails = [];
        try {
            if (Schema::hasTable('emails')) {
                $emails = Email::with('user')->latest()->get();
            }
        } catch (\Throwable $e) {
        }

        $assignedEmails = [];
        try {
            if (Schema::hasTable('assigned_emails')) {
                $assignedEmails = AssignedEmail::with(['user', 'mailHost'])->latest()->get();
            }
        } catch (\Throwable $e) {
        }

        if (!empty($emails) && count($emails) > 0) {
            $assignedEmailsCol = collect($assignedEmails);
            foreach ($emails as $em) {
                if (!$assignedEmailsCol->contains('email', $em->email)) {
                    $assignedEmailsCol->push($em);
                }
            }
            $assignedEmails = $assignedEmailsCol;
        }

        $mailHosts = [];
        try {
            $mailHosts = MailHost::getAllHosts();
        } catch (\Throwable $e) {
        }

        return view('welcome', compact('users', 'templates', 'assignedEmails', 'mailHosts', 'emails'));
    }

    /**
     * Show the form for creating a new email.
     */
    public function create(): View
    {
        $user = Auth::user();
        $assignedEmails = AssignedEmail::where('user_id', $user->id)->get();
        $users = User::orderBy('name')->get();
        $templates = EmailTemplate::where('user_id', $user->id)->latest()->get();

        return view('mails.create', compact('assignedEmails', 'users', 'templates'));
    }

    /**
     * Store a newly created email in the database.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'sender_email'   => 'nullable|email|max:255',
            'receiver_email' => 'required|email|max:255',
            'subject'        => 'nullable|string|max:255',
            'body'           => 'nullable|string',
            'is_draft'       => 'nullable|boolean',
            'attachments.*'  => 'nullable|file|max:20480',
        ]);

        $currentUser = Auth::user();

        // Determine Sender Email & Name
        $senderEmail = $request->input('sender_email') ?: $currentUser->email;
        $senderName = $currentUser->name;

        if ($request->input('sender_email')) {
            $assigned = AssignedEmail::where('user_id', $currentUser->id)
                ->where('email', $request->input('sender_email'))
                ->first();
            if ($assigned && !empty($assigned->sender_name)) {
                $senderName = $assigned->sender_name;
            }
        }

        // Determine Receiver Name
        $receiverUser = null;
        try {
            $emailRec = \App\Models\Email::where('email', $request->receiver_email)->first();
            $receiverUser = $emailRec?->user;
            if (!$receiverUser && \Illuminate\Support\Facades\Schema::hasColumn('users', 'email')) {
                $receiverUser = User::where('email', $request->receiver_email)->first();
            }
        } catch (\Throwable $e) {}
        $receiverName = $receiverUser ? $receiverUser->name : ucfirst(explode('@', $request->receiver_email)[0] ?? $request->receiver_email);

        // Handle File Attachments
        $attachmentData = [];
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                if ($file->isValid()) {
                    $originalName = $file->getClientOriginalName();
                    $mime = $file->getClientMimeType();
                    $size = $file->getSize();
                    $path = $file->store('attachments', 'public');
                    $url = asset('storage/' . $path);

                    $attachmentData[] = [
                        'name' => $originalName,
                        'path' => $path,
                        'url'  => $url,
                        'mime' => $mime,
                        'size' => $size,
                    ];
                }
            }
        }

        $isDraft = $request->boolean('is_draft');

        // Create & Save Mail to Database
        $mail = Mail::create([
            'sender_email'   => $senderEmail,
            'sender_name'    => $senderName,
            'receiver_email' => $request->receiver_email,
            'receiver_name'  => $receiverName,
            'subject'        => $request->subject ?: '(No Subject)',
            'body'           => $request->body,
            'attachments'    => !empty($attachmentData) ? $attachmentData : null,
            'is_draft'       => $isDraft,
            'is_read'        => false,
            'is_starred'     => false,
            'received_at'    => now(),
        ]);

        if (!$mail->thread_id) {
            $mail->update(['thread_id' => $mail->id]);
        }

        if (!$isDraft) {
            SendMailJob::dispatch($mail)->afterResponse();
            $statusMessage = "Email sent and saved to database successfully!";
        } else {
            $statusMessage = "Email saved as draft in database successfully!";
        }

        return redirect()->route('mails.create')->with('status', $statusMessage);
    }
}
