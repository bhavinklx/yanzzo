<?php

namespace App\Http\Controllers;

use App\Helpers\SiteHelper;
use App\Models\Chat;
use App\Models\Customer;
use App\Models\Pages;
use App\Models\Product;
use Crypt;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Session;

class ChatController extends Controller
{
    public function __construct()
    {
        SiteHelper::loadSettings();
    }

    public function index(Request $request)
    {
        try {
            $pagesDetail = Pages::where('page_id', 13)->first();
            if (!$pagesDetail) {
                abort(404);
            }

            $userId = (int) Session::get('customer_id');

            // Batch unread counts per sender in one query instead of N queries in the contact loop
            $unreadCounts = Chat::select('sender_id', DB::raw('COUNT(*) as total'))
                ->where('receiver_id', $userId)
                ->where('is_read', false)
                ->groupBy('sender_id')
                ->pluck('total', 'sender_id');

            // Fetch recent messages involving this user with eager-loaded limited user columns
            $chats = Chat::with([
                'sender:customer_id,customer_name,customer_image',
                'receiver:customer_id,customer_name,customer_image',
            ])
                ->where(function ($q) use ($userId) {
                    $q->where('sender_id', $userId)->orWhere('receiver_id', $userId);
                })
                ->orderBy('created_at', 'desc')
                ->limit(500)
                ->get();

            $contacts = [];
            foreach ($chats as $chat) {
                $otherId = ($chat->sender_id == $userId) ? (int) $chat->receiver_id : (int) $chat->sender_id;
                if (!isset($contacts[$otherId])) {
                    $otherUser = ($chat->sender_id == $userId) ? $chat->receiver : $chat->sender;
                    if (!$otherUser) {
                        continue;
                    }

                    $contacts[$otherId] = [
                        'user' => $otherUser,
                        'user_image' => SiteHelper::getCustomerAvatarUrl($otherUser->customer_image),
                        'last_message' => $chat->message,
                        'last_message_at' => $chat->created_at,
                        'unread_count' => (int) ($unreadCounts[$otherId] ?? 0),
                    ];
                }
            }

            $autoOpenId = null;
            if ($request->filled('receiver_id')) {
                try {
                    $autoOpenId = (int) Crypt::decrypt($request->receiver_id);
                } catch (Exception $e) {
                    $autoOpenId = is_numeric($request->receiver_id) ? (int) $request->receiver_id : null;
                }
            }

            // Ensure newly opened seller thread appears in sidebar even before first message
            if ($autoOpenId && $autoOpenId !== $userId && !isset($contacts[$autoOpenId])) {
                $otherUser = Customer::select('customer_id', 'customer_name', 'customer_image')->find($autoOpenId);
                if ($otherUser) {
                    $contacts[$autoOpenId] = [
                        'user' => $otherUser,
                        'user_image' => SiteHelper::getCustomerAvatarUrl($otherUser->customer_image),
                        'last_message' => '',
                        'last_message_at' => null,
                        'unread_count' => 0,
                    ];
                }
            }

            uasort($contacts, function ($a, $b) {
                if ($a['last_message_at'] == $b['last_message_at']) {
                    return 0;
                }
                return ($a['last_message_at'] < $b['last_message_at']) ? 1 : -1;
            });

            return view('chat', compact('contacts', 'autoOpenId', 'pagesDetail'));
        } catch (Exception $e) {
            Log::error('Chat index error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Unable to load messages right now.');
        }
    }

