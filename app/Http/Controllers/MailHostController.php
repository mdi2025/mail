<?php

namespace App\Http\Controllers;

use App\Models\MailHost;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class MailHostController extends Controller
{
    /**
     * Display a listing of mail hosts or redirect to main view.
     */
    public function index(Request $request)
    {
        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'hosts' => MailHost::getAllHosts(),
            ]);
        }

        return redirect()->to('/?view=hosts');
    }

    /**
     * Store a newly configured mail host in storage.
     * Supports both modal submission and inline table cell entry.
     */
    public function store(Request $request)
    {
        $security = $request->input('security', $request->input('imap_security', 'ssl'));
        $smtpSecurity = $request->input('smtp_security');
        $smtpPort = (int)$request->input('smtp_port', ($security === 'ssl' ? 465 : 25));
        if (empty($smtpSecurity)) {
            $smtpSecurity = ($smtpPort === 465 || $security === 'ssl') ? 'ssl' : ($smtpPort === 587 ? 'starttls' : 'notls');
        }

        $validated = $request->validate([
            'id' => ['nullable', 'integer'],
            'domain_name' => ['nullable', 'string', 'max:100'],
            'smtp_host' => ['required', 'string', 'max:150'],
            'smtp_port' => ['required', 'integer', 'min:1', 'max:65535'],
            'imap_host' => ['required', 'string', 'max:150'],
            'imap_port' => ['required', 'integer', 'min:1', 'max:65535'],
            'security' => ['nullable', 'string'],
            'imap_security' => ['nullable', 'string'],
            'smtp_security' => ['nullable', 'string'],
            'allow_custom_ports' => ['nullable', 'boolean'],
        ]);

        $data = [
            'domain_name' => $validated['domain_name'] ?? null,
            'smtp_host' => $validated['smtp_host'],
            'smtp_port' => (int)$validated['smtp_port'],
            'smtp_encryption' => strtolower($smtpSecurity),
            'imap_host' => $validated['imap_host'],
            'imap_port' => (int)$validated['imap_port'],
            'imap_encryption' => strtolower($security),
        ];

        if (!empty($validated['id'])) {
            $data['id'] = (int)$validated['id'];
            $mailHost = MailHost::updateOrCreate(['id' => $data['id']], $data);
        } else {
            $mailHost = MailHost::create($data);
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Mail host saved successfully.',
                'host' => $mailHost,
                'hosts' => MailHost::getAllHosts(),
            ]);
        }

        return redirect()->to('/?view=hosts')->with('status', 'Mail host saved successfully.');
    }

    /**
     * Bulk store mail hosts from TSV/Excel paste or array of rows.
     */
    public function bulkStore(Request $request)
    {
        $rows = [];
        if ($request->has('raw_data')) {
            $lines = preg_split('/\r\n|\r|\n/', trim($request->input('raw_data')));
            foreach ($lines as $line) {
                $line = trim($line);
                if (empty($line)) continue;
                // Split by tab or multiple spaces
                $cols = preg_split('/[\t]+/', $line);
                if (count($cols) < 5) {
                    $cols = preg_split('/\s{2,}|\t/', $line);
                }
                if (count($cols) >= 5) {
                    // Format: ID, IMAP Host, Port, Security, SMTP Host, SMTP Port
                    $id = is_numeric(trim($cols[0])) ? (int)trim($cols[0]) : null;
                    $imapHost = trim($cols[1] ?? '');
                    $imapPort = isset($cols[2]) && is_numeric(trim($cols[2])) ? (int)trim($cols[2]) : 993;
                    $security = strtolower(trim($cols[3] ?? 'ssl'));
                    $smtpHost = trim($cols[4] ?? '');
                    $smtpPort = isset($cols[5]) && is_numeric(trim($cols[5])) ? (int)trim($cols[5]) : 465;

                    $rows[] = [
                        'id' => $id,
                        'imap_host' => $imapHost,
                        'imap_port' => $imapPort,
                        'imap_encryption' => $security,
                        'smtp_host' => $smtpHost,
                        'smtp_port' => $smtpPort,
                        'smtp_encryption' => ($smtpPort == 465 || $security === 'ssl') ? 'ssl' : ($smtpPort == 587 ? 'starttls' : 'notls'),
                    ];
                } 
            }
        } elseif ($request->has('rows') && is_array($request->input('rows'))) {
            $rows = $request->input('rows');
        }

        $imported = 0;
        if (!empty($rows)) {
            foreach ($rows as $row) {
                if (empty($row['imap_host']) && empty($row['smtp_host'])) continue;
                $data = [
                    'imap_host' => $row['imap_host'] ?? '',
                    'imap_port' => (int)($row['imap_port'] ?? 993),
                    'imap_encryption' => strtolower($row['imap_encryption'] ?? $row['security'] ?? 'ssl'),
                    'smtp_host' => $row['smtp_host'] ?? '',
                    'smtp_port' => (int)($row['smtp_port'] ?? 465),
                    'smtp_encryption' => strtolower($row['smtp_encryption'] ?? ($row['smtp_port'] == 465 ? 'ssl' : ($row['smtp_port'] == 587 ? 'starttls' : 'notls'))),
                ];
                if (!empty($row['id'])) {
                    $data['id'] = (int)$row['id'];
                    MailHost::updateOrCreate(['id' => $data['id']], $data);
                } else {
                    MailHost::create($data);
                }
                $imported++;
            }
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $imported . ' mail hosts imported successfully.',
                'hosts' => MailHost::getAllHosts(),
            ]);
        }

        return redirect()->to('/?view=hosts')->with('status', $imported . ' mail hosts imported successfully.');
    }

    /**
     * Remove the specified mail host from storage.
     */
    public function destroy(Request $request, $id)
    {
        $mailHost = MailHost::findOrFail($id);
        $mailHost->delete();

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Mail host removed successfully.',
                'hosts' => MailHost::getAllHosts(),
            ]);
        }

        return redirect()->to('/?view=hosts')->with('status', 'Mail host removed successfully.');
    }
}
