{{-- resources/views/chat/partials/sidebar.blade.php --}}

<aside class="messenger-sidebar">

    <div class="messenger-header">
        <div class="messenger-brand">
            <div class="messenger-brand-icon">
                <i class="bi bi-chat-square-dots-fill"></i>
            </div>

            <div>
                <div class="fw-semibold">MDI Messenger</div>
                <small class="text-muted">Internal Communication</small>
            </div>
        </div>

        <div class="dropdown">
            <button
                class="btn btn-dark-custom btn-sm"
                type="button"
                data-bs-toggle="dropdown"
                aria-expanded="false"
            >
                <i class="bi bi-three-dots"></i>
            </button>

            <ul class="dropdown-menu dropdown-menu-end">
                <li>
                    <span class="dropdown-item-text">
                        <strong>{{ auth()->user()->name }}</strong>
                        <br>
                        <small class="text-muted">
                            {{ auth()->user()->username }}
                        </small>
                    </span>
                </li>

                <li><hr class="dropdown-divider"></li>

                <li>
                    <a href="#" class="dropdown-item">
                        <i class="bi bi-person me-2"></i>
                        Profil saya
                    </a>
                </li>

                <li>
                    <a href="#" class="dropdown-item">
                        <i class="bi bi-gear me-2"></i>
                        Pengaturan
                    </a>
                </li>

                <li><hr class="dropdown-divider"></li>

                <li>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger">
                            <i class="bi bi-box-arrow-right me-2"></i>
                            Keluar
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>

    <div class="messenger-search">
        <div class="input-group">
            <span class="input-group-text">
                <i class="bi bi-search"></i>
            </span>

            <input
                type="text"
                id="searchContact"
                class="form-control"
                placeholder="Cari pengguna..."
                autocomplete="off"
            >
        </div>
    </div>

    <div class="px-3 pt-3 pb-2 d-flex justify-content-between">
        <small class="text-muted fw-semibold">PENGGUNA</small>
        <small class="text-muted">
            {{ $users->count() }} pengguna
        </small>
    </div>

    <div class="contact-list" id="contactList">

        @forelse($users as $contactUser)

            @php
                $isOnline = $contactUser->last_seen_at
                    && $contactUser->last_seen_at->gt(now()->subMinutes(2));

                $isActive = isset($contact)
                    && $contact
                    && (int) $contact->id === (int) $contactUser->id;
            @endphp

            <a
                href="{{ route('chat.open', $contactUser->id) }}"
                class="contact-item text-decoration-none {{ $isActive ? 'active' : '' }}"
                data-name="{{ strtolower($contactUser->name) }}"
                data-username="{{ strtolower($contactUser->username) }}"
                data-user-id="{{ $contactUser->id }}"
            >

                <div class="contact-avatar">
                    {{ strtoupper(substr($contactUser->name, 0, 1)) }}

                    <span
                        class="contact-online-dot {{ $isOnline ? 'is-online' : '' }}"
                        data-presence-dot="{{ $contactUser->id }}"
                    ></span>
                </div>

                <div class="contact-details flex-grow-1 min-width-0">

                    <div class="d-flex justify-content-between align-items-center gap-2">
                        <div class="contact-name text-truncate">
                            {{ $contactUser->name }}
                        </div>

                        <small
                            class="contact-presence {{ $isOnline ? 'status-online' : 'status-offline' }}"
                            data-presence-label="{{ $contactUser->id }}"
                        >
                            {{ $isOnline ? 'Online' : 'Offline' }}
                        </small>
                    </div>

                    <div
                        class="contact-subtitle"
                        data-contact-subtitle="{{ $contactUser->id }}"
                    >
                        {{ $contactUser->branch?->nama_cabang ?? 'Tanpa cabang' }}
                    </div>

                    <div
                        class="contact-typing d-none"
                        data-typing-label="{{ $contactUser->id }}"
                    >
                        sedang mengetik...
                    </div>

                </div>

                <div class="contact-action">
                    <i class="bi bi-chat-dots"></i>
                </div>

            </a>

        @empty

            <div class="text-center p-4">
                <i class="bi bi-people fs-2 text-muted"></i>
                <p class="text-muted mt-2 mb-0">
                    Belum ada pengguna lain.
                </p>
            </div>

        @endforelse

        <div id="emptySearch" class="text-center p-4 d-none">
            <i class="bi bi-search fs-3 text-muted"></i>
            <p class="text-muted mt-2">Pengguna tidak ditemukan.</p>
        </div>

    </div>
</aside>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('searchContact');
    if (!searchInput) return;

    const contacts = document.querySelectorAll('.contact-item');
    const emptySearch = document.getElementById('emptySearch');

    searchInput.addEventListener('input', function () {
        const keyword = this.value.toLowerCase().trim();
        let visibleCount = 0;

        contacts.forEach(function (contact) {
            const name = contact.dataset.name || '';
            const username = contact.dataset.username || '';

            const matched =
                name.includes(keyword) ||
                username.includes(keyword);

            contact.style.display = matched ? 'flex' : 'none';

            if (matched) visibleCount++;
        });

        emptySearch?.classList.toggle('d-none', visibleCount > 0);
    });
});
</script>
@endpush
