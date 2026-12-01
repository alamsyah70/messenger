@extends('layouts.app')

@section('title', 'Login | ATK MDI Messenger')

@section('content')

<div class="auth-wrapper">

    <div class="auth-container">

        <div class="auth-brand">
            <div class="brand-icon">
                <i class="bi bi-chat-square-dots-fill"></i>
            </div>

            <p>Masuk untuk melanjutkan komunikasi</p>
        </div>

        <div class="auth-card">

            <h5 class="mb-4">Sign in to your account</h5>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Username</label>

                    <input
                        type="text"
                        name="username"
                        class="form-control"
                        placeholder="Masukkan username"
                        value="{{ old('username') }}"
                        autocomplete="username"
                        required
                        autofocus
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>

                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        placeholder="Masukkan password"
                        autocomplete="current-password"
                        required
                    >
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">

                    <div class="form-check">
                        <input
                            type="checkbox"
                            class="form-check-input"
                            name="remember"
                            id="remember"
                        >

                        <label for="remember" class="form-check-label text-muted">
                            Ingat saya
                        </label>
                    </div>

                </div>

                <button type="submit" class="btn btn-primary w-100 py-2">
                    <i class="bi bi-box-arrow-in-right me-1"></i>
                    Sign in
                </button>

            </form>

        </div>

        <div class="auth-card mt-3 text-center py-3">
            <span class="text-muted">
                Belum memiliki akun?
            </span>

            <a href="{{ route('register') }}">
                Buat akun
            </a>
        </div>

        <div class="auth-footer">
            MDI Messenger · Internal Communication System
        </div>

    </div>

</div>

@endsection
