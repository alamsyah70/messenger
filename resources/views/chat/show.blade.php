
@extends('layouts.app')

@section('title', 'Messenger | ATK MDI')

@section('content')

@php
    $currentUser = auth()->user();
    $activeContactId = $contact?->id;
@endphp

<style>
    /* =====================================================
       MAIN LAYOUT
    ===================================================== */

    .messenger-layout {
        display: flex;
        width: 100%;
        height: calc(100dvh - 130px);
        min-height: 480px;
        overflow: hidden;
        background: #0d1117;
        border: 1px solid #30363d;
        border-radius: 12px;
        color: #e6edf3;
    }

    /* =====================================================
       CONTACT SIDEBAR
    ===================================================== */

    .messenger-sidebar {
        width: 320px;
        min-width: 280px;
        display: flex;
        flex-direction: column;
        background: #161b22;
        border-right: 1px solid #30363d;
    }

    .sidebar-header {
        padding: 17px;
        border-bottom: 1px solid #30363d;
    }

    .sidebar-title {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
    }

    .sidebar-title h5 {
        margin: 0;
        color: #e6edf3;
        font-weight: 700;
    }

    .sidebar-search {
        position: relative;
    }

    .sidebar-search i {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #8b949e;
    }

    .sidebar-search input {
        width: 100%;
        padding: 9px 12px 9px 36px;
        background: #0d1117;
        color: #e6edf3;
        border: 1px solid #30363d;
        border-radius: 8px;
        outline: none;
    }

    .sidebar-search input:focus {
        border-color: #388bfd;
    }

    .sidebar-search input::placeholder {
        color: #8b949e;
    }

    .contact-list {
        flex: 1;
        overflow-y: auto;
    }

    .contact-item {
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 12px 15px;
        color: #e6edf3;
        text-decoration: none;
        border-bottom: 1px solid rgba(48, 54, 61, .45);
        transition: background .15s ease;
    }

    .contact-item:hover {
        background: #21262d;
        color: #fff;
    }

    .contact-item.active {
        background: #1f6feb;
        color: #fff;
    }

    .contact-avatar {
        width: 43px;
        height: 43px;
        min-width: 43px;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #2878ed;
        color: #fff;
        font-weight: 700;
        font-size: 17px;
    }

    .contact-avatar .online-dot {
        position: absolute;
        width: 11px;
        height: 11px;
        right: 0;
        bottom: 0;
        border: 2px solid #161b22;
        border-radius: 50%;
        background: #3fb950;
    }

    .contact-item.active .online-dot {
        border-color: #1f6feb;
    }

    .contact-info {
        flex: 1;
        min-width: 0;
    }

    .contact-name {
        font-size: 13px;
        font-weight: 600;
        overflow: hidden;
        white-space: nowrap;
        text-overflow: ellipsis;
    }

    .contact-branch {
        font-size: 11px;
        color: #8b949e;
        margin-top: 3px;
        overflow: hidden;
        white-space: nowrap;
        text-overflow: ellipsis;
    }

    .contact-item.active .contact-branch {
        color: rgba(255,255,255,.75);
    }

    .contact-status {
        font-size: 10px;
        color: #3fb950;
        white-space: nowrap;
    }

    .contact-status.offline {
        color: #8b949e;
    }

    .contact-empty {
        padding: 25px 15px;
        text-align: center;
        color: #8b949e;
        font-size: 12px;
    }

    /* =====================================================
       CHAT PANEL
    ===================================================== */

    .messenger-chat {
        flex: 1;
        min-width: 0;
        display: flex;
        flex-direction: column;
        background: #0d1117;
    }

    .dm-header {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 13px 18px;
        min-height: 70px;
        background: #161b22;
        border-bottom: 1px solid #30363d;
    }

    .dm-avatar {
        width: 42px;
        height: 42px;
        min-width: 42px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #2878ed;
        color: white;
        font-weight: 700;
    }

    .dm-contact-name {
        color: #e6edf3;
        font-weight: 600;
        font-size: 14px;
    }

    .dm-contact-info {
        color: #8b949e;
        font-size: 11px;
        margin-top: 3px;
    }

    .dm-connection-status {
        font-size: 11px;
        color: #8b949e;
        margin-left: auto;
        white-space: nowrap;
    }

    .dm-connection-status.connected {
        color: #3fb950;
    }

    .dm-connection-status.disconnected {
        color: #f85149;
    }

    .dm-connection-status.connecting {
        color: #d29922;
    }

    /* =====================================================
       MESSAGE AREA
    ===================================================== */

    .dm-messages {
        flex: 1;
        min-height: 0;
        overflow-y: auto;
        padding: 22px;
        display: flex;
        flex-direction: column;
        gap: 13px;
    }

    .dm-message-row {
        display: flex;
        width: 100%;
    }

    .dm-message-row.mine {
        justify-content: flex-end;
    }

    .dm-bubble {
        max-width: min(75%, 600px);
        padding: 10px 13px;
        border-radius: 12px;
        background: #21262d;
        color: #e6edf3;
        overflow-wrap: anywhere;
    }

    .dm-message-row.mine .dm-bubble {
        background: #1f6feb;
        color: white;
        border-bottom-right-radius: 3px;
    }

    .dm-message-row:not(.mine) .dm-bubble {
        border-bottom-left-radius: 3px;
    }

    .dm-sender {
        font-size: 11px;
        font-weight: 600;
        margin-bottom: 4px;
        color: #79c0ff;
    }

    .dm-body {
        white-space: pre-wrap;
        font-size: 14px;
        line-height: 1.5;
    }

    .dm-time {
        font-size: 10px;
        text-align: right;
        margin-top: 5px;
        opacity: .7;
    }

    .read-indicator {
        color: rgba(255,255,255,.65);
        transition: color .2s ease;
    }

    .read-indicator.is-read {
        color: #80d8ff;
    }

    .dm-empty {
        margin: auto;
        text-align: center;
        color: #8b949e;
    }

    /* =====================================================
       COMPOSER
    ===================================================== */

    .dm-composer {
        padding: 14px 18px;
        background: #161b22;
        border-top: 1px solid #30363d;
    }

    .dm-composer textarea {
        resize: none;
        max-height: 130px;
        background: #0d1117;
        color: #e6edf3;
        border: 1px solid #30363d;
    }

    .dm-composer textarea:focus {
        background: #0d1117;
        color: #e6edf3;
        border-color: #388bfd;
        box-shadow: none;
    }

    .dm-composer textarea::placeholder {
        color: #8b949e;
    }

    .dm-send-button {
        width: 43px;
        height: 40px;
        flex-shrink: 0;
    }

    /* =====================================================
       SCROLLBAR
    ===================================================== */

    .contact-list::-webkit-scrollbar,
    .dm-messages::-webkit-scrollbar {
        width: 5px;
    }

    .contact-list::-webkit-scrollbar-thumb,
    .dm-messages::-webkit-scrollbar-thumb {
        background: #30363d;
        border-radius: 10px;
    }

    /* =====================================================
       MOBILE
    ===================================================== */

    @media(max-width: 768px) {
        .messenger-layout {
            height: calc(100dvh - 105px);
            min-height: 400px;
            border-radius: 8px;
        }

        .messenger-sidebar {
            display: none;
            width: 100%;
            min-width: 100%;
            border-right: 0;
        }

        .messenger-chat {
            width: 100%;
        }

        .messenger-layout.show-contacts .messenger-sidebar {
            display: flex;
        }

        .messenger-layout.show-contacts .messenger-chat {
            display: none;
        }

        .dm-messages {
            padding: 14px;
        }

        .dm-bubble {
            max-width: 88%;
        }

        .dm-header {
            padding: 11px 12px;
        }

        .dm-composer {
            padding: 10px;
        }
    }
