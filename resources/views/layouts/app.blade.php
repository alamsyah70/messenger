<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'ATK MDI Messenger')</title>

    <meta name="theme-color" content="#0d1117">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>

        /* Online status pada avatar kontak */
        .contact-online-dot {
            position: absolute;
            width: 11px;
            height: 11px;
            right: 0;
            bottom: 0;
            border: 2px solid #161b22;
            border-radius: 50%;
            background: #6e7681;
        }

        .contact-online-dot.is-online {
            background: #3fb950;
        }

        .contact-presence {
            font-size: 10px;
            white-space: nowrap;
        }

        .contact-presence.status-online {
            color: #3fb950;
        }

        .contact-presence.status-offline {
            color: #8b949e;
        }

        .contact-typing {
            color: #58a6ff;
            font-size: 10px;
            font-style: italic;
        }

        .contact-details {
            min-width: 0;
        }

        /* STATUS ONLINE */
        .status-online {
            color: #3fb950;
            font-size: 11px;
            white-space: nowrap;
        }

        .status-online i {
            font-size: 7px;
        }

        /* STATUS OFFLINE */
        .status-offline {
            color: #8b949e;
            font-size: 11px;
            white-space: nowrap;
        }

        .status-offline i {
            font-size: 7px;
        }

        /* DAFTAR CHAT */
        .contact-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px 15px;
            color: inherit;
            border-bottom: 1px solid var(--border-color);
            transition: background .2s ease;
        }

        .contact-item:hover {
            background: rgba(88, 166, 255, .10);
            color: inherit;
        }

        .contact-details {
            flex: 1;
            min-width: 0;
        }

        .contact-action {
            color: #58a6ff;
            opacity: 0;
            transition: opacity .2s ease;
        }

        .contact-item:hover .contact-action {
            opacity: 1;
        }

        :root {
            --bg-primary: #0d1117;
            --bg-secondary: #161b22;
            --bg-tertiary: #21262d;
            --bg-hover: #292e36;

            --border-color: #30363d;

            --text-primary: #e6edf3;
            --text-secondary: #8b949e;

            --accent-blue: #2f81f7;
            --accent-green: #238636;
            --accent-red: #da3633;

            --radius: 8px;
        }

        * {
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            min-height: 100%;
            background: var(--bg-primary);
            color: var(--text-primary);
            font-family: -apple-system, BlinkMacSystemFont,
                         "Segoe UI", Helvetica, Arial, sans-serif;
        }

        body {
            font-size: 14px;
        }

        a {
            color: var(--accent-blue);
            text-decoration: none;
        }

        a:hover {
            color: #79c0ff;
        }

        /* GLOBAL */

        .text-muted {
            color: var(--text-secondary) !important;
        }

        .border-dark-custom {
            border-color: var(--border-color) !important;
        }

        .bg-dark-custom {
            background: var(--bg-secondary) !important;
        }

        .page-wrapper {
            min-height: 100vh;
            background: var(--bg-primary);
        }

        .app-card {
            background: var(--bg-secondary);
            border: 1px solid var(--border-color);
            border-radius: var(--radius);
        }

        /* BUTTON */

        .btn {
            border-radius: 6px;
            font-weight: 500;
            transition: .18s ease;
        }

        .btn-primary {
            background: #238636;
            border-color: #238636;
            color: #fff;
        }

        .btn-primary:hover {
            background: #2ea043;
            border-color: #2ea043;
        }

        .btn-success {
            background: #238636;
            border-color: #238636;
        }

        .btn-outline-secondary {
            color: var(--text-secondary);
            border-color: var(--border-color);
        }

        .btn-outline-secondary:hover {
            color: var(--text-primary);
            background: var(--bg-hover);
            border-color: #8b949e;
        }

        .btn-dark-custom {
            background: var(--bg-tertiary);
            border: 1px solid var(--border-color);
            color: var(--text-primary);
        }

        .btn-dark-custom:hover {
            background: var(--bg-hover);
            color: #fff;
        }

        /* INPUT */

        .form-control,
        .form-select {
            background: var(--bg-primary);
            border: 1px solid var(--border-color);
            color: var(--text-primary);
            border-radius: 6px;
            min-height: 39px;
        }

        .form-control:focus,
        .form-select:focus {
            background: var(--bg-primary);
            color: var(--text-primary);
            border-color: var(--accent-blue);
            box-shadow: 0 0 0 3px rgba(47,129,247,.18);
        }

        .form-control::placeholder {
            color: #6e7681;
        }

        .form-select option {
            background: var(--bg-secondary);
            color: var(--text-primary);
        }

        .form-label {
            color: var(--text-primary);
            font-weight: 600;
            font-size: 13px;
            margin-bottom: 7px;
        }

        .input-group-text {
            background: var(--bg-tertiary);
            border-color: var(--border-color);
            color: var(--text-secondary);
        }

        /* ALERT */

        .alert {
            border-radius: 6px;
            border-width: 1px;
            font-size: 13px;
        }

        .alert-danger {
            background: rgba(218,54,51,.12);
            color: #ff7b72;
            border-color: rgba(218,54,51,.4);
        }

        .alert-success {
            background: rgba(35,134,54,.12);
            color: #3fb950;
            border-color: rgba(35,134,54,.4);
        }

        /* AUTH */

        .auth-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 15px;
            background:
                radial-gradient(
                    circle at 50% 0%,
                    rgba(47,129,247,.09),
                    transparent 45%
                ),
                var(--bg-primary);
        }

        .auth-container {
            width: 100%;
            max-width: 400px;
        }

        .auth-brand {
            text-align: center;
            margin-bottom: 25px;
        }

        .brand-icon {
            width: 55px;
            height: 55px;
            margin: 0 auto 15px;
            border-radius: 14px;
            background: linear-gradient(135deg,#2f81f7,#1f6feb);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 27px;
            color: white;
            box-shadow: 0 8px 25px rgba(47,129,247,.2);
        }

        .auth-brand h4 {
            font-weight: 600;
            margin-bottom: 5px;
        }

        .auth-brand p {
            color: var(--text-secondary);
            font-size: 13px;
        }

        .auth-card {
            background: var(--bg-secondary);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 25px;
            box-shadow: 0 8px 30px rgba(0,0,0,.2);
        }

        .auth-footer {
            text-align: center;
            color: var(--text-secondary);
            font-size: 12px;
            margin-top: 25px;
        }

        /* CHAT */

        .messenger-layout {
            height: 100vh;
            display: flex;
            overflow: hidden;
            background: var(--bg-primary);
        }

        .messenger-sidebar {
            width: 350px;
            min-width: 300px;
            display: flex;
            flex-direction: column;
            background: var(--bg-secondary);
            border-right: 1px solid var(--border-color);
        }

        .messenger-header {
            min-height: 65px;
            padding: 12px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid var(--border-color);
        }

        .messenger-brand {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .messenger-brand-icon {
            width: 36px;
            height: 36px;
            background: #1f6feb;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 18px;
        }

        .messenger-search {
            padding: 12px;
            border-bottom: 1px solid var(--border-color);
        }

        .messenger-search .form-control {
            background: var(--bg-primary);
        }

        .contact-list {
            flex: 1;
            overflow-y: auto;
        }

        .contact-item {
            padding: 13px 15px;
            display: flex;
            gap: 12px;
            align-items: center;
            cursor: pointer;
            border-bottom: 1px solid rgba(48,54,61,.6);
            transition: background .15s;
        }

        .contact-item:hover {
            background: var(--bg-hover);
        }

        .contact-avatar {
            width: 43px;
            height: 43px;
            flex-shrink: 0;
            border-radius: 50%;
            background: #1f6feb;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 16px;
        }

        .contact-details {
            min-width: 0;
            flex: 1;
        }

        .contact-name {
            color: var(--text-primary);
            font-weight: 600;
            margin-bottom: 3px;
        }

        .contact-subtitle {
            color: var(--text-secondary);
            font-size: 12px;
        }

        .messenger-footer {
            padding: 12px 15px;
            border-top: 1px solid var(--border-color);
            background: #131820;
        }

        .chat-main {
            flex: 1;
            min-width: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--bg-primary);
        }

        .chat-empty {
            text-align: center;
            max-width: 400px;
            padding: 30px;
        }

        .chat-empty-icon {
            width: 85px;
            height: 85px;
            margin: 0 auto 22px;
            border-radius: 20px;
            background: var(--bg-secondary);
            border: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--accent-blue);
            font-size: 37px;
        }

        /* SCROLLBAR */

        ::-webkit-scrollbar {
            width: 7px;
            height: 7px;
        }

        ::-webkit-scrollbar-track {
            background: transparent;
        }

        ::-webkit-scrollbar-thumb {
            background: #30363d;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #484f58;
        }

        /* DROPDOWN */

        .dropdown-menu {
            background: var(--bg-secondary);
            border: 1px solid var(--border-color);
            box-shadow: 0 8px 25px rgba(0,0,0,.3);
            border-radius: 7px;
            padding: 5px;
        }

        .dropdown-item {
            color: var(--text-primary);
            border-radius: 4px;
            font-size: 13px;
            padding: 8px 12px;
        }

        .dropdown-item:hover {
            background: var(--bg-hover);
            color: white;
        }

        .dropdown-divider {
            border-color: var(--border-color);
        }

        /* MOBILE */

        @media(max-width: 700px) {
            .messenger-sidebar {
                width: 100%;
                min-width: 0;
            }

            .chat-main {
                display: none;
            }

            .auth-card {
                padding: 21px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    @yield('content')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://js.pusher.com/8.4.0/pusher.min.js"></script>
    @stack('scripts')

</body>
</html>
