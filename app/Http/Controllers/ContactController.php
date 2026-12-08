<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\SiteSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class ContactController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:200'],
            'email' => ['required', 'email', 'max:320'],
            'subject' => ['nullable', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:10000'],
        ]);

        $message = ContactMessage::create([
            ...$data,
            'subject' => $data['subject'] ?: 'Website message',
        ]);
        $settings = SiteSetting::query()->where('key', 'texts')->first()?->value;
        $contactEmail = is_array($settings) ? ($settings['contactEmail'] ?? null) : null;

        if (! $contactEmail || config('mail.default') === 'log') {
            return response()->json(['ok' => true, 'email_sent' => false], 201);
        }

        try {
            Mail::raw(
                "From: {$message->name} <{$message->email}>\n\n{$message->message}",
                function ($mail) use ($contactEmail, $message): void {
                    $mail->to($contactEmail)->subject('[AFNA Website] '.$message->subject);
                    $mail->replyTo($message->email, $message->name);
                },
            );
        } catch (Throwable $exception) {
            Log::error('AFNA contact email could not be sent.', ['exception' => $exception]);

            return response()->json([
                'ok' => true,
                'email_sent' => false,
                'notice' => 'Your message was saved, but the notification email could not be sent.',
            ], 202);
        }

        return response()->json(['ok' => true, 'email_sent' => true], 201);
    }
}
