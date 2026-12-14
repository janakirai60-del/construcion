<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\AdminReplyMail;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Throwable;

class MessageController extends Controller
{
    public function index(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));
        $read = $request->query('read');

        $messages = ContactMessage::with('handler')
            ->when($query !== '', fn ($q) => $q->where(function ($sub) use ($query) {
                $sub->where('name', 'like', '%'.$query.'%')
                    ->orWhere('email', 'like', '%'.$query.'%')
                    ->orWhere('subject', 'like', '%'.$query.'%');
            }))
            ->when($read !== null && $read !== '', fn ($q) => $q->where('is_read', $read === '1'))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.messages.index', [
            'messages' => $messages,
            'filters' => ['q' => $query, 'read' => $read],
            'unreadCount' => ContactMessage::unread()->count(),
        ]);
    }

    public function show(ContactMessage $message): View
    {
        if (! $message->is_read) {
            $message->update([
                'is_read' => true,
                'handled_by' => auth()->id(),
            ]);
        }

        return view('admin.messages.show', compact('message'));
    }

    public function reply(Request $request, ContactMessage $message): RedirectResponse
    {
        $validated = $request->validate([
            'subject' => ['required', 'string', 'max:160'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
        ]);

        $message->update([
            'is_read' => true,
            'handled_by' => auth()->id(),
            'last_replied_at' => now(),
        ]);

        try {
            Mail::to($message->email)->send(new AdminReplyMail($message->name, $validated['subject'], $validated['message']));
            $notice = 'Reply email sent to '.$message->name.'.';
        } catch (Throwable $e) {
            Log::warning('Admin reply email failed: '.$e->getMessage());
            $notice = 'Reply recorded, but the email could not be delivered. Please contact the customer directly.';
        }

        return redirect()->route('admin.messages.show', $message)->with('success', $notice);
    }

    public function update(Request $request, ContactMessage $message): RedirectResponse
    {
        $validated = $request->validate([
            'admin_notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $message->update($validated + ['handled_by' => auth()->id()]);

        return back()->with('success', 'Internal notes saved.');
    }

    public function destroy(ContactMessage $message): RedirectResponse
    {
        $message->delete();

        return redirect()->route('admin.messages.index')->with('success', 'Message deleted.');
    }
}
