<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class BugReportController extends Controller
{
    /**
     * Handle bug report submission
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'required|string|min:10',
            'reporter_email' => 'nullable|email:rfc,dns|max:255',
            'url' => 'nullable|string|max:500',
            'user_agent' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validációs hiba',
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $validator->validated();

        try {
            // Send email notification
            $adminEmail = config('app.admin_email', 'admin@inki.hu');

            Mail::raw($this->formatBugReportEmail($data), function ($message) use ($adminEmail, $data) {
                $message->to($adminEmail)
                    ->subject('[Inki Bug Report] ' . $data['title']);

                if (!empty($data['reporter_email'])) {
                    $message->replyTo($data['reporter_email']);
                }
            });

            // Log the bug report
            Log::channel('daily')->info('Bug report submitted', [
                'title' => $data['title'],
                'reporter_email' => $data['reporter_email'] ?? 'N/A',
                'url' => $data['url'] ?? 'N/A',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Köszönjük a visszajelzést! A hibajelentés sikeresen elküldve.'
            ]);

        } catch (\Exception $e) {
            Log::error('Bug report email failed', [
                'error' => $e->getMessage(),
                'data' => $data
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Hiba történt a hibajelentés küldése közben.'
            ], 500);
        }
    }

    /**
     * Format bug report email content
     */
    private function formatBugReportEmail(array $data): string
    {
        $email = <<<EOT
Új hibajelentés érkezett az Inki.hu oldalról.

HIBA CÍME:
{$data['title']}

RÉSZLETES LEÍRÁS:
{$data['description']}

---
TECHNIKAI INFORMÁCIÓK:

Bejelentő email: {$this->getValueOrNA($data, 'reporter_email')}
URL: {$this->getValueOrNA($data, 'url')}
Böngésző: {$this->getValueOrNA($data, 'user_agent')}
Időpont: {$this->getCurrentTime()}

---
Ez egy automatikus üzenet az Inki.hu hibabejelentő rendszerből.
EOT;

        return $email;
    }

    private function getValueOrNA(array $data, string $key): string
    {
        return !empty($data[$key]) ? $data[$key] : 'Nincs megadva';
    }

    private function getCurrentTime(): string
    {
        return now()->timezone('Europe/Budapest')->format('Y-m-d H:i:s');
    }
}
