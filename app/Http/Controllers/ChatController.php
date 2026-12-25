<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ChatController extends Controller
{


    /* -----------------------------------------------------------------
     |  Start chat from grouped cart
     * ----------------------------------------------------------------- */

    public function startChat(Request $request)
    {
        $buyer = auth('web')->user();

        if (!$buyer) {
            return redirect()->route('login');
        }

        $grouped = $request->grouped_cart;

        if (!$grouped || !is_array($grouped)) {
            return redirect()
                ->route('chat.index')
                ->with('error', 'No products to send.');
        }

        foreach ($grouped as $sellerId => $items) {

            $conversation = Conversation::firstOrCreate([
                'buyer_id'  => $buyer->id,
                'seller_id' => $sellerId,
            ]);

            $text  = "New order request from {$buyer->name} ({$buyer->email})\n\n";
            $text .= "Products:\n";

            foreach ($items as $item) {
                $text .= "- {$item['name']} x{$item['quantity']} (FCFA {$item['price']})\n";
            }

            Message::create([
                'conversation_id' => $conversation->id,
                'sender_id'       => $buyer->id,
                'sender_type'     => 'buyer',
                'message'         => $text,
                'is_read'         => 0,
            ]);

            $conversation->touch();
        }

        return redirect()
            ->route('chat.index')
            ->with('success', 'Your order request has been sent to the sellers.');
    }


    private function currentParticipant(): array
{
    // Consistent priority if both sessions exist.
    if (auth('web')->check()) {
        return [
            'user' => auth('web')->user(),
            'type' => 'buyer',
        ];
    }

    if (auth('seller')->check()) {
        return [
            'user' => auth('seller')->user(),
            'type' => 'seller',
        ];
    }

    abort(401);
}

private function authorizeConversation(
    Conversation $conversation,
    array $participant
): void {
    $column = $participant['type'] === 'buyer'
        ? 'buyer_id'
        : 'seller_id';

    abort_unless(
        (int) $conversation->{$column} === (int) $participant['user']->id,
        403
    );
}

public function index()
{
    $participant = $this->currentParticipant();

    $type = $participant['type'];
    $user = $participant['user'];
    $column = $type === 'buyer' ? 'buyer_id' : 'seller_id';

    $conversations = Conversation::query()
        ->where($column, $user->id)
        ->with(['buyer', 'seller', 'lastMessage'])
        ->withCount([
            'messages as unread_count' => function ($query) use ($type) {
                $query->where('sender_type', '!=', $type)
                    ->where('is_read', false);
            },
        ])
        ->orderByDesc('updated_at')
        ->get();

    return Inertia::render('message/Chats', [
        'conversations' => $conversations,
        'authType' => $type,
    ]);
}

public function show(Conversation $conversation)
{
    $participant = $this->currentParticipant();

    $this->authorizeConversation($conversation, $participant);

    return Inertia::render('message/Conversation', [
        'conversation' => $conversation->load(['buyer', 'seller']),
        'messages' => fn () => $conversation->messages()
            ->orderBy('id')
            ->get(),
        'authType' => $participant['type'],
        'authUser' => [
            'id' => (int) $participant['user']->id,
            'name' => $participant['user']->name,
        ],
    ]);
}

public function markRead(Conversation $conversation)
{
    $participant = $this->currentParticipant();

    $this->authorizeConversation($conversation, $participant);

    $conversation->messages()
        ->where('sender_type', '!=', $participant['type'])
        ->where('is_read', false)
        ->update(['is_read' => true]);

    return response()->noContent();
}

public function send(Request $request, Conversation $conversation)
{
    $participant = $this->currentParticipant();

    $this->authorizeConversation($conversation, $participant);

    // Trim before validation so whitespace-only messages are rejected.
    $request->merge([
        'message' => trim((string) $request->input('message', '')),
    ]);

    $data = $request->validate([
        'message' => ['required', 'string', 'max:5000'],
    ]);

    Message::create([
        'conversation_id' => $conversation->id,
        'sender_id' => $participant['user']->id,
        'sender_type' => $participant['type'],
        'message' => $data['message'],
        'is_read' => false,
    ]);

    $conversation->touch();

    return redirect()->route('chat.show', $conversation);
}
}