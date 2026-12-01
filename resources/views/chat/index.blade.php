@extends('layouts.app')

@section('title', 'MDI Messenger')

@section('content')

<div class="messenger-layout">

    {{-- SIDEBAR BERSAMA --}}
    @include('chat.partials.sidebar')

    {{-- MAIN CHAT --}}
    <main class="chat-main">

        <div class="chat-empty">

            <div class="chat-empty-icon">
                <i class="bi bi-chat-square-text"></i>
            </div>

            <h4 class="fw-semibold mb-2">
                Selamat datang di Messenger
            </h4>

            <p class="text-muted mb-4">
                Pilih pengguna dari daftar di sebelah kiri
                untuk memulai percakapan.
            </p>

            <div class="d-flex justify-content-center gap-3 flex-wrap">

                <span class="text-muted small">
                    <i class="bi bi-shield-check me-1"></i>
                    Komunikasi internal
                </span>

                <span class="text-muted small">
                    <i class="bi bi-building me-1"></i>
                    Multi cabang
                </span>

            </div>

            <hr style="border-color:var(--border-color);margin:30px 0">

            <small class="text-muted">
                MDI Messenger
                <br>
                Internal Communication System
            </small>

        </div>

    </main>

</div>

@endsection
