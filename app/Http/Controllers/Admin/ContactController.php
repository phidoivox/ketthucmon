<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Contact;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactReplyMail;

class ContactController extends Controller
{
    public function index(Request $request)
    {
        $query = Contact::query();

        if ($request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                  ->orWhere('email', 'like', "%$search%")
                  ->orWhere('phone', 'like', "%$search%")
                  ->orWhere('message', 'like', "%$search%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $contacts = $query->latest()->paginate(20)->withQueryString();

        $stats = [
            'total' => Contact::count(),
            'new' => Contact::where('status', 'new')->count(),
            'read' => Contact::where('status', 'read')->count(),
            'replied' => Contact::where('status', 'replied')->count(),
        ];

        return view('admin.contacts.index', compact('contacts', 'stats'));
    }

    public function show(Contact $contact)
    {
        if (request()->ajax()) {
            if ($contact->status === 'new') {
                $contact->update(['status' => 'read']);
            }
            return response()->json([
                'success' => true,
                'contact' => $contact
            ]);
        }
        return abort(404);
    }

    public function update(Request $request, Contact $contact)
    {
        if ($request->ajax()) {
            if ($request->has('reply') && !empty($request->reply)) {
                $contact->update([
                    'reply' => $request->reply,
                    'replied_at' => now(),
                    'status' => 'replied'
                ]);

                // Gửi email phản hồi
                try {
                    Mail::to($contact->email)->send(new ContactReplyMail($contact, $request->reply));
                } catch (\Exception $e) {
                    // Log error or ignore if mail config is missing
                }

                return response()->json(['success' => true, 'message' => 'Đã gửi phản hồi thành công!']);
            }

            $request->validate(['status' => 'required']);
            $contact->update(['status' => $request->status]);
            return response()->json(['success' => true, 'message' => 'Cập nhật trạng thái thành công!']);
        }
        return abort(404);
    }

    public function destroy(Contact $contact)
    {
        $contact->delete();
        if (request()->ajax()) {
            return response()->json(['success' => true, 'message' => 'Đã xóa yêu cầu liên hệ.']);
        }
        return back()->with('success', 'Đã xóa yêu cầu liên hệ.');
    }
}