</style>

<div class="messenger-layout" id="messengerLayout">

    {{-- =================================================
         SIDEBAR KONTAK
    ================================================== --}}

    {{-- SIDEBAR BERSAMA --}}
    @include('chat.partials.sidebar')

    {{-- =================================================
         PANEL CHAT
    ================================================== --}}

    <main class="messenger-chat">

        {{-- HEADER --}}

        <div class="dm-header">

            <button
                type="button"
                class="btn btn-sm btn-dark d-md-none"
                id="backToContacts"
                title="Kembali ke kontak"
            >
                <i class="bi bi-arrow-left"></i>
            </button>

            <div class="dm-avatar">
                {{ strtoupper(substr($contact?->name ?? '?', 0, 1)) }}
            </div>

            <div class="flex-grow-1 overflow-hidden">

                <div class="dm-contact-name text-truncate">
                    {{ $contact?->name ?? 'Percakapan' }}
                </div>

                <div class="dm-contact-info">
                    {{ $contact?->branch?->nama_cabang ?? 'Pengguna' }}
                </div>

            </div>

            <div
                id="connectionStatus"
                class="dm-connection-status connecting"
            >
                Menghubungkan...
            </div>

        </div>


        {{-- DAFTAR PESAN --}}

        <div class="dm-messages" id="dmMessages">

            @forelse($messages as $message)

                @php
                    $isMine = (int) $message->sender_id === (int) auth()->id();

                    $isRead = $isMine && $contact
                        && $message->reads->contains('user_id', $contact->id);
                @endphp

                <div
                    class="dm-message-row {{ $isMine ? 'mine' : '' }}"
                    data-message-id="{{ $message->id }}"
                >

                    <div class="dm-bubble">

                        @unless($isMine)
                            <div class="dm-sender">
                                {{ $message->sender?->name ?? 'Pengguna' }}
                            </div>
                        @endunless

                        <div class="dm-body">{{ $message->body }}</div>

                        <div class="dm-time">

                            {{ $message->created_at->format('H:i') }}

                            @if($isMine)

                                <i
                                    class="bi bi-check2-all ms-1 read-indicator {{ $isRead ? 'is-read' : '' }}"
                                    title="{{ $isRead ? 'Sudah dibaca' : 'Terkirim' }}"
                                ></i>

                            @endif

                        </div>

                    </div>

                </div>

            @empty

                <div class="dm-empty">

                    <i class="bi bi-chat-square-text fs-1"></i>

                    <h6 class="mt-3">
                        Mulai percakapan
                    </h6>

                    <small>
                        Kirim pesan pertama kepada
                        {{ $contact?->name ?? 'pengguna ini' }}.
                    </small>

                </div>

            @endforelse

        </div>


        {{-- FORM PESAN --}}

        <div class="dm-composer">

            <div
                id="sendError"
                class="alert alert-danger py-2 small d-none"
            ></div>

            <form
                action="{{ route('chat.messages.store', $conversation->id) }}"
                method="POST"
                id="dmForm"
            >
                @csrf

                <div class="d-flex align-items-end gap-2">

                    <textarea
                        name="body"
                        id="messageInput"
                        class="form-control"
                        rows="1"
                        maxlength="5000"
                        placeholder="Ketik pesan..."
                        required
                    >{{ old('body') }}</textarea>

                    <button
                        type="submit"
                        class="btn btn-primary dm-send-button"
                        id="sendButton"
                        title="Kirim pesan"
                    >
                        <i class="bi bi-send-fill"></i>
                    </button>

                </div>

                <small class="text-muted d-block mt-2">
                    Enter untuk mengirim · Shift + Enter untuk baris baru
                </small>

            </form>

        </div>

    </main>

