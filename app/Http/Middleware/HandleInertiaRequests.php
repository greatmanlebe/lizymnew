<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;
use App\Models\Message;
class HandleInertiaRequests extends Middleware
{

public function share(Request $request): array
{
    $buyer  = auth('web')->user();
    $seller = auth('seller')->user();

    $unreadCount = 0;
    $participant = $buyer ?? $seller;
    $type = $buyer ? 'buyer' : ($seller ? 'seller' : null);

    $chatUnreadCount = function () use ($participant, $type) {
        if (!$participant) {
            return 0;
        }

        $column = $type === 'buyer' ? 'buyer_id' : 'seller_id';

        return \App\Models\Message::query()
            ->whereHas('conversation', function ($query) use ($column, $participant) {
                $query->where($column, $participant->id);
            })
            ->where('sender_type', '!=', $type)
            ->where('is_read', false)
            ->count();
    };
    if ($buyer) {
        $unreadCount = Message::whereHas('conversation', function ($q) use ($buyer) {
                $q->where('buyer_id', $buyer->id);
            })
            ->where('sender_type', 'seller')
            ->where('is_read', 0)
            ->count();
    } elseif ($seller) {
        $unreadCount = Message::whereHas('conversation', function ($q) use ($seller) {
                $q->where('seller_id', $seller->id);
            })
            ->where('sender_type', 'buyer')
            ->where('is_read', 0)
            ->count();
    }

    return [
        ...parent::share($request),

        'auth' => [
            'buyer'  => $buyer,
            'seller' => $seller,
        ],

        'unreadCount' => $chatUnreadCount,

        'chatParticipant' => $participant ? [
            'id' => (int) $participant->id,
            'type' => $type,
        ] : null,
        ];

        
    return [
            ...parent::share($request),
            'flash' => [
                'message' => fn () => $request->session()->get('message'),
            ],
        ];
}
}