    public function show($otherId)
    {
        try {
            $userId = (int) Session::get('customer_id');
            $otherId = (int) $otherId;

            if ($otherId <= 0 || $otherId === $userId) {
                return response()->json(['status' => 'error', 'message' => 'Invalid conversation target.'], 404);
            }

            $receiver = Customer::select('customer_id', 'customer_name', 'customer_image')->find($otherId);
            if (!$receiver) {
                return response()->json(['status' => 'error', 'message' => 'User not found.'], 404);
            }

            Chat::where('sender_id', $otherId)
                ->where('receiver_id', $userId)
                ->where('is_read', false)
                ->update(['is_read' => true]);

            $sender = Customer::select('customer_id', 'customer_name', 'customer_image')->find($userId);
            $senderImage = SiteHelper::getCustomerAvatarUrl($sender->customer_image ?? null);

            $messages = Chat::where(function ($q) use ($userId, $otherId) {
                $q->where('sender_id', $userId)->where('receiver_id', $otherId);
            })->orWhere(function ($q) use ($userId, $otherId) {
                $q->where('sender_id', $otherId)->where('receiver_id', $userId);
            })
                ->orderBy('created_at', 'asc')
                ->get();

            $receiverData = [
                'customer_id' => $receiver->customer_id,
                'customer_name' => $receiver->customer_name,
                'user_image' => SiteHelper::getCustomerAvatarUrl($receiver->customer_image),
            ];

            return response()->json([
                'status' => 'success',
                'messages' => $messages,
                'receiver' => $receiverData,
                'sender_image' => $senderImage,
            ]);
        } catch (Exception $e) {
            Log::error('Chat show error: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Unable to load conversation.',
            ], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $userId = (int) Session::get('customer_id');

            $request->validate([
                'receiver_id' => 'required',
                'message' => 'required|string|max:2000',
                'product_id' => 'nullable',
            ]);

            $receiverId = $request->receiver_id;
            try {
                $receiverId = Crypt::decrypt($receiverId);
            } catch (Exception $e) {
                // Allow numeric ID from ajax list when present
            }
            $receiverId = is_numeric($receiverId) ? (int) $receiverId : 0;

            if ($receiverId <= 0 || $receiverId === $userId || !Customer::where('customer_id', $receiverId)->exists()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Invalid recipient.',
                ], 422);
            }

            $productId = $request->product_id;
            if (!empty($productId)) {
                try {
                    $productId = Crypt::decrypt($productId);
                } catch (Exception $e) {
                    // Keep numeric fallback
                }
                $productId = (is_numeric($productId) && Product::where('product_id', (int) $productId)->exists())
                    ? (int) $productId
                    : null;
            } else {
                $productId = null;
            }

            $sender = Customer::select('customer_id', 'customer_name', 'customer_image')->find($userId);
            $senderImage = SiteHelper::getCustomerAvatarUrl($sender->customer_image ?? null);

            $cleanMessage = trim(strip_tags($request->message));
            if ($cleanMessage === '') {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Message cannot be empty.',
                ], 422);
            }

            $chat = Chat::create([
                'sender_id' => $userId,
                'receiver_id' => $receiverId,
                'product_id' => $productId,
                'message' => $cleanMessage,
                'is_read' => false,
            ]);

            try {
                event(new \App\Events\MessageSent($chat, $senderImage));
            } catch (Exception $e) {
                Log::warning('Pusher broadcast failed: ' . $e->getMessage());
            }

            return response()->json([
                'status' => 'success',
                'chat' => $chat,
                'sender_image' => $senderImage,
            ]);
        } catch (Exception $e) {
            Log::error('Chat store error: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to send message.',
            ], 500);
        }
    }

    /**
     * Authorize Pusher private-chat channels for customer-session users.
     */
    public function pusherAuth(Request $request)
    {
        $userId = (int) Session::get('customer_id');
        $socketId = (string) $request->input('socket_id', '');
        $channelName = (string) $request->input('channel_name', '');

        if ($userId <= 0 || $socketId === '' || $channelName !== 'private-chat.' . $userId) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $key = config('broadcasting.connections.pusher.key');
        $secret = config('broadcasting.connections.pusher.secret');

        if (empty($key) || empty($secret)) {
            return response()->json(['message' => 'Broadcasting not configured'], 500);
        }

        $signature = hash_hmac('sha256', $socketId . ':' . $channelName, $secret);

        return response()->json([
            'auth' => $key . ':' . $signature,
        ]);
    }
}
