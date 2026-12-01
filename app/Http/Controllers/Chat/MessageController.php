<?php

namespace App\Http\Controllers\Chat;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\MessageRead as MessageReadModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Events\MessageRead;
use App\Events\MessageSent;
use App\Events\ChatTyping;

class MessageController extends Controller
{
    /**
     * Kirim pesan.
     */
    public function store(Request $request, Conversation $conversation)
    {
        $user = auth()->user();

        abort_unless(
            $conversation->isMember($user->id),
            403,
            'Anda tidak memiliki akses ke percakapan ini.'
        );

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:5000'],
        ], [
            'body.required' => 'Pesan tidak boleh kosong.',
            'body.max' => 'Pesan maksimal 5000 karakter.',
        ]);

        $message = $conversation->messages()->create([
            'sender_id' => $user->id,
            'type' => 'text',
            'body' => trim($validated['body']),
        ]);

        $message->load('sender');

        MessageSent::dispatch($message);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => [
                    'id' => $message->id,
                    'conversation_id' => $message->conversation_id,
                    'sender_id' => $message->sender_id,
                    'sender_name' => $user->name,
                    'body' => $message->body,
                    'time' => $message->created_at->format('H:i'),
                ],
            ]);
        }

        return redirect()
            ->route('chat.show', $conversation->id)
            ->with('success', 'Pesan berhasil dikirim.');
    }

    /**
     * Tandai pesan sebagai telah dibaca.
     */
    public function markRead(Conversation $conversation)
    {
        $user = auth()->user();

        abort_unless(
            $conversation->isMember($user->id),
            403,
            'Anda tidak memiliki akses ke percakapan ini.'
        );

        $messageIds = [];
        $now = now();

        DB::transaction(function () use (
            $conversation,
            $user,
            $now,
            &$messageIds
        ) {
            $unreadMessages = $conversation->messages()
                ->where('sender_id', '!=', $user->id)
                ->whereDoesntHave('reads', function ($query) use ($user) {
                    $query->where('user_id', $user->id);
                })
                ->get(['id']);

            foreach ($unreadMessages as $message) {
                MessageReadModel::updateOrCreate(
                    [
                        'message_id' => $message->id,
                        'user_id' => $user->id,
                    ],
                    [
                        'read_at' => $now,
                    ]
                );

                $messageIds[] = $message->id;
            }

            $conversation->users()->updateExistingPivot(
                $user->id,
                ['last_read_at' => $now]
            );
        });

        if (!empty($messageIds)) {
            MessageRead::dispatch(
                $conversation->id,
                $user->id,
                $messageIds,
                $now->toISOString()
            );
        }

        return response()->json([
            'success' => true,
            'message_ids' => $messageIds,
        ]);
    }

    /**
     * Kirim status sedang mengetik.
     */
    public function typing(
        Request $request,
        Conversation $conversation
    ) {
        $user = auth()->user();

        abort_unless(
            $conversation->isMember($user->id),
            403,
            'Anda tidak memiliki akses ke percakapan ini.'
        );

        $validated = $request->validate([
            'is_typing' => ['required', 'boolean'],
        ]);

        ChatTyping::dispatch(
            $conversation->id,
            $user->id,
            $user->name,
            (bool) $validated['is_typing']
        );

        return response()->json([
            'success' => true,
        ]);
    }
}
