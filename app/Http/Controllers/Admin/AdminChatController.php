<?php

namespace App\Http\Controllers\Admin;

use Inertia\Inertia;
use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\Seller;
use Illuminate\Http\Request;


class AdminChatController extends Controller
{
    public function index()
    {
        $conversations = Conversation::with(['buyer', 'seller'])
            ->orderBy('updated_at', 'desc')
            ->get();
        return Inertia::render('admin/Chats', [
            'conversations' => $conversations
        ]);
    }
public function create()
{
    return Inertia::render('admin/ChatCreate', [
        'sellers' => Seller::all()
    ]);
}

public function show(Conversation $conversation)
{
    abort_unless(auth('admin')->check(), 403);

    // In admin–seller chats, mark the seller's messages as read.
    // Do not change buyer/seller read status while inspecting their chats.
    if ($conversation->isAdminConversation()) {
        $conversation->messages()
            ->where('sender_type', 'seller')
            ->where('is_read', false)
            ->update(['is_read' => true]);
    }

    $conversation->load(['buyer', 'seller']);

    $conversation->load([
        'messages' => fn ($query) => $query->orderBy('id'),
    ]);

    return Inertia::render('admin/ChatShow', [
        'conversation' => $conversation,
    ]);
}

public function send(Request $request, Conversation $conversation)
{
    abort_unless(auth('admin')->check(), 403);

    abort_unless(
        $conversation->isAdminConversation(),
        422,
        'Send this message through an admin–seller conversation.'
    );

    $request->merge([
        'message' => trim((string) $request->input('message', '')),
    ]);

    $data = $request->validate([
        'message' => ['required', 'string', 'max:5000'],
    ]);

    Message::create([
        'conversation_id' => $conversation->id,
        'sender_id' => auth('admin')->id(),
        'sender_type' => 'admin',
        'message' => $data['message'],
        'is_read' => false,
    ]);

    $conversation->touch();

    return back();
}

public function store(Request $request)
{
    abort_unless(auth('admin')->check(), 403);

    $request->merge([
        'message' => trim((string) $request->input('message', '')),
    ]);

    $data = $request->validate([
        'seller_id' => ['required', 'exists:sellers,id'],
        'message' => ['required', 'string', 'max:5000'],
    ]);

    $conversation = Conversation::firstOrCreate([
        'seller_id' => $data['seller_id'],
        'buyer_id' => 0,
    ]);

    Message::create([
        'conversation_id' => $conversation->id,
        'sender_id' => auth('admin')->id(),
        'sender_type' => 'admin',
        'message' => $data['message'],
        'is_read' => false,
    ]);

    $conversation->touch();

    return redirect()->route('admin.chats.show', $conversation);
}
}
