@extends('layouts.app')

@section('title', 'Register | ATK MDI Messenger')

@section('content')

<div class="auth-wrapper">

    <div class="auth-container">

        <div class="auth-brand">
            <div class="brand-icon">
                <i class="bi bi-person-plus-fill"></i>
            </div>

            <p>Buat akun komunikasi internal</p>
        </div>

        <div class="auth-card">

            <h5 class="mb-4">Create your account</h5>

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Nama lengkap</label>

                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        placeholder="Nama lengkap"
                        value="{{ old('name') }}"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label">Username</label>

                    <input
                        type="text"
                        name="username"
                        class="form-control"
                        placeholder="Contoh: alamsyah"
                        value="{{ old('username') }}"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>

                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        placeholder="nama@email.com"
                        value="{{ old('email') }}"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label">Cabang</label>

                    <select name="branch_id" class="form-select" required>
                        <option value="">Pilih cabang</option>

                        @foreach($branches as $branch)
                            <option
                                value="{{ $branch->id }}"
                                @selected(old('branch_id') == $branch->id)
                            >
                                {{ $branch->kode_cabang }}
                                - {{ $branch->nama_cabang }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>

                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        placeholder="Minimal 8 karakter"
                        required
                    >
                </div>

                <div class="mb-4">
                    <label class="form-label">Konfirmasi password</label>

                    <input
                        type="password"
                        name="password_confirmation"
                        class="form-control"
                        placeholder="Ulangi password"
                        required
                    >
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2">
                    <i class="bi bi-person-check me-1"></i>
                    Create account
                </button>

            </form>

        </div>

        <div class="auth-card mt-3 text-center py-3">
            <span class="text-muted">Sudah memiliki akun?</span>

            <a href="{{ route('login') }}">
                Sign in
            </a>
        </div>

        <div class="auth-footer">
            MDI Messenger · Internal Communication System
        </div>

    </div>

</div>

@endsection
