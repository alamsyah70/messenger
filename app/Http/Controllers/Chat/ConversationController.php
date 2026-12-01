<?php

namespace App\Http\Controllers\Chat;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use App\Models\MessageRead;

class ConversationController extends Controller
{
    /**
     * Membuka atau membuat percakapan pribadi.
     */
    public function open(User $user)
    {
        $currentUser = auth()->user();

        // Tidak boleh membuka percakapan dengan diri sendiri.
        abort_if($currentUser->id === $user->id, 403);

        // Super Admin dan Admin Pusat boleh lintas cabang.
        $isGlobal = $currentUser->hasAnyRole([
            'Super Admin',
            'Admin Pusat',
        ]);

        // Pengguna non-global hanya dapat menghubungi
        // pengguna dari cabang yang sama.
        if (!$isGlobal) {
            abort_unless(
                $currentUser->branch_id !== null &&
                $currentUser->branch_id === $user->branch_id,
                403,
                'Anda hanya dapat menghubungi pengguna dari cabang yang sama.'
            );
        }

        $directKey = Conversation::makeDirectKey(
            $currentUser->id,
            $user->id
        );

        $conversation = DB::transaction(function () use (
            $directKey,
            $currentUser,
            $user
        ) {
            $conversation = Conversation::firstOrCreate(
                ['direct_key' => $directKey],
                [
                    'type' => 'direct',
                    'created_by' => $currentUser->id,
                ]
            );

            // Pastikan kedua user terdaftar sebagai anggota.
            $conversation->users()->syncWithoutDetaching([
                $currentUser->id,
                $user->id,
            ]);

            return $conversation;
        });

        return redirect()->route('chat.show', $conversation->id);
    }

    /**
     * Menampilkan isi percakapan.
     */
   
    
    public function show(Conversation $conversation)
    {
        $currentUser = auth()->user();

        abort_unless(
            $conversation->isMember($currentUser->id),
            403,
            'Anda bukan anggota percakapan ini.'
        );

        $conversation->load('users.branch');

        $messages = $conversation->messages()
            ->with(['sender', 'reads'])
            ->latest()
            ->limit(100)
            ->get()
            ->sortBy('created_at')
            ->values();

        $contact = $conversation->users
            ->firstWhere('id', '!=', $currentUser->id);

        // Daftar kontak untuk sidebar Messenger.
        $users = User::query()
            ->with('branch')
            ->where('id', '!=', $currentUser->id)
            ->when(
                !$currentUser->isGlobalUser(),
                fn ($query) => $query->where(
                    'branch_id',
                    $currentUser->branch_id
                )
            )
            ->orderBy('name')
            ->limit(100)
            ->get();

        return view('chat.show', compact(
            'conversation',
            'messages',
            'contact',
            'users'
        ));
    }


}