</div>

@endsection


@push('scripts')

<script>
document.addEventListener('DOMContentLoaded', function () {

    const layout = document.getElementById('messengerLayout');

    const messages = document.getElementById('dmMessages');
    const form = document.getElementById('dmForm');
    const input = document.getElementById('messageInput');
    const button = document.getElementById('sendButton');

    const sendError = document.getElementById('sendError');
    const connectionStatus = document.getElementById('connectionStatus');

    const contactSearch = document.getElementById('contactSearch');
    const contactNotFound = document.getElementById('contactNotFound');
    const backToContacts = document.getElementById('backToContacts');

    const conversationId = @json($conversation->id);
    const currentUserId = @json(auth()->id());

    const sendUrl = @json(route('chat.messages.store', $conversation->id));
    const readUrl = @json(route('chat.messages.read', $conversation->id));

    const csrfToken = document.querySelector(
        'meta[name="csrf-token"]'
    )?.content;

    let sending = false;
    let markingRead = false;
    let pusher = null;

    /* =====================================================
       MOBILE: KEMBALI KE DAFTAR KONTAK
    ===================================================== */

    if (backToContacts) {
        backToContacts.addEventListener('click', function () {
            layout.classList.add('show-contacts');
        });
    }

    /* =====================================================
       PENCARIAN KONTAK
    ===================================================== */

    if (contactSearch) {

        contactSearch.addEventListener('input', function () {

            const keyword = this.value.trim().toLowerCase();

            const items = document.querySelectorAll('.contact-item');

            let visibleCount = 0;

            items.forEach(function (item) {

                const name = item.dataset.contactName || '';
                const branch = item.dataset.contactBranch || '';

                const match =
                    name.includes(keyword) ||
                    branch.includes(keyword);

                item.style.display = match ? 'flex' : 'none';

                if (match) {
                    visibleCount++;
                }

            });

            contactNotFound?.classList.toggle(
                'd-none',
                visibleCount !== 0
            );

        });

    }

    /* =====================================================
       UTILITAS
    ===================================================== */

    function scrollToBottom() {
        messages.scrollTop = messages.scrollHeight;
    }

    function showError(message) {
        sendError.textContent = message;
        sendError.classList.remove('d-none');
    }

    function hideError() {
        sendError.textContent = '';
        sendError.classList.add('d-none');
    }

    function setConnectionStatus(status, text) {

        connectionStatus.textContent = text;

        connectionStatus.classList.remove(
            'connected',
            'disconnected',
            'connecting'
        );

        connectionStatus.classList.add(status);
    }

    /* =====================================================
       APPEND PESAN
    ===================================================== */

    function appendMessage(data) {

        if (!data || !data.id) {
            return null;
        }

        const existing = messages.querySelector(
            `[data-message-id="${data.id}"]`
        );

        if (existing) {
            return existing;
        }

        const isMine =
            Number(data.sender_id) === Number(currentUserId);

        const row = document.createElement('div');

        row.className = 'dm-message-row' +
            (isMine ? ' mine' : '');

        row.dataset.messageId = data.id;

        const bubble = document.createElement('div');
        bubble.className = 'dm-bubble';

        if (!isMine) {

            const sender = document.createElement('div');

            sender.className = 'dm-sender';
            sender.textContent = data.sender_name || 'Pengguna';

            bubble.appendChild(sender);
        }

        const body = document.createElement('div');

        body.className = 'dm-body';
        body.textContent = data.body || '';

        const time = document.createElement('div');

        time.className = 'dm-time';
        time.textContent = data.time || '';

        if (isMine) {

            const indicator = document.createElement('i');

            indicator.className =
                'bi bi-check2-all ms-1 read-indicator';

            indicator.title = 'Terkirim';

            time.appendChild(indicator);
        }

        bubble.appendChild(body);
        bubble.appendChild(time);

        row.appendChild(bubble);

        const empty = messages.querySelector('.dm-empty');

        if (empty) {
            empty.remove();
        }

        messages.appendChild(row);

        scrollToBottom();

        return row;
    }

    /* =====================================================
       MARK AS READ
    ===================================================== */

    async function markMessagesRead() {

        if (
            markingRead ||
            document.hidden ||
            !csrfToken
        ) {
            return;
        }

        markingRead = true;

        try {

            const response = await fetch(readUrl, {

                method: 'POST',

                credentials: 'same-origin',

                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },

                body: JSON.stringify({})

            });

            if (!response.ok) {
                console.error(
                    'Gagal menandai pesan dibaca:',
                    response.status
                );
            }

        } catch (error) {

            console.error('Mark read error:', error);

        } finally {

            markingRead = false;
        }
    }

    /* =====================================================
       KIRIM PESAN AJAX
    ===================================================== */

    form.addEventListener('submit', async function (event) {

        event.preventDefault();

        const body = input.value.trim();

        if (!body || sending) {
            return;
        }

        hideError();

        sending = true;
        button.disabled = true;

        button.innerHTML =
            '<span class="spinner-border spinner-border-sm"></span>';

        try {

            const response = await fetch(sendUrl, {

                method: 'POST',

                credentials: 'same-origin',

                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },

                body: JSON.stringify({
                    body: body
                })

            });

            const result = await response.json();

            if (!response.ok) {
                throw new Error(
                    result.message || 'Pesan gagal dikirim.'
                );
            }

            if (result.message) {
                appendMessage(result.message);
            }

            input.value = '';
            input.focus();

        } catch (error) {

            showError(
                error.message || 'Terjadi kesalahan saat mengirim pesan.'
            );

        } finally {

            sending = false;
            button.disabled = false;

            button.innerHTML =
                '<i class="bi bi-send-fill"></i>';
        }

    });

    /* =====================================================
       ENTER UNTUK KIRIM
    ===================================================== */

    input.addEventListener('keydown', function (event) {

        if (
            event.key === 'Enter' &&
            !event.shiftKey &&
            !event.isComposing
        ) {

            event.preventDefault();

            if (input.value.trim()) {
                form.requestSubmit();
            }
        }

    });

    /* =====================================================
       AUTO HEIGHT TEXTAREA
    ===================================================== */

    input.addEventListener('input', function () {

        this.style.height = 'auto';

        this.style.height =
            Math.min(this.scrollHeight, 130) + 'px';

    });

    /* =====================================================
       PUSHER + LARAVEL REVERB
    ===================================================== */

    try {

        const pusherKey = @json(config('broadcasting.connections.reverb.key'));

        const reverbHost = @json(config('broadcasting.connections.reverb.options.host'));

        const reverbPort = Number(
            @json(config('broadcasting.connections.reverb.options.port'))
        );

        const reverbTLS = @json(
            config('broadcasting.connections.reverb.options.useTLS', false)
        );

        if (typeof Pusher === 'undefined') {
            throw new Error(
                'Pusher JS belum dimuat. Periksa script di layouts.app.'
            );
        }

        if (!pusherKey || !reverbHost || !reverbPort) {
            throw new Error(
                'Konfigurasi Reverb tidak lengkap. Periksa APP_KEY, REVERB_HOST, dan REVERB_PORT.'
            );
        }

        pusher = new Pusher(pusherKey, {

            // Wajib untuk validasi Pusher JS.
            // Koneksi tetap menuju server Reverb sendiri.
            cluster: 'mt1',

            wsHost: reverbHost,
            wsPort: reverbPort,
            wssPort: reverbPort,

            forceTLS: reverbTLS,

            enabledTransports: ['ws'],

            disableStats: true,

            authEndpoint: @json(url('broadcasting/auth')),

            auth: {
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                }
            }

        });

        /* STATUS KONEKSI */

        pusher.connection.bind('connecting', function () {

            setConnectionStatus(
                'connecting',
                'Menghubungkan...'
            );

        });

        pusher.connection.bind('connected', function () {

            setConnectionStatus(
                'connected',
                'Online'
            );

            console.log('Reverb WebSocket connected');

        });

        pusher.connection.bind('disconnected', function () {

            setConnectionStatus(
                'disconnected',
                'Terputus'
            );

        });

        pusher.connection.bind('error', function (error) {

            console.error('Reverb connection error:', error);

            setConnectionStatus(
                'disconnected',
                'Koneksi bermasalah'
            );

        });

        /* PRIVATE CHANNEL */

        const channel = pusher.subscribe(
            'private-conversation.' + conversationId
        );

        /* EVENT PESAN BARU */

        channel.bind('message.sent', function (data) {

            console.log('Pesan baru diterima:', data);

            appendMessage(data);

            if (
                Number(data.sender_id) !== Number(currentUserId) &&
                !document.hidden
            ) {
                markMessagesRead();
            }

        });

        /* EVENT PESAN DIBACA */

        channel.bind('message.read', function (data) {

            console.log('Status baca diterima:', data);

            if (
                Number(data.reader_id) === Number(currentUserId)
            ) {
                return;
            }

            (data.message_ids || []).forEach(function (id) {

                const row = messages.querySelector(
                    `[data-message-id="${id}"]`
                );

                const indicator = row?.querySelector(
                    '.read-indicator'
                );

                if (indicator) {

                    indicator.classList.add('is-read');

                    indicator.title = 'Sudah dibaca';
                }

            });

        });

        /* SUBSCRIPTION BERHASIL */

        channel.bind(
            'pusher:subscription_succeeded',
            function () {

                console.log(
                    'Private conversation subscribed:',
                    conversationId
                );

                markMessagesRead();

            }
        );

        /* SUBSCRIPTION ERROR */

        channel.bind(
            'pusher:subscription_error',
            function (status) {

                console.error(
                    'Private channel subscription error:',
                    status
                );

                setConnectionStatus(
                    'disconnected',
                    'Gagal terhubung'
                );

            }
        );

    } catch (error) {

        console.error(
            'Pusher initialization error:',
            error
        );

        setConnectionStatus(
            'disconnected',
            'Realtime tidak aktif'
        );

    }

    /* =====================================================
       TAB KEMBALI AKTIF
    ===================================================== */

    document.addEventListener(
        'visibilitychange',
        function () {

            if (!document.hidden) {
                markMessagesRead();
            }

        }
    );

    /* =====================================================
       INITIALIZATION
    ===================================================== */

    scrollToBottom();

    markMessagesRead();

    input.focus();

});
</script>

@endpush
