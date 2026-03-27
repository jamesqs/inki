<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\EmailTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\TestEmail;

class EmailTemplateController extends Controller
{
    /**
     * Get all email templates
     */
    public function index(): \Illuminate\Http\JsonResponse
    {
        $templates = EmailTemplate::orderBy('name')->get();

        return response()->json([
            'success' => true,
            'data' => $templates,
        ]);
    }

    /**
     * Get single email template
     */
    public function show($id): \Illuminate\Http\JsonResponse
    {
        $template = EmailTemplate::findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $template,
        ]);
    }

    /**
     * Update email template
     */
    public function update(Request $request, $id): \Illuminate\Http\JsonResponse
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'subject' => 'sometimes|string|max:255',
            'content' => 'sometimes|string',
            'description' => 'nullable|string',
            'is_active' => 'sometimes|boolean',
        ]);

        $template = EmailTemplate::findOrFail($id);
        $template->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Email sablon sikeresen frissítve!',
            'data' => $template,
        ]);
    }

    /**
     * Preview email template with sample data
     */
    public function preview(Request $request, $id): \Illuminate\Http\JsonResponse
    {
        $template = EmailTemplate::findOrFail($id);

        // Sample data for preview
        $sampleData = [
            'user' => (object)[
                'name' => 'Teszt Felhasználó',
                'email' => 'teszt@example.com',
            ],
            'estate' => (object)[
                'name' => 'Csodálatos lakás Budapest belvárosában',
                'price' => '45000000',
                'formatted_price' => '45 000 000 HUF',
            ],
            'reason' => 'Ez egy példa indoklás szöveg.',
        ];

        $renderedSubject = $template->renderSubject($sampleData);
        $renderedContent = $template->render($sampleData);

        return response()->json([
            'success' => true,
            'data' => [
                'subject' => $renderedSubject,
                'content' => $renderedContent,
            ],
        ]);
    }

    /**
     * Send test email
     */
    public function sendTest(Request $request, $id): \Illuminate\Http\JsonResponse
    {
        $validated = $request->validate([
            'email' => 'required|email',
        ]);

        $template = EmailTemplate::findOrFail($id);

        // Sample data for test email
        $sampleData = [
            'user' => (object)[
                'name' => 'Teszt Felhasználó',
                'email' => $validated['email'],
                'first_name' => 'Teszt',
                'last_name' => 'Felhasználó',
            ],
            'estate' => (object)[
                'name' => 'Csodálatos lakás Budapest belvárosában',
                'price' => '45000000',
                'formatted_price' => '45 000 000 HUF',
                'description' => 'Ez egy gyönyörű, 85 négyzetméteres lakás a főváros szívében.',
                'first_photo' => 'https://inki-media.ams3.digitaloceanspaces.com/sample-estate.jpg',
            ],
            'reason' => 'Ez egy példa indoklás szöveg a teszt emailhez.',
        ];

        $renderedSubject = $template->renderSubject($sampleData);
        $renderedContent = $template->render($sampleData);

        // Send the email
        Mail::send([], [], function ($message) use ($validated, $renderedSubject, $renderedContent) {
            $message->to($validated['email'])
                ->subject('[TESZT] ' . $renderedSubject)
                ->html($renderedContent);
        });

        return response()->json([
            'success' => true,
            'message' => 'Teszt email sikeresen elküldve a ' . $validated['email'] . ' címre!',
        ]);
    }
}
