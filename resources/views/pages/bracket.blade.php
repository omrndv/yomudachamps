<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Bagan Turnamen - {{ $season->name }}</title>
    
    <link rel="preconnect" href="https://api.fontshare.com" crossorigin>
    <link href="https://api.fontshare.com/v2/css?f[]=satoshi@400,500,700,900&display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/@sweetalert2/theme-dark@4/dark.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root {
            --bg-primary: #1e1e24;
            --bg-secondary: #141416;
            --bg-card: #2d2d35;
            --border-color: #3f3f46;
            --accent-orange: #ff7a00;
            --text-light: #f4f4f5;
            --text-dim: #a1a1aa;
        }

        /* Empty state */
        .bracket-empty-state {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100%;
            min-height: 300px;
            gap: 12px;
            color: var(--text-dim);
            text-align: center;
            padding: 40px 24px;
        }

        .bracket-empty-state i {
            font-size: 3rem;
            color: #3f3f52;
        }

        .bracket-empty-state h6 {
            font-size: 0.9rem;
            font-weight: 700;
            color: #71717a;
            margin: 0;
        }

        .bracket-empty-state p {
            font-size: 0.75rem;
            color: #52525b;
            margin: 0;
            max-width: 220px;
            line-height: 1.5;
        }

        /* Allow default mobile pull-to-refresh and page scroll while maintaining clean structure */
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
            width: 100%;
            overscroll-behavior-y: auto;
        }

        body {
            font-family: 'Satoshi', 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-secondary);
            color: var(--text-light);
            display: flex;
            flex-direction: column;
            -webkit-font-smoothing: antialiased;
            -webkit-user-select: none;
            user-select: none;
        }

        /* Header Style - Fixed height */
        .bracket-header {
            padding: 10px 0;
            background-color: var(--bg-primary);
            border-bottom: 1px solid var(--border-color);
            flex-shrink: 0;
        }

        .bracket-header-inner {
            display: grid;
            grid-template-columns: 1fr auto 1fr;
            align-items: center;
            gap: 8px;
            padding: 0 12px;
        }

        .bracket-header-left {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .bracket-header-center {
            text-align: center;
        }

        .bracket-header-right {
            display: flex;
            justify-content: flex-end;
        }

        /* Search Area Container - Fixed height */
        .search-area-container {
            padding: 8px 15px 4px 15px;
            background-color: var(--bg-secondary);
            flex-shrink: 0;
            position: relative;
            z-index: 999;
        }

        .search-hint {
            text-align: center;
            font-size: 0.62rem;
            color: var(--text-dim);
            margin-top: 5px;
            letter-spacing: 0.2px;
        }

        .search-wrapper {
            max-width: 360px;
            margin: 0 auto;
            position: relative;
        }

        @keyframes pulse-search-glow {
            0% { 
                box-shadow: 0 0 15px rgba(255, 122, 0, 0.45); 
                border-color: rgba(255, 122, 0, 0.8);
            }
            50% { 
                box-shadow: 0 0 35px rgba(255, 122, 0, 0.95); 
                border-color: rgba(255, 122, 0, 1);
            }
            100% { 
                box-shadow: 0 0 15px rgba(255, 122, 0, 0.45); 
                border-color: rgba(255, 122, 0, 0.8);
            }
        }

        .search-input-group {
            background-color: #0b0b0c !important;
            border: 2px solid var(--accent-orange) !important;
            border-radius: 10px !important;
            padding: 4px 8px !important;
            position: relative;
            animation: pulse-search-glow 1.8s infinite;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .search-input-group:focus-within {
            border-color: #ffaa44 !important;
            box-shadow: 0 0 35px rgba(255, 122, 0, 0.85) !important;
            background-color: #000000 !important;
            animation: none;
        }

        .search-input-group input {
            background: transparent;
            border: none;
            color: #ffffff;
            font-size: 0.82rem !important;
            font-weight: 700 !important;
            letter-spacing: 0.3px;
            outline: none;
            padding: 5px 30px 5px 8px; /* Extra padding right for clear button */
            width: 100%;
        }

        .search-input-group input::placeholder {
            color: var(--text-dim);
        }

        .search-icon-btn {
            background: transparent;
            border: none;
            color: var(--text-dim);
            padding: 0 6px;
            cursor: pointer;
            transition: color 0.2s ease;
        }

        .search-icon-btn:hover {
            color: var(--accent-orange);
        }

        /* Clear button inside input */
        .search-clear-btn {
            position: absolute;
            right: 32px;
            top: 50%;
            transform: translateY(-50%);
            background: transparent;
            border: none;
            color: var(--text-dim);
            font-size: 0.8rem;
            display: none;
            cursor: pointer;
            padding: 0 4px;
        }

        .search-clear-btn:hover {
            color: #ffffff;
        }

        /* Search Results Panel with smooth fade-in */
        .search-results-panel {
            background-color: #16161a;
            border: 1px solid rgba(255, 122, 0, 0.25);
            border-radius: 10px;
            padding: 14px;
            margin-top: 8px;
            text-align: left;
            font-size: 0.75rem;
            box-shadow: 0 12px 35px rgba(0,0,0,0.75);
            position: absolute;
            width: 100%;
            left: 0;
            z-index: 99999;
            display: none;
            animation: fadeIn 0.2s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-5px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Sticky Round Titles Bar - Fixed height */
        .round-headers-bar {
            display: flex;
            background-color: var(--bg-primary);
            border-bottom: 1px solid var(--border-color);
            padding: 4px 30px;
            white-space: nowrap;
            overflow-x: hidden;
            font-size: 0.7rem;
            font-weight: 800;
            color: #d4d4d8;
            text-transform: uppercase;
            letter-spacing: 1px;
            flex-shrink: 0;
            position: relative;
            z-index: 5;
        }

        .round-header-item {
            width: 185px;
            margin-right: 80px;
            flex-shrink: 0;
            text-align: center;
        }

        .round-countdown-wrap {
            margin-top: 3px;
        }
        .round-countdown-label {
            display: inline-block;
            font-size: 0.58rem;
            font-weight: 600;
            letter-spacing: 0.5px;
            padding: 2px 8px;
            border-radius: 20px;
            text-transform: none;
            line-height: 1.3;
        }
        .countdown-active {
            background: rgba(255, 122, 0, 0.15);
            color: var(--accent-orange);
            animation: countdownPulse 2s ease-in-out infinite;
        }
        .countdown-done {
            background: rgba(16, 185, 129, 0.15);
            color: #10b981;
        }
        .countdown-waiting {
            background: rgba(161, 161, 170, 0.1);
            color: var(--text-dim);
        }
        @keyframes countdownPulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.6; }
        }

        /* Bracket container layout */
        .bracket-container {
            padding: 30px 30px 40px 30px;
            overflow: auto;
            white-space: nowrap;
            cursor: grab;
            scrollbar-width: thin;
            scrollbar-color: var(--accent-orange) var(--bg-secondary);
            scroll-behavior: smooth;
            flex-grow: 1; /* Takes exactly the remaining viewport height */
            transform: translate3d(0, 0, 0);
            will-change: scroll-position;
            position: relative;
            z-index: 1;
            -webkit-overflow-scrolling: touch; /* Smooth kinetic scroll for iOS Safari */
        }

        .bracket-container:active {
            cursor: grabbing;
        }

        .bracket-container::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }

        .bracket-container::-webkit-scrollbar-track {
            background: var(--bg-secondary);
        }

        .bracket-container::-webkit-scrollbar-thumb {
            background: var(--border-color);
            border-radius: 3px;
        }

        .bracket-container::-webkit-scrollbar-thumb:hover {
            background: var(--accent-orange);
        }

        /* Bracket Column per Round */
        .bracket-round {
            display: inline-block;
            height: 4600px;
            vertical-align: top;
            width: 185px;
            margin-right: 80px;
            position: relative;
        }

        /* Challonge Match Card */
        .match-card {
            background-color: #323239;
            border: 1px solid #47474f;
            border-radius: 8px;
            width: 185px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.45);
            transition: all 0.2s ease;
        }

        .match-card:hover {
            border-color: #6b6b78;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.55);
        }

        /* BYE Phantom Card CSS dihapus — BYE match tidak dirender di Babak 1,
           tim BYE langsung tampil di Babak 2 (sudah di-advance oleh backend) */

        /* Beautiful glowing focus animation */
        .match-card.focus-glow {
            border-color: var(--accent-orange) !important;
            box-shadow: 0 0 20px rgba(255, 122, 0, 0.7) !important;
            transform: scale(1.04);
            animation: pulse-border 1.2s infinite alternate;
        }

        .match-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #1c1c21;
            border-bottom: 1px solid #3a3a42;
            padding: 4px 8px;
            font-size: 0.58rem;
            font-weight: 700;
            color: #71717a;
        }

        .match-card-time {
            color: var(--accent-orange);
        }

        .team-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 24px;
            font-size: 0.68rem;
            padding-left: 6px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            background-color: #323239;
            color: var(--text-light);
            cursor: pointer;
            transition: background 0.15s ease;
        }

        .team-row:last-of-type {
            border-bottom: none;
        }

        .team-row:hover {
            background-color: #373740;
        }

        .team-info {
            display: flex;
            align-items: center;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            flex-grow: 1;
        }

        .team-seed {
            font-size: 0.58rem;
            color: var(--text-dim);
            margin-right: 5px;
            font-weight: 600;
        }

        .team-name {
            font-weight: 500;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .team-score-box {
            width: 26px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.72rem;
            background-color: #1c1c21;
            color: #71717a;
            border-left: 1px solid #3a3a42;
            flex-shrink: 0;
        }

        .team-row.winner {
            background-color: rgba(255, 122, 0, 0.12);
            border-left: 2px solid var(--accent-orange);
        }

        .team-row.winner .team-name {
            color: #ffffff;
            font-weight: 700;
        }

        .team-row.winner .team-score-box {
            background-color: var(--accent-orange);
            color: #000000;
            font-weight: 800;
        }

        .team-row.loser {
            opacity: 0.38;
        }

        .team-row .text-muted {
            color: #3f3f46 !important;
            opacity: 0.3;
        }

        .italic {
            font-style: italic;
        }

        .team-highlighted {
            background-color: #373740 !important;
        }
        .team-highlighted .team-name {
            color: var(--accent-orange) !important;
        }

        .bronze-match-wrapper {
            position: absolute;
            top: calc(50% + 100px);
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            flex-direction: column;
            align-items: center;
            z-index: 50;
        }

        .bronze-match-title {
            font-size: 0.6rem;
            font-weight: 800;
            color: var(--accent-orange);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 6px;
            text-align: center;
        }

        .round-connectors {
            position: absolute;
            top: 0;
            left: 185px;
            width: 80px;
            height: 100%;
            pointer-events: none;
            z-index: 1;
        }

        .connector-line {
            fill: none;
            stroke: #5a5a6e;
            stroke-width: 1.5;
            transition: stroke 0.2s ease, stroke-width 0.2s ease;
        }

        .connector-line.highlighted {
            stroke: var(--accent-orange);
            stroke-width: 2.2;
        }

        /* Team Path Highlight on Hover */
        .team-row.team-path-highlight {
            background-color: rgba(255, 122, 0, 0.25) !important;
            color: #ffffff !important;
            font-weight: 700 !important;
            box-shadow: inset 3px 0 0 var(--accent-orange);
        }

        .match-card.match-path-highlight {
            border-color: var(--accent-orange) !important;
            box-shadow: 0 0 16px rgba(255, 122, 0, 0.5) !important;
            transform: scale(1.025);
            z-index: 60 !important;
        }

        .connector-line.line-path-highlight {
            stroke: var(--accent-orange) !important;
            stroke-width: 3px !important;
            filter: drop-shadow(0 0 6px rgba(255, 122, 0, 0.8));
            opacity: 1 !important;
        }

        /* Action Buttons on Result Card */
        .result-actions-wrapper {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }

        .btn-whatsapp-chat {
            background-color: #25d366;
            color: #ffffff;
            border: none;
            font-weight: bold;
            font-size: 0.72rem;
            padding: 6px 14px;
            border-radius: 50px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: background-color 0.2s ease;
        }

        .btn-whatsapp-chat:hover {
            background-color: #1ebe5d;
            color: #ffffff;
        }

        /* ==========================================================================
           RESPONSIVE MOBILE STYLES (Screens <= 576px)
           ========================================================================== */
        @media (max-width: 576px) {
            .round-headers-bar {
                padding: 6px 15px;
            }
            
            .round-header-item {
                width: 155px;
                margin-right: 40px;
            }

            .bracket-container {
                padding: 20px 15px 30px 15px;
            }

            .bracket-round {
                width: 155px;
                margin-right: 40px;
            }

            .match-card {
                width: 155px;
            }

            .round-connectors {
                left: 155px;
                width: 40px;
            }

            .team-row {
                font-size: 0.63rem;
                height: 20px;
            }

            .team-score-box {
                width: 20px;
                height: 20px;
                font-size: 0.65rem;
            }

            .team-seed {
                font-size: 0.52rem;
                margin-right: 4px;
            }

            .match-card-header {
                font-size: 0.54rem;
                padding: 2px 4px;
            }
        }

        /* Floating Live Chat Widget CSS */
        .chat-widget-wrapper {
            position: fixed;
            bottom: 24px;
            right: 24px;
            z-index: 1050;
            font-family: 'Satoshi', 'Plus Jakarta Sans', sans-serif;
        }

        .round-countdown-label {
            font-variant-numeric: tabular-nums;
        }
        .header-main {
            gap: 10px;
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }
        .chat-toggle-btn {
            width: 52px;
            height: 52px;
            border-radius: 50%;
            background-color: var(--accent-orange);
            color: #000000;
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            box-shadow: 0 10px 30px rgba(255, 122, 0, 0.3);
        }

        .chat-toggle-btn:hover {
            transform: scale(1.08) rotate(5deg);
            background-color: #ff912a;
        }

        .chat-badge {
            position: absolute;
            top: -2px;
            right: -2px;
            background-color: #ef4444;
            color: #ffffff;
            font-size: 0.65rem;
            font-weight: 800;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #18181b;
        }

        .chat-box-container {
            position: absolute;
            bottom: 68px;
            right: 0;
            width: 320px;
            height: 400px;
            background-color: rgba(24, 24, 27, 0.95);
            backdrop-filter: blur(12px);
            border: 1px solid var(--border-color);
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.5);
            display: flex;
            flex-direction: column;
            overflow: hidden;
            transform: scale(0.9) translateY(20px);
            opacity: 0;
            pointer-events: none;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            transform-origin: bottom right;
        }

        .chat-box-container.active {
            transform: scale(1) translateY(0);
            opacity: 1;
            pointer-events: auto;
        }

        .chat-box-header {
            padding: 14px 16px;
            background-color: rgba(39, 39, 42, 0.6);
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .chat-status-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background-color: #10b981;
            box-shadow: 0 0 8px #10b981;
        }

        .chat-header-title {
            font-weight: 700;
            font-size: 0.85rem;
            color: #ffffff;
            line-height: 1.2;
        }

        .chat-header-subtitle {
            font-size: 0.68rem;
            color: var(--text-dim);
        }

        .chat-close-btn {
            background: none;
            border: none;
            color: var(--text-dim);
            font-size: 0.9rem;
            cursor: pointer;
            transition: color 0.15s ease;
        }

        .chat-close-btn:hover {
            color: #ffffff;
        }

        .chat-messages-body {
            flex-grow: 1;
            padding: 16px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .chat-system-message {
            background-color: rgba(255, 255, 255, 0.03);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 8px 12px;
            font-size: 0.72rem;
            color: var(--text-dim);
            line-height: 1.4;
            text-align: center;
        }

        .chat-msg-bubble {
            max-width: 85%;
            padding: 8px 12px;
            border-radius: 14px;
            font-size: 0.78rem;
            line-height: 1.4;
            word-wrap: break-word;
        }

        .chat-msg-bubble.user {
            background-color: rgba(255, 122, 0, 0.12);
            border: 1px solid rgba(255, 122, 0, 0.2);
            color: #ffffff;
            align-self: flex-end;
            border-bottom-right-radius: 4px;
        }

        .chat-msg-bubble.admin {
            background-color: #27272a;
            border: 1px solid var(--border-color);
            color: var(--text-light);
            align-self: flex-start;
            border-bottom-left-radius: 4px;
        }

        .chat-input-wrapper {
            padding: 10px 12px;
            border-top: 1px solid var(--border-color);
            background-color: rgba(24, 24, 27, 0.8);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .chat-input-wrapper input {
            flex-grow: 1;
            background-color: rgba(255,255,255,0.03);
            border: 1px solid var(--border-color);
            border-radius: 50px;
            padding: 8px 16px;
            color: #ffffff;
            font-size: 0.8rem;
            outline: none;
            transition: border-color 0.15s ease;
        }

        .chat-input-wrapper input:focus {
            border-color: rgba(255, 122, 0, 0.4);
        }

        .chat-input-wrapper button {
            background: none;
            border: none;
            color: var(--accent-orange);
            font-size: 1.1rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: transform 0.15s ease;
        }

        .chat-input-wrapper button:hover {
            transform: scale(1.1);
        }

        @media (max-width: 576px) {
            .chat-widget-wrapper {
                bottom: 16px;
                right: 16px;
                left: auto;
                display: flex;
                flex-direction: column;
                align-items: flex-end;
            }
            .chat-box-container {
                width: calc(100vw - 32px) !important;
                max-width: 320px;
                height: 380px;
                bottom: 60px;
            }
            .chat-input-wrapper input {
                font-size: 16px !important;
            }
        }
    </style>
</head>
<body>

    
    <!-- Header Style - Mobile First & Desktop Constrained -->
    <header class="bracket-header py-1.5 px-3" style="background-color: var(--bg-primary); border-bottom: 1px solid rgba(255,255,255,0.08);">
        <div class="container-xl px-1 d-flex align-items-center justify-content-between">
            <a href="{{ route('public.season.landing', $slug) }}" class="btn btn-sm rounded-pill fw-bold text-white-50 d-flex align-items-center gap-1" style="font-size: 0.7rem; border: 1px solid rgba(255,255,255,0.15); padding: 3px 10px; background-color: rgba(255,255,255,0.04);">
                <i class="bi bi-chevron-left"></i> Kembali
            </a>
            <div class="text-center">
                <h6 class="fw-bold m-0 text-white" style="letter-spacing: 0.4px; font-size: 0.88rem;">{{ strtoupper($season->name) }}</h6>
            </div>
            <button type="button" class="btn btn-outline-warning btn-sm rounded-pill text-warning d-flex align-items-center gap-1" data-bs-toggle="modal" data-bs-target="#modalGuideInfo" style="font-size: 0.68rem; padding: 3px 9px; border-color: rgba(255,122,0,0.4); background-color: rgba(255,122,0,0.05);" title="Panduan">
                <i class="bi bi-info-circle-fill me-0.5"></i> Panduan
            </button>
        </div>
    </header>

    <!-- Search Area + Lapor Win Button Side-by-Side (Desktop Constrained) -->
    <div class="search-area-container py-1.5 px-2" style="background-color: var(--bg-primary); border-bottom: 1px solid var(--border-color);">
        <div class="container-xl px-1 d-flex align-items-center gap-2">
            <!-- Search Box (Flex Grow with Max Width on Desktop) -->
            <div class="search-wrapper flex-grow-1" style="position: relative; max-width: 100%;">
                <div class="search-input-group d-flex align-items-center" style="margin: 0;">
                    <input type="text" id="teamSearchInput" autocomplete="off" placeholder="Cari nama tim...">
                    <button class="search-clear-btn" id="searchClearBtn"><i class="bi bi-x-circle-fill"></i></button>
                    <button class="search-icon-btn" id="searchIconBtn"><i class="bi bi-search"></i></button>
                </div>

                <div id="searchResultCard" class="search-results-panel" style="max-height: 420px; overflow-y: auto; display: none;">
                    <div id="searchResultList"></div>
                </div>
            </div>

            <!-- Tombol Lapor Win (Sejajar di Samping Search Bar) -->
            <button type="button" class="btn btn-warning btn-sm rounded-pill fw-bold text-dark flex-shrink-0 d-flex align-items-center gap-1 shadow-sm" data-bs-toggle="modal" data-bs-target="#modalReportScore" style="font-size: 0.72rem; padding: 6px 14px; background: linear-gradient(135deg, #ff7a00, #f59e0b); border: none;">
                <i class="bi bi-trophy-fill"></i> <span>Lapor Win</span>
            </button>
        </div>
    </div>

    <!-- Sticky Round Titles Bar -->
    <div class="round-headers-bar" id="roundHeadersBar">
        @php
            $totalRounds = count($rounds);
        @endphp
        @foreach($rounds as $roundNum => $matches)
            @php
                if ($roundNum == $totalRounds) {
                    $title = "Grand Final";
                } elseif ($roundNum == $totalRounds - 1 && $totalRounds > 1) {
                    $title = "Semifinal";
                } else {
                    $title = "Babak " . $roundNum;
                }
                $roundTime = $matches->first()->match_time ?? null;
                $allFinished = $matches->every(fn($m) => $m->status === 'finished');
            @endphp
            <div class="round-header-item">
                <div>{{ $title }}</div>
                @if($roundTime)
                    <div class="round-countdown-wrap" data-round-time="{{ $roundTime }}" data-round-finished="{{ $allFinished ? '1' : '0' }}">
                        <span class="round-countdown-label"></span>
                    </div>
                @endif
            </div>
        @endforeach
    </div>

    @php
        $totalRounds = $brackets->max('round_number') ?? 1;
        $treeSlotsR1 = (int) pow(2, $totalRounds - 1); // e.g. 32 slots for 64-tree

        $r1MatchCounter = 0;
        $startNumbers = [];
        $currentStart = 1;
        foreach ($rounds as $rNum => $rMatches) {
            $startNumbers[$rNum] = $currentStart;
            if ($rNum === 1) {
                $realR1Matches = $rMatches->filter(fn($m) => ($m->team1_id || $m->team1_name_snapshot) && ($m->team2_id || $m->team2_name_snapshot));
                $currentStart += $realR1Matches->count();
            } else {
                $currentStart += $rMatches->count();
            }
        }
    @endphp

    
    <div class="bracket-container" id="bracketContainer">
        @if($rounds->isEmpty())
            <div class="bracket-empty-state">
                <i class="bi bi-diagram-3"></i>
                <h6>Bagan belum tersedia</h6>
                <p>Panitia belum mempublikasikan bagan pertandingan. Cek kembali nanti ya!</p>
            </div>
        @else
        @foreach($rounds as $roundNum => $matches)
            @php
                $isFinalRound = ($roundNum === $brackets->max('round_number'));
                $columnMatches = $isFinalRound ? $matches->where('match_number', 1) : $matches;
                $roundHeight = 4600;
                $matchesCount = $columnMatches->count();
                $bronzeMatch = $isFinalRound ? $brackets->where('round_number', $roundNum)->where('match_number', 2)->first() : null;
            @endphp
            <div class="bracket-round">
                @foreach($columnMatches as $match)
                    @php
                        $pubT1Name = $match->team1_name_snapshot ?? ($match->team1 ? $match->team1->name : null);
                        $pubT2Name = $match->team2_name_snapshot ?? ($match->team2 ? $match->team2->name : null);

                        // Match di Babak 1 hanya di-skip jika BENAR-BENAR kosong
                        $hasTeam1 = !empty($match->team1_id) || !empty($pubT1Name);
                        $hasTeam2 = !empty($match->team2_id) || !empty($pubT2Name);
                        $isByeMatch = ($roundNum === 1 && (!$hasTeam1 || !$hasTeam2));
                        
                        $totalPosInCol = ($roundNum === 1) ? $treeSlotsR1 : $matchesCount;
                        $slotHeight = $roundHeight / $totalPosInCol;
                        $cardTop = (int)(($match->match_number - 0.5) * $slotHeight) - 32;

                        if ($roundNum === 1 && !$isByeMatch) {
                            $r1MatchCounter++;
                            $badgeNumber = $r1MatchCounter;
                        } else {
                            $badgeNumber = $startNumbers[$roundNum] + ($match->match_number - 1);
                        }
                    @endphp

                    @if(!$isByeMatch)
                        <div class="match-card" id="card_m_{{ $match->round_number }}_{{ $match->match_number }}"
                             style="position: absolute; top: {{ $cardTop }}px;">
                            <div class="match-card-header">
                                <span>BRACKET {{ $badgeNumber }}</span>
                                <span class="match-card-time">
                                    @if($match->status === 'live')
                                        <span class="badge bg-danger rounded-pill px-1.5 py-0.5" style="font-size: 0.5rem;">LIVE</span>
                                    @else
                                        @php
                                            $timeDisplay = $match->match_time ?? '20:00 WIB';
                                            if (strpos($timeDisplay, ',') !== false) {
                                                $parts = explode(',', $timeDisplay);
                                                $timeDisplay = trim(end($parts));
                                            }
                                        @endphp
                                        <i class="bi bi-clock"></i> {{ $timeDisplay }}
                                    @endif
                                </span>
                            </div>
                            
                            @php
                                $t1Name = $match->team1_name_snapshot ?? ($match->team1 ? $match->team1->name : null);
                                $t2Name = $match->team2_name_snapshot ?? ($match->team2 ? $match->team2->name : null);
                                $isT1Winner = ($match->winner_id && $match->winner_id === $match->team1_id) || (!empty($match->winner_name_snapshot) && $t1Name && $match->winner_name_snapshot === $t1Name);
                                $isT2Winner = ($match->winner_id && $match->winner_id === $match->team2_id) || (!empty($match->winner_name_snapshot) && $t2Name && $match->winner_name_snapshot === $t2Name);
                                $hasWinner = !empty($match->winner_id) || !empty($match->winner_name_snapshot);
                            @endphp
                            <div class="team-row {{ $isT1Winner ? 'winner' : ($hasWinner && $isT2Winner ? 'loser' : '') }}" data-team-id="{{ $match->team1_id ?? '' }}">
                                <div class="team-info">
                                    @if($t1Name)
                                        <span class="team-name">{{ $t1Name }}</span>
                                    @else
                                        <span class="team-name text-muted italic">TBD</span>
                                    @endif
                                </div>
                                <span class="team-score-box">{{ $match->team1_score }}</span>
                            </div>

                            <div class="team-row {{ $isT2Winner ? 'winner' : ($hasWinner && $isT1Winner ? 'loser' : '') }}" data-team-id="{{ $match->team2_id ?? '' }}">
                                <div class="team-info">
                                    @if($t2Name)
                                        <span class="team-name">{{ $t2Name }}</span>
                                    @else
                                        <span class="team-name text-muted italic">TBD</span>
                                    @endif
                                </div>
                                <span class="team-score-box">{{ $match->team2_score }}</span>
                            </div>
                        </div>
                    @endif
                @endforeach

                
                @if($roundNum < count($rounds))
                    @php
                        $connSlotsCount = ($roundNum === 1) ? $treeSlotsR1 : $matchesCount;
                        $nextColSlotsCount = ($roundNum === 1) ? ($treeSlotsR1 / 2) : ($matchesCount / 2);
                    @endphp
                    <svg class="round-connectors" viewBox="0 0 80 {{ $roundHeight }}" preserveAspectRatio="none">
                        @for($m = 1; $m <= $connSlotsCount; $m++)
                            @php
                                // Skip connector untuk posisi BYE/kosong di Babak 1
                                $matchAtConnPos = ($roundNum === 1) ? $columnMatches->firstWhere('match_number', $m) : null;
                                $hasConnT1 = $matchAtConnPos && (!empty($matchAtConnPos->team1_id) || !empty($matchAtConnPos->team1_name_snapshot));
                                $hasConnT2 = $matchAtConnPos && (!empty($matchAtConnPos->team2_id) || !empty($matchAtConnPos->team2_name_snapshot));
                                $isByeConnPos = ($roundNum === 1 && (!$hasConnT1 || !$hasConnT2));
                                $nextMatchIndex = ceil($m / 2);
                                $startY = ($roundHeight / $connSlotsCount) * ($m - 0.5);
                                $endY = ($roundHeight / $nextColSlotsCount) * ($nextMatchIndex - 0.5);
                                $midX = 40;
                            @endphp
                            @if(!$isByeConnPos)
                                <path class="connector-line" id="line_{{ $roundNum }}_{{ $m }}" d="M 0,{{ $startY }} L {{ $midX }},{{ $startY }} L {{ $midX }},{{ $endY }} L 80,{{ $endY }}"></path>
                            @endif
                        @endfor
                    </svg>
                @endif

                
                @if($isFinalRound && $bronzeMatch)
                    <div class="bronze-match-wrapper">
                        <div class="bronze-match-title">3rd Place Match</div>
                        <div class="match-card" id="card_m_{{ $bronzeMatch->round_number }}_{{ $bronzeMatch->match_number }}">
                            @php
                                $bt1Name = $bronzeMatch->team1_name_snapshot ?? ($bronzeMatch->team1 ? $bronzeMatch->team1->name : null);
                                $bt2Name = $bronzeMatch->team2_name_snapshot ?? ($bronzeMatch->team2 ? $bronzeMatch->team2->name : null);
                                $isBt1Winner = ($bronzeMatch->winner_id && $bronzeMatch->winner_id === $bronzeMatch->team1_id) || (!empty($bronzeMatch->winner_name_snapshot) && $bt1Name && $bronzeMatch->winner_name_snapshot === $bt1Name);
                                $isBt2Winner = ($bronzeMatch->winner_id && $bronzeMatch->winner_id === $bronzeMatch->team2_id) || (!empty($bronzeMatch->winner_name_snapshot) && $bt2Name && $bronzeMatch->winner_name_snapshot === $bt2Name);
                                $hasBtWinner = !empty($bronzeMatch->winner_id) || !empty($bronzeMatch->winner_name_snapshot);
                            @endphp
                            <div class="team-row {{ $isBt1Winner ? 'winner' : ($hasBtWinner && $isBt2Winner ? 'loser' : '') }}" data-team-id="{{ $bronzeMatch->team1_id ?? '' }}">
                                <div class="team-info">
                                    @if($bt1Name)
                                        <span class="team-name">{{ $bt1Name }}</span>
                                    @else
                                        <span class="team-name text-muted italic">TBD</span>
                                    @endif
                                </div>
                                <span class="team-score-box">{{ $bronzeMatch->team1_score }}</span>
                            </div>

                            <div class="team-row {{ $isBt2Winner ? 'winner' : ($hasBtWinner && $isBt1Winner ? 'loser' : '') }}" data-team-id="{{ $bronzeMatch->team2_id ?? '' }}">
                                <div class="team-info">
                                    @if($bt2Name)
                                        <span class="team-name">{{ $bt2Name }}</span>
                                    @else
                                        <span class="team-name text-muted italic">TBD</span>
                                    @endif
                                </div>
                                <span class="team-score-box">{{ $bronzeMatch->team2_score }}</span>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        @endforeach
        @endif
    </div>

    
    
    
    <div class="modal fade" id="modalGuideInfo" tabindex="-1" aria-labelledby="modalGuideInfoLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="background-color: #1e1e24; border: 1px solid rgba(255,122,0,0.25); border-radius: 20px; color: #fff;">
                <div class="modal-header border-0 pb-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                    <h5 class="modal-title fw-bold text-white" id="modalGuideInfoLabel">
                        <i class="bi bi-info-circle-fill text-warning me-2"></i> Panduan Turnamen
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 text-start">
                    <div class="d-flex flex-column gap-3">
                        <div class="d-flex align-items-start gap-3">
                            <div class="d-flex align-items-center justify-content-center bg-dark text-warning rounded-3 fw-bold" style="width: 28px; height: 28px; flex-shrink: 0; border: 1px solid rgba(255, 122, 0, 0.25); font-size: 0.85rem;">
                                1
                            </div>
                            <div>
                                <span class="text-white fw-bold d-block" style="font-size: 0.8rem; margin-bottom: 2px;">Cari Lawan & Kontak Kapten</span>
                                <span class="text-secondary" style="font-size: 0.75rem; line-height: 1.4;">Ketik nama tim Anda pada kolom pencarian di atas untuk melihat lawan tanding, jam main, serta tombol pintasan WhatsApp Kapten lawan.</span>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start gap-3">
                            <div class="d-flex align-items-center justify-content-center bg-dark text-warning rounded-3 fw-bold" style="width: 28px; height: 28px; flex-shrink: 0; border: 1px solid rgba(255, 122, 0, 0.25); font-size: 0.85rem;">
                                2
                            </div>
                            <div>
                                <span class="text-white fw-bold d-block" style="font-size: 0.8rem; margin-bottom: 2px;">Laporkan Hasil Pertandingan</span>
                                <span class="text-secondary" style="font-size: 0.75rem; line-height: 1.4;">Setelah tanding selesai, klik tombol <span class="text-warning fw-bold">Lapor Skor</span> di kanan atas, verifikasi dengan WA Kapten, masukkan skor akhir, & unggah screenshot bukti kemenangan.</span>
                            </div>
                        </div>

                        <div class="d-flex align-items-start gap-3">
                            <div class="d-flex align-items-center justify-content-center bg-dark text-warning rounded-3" style="width: 28px; height: 28px; flex-shrink: 0; border: 1px solid rgba(255, 122, 0, 0.25); font-size: 0.85rem;">
                                3
                            </div>
                            <div>
                                <span class="text-white fw-bold d-block" style="font-size: 0.8rem; margin-bottom: 2px;">Butuh Bantuan Panitia?</span>
                                <span class="text-secondary" style="font-size: 0.75rem; line-height: 1.4;">Jika mengalami kendala (lawan tidak hadir, kendala room, dsb), klik tombol obrolan di pojok kanan bawah untuk langsung terhubung dengan admin via Live Chat.</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0 pb-4 px-4">
                    <button type="button" class="btn btn-outline-warning w-100 rounded-pill fw-bold text-white" style="border-color: rgba(255,122,0,0.4);" data-bs-dismiss="modal">Saya Mengerti</button>
                </div>
            </div>
        </div>
    </div>

    
    
    
    <div class="modal fade" id="modalReportScore" tabindex="-1" aria-labelledby="modalReportScoreLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="background-color: #1e1e24; border: 1px solid rgba(255,122,0,0.25); border-radius: 20px; color: #fff;">
                <div class="modal-header border-0 pb-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                    <h5 class="modal-title fw-bold text-white" id="modalReportScoreLabel">
                        <i class="bi bi-trophy-fill text-warning me-2"></i> Laporkan Hasil Laga
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                
                <div id="reportStepVerification" class="modal-body p-4 text-start">
                    <p class="small text-secondary mb-4">
                        Masukkan nomor WhatsApp Kapten/Perwakilan tim yang terdaftar saat registrasi untuk mencocokkan pertandingan aktif tim Anda.
                    </p>
                    <div class="mb-3 text-start">
                        <label class="small fw-bold text-warning text-uppercase mb-2 d-block" style="font-size: 0.65rem; letter-spacing: 0.8px;">
                            Nomor WhatsApp Kapten
                        </label>
                        <input type="tel" id="reportWaInput" class="form-control bg-dark border-secondary text-white rounded-4 p-3 shadow-none" placeholder="Contoh: 08123456789" required autocomplete="off" style="border: 1px solid rgba(255,255,255,0.1);">
                    </div>
                    <button type="button" id="btnVerifyReportWa" class="btn btn-warning w-100 py-3 fw-bold rounded-4 text-dark" style="background-color: #ff7a00; border: none;">
                        CARI PERTANDINGAN SAYA <i class="bi bi-arrow-right-short ms-1 fs-5"></i>
                    </button>
                </div>

                
                <div id="reportStepSubmit" class="modal-body p-4" style="display: none;">
                    <div class="bg-dark p-3 rounded-4 border border-secondary border-opacity-10 mb-4">
                        <div class="small text-secondary fw-bold text-center text-uppercase mb-1" style="font-size: 0.6rem; letter-spacing: 0.8px;">Pertandingan Aktif Anda</div>
                        <h6 class="fw-bold text-white text-center mb-0" id="reportMatchTitle">TIM A vs TIM B</h6>
                        <div class="small text-warning text-center mt-1" style="font-size: 0.68rem;" id="reportMatchRound">Round 1</div>
                    </div>

                    <form id="formSubmitReport" enctype="multipart/form-data">
                        <input type="hidden" id="reportMatchId" name="match_id">
                        <input type="hidden" id="reportReporterTeamId" name="reporter_team_id">

                        <!-- Pilihan Hasil Pertandingan (BO1 Friendly) -->
                        <div class="mb-4 text-start">
                            <label class="small fw-bold text-secondary text-uppercase mb-2 d-block" style="font-size: 0.65rem; letter-spacing: 0.8px;">
                                Hasil Laga Tim Anda (Best of 1)
                            </label>
                            <div class="d-flex flex-column gap-2" id="bo1ResultOptions">
                                <label class="p-3 rounded-4 border d-flex align-items-center justify-content-between cursor-pointer bo1-choice-card" style="background-color: rgba(16, 185, 129, 0.08); border-color: rgba(16, 185, 129, 0.35) !important; cursor: pointer;">
                                    <div class="d-flex align-items-center gap-3">
                                        <input type="radio" name="match_result_choice" value="win" class="form-check-input mt-0" checked style="cursor: pointer; width: 1.25rem; height: 1.25rem;">
                                        <div>
                                            <div class="fw-bold text-white" style="font-size: 0.9rem;">
                                                <i class="bi bi-trophy-fill text-warning me-1"></i> Tim Kami Menang (VICTORY)
                                            </div>
                                            <div class="small text-secondary" style="font-size: 0.72rem;">Skor akhir game 1 - 0</div>
                                        </div>
                                    </div>
                                    <span class="badge bg-success-subtle text-success fw-bold px-2.5 py-1.5 rounded-pill" style="font-size: 0.72rem;">Skor 1 - 0</span>
                                </label>

                                <label class="p-3 rounded-4 border d-flex align-items-center justify-content-between cursor-pointer bo1-choice-card" style="background-color: rgba(239, 68, 68, 0.05); border-color: rgba(255, 255, 255, 0.1) !important; cursor: pointer;">
                                    <div class="d-flex align-items-center gap-3">
                                        <input type="radio" name="match_result_choice" value="lose" class="form-check-input mt-0" style="cursor: pointer; width: 1.25rem; height: 1.25rem;">
                                        <div>
                                            <div class="fw-bold text-white" style="font-size: 0.9rem;">
                                                <i class="bi bi-x-circle-fill text-danger me-1"></i> Tim Kami Kalah (DEFEAT)
                                            </div>
                                            <div class="small text-secondary" style="font-size: 0.72rem;">Skor akhir game 0 - 1</div>
                                        </div>
                                    </div>
                                    <span class="badge bg-secondary-subtle text-secondary fw-bold px-2.5 py-1.5 rounded-pill" style="font-size: 0.72rem;">Skor 0 - 1</span>
                                </label>
                            </div>

                            <!-- Hidden calculated scores to maintain API compatibility -->
                            <input type="hidden" id="scoreTeam1Input" name="score_team1" value="1">
                            <input type="hidden" id="scoreTeam2Input" name="score_team2" value="0">
                        </div>

                        
                        <div class="mb-4 text-start">
                            <label class="small fw-bold text-warning text-uppercase mb-2 d-block" style="font-size: 0.65rem; letter-spacing: 0.8px;">
                                Upload Screenshot Hasil Game
                            </label>
                            <input type="file" id="reportImageInput" name="image" accept="image/*" class="form-control bg-dark border-secondary text-white rounded-4 p-2 shadow-none" required style="border: 1px solid rgba(255,255,255,0.1); background-color: #121417;">
                            <small class="text-secondary d-block mt-1 text-start" style="font-size: 0.68rem;">Format JPG/PNG/WebP, maksimal 5MB</small>
                        </div>

                        <button type="submit" id="btnSubmitReportScore" class="btn btn-warning w-100 py-3 fw-bold rounded-4 text-dark" style="background-color: #ff7a00; border: none;">
                            KIRIM LAPORAN SEKARANG
                        </button>
                    </form>
                </div>

                <div class="modal-footer border-0 pt-0 pb-4 px-4">
                    <button type="button" class="btn btn-modal-close w-100" data-bs-dismiss="modal" style="background: rgba(255,255,255,0.05); color: #fff; border: 1px solid rgba(255,255,255,0.1); border-radius: 12px; padding: 10px;">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
    let container = null;
    let headerBar = null;
    const startNumbers = @json($startNumbers);
    const TOTAL_ROUNDS = {{ count($rounds) }};
    function getRoundName(roundNum) {
        if (roundNum === TOTAL_ROUNDS) {
            return 'Grand Final';
        } else if (roundNum === TOTAL_ROUNDS - 1 && TOTAL_ROUNDS > 1) {
            return 'Semifinal';
        } else {
            return 'Babak ' + roundNum;
        }
    }

    // -----------------------------------------------------------------------
    // matchesData: global, diinisialisasi langsung tanpa menunggu DOMContentLoaded
    // agar search selalu tersedia sejak pertama kali halaman dibuka
    // -----------------------------------------------------------------------
    const matchesData = [
        @foreach($brackets as $b)
            @php
                $t1n = $b->team1_name_snapshot ?: ($b->team1 ? $b->team1->name : null);
                $t2n = $b->team2_name_snapshot ?: ($b->team2 ? $b->team2->name : null);
            @endphp
            @if($t1n && $t2n)
                @php
                    $tr2 = count($rounds);
                    if ($b->round_number == $tr2) { $rLabel = 'Grand Final'; }
                    elseif ($b->round_number == $tr2 - 1 && $tr2 > 1) { $rLabel = 'Semifinal'; }
                    else { $rLabel = 'Babak ' . $b->round_number; }
                    $isT1Winner = ($b->winner_id && $b->winner_id === $b->team1_id) || (!empty($b->winner_name_snapshot) && $t1n && $b->winner_name_snapshot === $t1n);
                    $isT2Winner = ($b->winner_id && $b->winner_id === $b->team2_id) || (!empty($b->winner_name_snapshot) && $t2n && $b->winner_name_snapshot === $t2n);
                    $hasWinner = !empty($b->winner_id) || !empty($b->winner_name_snapshot);
                    $status1 = $isT1Winner ? 'Lolos' : ($hasWinner && $isT2Winner ? 'Kalah' : 'Belum Main');
                    $status2 = $isT2Winner ? 'Lolos' : ($hasWinner && $isT1Winner ? 'Kalah' : 'Belum Main');
                    $scheduleStr = $b->match_time ?? '20:00 WIB';
                @endphp
                {
                    teamKey: {{ Js::from(mb_strtolower($t1n)) }},
                    name: {{ Js::from($t1n) }},
                    opponent: {{ Js::from($t2n) }},
                    opponentWA: {{ Js::from($b->team2->wa_number ?? '-') }},
                    schedule: {{ Js::from($scheduleStr) }},
                    bracket: {{ Js::from('Bracket ' . ($startNumbers[$b->round_number] + ($b->match_number - 1))) }},
                    round: {{ Js::from($rLabel) }},
                    status: {{ Js::from($status1) }},
                    cardId: {{ Js::from('card_m_' . $b->round_number . '_' . $b->match_number) }}
                },
                {
                    teamKey: {{ Js::from(mb_strtolower($t2n)) }},
                    name: {{ Js::from($t2n) }},
                    opponent: {{ Js::from($t1n) }},
                    opponentWA: {{ Js::from($b->team1->wa_number ?? '-') }},
                    schedule: {{ Js::from($scheduleStr) }},
                    bracket: {{ Js::from('Bracket ' . ($startNumbers[$b->round_number] + ($b->match_number - 1))) }},
                    round: {{ Js::from($rLabel) }},
                    status: {{ Js::from($status2) }},
                    cardId: {{ Js::from('card_m_' . $b->round_number . '_' . $b->match_number) }}
                },
            @elseif($t1n && !$t2n && $b->round_number === 1)
                @php
                    $scheduleStr = $b->match_time ?? '20:00 WIB';
                @endphp
                {
                    teamKey: {{ Js::from(mb_strtolower($t1n)) }},
                    name: {{ Js::from($t1n) }},
                    opponent: "Lolos (BYE)",
                    opponentWA: "-",
                    schedule: {{ Js::from($scheduleStr) }},
                    bracket: {{ Js::from('Bracket ' . ($startNumbers[$b->round_number] + ($b->match_number - 1))) }},
                    round: "Babak 1",
                    status: "Lolos",
                    cardId: {{ Js::from('card_m_' . $b->round_number . '_' . $b->match_number) }}
                },
            @endif
        @endforeach
    ];

    // -----------------------------------------------------------------------
    // Search Engine: inisialisasi robust tanpa bergantung pada timing
    // -----------------------------------------------------------------------
    let _searchInitialized = false;
    function initBracketSearch() {
        if (_searchInitialized) return;
        const searchInput = document.getElementById('teamSearchInput');
        const resultCard = document.getElementById('searchResultCard');
        const searchIconBtn = document.getElementById('searchIconBtn');
        const searchClearBtn = document.getElementById('searchClearBtn');
        if (!searchInput || !resultCard) return;
        _searchInitialized = true;

        function runSearch(query) {
            query = (query || '').toLowerCase().trim();
            document.querySelectorAll('.match-card').forEach(c => c.classList.remove('focus-glow'));
            const resultList = document.getElementById('searchResultList');
            if (!resultList) return;
            resultList.innerHTML = '';

            if (!query) {
                resultCard.style.display = 'none';
                if (searchClearBtn) searchClearBtn.style.display = 'none';
                return;
            }
            if (searchClearBtn) searchClearBtn.style.display = 'block';

            const matched = matchesData.filter(m => m.teamKey.includes(query)).reverse();

            if (matched.length > 0) {
                resultCard.style.display = 'block';

                // Separate active/upcoming match from finished history matches
                const activeMatches = matched.filter(m => m.status === 'Belum Main' || m.status === 'live');
                const historyMatches = matched.filter(m => m.status !== 'Belum Main' && m.status !== 'live').reverse();

                // 1. Render Active Match at the VERY TOP
                if (activeMatches.length > 0) {
                    const activeHeader = document.createElement('div');
                    activeHeader.className = 'd-flex align-items-center gap-1.5 pb-2 text-warning fw-bold';
                    activeHeader.style.fontSize = '0.75rem';
                    activeHeader.innerHTML = `<i class="bi bi-fire text-danger fs-6 me-1"></i> MATCH KAMU SEKARANG (AKTIF)`;
                    resultList.appendChild(activeHeader);

                    activeMatches.forEach(matchData => {
                        const item = document.createElement('div');
                        item.className = 'search-result-item p-3 mb-3 rounded-3 shadow-lg';
                        item.style.background = 'linear-gradient(135deg, rgba(255, 122, 0, 0.18), rgba(20, 20, 24, 0.95))';
                        item.style.border = '2px solid #ff7a00';

                        let scheduleClean = matchData.schedule;
                        if (scheduleClean.includes(',')) {
                            const parts = scheduleClean.split(',');
                            scheduleClean = parts[parts.length - 1].trim();
                        }
                        let waButtonHtml = '';
                        if (matchData.opponentWA && matchData.opponentWA !== '-') {
                            const numericWA = matchData.opponentWA.replace(/^0/, '62').replace(/[^\d]/g, '');
                            const drafText = encodeURIComponent(`Halo ini team ${matchData.opponent} yakk?, gw dari tim ${matchData.name} yang kita ketemu di ${matchData.round.toLowerCase()} yomuda. Udah ready belom?`);
                            waButtonHtml = `<a href="https://wa.me/${numericWA}?text=${drafText}" target="_blank" class="btn btn-success btn-sm fw-bold px-3 py-1.5 rounded-pill text-white shadow d-inline-flex align-items-center gap-1" style="font-size: 0.75rem;"><i class="bi bi-whatsapp"></i> Hubungi Musuh</a>`;
                        }

                        item.innerHTML = `
                            <div class="d-flex justify-content-between align-items-center pb-2 border-bottom border-warning border-opacity-25 mb-2">
                                <strong class="text-white fs-6">${matchData.name}</strong>
                                <span class="badge bg-danger text-white rounded-pill px-2.5 py-1" style="font-size: 0.65rem;">${matchData.round}</span>
                            </div>
                            <div class="row g-2 mb-2 text-white-50" style="font-size: 0.78rem;">
                                <div class="col-6">Tim Musuh: <strong class="text-warning">${matchData.opponent}</strong></div>
                                <div class="col-6">Jam Main: <strong class="text-white">${scheduleClean}</strong></div>
                                <div class="col-6">No. WA Musuh: <strong class="text-warning fw-bold">${matchData.opponentWA}</strong></div>
                                <div class="col-6">Slot: <strong class="text-white">${matchData.bracket}</strong></div>
                            </div>
                            <div class="result-actions-wrapper pt-2 d-flex flex-wrap gap-2">
                                ${waButtonHtml}
                                <button type="button" class="btn btn-warning btn-sm fw-bold px-3 py-1.5 rounded-pill text-dark" onclick="focusBracketCard('${matchData.cardId}')" style="font-size: 0.75rem;">Fokuskan ke Bagan</button>
                            </div>
                        `;
                        resultList.appendChild(item);
                    });
                }

                // 2. Render Completed History Matches Below
                if (historyMatches.length > 0) {
                    const historyHeader = document.createElement('div');
                    historyHeader.className = 'd-flex align-items-center gap-1.5 pt-2 pb-2 text-secondary fw-bold';
                    historyHeader.style.fontSize = '0.72rem';
                    historyHeader.innerHTML = `<i class="bi bi-clock-history me-1"></i> Riwayat Match Selesai (${historyMatches.length})`;
                    resultList.appendChild(historyHeader);

                    historyMatches.forEach((matchData, index) => {
                        const item = document.createElement('div');
                        item.className = 'search-result-item p-2.5 mb-2 rounded-2 bg-dark bg-opacity-50 border border-secondary border-opacity-25 opacity-75';
                        
                        let statusBadgeClass = 'badge bg-secondary text-white rounded-pill px-2 py-0.5';
                        if (matchData.status === 'Lolos') {
                            statusBadgeClass = 'badge bg-success text-white rounded-pill px-2 py-0.5';
                        } else if (matchData.status === 'Kalah') {
                            statusBadgeClass = 'badge bg-danger text-white rounded-pill px-2 py-0.5';
                        }
                        let scheduleClean = matchData.schedule;
                        if (scheduleClean.includes(',')) {
                            const parts = scheduleClean.split(',');
                            scheduleClean = parts[parts.length - 1].trim();
                        }
                        item.innerHTML = `
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="text-white-50" style="font-size: 0.75rem;">${matchData.round} (${matchData.bracket})</span>
                                <span class="${statusBadgeClass}" style="font-size: 0.58rem;">${matchData.status}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center text-white-50" style="font-size: 0.7rem;">
                                <span>vs <strong class="text-white">${matchData.opponent}</strong></span>
                                <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 rounded-pill text-white-50" onclick="focusBracketCard('${matchData.cardId}')" style="font-size: 0.62rem;">Lihat</button>
                            </div>
                        `;
                        resultList.appendChild(item);
                    });
                }

                if (matched[0]) window._activeFocusedCardId = matched[0].cardId;
            } else {
                resultCard.style.display = 'block';
                resultList.innerHTML = `<div class="text-center py-3 text-secondary"><i class="bi bi-exclamation-circle fs-3 mb-2 d-block"></i><p class="small mb-0">Tim tidak ditemukan. Cek ejaan nama tim Anda.</p></div>`;
                window._activeFocusedCardId = null;
            }
        }

        searchInput.addEventListener('input', function() { runSearch(this.value); });
        if (searchIconBtn) searchIconBtn.addEventListener('click', function() {
            if (typeof window.focusBracketCard === 'function' && window._activeFocusedCardId) {
                window.focusBracketCard(window._activeFocusedCardId);
            }
        });
        searchInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                if (typeof window.focusBracketCard === 'function' && window._activeFocusedCardId) {
                    window.focusBracketCard(window._activeFocusedCardId);
                }
                searchInput.blur();
            }
        });
        if (searchClearBtn) searchClearBtn.addEventListener('click', function() {
            searchInput.value = '';
            resultCard.style.display = 'none';
            searchClearBtn.style.display = 'none';
            document.querySelectorAll('.match-card').forEach(c => c.classList.remove('focus-glow'));
        });
    }

    // Inisialisasi search dengan multi-event fallback agar 100% aman di semua browser/kondisi load
    document.addEventListener('DOMContentLoaded', initBracketSearch);
    window.addEventListener('load', initBracketSearch);
    initBracketSearch();

    document.addEventListener('DOMContentLoaded', function() {
        headerBar = document.getElementById('roundHeadersBar');
        container = document.getElementById('bracketContainer');

        // Sync sticky header bar horizontal scrolling with bracket scroll
        if (container && headerBar) {
            container.addEventListener('scroll', function() {
                headerBar.scrollLeft = container.scrollLeft;
            });

            // Drag to scroll functionality
            let isDown = false;
            let startX, startY;
            let scrollLeft, scrollTop;

            container.addEventListener('mousedown', (e) => {
                isDown = true;
                container.style.cursor = 'grabbing';
                startX = e.pageX - container.offsetLeft;
                startY = e.pageY - container.offsetTop;
                scrollLeft = container.scrollLeft;
                scrollTop = container.scrollTop;
            });
            
            container.addEventListener('mouseleave', () => {
                isDown = false;
                container.style.cursor = 'grab';
            });
            
            container.addEventListener('mouseup', () => {
                isDown = false;
                container.style.cursor = 'grab';
            });
            
            container.addEventListener('mousemove', (e) => {
                if(!isDown) return;
                e.preventDefault();
                const x = e.pageX - container.offsetLeft;
                const y = e.pageY - container.offsetTop;
                const walkX = (x - startX) * 1.5;
                const walkY = (y - startY) * 1.5;
                container.scrollLeft = scrollLeft - walkX;
                container.scrollTop = scrollTop - walkY;
            });
        }

        // Hover Highlighting Logic
        const teamRows = document.querySelectorAll('.team-row[data-team-id]');
        teamRows.forEach(row => {
            row.addEventListener('mouseenter', function() {
                const teamId = this.dataset.teamId;
                if (!teamId) return;
                document.querySelectorAll(`.team-row[data-team-id="${teamId}"]`).forEach(el => {
                    el.classList.add('team-highlighted');
                });
            });

            row.addEventListener('mouseleave', function() {
                const teamId = this.dataset.teamId;
                if (!teamId) return;
                document.querySelectorAll(`.team-row[data-team-id="${teamId}"]`).forEach(el => {
                    el.classList.remove('team-highlighted');
                });
            });
        });


        // Global functions called from search result action buttons
        window.focusBracketCard = function(cardId) {
            window._activeFocusedCardId = cardId;
            if (!cardId || !container) return;
            const cardElement = document.getElementById(cardId);
            if (!cardElement) return;
            document.querySelectorAll('.match-card').forEach(card => card.classList.remove('focus-glow'));
            cardElement.classList.add('focus-glow');
            const containerRect = container.getBoundingClientRect();
            const cardRect = cardElement.getBoundingClientRect();
            const relativeLeft = cardRect.left - containerRect.left + container.scrollLeft;
            const targetScrollLeft = relativeLeft - (containerRect.width / 2) + (cardRect.width / 2);
            const relativeTop = cardRect.top - containerRect.top + container.scrollTop;
            const targetScrollTop = relativeTop - (containerRect.height / 2) + (cardRect.height / 2);
            container.scrollTo({ left: targetScrollLeft, top: targetScrollTop, behavior: 'smooth' });
        };

        window.shareMatchdayDirect = function(teamName, opponentName, schedule, round, bracket) {
            if (typeof triggerShareMatchday === 'function') {
                triggerShareMatchday(teamName, opponentName, schedule, round, bracket);
            }
        };

        // ----------------------------------------------------
        // ----------------------------------------------------
        // LIVE Real-Time Polling (Sync public bracket updates without refresh)
        // Optimized with Page Visibility API to save bandwidth
        // ----------------------------------------------------
        let pollingInterval = null;

        // Removed redundant fetchLatestBracketData polling logic (was causing 503 errors under load)

        // ----------------------------------------------------
        // Web Live Chat Widget Implementation
        // ----------------------------------------------------
        const chatWidgetHTML = `
            <div class="chat-widget-wrapper" id="chatWidget">
                <button class="chat-toggle-btn shadow-lg" id="btnChatToggle" aria-label="Buka live chat admin">
                    <i class="bi bi-chat-left-text-fill"></i>
                    <span class="chat-badge" id="chatUnreadCount" style="display: none;">0</span>
                </button>
                
                <div class="chat-box-container" id="chatBoxContainer">
                    <div class="chat-box-header">
                        <div class="d-flex align-items-center gap-2">
                            <div class="chat-status-dot"></div>
                            <div>
                                <div class="chat-header-title">Live Chat Admin</div>
                                <div class="chat-header-subtitle">Yomuda Panitia</div>
                            </div>
                        </div>
                        <button class="chat-close-btn" id="btnChatClose"><i class="bi bi-x-lg"></i></button>
                    </div>
                    
                    <div class="chat-messages-body" id="chatMessagesBody">
                        <div class="chat-system-message">
                            Halo! Ada yang bisa kami bantu mengenai bracket turnamen? Tulis pertanyaanmu di bawah.
                        </div>
                    </div>
                    
                    <div class="chat-input-wrapper">
                        <button id="btnChatAttach" title="Kirim Screenshot" style="background:none; border:none; color:var(--text-dim); padding:0 4px;"><i class="bi bi-camera-fill"></i></button>
                        <input type="file" id="chatFileInput" accept="image/*" style="display: none;">
                        <input type="text" id="chatInputText" placeholder="Ketik pesan..." autocomplete="off">
                        <button id="btnChatSend"><i class="bi bi-send-fill"></i></button>
                    </div>
                </div>
            </div>

            <!-- Modal Image Preview In-Page for Public -->
            <div id="publicChatImageModal" style="display: none; position: fixed; inset: 0; z-index: 100050; background: rgba(0,0,0,0.85); backdrop-filter: blur(4px); align-items: center; justify-content: center; padding: 16px;">
                <div style="position: relative; max-width: 90vw; max-height: 90vh; background: #18181b; border: 1px solid rgba(255,255,255,0.15); border-radius: 12px; overflow: hidden; display: flex; flex-direction: column;">
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 10px 16px; border-bottom: 1px solid rgba(255,255,255,0.1); background: #09090b;">
                        <span style="font-size: 0.8rem; font-weight: 600; color: #a1a1aa;"><i class="bi bi-image me-1"></i> Preview Gambar</span>
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <a id="btnPublicDownloadImage" href="#" target="_blank" download style="font-size: 0.72rem; color: #ff7a00; text-decoration: none; border: 1px solid rgba(255,122,0,0.4); padding: 3px 10px; border-radius: 20px;">Buka Asli</a>
                            <button id="btnPublicCloseImageModal" style="background: none; border: none; color: #ffffff; font-size: 1.1rem; cursor: pointer; line-height: 1;"><i class="bi bi-x-lg"></i></button>
                        </div>
                    </div>
                    <div style="padding: 12px; display: flex; justify-content: center; align-items: center; overflow: auto;">
                        <img id="publicChatImageModalTarget" src="" alt="Preview lampiran chat" style="max-height: 75vh; max-width: 85vw; object-fit: contain; border-radius: 6px;">
                    </div>
                </div>
            </div>
        `;
        document.body.insertAdjacentHTML('beforeend', chatWidgetHTML);

        // Session Token Setup
        let sessionToken = localStorage.getItem('yomuda_chat_session_token');
        if (!sessionToken) {
            sessionToken = 'token_' + Math.random().toString(36).substring(2, 15) + Math.random().toString(36).substring(2, 15);
            localStorage.setItem('yomuda_chat_session_token', sessionToken);
        }

        const btnChatToggle = document.getElementById('btnChatToggle');
        const btnChatClose = document.getElementById('btnChatClose');
        const chatBoxContainer = document.getElementById('chatBoxContainer');
        const chatMessagesBody = document.getElementById('chatMessagesBody');
        const chatInputText = document.getElementById('chatInputText');
        const btnChatSend = document.getElementById('btnChatSend');
        const chatUnreadCount = document.getElementById('chatUnreadCount');

        let isChatOpen = false;
        let lastMessageId = 0;
        let chatPollingInterval = null;

        function startChatPolling() {
            if (!chatPollingInterval && isChatOpen && !document.hidden) {
                chatPollingInterval = setInterval(fetchChatMessages, 4000);
            }
        }

        function stopChatPolling() {
            if (chatPollingInterval) {
                clearInterval(chatPollingInterval);
                chatPollingInterval = null;
            }
        }

        btnChatToggle.addEventListener('click', () => {
            isChatOpen = !isChatOpen;
            if (isChatOpen) {
                chatBoxContainer.classList.add('active');
                chatUnreadCount.style.display = 'none';
                chatUnreadCount.textContent = '0';
                scrollChatToBottom();
                fetchChatMessages();
                startChatPolling();
            } else {
                chatBoxContainer.classList.remove('active');
                stopChatPolling();
            }
        });

        btnChatClose.addEventListener('click', () => {
            isChatOpen = false;
            chatBoxContainer.classList.remove('active');
            stopChatPolling();
        });

        function scrollChatToBottom() {
            setTimeout(() => {
                chatMessagesBody.scrollTop = chatMessagesBody.scrollHeight;
            }, 80);
        }

        let isInitialLoad = true;

        function playNotificationSound() {
            const now = Date.now();
            const lastGlobalSound = parseInt(localStorage.getItem('yomuda_global_last_sound_time') || '0', 10);
            if (now - lastGlobalSound < 4000) return;
            localStorage.setItem('yomuda_global_last_sound_time', now.toString());

            try {
                const audioCtx = new (window.AudioContext || window.webkitAudioContext)();
                const osc1 = audioCtx.createOscillator();
                const osc2 = audioCtx.createOscillator();
                const gainNode = audioCtx.createGain();
                
                osc1.type = 'sine';
                osc1.frequency.setValueAtTime(880, audioCtx.currentTime);
                osc2.type = 'sine';
                osc2.frequency.setValueAtTime(1200, audioCtx.currentTime);
                
                gainNode.gain.setValueAtTime(0.12, audioCtx.currentTime);
                gainNode.gain.exponentialRampToValueAtTime(0.001, audioCtx.currentTime + 0.5);
                
                osc1.connect(gainNode);
                osc2.connect(gainNode);
                gainNode.connect(audioCtx.destination);
                
                osc1.start();
                osc2.start();
                osc1.stop(audioCtx.currentTime + 0.5);
                osc2.stop(audioCtx.currentTime + 0.5);
            } catch(e) {
                console.log("Audio play blocked:", e);
            }
        }

        function fetchChatMessages() {
            if (document.hidden && !isInitialLoad) return;

            fetch("{{ route('public.season.chat.messages', $slug) }}?session_token=" + sessionToken)
                .then(r => {
                    if (!r.ok) return null;
                    return r.json();
                })
                .then(res => {
                    if (res && res.success && res.messages) {
                        let newMessagesFound = false;
                        let unread = 0;
                        let shouldPlaySound = false;

                        res.messages.forEach(msg => {
                            if (msg.id > lastMessageId) {
                                renderMessage(msg);
                                lastMessageId = msg.id;
                                newMessagesFound = true;
                                if (msg.is_admin) {
                                    unread++;
                                    if (!isInitialLoad) {
                                        shouldPlaySound = true;
                                    }
                                }
                            }
                        });

                        isInitialLoad = false;

                        if (newMessagesFound) {
                            scrollChatToBottom();
                            if (!isChatOpen && unread > 0) {
                                chatUnreadCount.style.display = 'flex';
                                chatUnreadCount.textContent = unread;
                            }
                            if (shouldPlaySound) {
                                playNotificationSound();
                            }
                        }
                    }
                })
                .catch(err => console.debug("Chat fetch issue:", err));
        }

        // Public Image Modal Handler
        window.openPublicChatImage = function(url) {
            const modal = document.getElementById('publicChatImageModal');
            const target = document.getElementById('publicChatImageModalTarget');
            const download = document.getElementById('btnPublicDownloadImage');
            if (target) target.src = url;
            if (download) {
                download.href = url;
                download.setAttribute('download', url.split('/').pop() || 'chat-screenshot.jpg');
            }
            if (modal) modal.style.display = 'flex';
        };

        const btnPublicCloseImageModal = document.getElementById('btnPublicCloseImageModal');
        const publicChatImageModal = document.getElementById('publicChatImageModal');
        if (btnPublicCloseImageModal) {
            btnPublicCloseImageModal.addEventListener('click', () => {
                if (publicChatImageModal) publicChatImageModal.style.display = 'none';
            });
        }
        if (publicChatImageModal) {
            publicChatImageModal.addEventListener('click', (e) => {
                if (e.target === publicChatImageModal) {
                    publicChatImageModal.style.display = 'none';
                }
            });
        }

        function renderMessage(msg) {
            const bubble = document.createElement('div');
            bubble.className = `chat-msg-bubble ${msg.is_admin ? 'admin' : 'user'}`;
            if (typeof msg.id === 'string' && msg.id.startsWith('temp-')) {
                bubble.id = msg.id;
                bubble.style.opacity = '0.75';
            }
            if (msg.message.startsWith('[IMAGE]:')) {
                const imgUrl = msg.message.substring(8);
                bubble.innerHTML = `<img src="${imgUrl}" alt="Lampiran gambar chat" class="img-fluid rounded-3 my-1" style="max-height: 140px; cursor: pointer; display: block; border-radius: 8px; border: 1px solid rgba(255,255,255,0.15);" onclick="openPublicChatImage('${imgUrl}')" onload="scrollChatToBottom()">`;
            } else {
                bubble.textContent = msg.message;
            }
            chatMessagesBody.appendChild(bubble);
        }

        function sendPublicMessage() {
            const text = chatInputText.value.trim();
            if (!text) return;

            chatInputText.value = '';
            
            // Optimistic render
            const tempMsg = {
                id: 'temp-' + Date.now(),
                message: text,
                is_admin: false
            };
            renderMessage(tempMsg);
            scrollChatToBottom();

            fetch("{{ route('public.season.chat.send', $slug) }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    session_token: sessionToken,
                    message: text
                })
            })
            .then(r => {
                if (r.status === 419 || r.status === 403) {
                    alert("Sesi halaman Anda telah berakhir. Silakan muat ulang (refresh) halaman.");
                    return null;
                }
                return r.json();
            })
            .then(res => {
                if (res && res.success) {
                    lastMessageId = Math.max(lastMessageId, res.chat.id);
                }
            })
            .catch(err => console.debug("Chat send issue:", err));
        }

        btnChatSend.addEventListener('click', sendPublicMessage);
        chatInputText.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') {
                e.preventDefault();
                sendPublicMessage();
            }
        });

        // Chat image upload handling
        const btnChatAttach = document.getElementById('btnChatAttach');
        const chatFileInput = document.getElementById('chatFileInput');

        if (btnChatAttach && chatFileInput) {
            btnChatAttach.addEventListener('click', () => chatFileInput.click());
            chatFileInput.addEventListener('change', function() {
                if (this.files && this.files[0]) {
                    const file = this.files[0];
                    if (file.size > 5 * 1024 * 1024) {
                        alert("Ukuran file maksimal 5MB!");
                        return;
                    }
                    
                    // 1. Generate local URL for instant preview (Optimistic UI)
                    const localImgUrl = URL.createObjectURL(file);
                    const tempId = 'temp-' + Date.now();
                    
                    const tempMsg = {
                        id: tempId,
                        message: "[IMAGE]:" + localImgUrl,
                        is_admin: false
                    };
                    renderMessage(tempMsg);
                    scrollChatToBottom();
                    
                    // 2. Compress the image before uploading (waswuss)
                    compressImage(file, 1200, 0.75)
                    .then(compressedFile => {
                        const formData = new FormData();
                        formData.append('image', compressedFile);
                        formData.append('session_token', sessionToken);
                        
                        return fetch("{{ route('public.season.chat.upload', $slug) }}", {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: formData
                        });
                    })
                    .then(r => {
                        if (r.status === 419 || r.status === 403) {
                            alert("Sesi halaman Anda telah berakhir. Silakan muat ulang (refresh) halaman.");
                            return null;
                        }
                        return r.json();
                    })
                    .then(res => {
                        // Clean up local blob memory
                        URL.revokeObjectURL(localImgUrl);
                        
                        // Remove optimistic preview element before rendering the real one
                        const tempEl = document.getElementById(tempId);
                        if (tempEl) tempEl.remove();
                        
                        if (res) {
                            if (res.success) {
                                fetchChatMessages();
                            } else {
                                alert("Gagal mengunggah: " + res.message);
                            }
                        }
                    })
                    .catch(err => {
                        console.debug("Upload err:", err);
                        URL.revokeObjectURL(localImgUrl);
                        const tempEl = document.getElementById(tempId);
                        if (tempEl) tempEl.remove();
                        alert("Gagal mengunggah gambar.");
                    });
                }
            });
        }

        // ----------------------------------------------------
        // Canvas Matchday Generator (Global Helper)
        // ----------------------------------------------------
        window.triggerShareMatchday = function(teamName, opponentName, schedule, round, bracket) {
            if (!teamName || teamName === 'Tim tidak ditemukan') return;
            
            const canvas = document.createElement('canvas');
            canvas.width = 1080;
            canvas.height = 1080;
            const ctx = canvas.getContext('2d');
            
            const gradient = ctx.createRadialGradient(540, 540, 100, 540, 540, 800);
            gradient.addColorStop(0, '#1c1c1f');
            gradient.addColorStop(1, '#09090b');
            ctx.fillStyle = gradient;
            ctx.fillRect(0, 0, 1080, 1080);
            
            ctx.strokeStyle = 'rgba(255, 122, 0, 0.4)';
            ctx.lineWidth = 4;
            ctx.beginPath();
            ctx.moveTo(50, 200);
            ctx.lineTo(50, 50);
            ctx.lineTo(200, 50);
            ctx.stroke();
            
            ctx.beginPath();
            ctx.moveTo(1030, 200);
            ctx.lineTo(1030, 50);
            ctx.lineTo(880, 50);
            ctx.stroke();
            
            ctx.beginPath();
            ctx.moveTo(50, 880);
            ctx.lineTo(50, 1030);
            ctx.lineTo(200, 1030);
            ctx.stroke();
            
            ctx.beginPath();
            ctx.moveTo(1030, 880);
            ctx.lineTo(1030, 1030);
            ctx.lineTo(880, 1030);
            ctx.stroke();
            
            ctx.strokeStyle = 'rgba(255, 255, 255, 0.02)';
            ctx.lineWidth = 1;
            for (let i = 0; i < 1080; i += 60) {
                ctx.beginPath();
                ctx.moveTo(i, 0);
                ctx.lineTo(i, 1080);
                ctx.stroke();
                
                ctx.beginPath();
                ctx.moveTo(0, i);
                ctx.lineTo(1080, i);
                ctx.stroke();
            }
            
            ctx.fillStyle = '#ff7a00';
            ctx.font = '800 38px "Plus Jakarta Sans", sans-serif';
            ctx.textAlign = 'center';
            ctx.shadowColor = '#ff7a00';
            ctx.shadowBlur = 15;
            ctx.fillText('YOMUDA CHAMPIONSHIP', 540, 140);
            
            ctx.shadowBlur = 0;
            ctx.fillStyle = '#a1a1aa';
            ctx.font = '700 24px "Plus Jakarta Sans", sans-serif';
            ctx.fillText('MATCHDAY INFORMATION', 540, 190);
            
            ctx.strokeStyle = 'rgba(255, 255, 255, 0.1)';
            ctx.lineWidth = 2;
            ctx.beginPath();
            ctx.moveTo(340, 230);
            ctx.lineTo(740, 230);
            ctx.stroke();
            
            ctx.fillStyle = '#ffffff';
            ctx.font = '800 52px "Plus Jakarta Sans", sans-serif';
            ctx.fillText(teamName.toUpperCase(), 540, 390);
            
            ctx.fillStyle = '#ff7a00';
            ctx.font = '800 38px "Plus Jakarta Sans", sans-serif';
            ctx.fillText('VS', 540, 470);
            
            ctx.fillStyle = '#ffffff';
            ctx.font = '800 52px "Plus Jakarta Sans", sans-serif';
            ctx.fillText(opponentName.toUpperCase(), 540, 560);
            
            ctx.fillStyle = 'rgba(255, 255, 255, 0.03)';
            ctx.strokeStyle = 'rgba(255, 255, 255, 0.05)';
            ctx.lineWidth = 1;
            ctx.beginPath();
            ctx.roundRect(140, 680, 800, 220, 24);
            ctx.fill();
            ctx.stroke();
            
            ctx.fillStyle = '#a1a1aa';
            ctx.font = '600 24px "Plus Jakarta Sans", sans-serif';
            ctx.fillText('JADWAL PERTANDINGAN', 540, 735);
            ctx.fillStyle = '#ffffff';
            ctx.font = '800 32px "Plus Jakarta Sans", sans-serif';
            ctx.fillText(schedule, 540, 785);
            
            ctx.fillStyle = '#a1a1aa';
            ctx.font = '600 24px "Plus Jakarta Sans", sans-serif';
            ctx.fillText(`${round.toUpperCase()}  |  ${bracket.toUpperCase()}`, 540, 850);
            
            ctx.fillStyle = 'rgba(255, 255, 255, 0.2)';
            ctx.font = '600 20px "Plus Jakarta Sans", sans-serif';
            ctx.fillText('champs.yomuda.id', 540, 990);
            
            const dataUrl = canvas.toDataURL('image/png');
            const link = document.createElement('a');
            link.download = `Matchday_${teamName}_vs_${opponentName}.png`.replace(/\s+/g, '_');
            link.href = dataUrl;
            link.click();
        };

        // ----------------------------------------------------
        // Match Report Score JavaScript Logic
        // ----------------------------------------------------
        const btnVerifyReportWa = document.getElementById('btnVerifyReportWa');
        const reportWaInput = document.getElementById('reportWaInput');
        const reportStepVerification = document.getElementById('reportStepVerification');
        const reportStepSubmit = document.getElementById('reportStepSubmit');
        const reportMatchTitle = document.getElementById('reportMatchTitle');
        const reportMatchRound = document.getElementById('reportMatchRound');
        const reportMatchId = document.getElementById('reportMatchId');
        const reportReporterTeamId = document.getElementById('reportReporterTeamId');
        const labelScoreTeam1 = document.getElementById('labelScoreTeam1');
        const labelScoreTeam2 = document.getElementById('labelScoreTeam2');
        const formSubmitReport = document.getElementById('formSubmitReport');
        const btnSubmitReportScore = document.getElementById('btnSubmitReportScore');

        if (btnVerifyReportWa) {
            btnVerifyReportWa.addEventListener('click', function() {
                const wa = reportWaInput.value.trim();
                if (!wa) {
                    alert('Silakan masukkan nomor WhatsApp Anda.');
                    return;
                }

                btnVerifyReportWa.disabled = true;
                btnVerifyReportWa.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Mencari...';

                fetch("{{ route('public.match-report.find', $slug) }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ wa_number: wa })
                })
                .then(r => {
                    if (r.status === 419 || r.status === 403) {
                        alert("Sesi Anda telah berakhir. Silakan muat ulang (refresh) halaman.");
                        return null;
                    }
                    return r.json();
                })
                .then(res => {
                    btnVerifyReportWa.disabled = false;
                    btnVerifyReportWa.innerHTML = 'CARI PERTANDINGAN SAYA <i class="bi bi-arrow-right-short ms-1 fs-5"></i>';

                    if (!res) return;

                    if (res.success && res.match) {
                        const match = res.match;
                        reportMatchId.value = match.id;
                        reportReporterTeamId.value = res.reporter_team_id;
                        reportMatchTitle.textContent = `${match.team1_name} vs ${match.team2_name}`;
                        reportMatchRound.textContent = `Round ${match.round_number} (Bracket Match ${match.match_number})`;
                        
                        // Setup BO1 score calculation helper
                        const isReporterTeam1 = (parseInt(res.reporter_team_id) === parseInt(match.team1_id));
                        
                        function updateBO1Scores() {
                            const selectedChoice = document.querySelector('input[name="match_result_choice"]:checked')?.value || 'win';
                            if (selectedChoice === 'win') {
                                if (isReporterTeam1) {
                                    document.getElementById('scoreTeam1Input').value = '1';
                                    document.getElementById('scoreTeam2Input').value = '0';
                                } else {
                                    document.getElementById('scoreTeam1Input').value = '0';
                                    document.getElementById('scoreTeam2Input').value = '1';
                                }
                            } else {
                                if (isReporterTeam1) {
                                    document.getElementById('scoreTeam1Input').value = '0';
                                    document.getElementById('scoreTeam2Input').value = '1';
                                } else {
                                    document.getElementById('scoreTeam1Input').value = '1';
                                    document.getElementById('scoreTeam2Input').value = '0';
                                }
                            }
                        }

                        // Attach event listeners to radio choices
                        document.querySelectorAll('input[name="match_result_choice"]').forEach(radio => {
                            radio.removeEventListener('change', updateBO1Scores);
                            radio.addEventListener('change', updateBO1Scores);
                        });

                        // Set default
                        const firstRadio = document.querySelector('input[name="match_result_choice"][value="win"]');
                        if (firstRadio) firstRadio.checked = true;
                        updateBO1Scores();

                        reportStepVerification.style.display = 'none';
                        reportStepSubmit.style.display = 'block';
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Tidak Ditemukan',
                            text: res.message || 'Data pertandingan tidak ditemukan.',
                            confirmButtonColor: '#ff7a00'
                        });
                    }
                })
                .catch(err => {
                    btnVerifyReportWa.disabled = false;
                    btnVerifyReportWa.innerHTML = 'CARI PERTANDINGAN SAYA <i class="bi bi-arrow-right-short ms-1 fs-5"></i>';
                    console.debug('Error finding match:', err);
                    Swal.fire({
                        icon: 'error',
                        title: 'Kendala Koneksi',
                        text: 'Terjadi kendala koneksi ke server. Silakan coba lagi beberapa saat.',
                        confirmButtonColor: '#ff7a00'
                    });
                });
            });
        }

        // Client-side image compressor using Canvas to achieve instant ("waswuss") uploads
        function compressImage(file, maxWidth, quality) {
            return new Promise((resolve, reject) => {
                const reader = new FileReader();
                reader.readAsDataURL(file);
                reader.onload = function(event) {
                    const img = new Image();
                    img.src = event.target.result;
                    img.onload = function() {
                        const canvas = document.createElement('canvas');
                        let width = img.width;
                        let height = img.height;

                        if (width > maxWidth) {
                            height = Math.round((height * maxWidth) / width);
                            width = maxWidth;
                        }

                        canvas.width = width;
                        canvas.height = height;

                        const ctx = canvas.getContext('2d');
                        ctx.drawImage(img, 0, 0, width, height);

                        canvas.toBlob((blob) => {
                            if (blob) {
                                resolve(new File([blob], file.name.replace(/\.[^/.]+$/, "") + ".jpg", {
                                    type: 'image/jpeg',
                                    lastModified: Date.now()
                                }));
                            } else {
                                reject(new Error("Canvas toBlob failed"));
                            }
                        }, 'image/jpeg', quality);
                    };
                    img.onerror = (err) => reject(err);
                };
                reader.onerror = (err) => reject(err);
            });
        }

        if (formSubmitReport) {
            formSubmitReport.addEventListener('submit', function(e) {
                e.preventDefault();
                
                const score1 = parseInt(document.getElementById('scoreTeam1Input').value);
                const score2 = parseInt(document.getElementById('scoreTeam2Input').value);

                if (isNaN(score1) || isNaN(score2) || (score1 === 0 && score2 === 0)) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Hasil Tidak Valid',
                        text: 'Silakan pilih apakah tim Anda Menang (1-0) atau Kalah (0-1).',
                        confirmButtonColor: '#ff7a00'
                    });
                    return;
                }

                if (score1 === score2) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Tidak Boleh Seri',
                        text: 'Skor tidak boleh seri (imbang) untuk menentukan pemenang pertandingan BO1.',
                        confirmButtonColor: '#ff7a00'
                    });
                    return;
                }
                
                const fileInput = document.getElementById('reportImageInput');
                if (!fileInput.files || fileInput.files.length === 0) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Bukti Wajib Diunggah',
                        text: 'Silakan pilih berkas bukti screenshot hasil game pertandingan.',
                        confirmButtonColor: '#ff7a00'
                    });
                    return;
                }

                btnSubmitReportScore.disabled = true;
                btnSubmitReportScore.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Mengompres Gambar...';

                const file = fileInput.files[0];
                compressImage(file, 1200, 0.7)
                .then(compressedFile => {
                    btnSubmitReportScore.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Mengirim Laporan...';

                    const formData = new FormData();
                    formData.append('match_id', formSubmitReport.querySelector('[name="match_id"]').value);
                    formData.append('reporter_team_id', formSubmitReport.querySelector('[name="reporter_team_id"]').value);
                    formData.append('score_team1', formSubmitReport.querySelector('[name="score_team1"]').value);
                    formData.append('score_team2', formSubmitReport.querySelector('[name="score_team2"]').value);
                    formData.append('image', compressedFile);

                    return fetch("{{ route('public.match-report.submit', $slug) }}", {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: formData
                    });
                })
                .then(r => {
                    if (r.status === 419 || r.status === 403) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Sesi Berakhir',
                            text: 'Sesi Anda telah berakhir. Silakan muat ulang (refresh) halaman sebelum mengirim laporan.',
                            confirmButtonColor: '#ff7a00'
                        });
                        return null;
                    }
                    return r.json();
                })
                .then(res => {
                    btnSubmitReportScore.disabled = false;
                    btnSubmitReportScore.innerHTML = 'KIRIM LAPORAN SEKARANG';

                    if (!res) return;

                    if (res.success) {
                        // Close modal
                        const modal = bootstrap.Modal.getInstance(document.getElementById('modalReportScore'));
                        if (modal) modal.hide();
                        
                        // Reset state
                        formSubmitReport.reset();
                        reportWaInput.value = '';
                        reportStepVerification.style.display = 'block';
                        reportStepSubmit.style.display = 'none';

                        if (res.is_auto_approved) {
                            Swal.fire({
                                icon: 'success',
                                title: res.title || 'Pertandingan Terverifikasi Otomatis',
                                html: `<p style="font-size:0.92rem; color:#d4d4d8;">${res.message}</p><p class="text-warning small mb-0"><i class="bi bi-info-circle"></i> Catatan: Status laga di bagan kini otomatis diperbarui.</p>`,
                                confirmButtonColor: '#10b981',
                                confirmButtonText: 'Keren, Lihat Bagan!'
                            }).then(() => {
                                window.location.reload();
                            });
                        } else {
                            Swal.fire({
                                icon: (res.notice_type === 'anomaly' ? 'info' : 'success'),
                                title: res.title || 'Laporan Terkirim',
                                text: res.message,
                                confirmButtonColor: '#ff7a00',
                                confirmButtonText: 'Tutup'
                            });
                        }
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal Mengirim',
                            text: res.message || 'Gagal mengirim laporan.',
                            confirmButtonColor: '#ff7a00'
                        });
                    }
                })
                .catch(err => {
                    btnSubmitReportScore.disabled = false;
                    btnSubmitReportScore.textContent = 'KIRIM LAPORAN SEKARANG';
                    console.debug('Error submitting report:', err);
                    Swal.fire({
                        icon: 'error',
                        title: 'Kendala Koneksi',
                        text: 'Terjadi kendala saat mengirimkan laporan skor. Silakan coba lagi.',
                        confirmButtonColor: '#ff7a00'
                    });
                });
            });
        }

        // Reset modal on close
        const modalEl = document.getElementById('modalReportScore');
        if (modalEl) {
            modalEl.addEventListener('hidden.bs.modal', function () {
                if (formSubmitReport) formSubmitReport.reset();
                if (reportWaInput) reportWaInput.value = '';
                if (reportStepVerification) reportStepVerification.style.display = 'block';
                if (reportStepSubmit) reportStepSubmit.style.display = 'none';
            });
        }

        // Check messages only on initial page load (polling occurs only when chat box is active)
        fetchChatMessages();
    });
    </script>

    <script>
    // Countdown Timer per Round (Babak)
    (function() {
        function updateCountdowns() {
            const wraps = document.querySelectorAll('.round-countdown-wrap');
            const now = new Date();

            wraps.forEach(wrap => {
                const label = wrap.querySelector('.round-countdown-label');
                const timeStr = wrap.getAttribute('data-round-time'); // e.g. "20:00 WIB"
                const isFinished = wrap.getAttribute('data-round-finished') === '1';

                if (isFinished) {
                    label.textContent = 'Selesai';
                    label.className = 'round-countdown-label countdown-done';
                    return;
                }

                if (!timeStr) {
                    label.textContent = 'Jadwal belum diatur';
                    label.className = 'round-countdown-label countdown-waiting';
                    return;
                }

                // Parse "HH:MM WIB" format - extract hours and minutes
                const timeParts = timeStr.match(/(\d{1,2}):(\d{2})/);
                if (!timeParts) {
                    label.textContent = timeStr;
                    label.className = 'round-countdown-label countdown-waiting';
                    return;
                }

                const targetHour = parseInt(timeParts[1], 10);
                const targetMin = parseInt(timeParts[2], 10);

                // Build target datetime for TODAY in WIB (UTC+7)
                // We use the user's local timezone and compare with target WIB time
                const targetDate = new Date();
                // Calculate WIB offset: UTC+7
                const utcNow = now.getTime() + (now.getTimezoneOffset() * 60000);
                const wibNow = new Date(utcNow + (7 * 3600000));

                const targetWib = new Date(wibNow);
                targetWib.setHours(targetHour, targetMin, 0, 0);

                const diffMs = targetWib.getTime() - wibNow.getTime();

                if (diffMs <= 0) {
                    // Jika semua pertandingan di babak ini sudah selesai menurut database
                    if (isFinished) {
                        label.textContent = 'Selesai';
                        label.className = 'round-countdown-label countdown-done';
                    } else {
                        label.textContent = 'Sedang Berlangsung';
                        label.className = 'round-countdown-label countdown-active';
                    }
                } else {
                    // Calculate hours, minutes, seconds remaining
                    const totalSec = Math.floor(diffMs / 1000);
                    const h = Math.floor(totalSec / 3600);
                    const m = Math.floor((totalSec % 3600) / 60);
                    const s = totalSec % 60;

                    const pad = (n) => n.toString().padStart(2, '0');

                    if (h > 0) {
                        label.textContent = `${h}j ${pad(m)}m ${pad(s)}d lagi`;
                    } else if (m > 0) {
                        label.textContent = `${m}m ${pad(s)}d lagi`;
                    } else {
                        label.textContent = `${s} detik lagi`;
                    }
                    label.className = 'round-countdown-label countdown-active';
                }
            });
        }

        // Run immediately and then every second
        updateCountdowns();
        setInterval(updateCountdowns, 1000);
    })();

    // ----------------------------------------------------
    // Team Path Highlighting on Hover (Challonge-style)
    // ----------------------------------------------------
    (function initTeamPathHighlight() {
        const container = document.getElementById('bracketContainer');
        if (!container) return;

        function clearHighlight() {
            document.querySelectorAll('.team-path-highlight').forEach(el => el.classList.remove('team-path-highlight'));
            document.querySelectorAll('.match-path-highlight').forEach(el => el.classList.remove('match-path-highlight'));
            document.querySelectorAll('.connector-line.highlighted, .connector-line.line-path-highlight').forEach(el => el.classList.remove('highlighted', 'line-path-highlight'));
        }

        function highlightPath(teamId) {
            clearHighlight();
            if (!teamId) return;

            const teamRows = document.querySelectorAll(`.team-row[data-team-id="${teamId}"]`);
            const teamMatchesByRound = {};

            teamRows.forEach(row => {
                row.classList.add('team-path-highlight');
                const card = row.closest('.match-card');
                if (card) {
                    card.classList.add('match-path-highlight');
                    const parts = card.id ? card.id.split('_') : [];
                    if (parts.length >= 4) {
                        const rNum = parseInt(parts[2]);
                        const mNum = parseInt(parts[3]);
                        teamMatchesByRound[rNum] = mNum;
                    }
                }
            });

            // Highlight connector lines for rounds where team appears
            Object.keys(teamMatchesByRound).forEach(rStr => {
                const rNum = parseInt(rStr);
                const mNum = teamMatchesByRound[rNum];
                const line = document.getElementById(`line_${rNum}_${mNum}`);
                if (line) {
                    line.classList.add('line-path-highlight', 'highlighted');
                }
            });
        }

        container.addEventListener('mouseover', function(e) {
            const teamRow = e.target.closest('.team-row[data-team-id]');
            if (!teamRow) return;
            const teamId = teamRow.getAttribute('data-team-id');
            if (teamId) highlightPath(teamId);
        });

        container.addEventListener('mouseleave', clearHighlight, true);
    })();

    // ----------------------------------------------------
    // LIVE Real-Time Auto-Sync (Updates scores & matches without refresh)
    // Optimized with Page Visibility API and Exponential Backoff to save server resources
    // ----------------------------------------------------
    (function initPublicLiveSync() {
        const dataUrl = "{{ route('public.season.bracket.data', \App\Http\Controllers\BracketController::encodeId($season->id)) }}";

        let isBackoffActive = false;
        let errorCount = 0;

        function fetchLiveUpdates() {
            if (document.hidden || isBackoffActive) return;

            fetch(dataUrl)
                .then(r => {
                    if (r.status === 503 || r.status === 500 || r.status === 429) {
                        errorCount++;
                        isBackoffActive = true;
                        const backoffDelay = Math.min(60000, 15000 * errorCount);
                        setTimeout(() => { isBackoffActive = false; }, backoffDelay);
                        return null;
                    }
                    if (!r.ok) return null;
                    errorCount = 0;
                    return r.json();
                })
                .then(res => {
                    if (!res) return;
                    if (res.success && Array.isArray(res.matches)) {
                        res.matches.forEach(m => {
                            const card = document.getElementById(`card_m_${m.round_number}_${m.match_number}`);
                            if (!card) return;

                            // 1. Update match time / LIVE badge
                            const timeSpan = card.querySelector('.match-card-time');
                            if (timeSpan) {
                                if (m.status === 'live') {
                                    timeSpan.innerHTML = '<span class="badge bg-danger rounded-pill px-1.5 py-0.5" style="font-size: 0.5rem; animation: pulse 1s infinite alternate;">LIVE</span>';
                                } else {
                                    let timeDisplay = m.match_time || '20:00 WIB';
                                    if (timeDisplay.includes(',')) {
                                        const parts = timeDisplay.split(',');
                                        timeDisplay = parts[parts.length - 1].trim();
                                    }
                                    timeSpan.innerHTML = `<i class="bi bi-clock"></i> ${timeDisplay}`;
                                }
                            }

                            // 2. Update Team 1 row (name, score, winner/loser class)
                            const teamRows = card.querySelectorAll('.team-row');
                            if (teamRows.length >= 1) {
                                const row1 = teamRows[0];
                                row1.setAttribute('data-team-id', m.team1_id || '');
                                
                                const nameSpan1 = row1.querySelector('.team-name');
                                if (nameSpan1) {
                                    if (m.team1_name) {
                                        nameSpan1.textContent = m.team1_name;
                                    } else {
                                        nameSpan1.innerHTML = '<span class="text-muted italic">TBD</span>';
                                    }
                                }

                                const scoreSpan1 = row1.querySelector('.team-score-box');
                                if (scoreSpan1) scoreSpan1.textContent = m.team1_score ?? 0;

                                const isT1Win = (m.winner_id && m.winner_id === m.team1_id) || (m.winner_name && m.team1_name && m.winner_name === m.team1_name);
                                const isT2Win = (m.winner_id && m.winner_id === m.team2_id) || (m.winner_name && m.team2_name && m.winner_name === m.team2_name);
                                const hasWin = m.winner_id || m.winner_name;

                                row1.className = `team-row ${isT1Win ? 'winner' : (hasWin && isT2Win ? 'loser' : '')}`;
                            }

                            // 3. Update Team 2 row (name, score, winner/loser class)
                            if (teamRows.length >= 2) {
                                const row2 = teamRows[1];
                                row2.setAttribute('data-team-id', m.team2_id || '');
                                
                                const nameSpan2 = row2.querySelector('.team-name');
                                if (nameSpan2) {
                                    if (m.team2_name) {
                                        nameSpan2.textContent = m.team2_name;
                                    } else {
                                        nameSpan2.innerHTML = '<span class="text-muted italic">TBD</span>';
                                    }
                                }

                                const scoreSpan2 = row2.querySelector('.team-score-box');
                                if (scoreSpan2) scoreSpan2.textContent = m.team2_score ?? 0;

                                const isT1Win = (m.winner_id && m.winner_id === m.team1_id) || (m.winner_name && m.team1_name && m.winner_name === m.team1_name);
                                const isT2Win = (m.winner_id && m.winner_id === m.team2_id) || (m.winner_name && m.team2_name && m.winner_name === m.team2_name);
                                const hasWin = m.winner_id || m.winner_name;

                                row2.className = `team-row ${isT2Win ? 'winner' : (hasWin && isT1Win ? 'loser' : '')}`;
                            }
                        });

                        // Update search engine matchesData index in real-time
                        if (typeof matchesData !== 'undefined') {
                            matchesData.length = 0;
                            res.matches.forEach(b => {
                                const roundName = typeof getRoundName !== 'undefined' ? getRoundName(b.round_number) : `Round ${b.round_number}`;
                                const scheduleStr = b.match_time || '20:00 WIB';
                                if (b.team1_name && b.team2_name) {
                                    const bracketNum = (typeof startNumbers !== 'undefined' && startNumbers[b.round_number] ? startNumbers[b.round_number] : 1) + (b.match_number - 1);
                                    const isT1Win = (b.winner_id && b.winner_id === b.team1_id) || (b.winner_name && b.team1_name && b.winner_name === b.team1_name);
                                    const isT2Win = (b.winner_id && b.winner_id === b.team2_id) || (b.winner_name && b.team2_name && b.winner_name === b.team2_name);
                                    const hasWin = b.winner_id || b.winner_name;
                                    const status1 = isT1Win ? 'Lolos' : (hasWin && isT2Win ? 'Kalah' : 'Belum Main');
                                    const status2 = isT2Win ? 'Lolos' : (hasWin && isT1Win ? 'Kalah' : 'Belum Main');

                                    matchesData.push({
                                        teamKey: b.team1_name.toLowerCase(),
                                        name: b.team1_name,
                                        opponent: b.team2_name,
                                        opponentWA: b.team2_wa || '-',
                                        schedule: scheduleStr,
                                        bracket: "Bracket " + bracketNum,
                                        round: roundName,
                                        status: status1,
                                        cardId: "card_m_" + b.round_number + "_" + b.match_number
                                    });
                                    matchesData.push({
                                        teamKey: b.team2_name.toLowerCase(),
                                        name: b.team2_name,
                                        opponent: b.team1_name,
                                        opponentWA: b.team1_wa || '-',
                                        schedule: scheduleStr,
                                        bracket: "Bracket " + bracketNum,
                                        round: roundName,
                                        status: status2,
                                        cardId: "card_m_" + b.round_number + "_" + b.match_number
                                    });
                                } else if (b.team1_name && !b.team2_name && b.round_number === 1) {
                                    const bracketNum = (typeof startNumbers !== 'undefined' && startNumbers[b.round_number] ? startNumbers[b.round_number] : 1) + (b.match_number - 1);
                                    matchesData.push({
                                        teamKey: b.team1_name.toLowerCase(),
                                        name: b.team1_name,
                                        opponent: "Lolos (BYE)",
                                        opponentWA: "-",
                                        schedule: scheduleStr,
                                        bracket: "Bracket " + bracketNum,
                                        round: roundName,
                                        status: "Lolos",
                                        cardId: "card_m_" + b.round_number + "_" + b.match_number
                                    });
                                }
                            });
                        }
                    }
                })
                .catch(err => {
                    errorCount++;
                    if (errorCount >= 3) {
                        isBackoffActive = true;
                        setTimeout(() => { isBackoffActive = false; }, 30000);
                    }
                    console.debug('Live sync poll issue:', err);
                });
        }

        // Start polling every 12 seconds
        setInterval(fetchLiveUpdates, 12000);

        // Trigger update when returning to tab
        document.addEventListener('visibilitychange', function() {
            if (!document.hidden) {
                fetchLiveUpdates();
            }
        });
    })();
    </script>
</body>
</html>
