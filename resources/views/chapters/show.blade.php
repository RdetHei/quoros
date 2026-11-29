@extends('layouts.app')

@push('styles')
<style>
    /* ============================================
       GLOBAL READER OVERRIDES
    ============================================ */
    #navbar { display: none !important; }

    [x-cloak] { display: none !important; }

    /* ============================================
       PROGRESS BAR
    ============================================ */
    #reader-progress-bar {
        position: fixed;
        top: 0; left: 0;
        width: 100%;
        height: 3px;
        background: transparent;
        z-index: 200;
        pointer-events: none;
    }
    #scroll-progress {
        height: 100%;
        width: 0%;
        background: #ffffff;
        transition: width 0.1s linear;
        box-shadow: 0 0 12px rgba(99,102,241,0.6);
    }

    /* ============================================
       DESKTOP SIDEBAR (right pill)
    ============================================ */
    .reader-sidebar {
        position: fixed;
        right: 1.5rem;
        top: 50%;
        transform: translateY(-50%);
        z-index: 100;
        width: 3.75rem;
        background: rgba(21, 21, 21, 0.96);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border: 1px solid #333333;
        border-radius: 2rem;
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 1rem 0.6rem;
        gap: 0.375rem;
        box-shadow: 0 24px 48px rgba(0,0,0,0.4), inset 0 1px 0 rgba(255,255,255,0.05);
    }

    @media (max-width: 1280px) {
        .reader-sidebar { right: 0.75rem; }
    }

    /* ============================================
       SIDEBAR BUTTONS
    ============================================ */
    .sidebar-btn {
        width: 2.75rem;
        height: 2.75rem;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 0.875rem;
        color: #94a3b8;
        border: 1px solid transparent;
        transition: background 0.2s, color 0.2s, transform 0.15s, box-shadow 0.2s;
        position: relative;
        flex-shrink: 0;
        cursor: pointer;
        background: transparent;
    }

    .sidebar-btn:hover {
        background: #2d2d2d;
        color: #f5f5f5;
        transform: scale(1.08);
        box-shadow: none;
    }

    .sidebar-btn.active {
        background: #ffffff;
        color: #ffffff;
        border-color: rgba(255,255,255,0.12);
        box-shadow: 0 6px 16px rgba(0,0,0,0.35);
    }

    .sidebar-btn.disabled {
        opacity: 0.28;
        cursor: not-allowed;
        pointer-events: none;
    }

    /* Tooltip */
    .sidebar-btn::after {
        content: attr(title);
        position: absolute;
        right: calc(100% + 0.75rem);
        top: 50%;
        transform: translateY(-50%);
        background: #202020;
        color: #f5f5f5;
        font-size: 0.7rem;
        font-weight: 600;
        white-space: nowrap;
        padding: 0.35rem 0.65rem;
        border-radius: 0.5rem;
        border: 1px solid #404040;
        pointer-events: none;
        opacity: 0;
        transition: opacity 0.15s;
        letter-spacing: 0.02em;
    }

    .sidebar-btn:hover::after { opacity: 1; }

    .sidebar-divider {
        width: 1.75rem;
        height: 1px;
        background: rgba(148,163,184,0.15);
        flex-shrink: 0;
        margin: 0.25rem 0;
    }

    /* ============================================
       SIDEBAR PANELS (chapter list / settings)
    ============================================ */
    .sidebar-panel {
        position: fixed;
        right: 5.5rem;
        top: 50%;
        transform: translateY(-50%);
        width: 20rem;
        max-height: 80vh;
        background: rgba(21, 21, 21, 0.96);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid #333333;
        border-radius: 1.5rem;
        padding: 1.5rem;
        box-shadow: 0 32px 64px rgba(0,0,0,0.5);
        z-index: 110;
        overflow: hidden;
        display: flex;
        flex-direction: column;
    }

    .sidebar-panel-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 1rem;
        flex-shrink: 0;
    }

    .sidebar-panel-title {
        font-size: 0.7rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.12em;
        color: #6366f1;
    }

    .panel-close-btn {
        width: 1.75rem;
        height: 1.75rem;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 0.5rem;
        color: #64748b;
        transition: background 0.15s, color 0.15s;
    }

    .panel-close-btn:hover { background: #2d2d2d; color: #f5f5f5; }

    /* Custom Scrollbar */
    .custom-scrollbar { overflow-y: auto; flex: 1; min-height: 0; }

    .custom-scrollbar::-webkit-scrollbar { width: 3px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #404040; border-radius: 10px; }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #737373; }

    /* Chapter list item */
    .chapter-list-item {
        display: block;
        padding: 0.6rem 0.875rem;
        border-radius: 0.75rem;
        font-size: 0.8rem;
        font-weight: 500;
        color: #64748b;
        transition: background 0.15s, color 0.15s;
        line-height: 1.4;
    }

    .chapter-list-item:hover { background: #2d2d2d; color: #f5f5f5; }
    .chapter-list-item.active { background: #ffffff; color: #000000; font-weight: 700; }

    /* Settings controls */
    .settings-label {
        font-size: 0.65rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.12em;
        color: #475569;
        margin-bottom: 0.625rem;
        display: block;
    }

    .font-size-btn {
        flex: 1;
        height: 2.5rem;
        border-radius: 0.75rem;
        font-weight: 700;
        font-size: 0.85rem;
        color: #64748b;
        background: #202020;
        border: 1px solid #333333;
        transition: all 0.15s;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .font-size-btn:hover { background: #2d2d2d; color: #f5f5f5; }
    .font-size-btn.active { background: #ffffff; color: #000000; border-color: transparent; box-shadow: 0 6px 16px rgba(0,0,0,0.35); }

    .font-family-btn {
        width: 100%;
        height: 2.75rem;
        border-radius: 0.75rem;
        font-size: 0.8rem;
        font-weight: 600;
        color: #64748b;
        background: #202020;
        border: 1px solid #333333;
        transition: all 0.15s;
        display: flex;
        align-items: center;
        padding: 0 1rem;
        gap: 0.75rem;
    }

    .font-family-btn:hover { background: #2d2d2d; color: #f5f5f5; }
    .font-family-btn.active { background: #ffffff; color: #000000; border-color: transparent; }

    .font-family-btn .font-preview { font-size: 1.1rem; opacity: 0.7; }

    .settings-select {
        width: 100%;
        height: 2.75rem;
        border-radius: 0.75rem;
        font-size: 0.8rem;
        font-weight: 600;
        color: #64748b;
        background-color: #202020;
        border: 1px solid #333333;
        padding: 0 2.25rem 0 1rem;
        transition: background-color 0.15s, color 0.15s, border-color 0.15s;
        appearance: none;
        -webkit-appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 0.9rem center;
        background-size: 1rem;
        cursor: pointer;
    }

    .settings-select:hover { background-color: #2d2d2d; color: #f5f5f5; }
    .settings-select:focus { outline: none; border-color: #ffffff; }
    .settings-select option { background: #202020; color: #f5f5f5; }

    /* ============================================
       MOBILE FAB (Floating Action Button)
     ============================================ */
    .mobile-fab { display: none; }

    @media (max-width: 640px) {
        .reader-sidebar { display: none !important; }
        .mobile-fab {
            display: flex;
            position: fixed;
            bottom: 2rem;
            right: 1.5rem;
            width: 3.5rem;
            height: 3.5rem;
            border-radius: 9999px;
            background: #ffffff;
            color: #ffffff;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.4);
            z-index: 150;
            border: none;
            cursor: pointer;
            transition: all 0.2s ease-in-out;
        }
        .mobile-fab:hover {
            background: #e5e5e5;
            color: #000000;
            transform: scale(1.05);
        }
        .mobile-fab:active {
            transform: scale(0.95);
        }
    }

    /* ============================================
       MOBILE BOTTOM NAV (Prev / Next strip)
    ============================================ */
    .mobile-bottom-nav { display: none; }

    .mobile-nav-btn {
        flex: 1;
        height: 2.75rem;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        border-radius: 0.875rem;
        font-size: 0.75rem;
        font-weight: 700;
        color: #94a3b8;
        background: rgba(32,32,32,0.92);
        border: 1px solid rgba(148,163,184,0.1);
        transition: background 0.15s, color 0.15s;
        text-decoration: none;
    }

    .mobile-nav-btn:hover { background: #2d2d2d; color: #f5f5f5; }

    .mobile-nav-btn.disabled {
        opacity: 0.3;
        pointer-events: none;
    }

    .mobile-chapter-indicator {
        flex-shrink: 0;
        font-size: 0.65rem;
        font-weight: 800;
        color: #475569;
        text-align: center;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        padding: 0 0.25rem;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 7rem;
    }

    /* ============================================
       MOBILE DRAWER (Sidebar on mobile)
    ============================================ */
    .mobile-drawer-overlay {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.78);
        backdrop-filter: blur(6px);
        -webkit-backdrop-filter: blur(6px);
        z-index: 160;
    }

    .mobile-drawer {
        position: fixed;
        top: 0; bottom: 0; right: 0;
        z-index: 170;
        background: #151515;
        border-left: 1px solid #333333;
        border-radius: 1.5rem 0 0 1.5rem;
        padding: 1.5rem 1.25rem;
        width: 18rem;
        max-width: 80vw;
        height: 100dvh;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        box-shadow: -10px 0 30px rgba(0, 0, 0, 0.4);
    }

    .drawer-handle {
        width: 2.5rem;
        height: 4px;
        background: #404040;
        border-radius: 2px;
        margin: 0.875rem auto 1.25rem;
    }

    .drawer-section-title {
        font-size: 0.65rem;
        font-weight: 800;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        color: #6366f1;
        margin-bottom: 0.75rem;
    }

    .drawer-btn {
        display: flex;
        align-items: center;
        gap: 0.875rem;
        width: 100%;
        padding: 0.875rem 1rem;
        border-radius: 1rem;
        color: #cbd5e1;
        font-size: 0.875rem;
        font-weight: 600;
        background: #202020;
        border: 1px solid transparent;
        margin-bottom: 0.5rem;
        transition: background 0.15s, color 0.15s;
        text-decoration: none;
    }

    .drawer-btn:hover { background: #2d2d2d; color: #fff; }
    .drawer-btn .icon-wrap { width: 2.25rem; height: 2.25rem; border-radius: 0.75rem; background: #404040; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }

    /* ============================================
       READING AREA
    ============================================ */
    .chapter-card {
        background: white;
        border-radius: 1.25rem;
        padding: 1.5rem 0.875rem;
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.04), 0 2px 4px -1px rgba(0,0,0,0.02);
        border: 1px solid #f1f5f9;
        margin-bottom: 2.5rem;
    }

    @media (min-width: 640px) {
        .chapter-card {
            border-radius: 2rem;
            padding: 3.5rem 5rem;
        }
    }

    @media (min-width: 1024px) {
        .chapter-card { padding: 4rem 7rem; }
    }

    .dark .chapter-card {
        background: #151515;
        border-color: #333333;
        box-shadow: none;
    }

    /* Prose typography */
    .prose { line-height: 1.85 !important; }
    .prose p { margin-bottom: 1.5em !important; }

    /* Content protection */
    .reader-chapter-shell {
        user-select: none;
        -webkit-user-select: none;
        -webkit-touch-callout: none;
    }

    .reader-chapter-shell img {
        -webkit-user-drag: none;
        pointer-events: none;
    }

    /* Peringatan khusus cetak — hanya tampil di media print */
    .reader-print-notice { display: none; }

    @media print {
        /* Sembunyikan isi chapter yang dilindungi dari hasil cetak/PDF. */
        .reader-chapter-shell { display: none !important; }
        .reader-print-notice {
            display: block !important;
            padding: 3rem 1rem;
            text-align: center;
            font-weight: 700;
            color: #111;
        }
    }

    /* ============================================
       CHAPTER DIVIDER
    ============================================ */
    .chapter-divider {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin: 3.5rem 0;
        color: #94a3b8;
    }

    .chapter-divider::before,
    .chapter-divider::after {
        content: '';
        flex: 1;
        height: 1px;
        background: linear-gradient(to right, transparent, #404040, transparent);
    }

    .chapter-divider span {
        font-size: 0.65rem;
        font-weight: 800;
        letter-spacing: 0.15em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    /* ============================================
       AUTOLOAD TRIGGER
    ============================================ */
    .autoload-zone {
        height: 8rem;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 5rem;
    }

    @media (max-width: 640px) {
        .autoload-zone { margin-bottom: 8rem; }
    }

    .autoload-indicator {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.75rem;
        color: #475569;
    }

    .autoload-dots {
        display: flex;
        gap: 0.375rem;
    }

    .autoload-dots span {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #ffffff;
        animation: bounce 1.2s infinite ease-in-out;
    }

    .autoload-dots span:nth-child(2) { animation-delay: 0.15s; }
    .autoload-dots span:nth-child(3) { animation-delay: 0.3s; }

    @keyframes bounce {
        0%, 80%, 100% { transform: scale(0.6); opacity: 0.5; }
        40% { transform: scale(1); opacity: 1; }
    }

    .autoload-text {
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.1em;
        text-transform: uppercase;
    }

    /* ============================================
       COMMENTS SECTION
    ============================================ */
    .comments-section {
        background: white;
        border-radius: 1.75rem;
        padding: 1.75rem 1.5rem;
        border: 1px solid #f1f5f9;
    }

    @media (min-width: 640px) {
        .comments-section { padding: 2.5rem 3rem; }
    }

    .dark .comments-section {
        background: #151515;
        border-color: #333333;
    }

    /* Quoros charcoal and gold reader theme */
    :root {
        --reader-accent: #d4af37;
        --reader-accent-bright: #f0d56b;
        --reader-accent-wash: rgba(212, 175, 55, 0.12);
        --reader-surface: #11110f;
        --reader-surface-raised: #191813;
        --reader-line: rgba(219, 204, 143,  0.16);
        --reader-muted: #a9a391;
        --reader-copy: #ddd9cf;
    }

    #scroll-progress {
        background: linear-gradient(90deg, #a77c23, var(--reader-accent-bright));
        box-shadow: 0 0 14px rgba(212, 175, 55, 0.42);
    }

    .reader-sidebar,
    .sidebar-panel,
    .mobile-drawer {
        background: rgba(17, 17, 15, 0.97);
        border-color: var(--reader-line);
        box-shadow: 0 24px 64px rgba(0, 0, 0, 0.52), inset 0 1px 0 rgba(255, 255, 255, 0.035);
    }

    .sidebar-btn,
    .mobile-nav-btn {
        color: var(--reader-muted);
    }

    .sidebar-btn:hover,
    .mobile-nav-btn:hover,
    .panel-close-btn:hover,
    .chapter-list-item:hover,
    .font-size-btn:hover,
    .font-family-btn:hover,
    .drawer-btn:hover {
        background: var(--reader-accent-wash);
        color: var(--reader-accent-bright);
        border-color: rgba(212, 175, 55, 0.24);
        box-shadow: none;
    }

    .sidebar-btn.active,
    .chapter-list-item.active,
    .font-size-btn.active,
    .font-family-btn.active,
    .mobile-fab {
        background: var(--reader-accent);
        color: #17150d;
        border-color: var(--reader-accent);
        box-shadow: 0 8px 22px rgba(212, 175, 55, 0.2);
    }

    .sidebar-btn::after {
        background: var(--reader-surface-raised);
        color: #f1eddf;
        border-color: var(--reader-line);
    }

    .sidebar-divider,
    .drawer-handle {
        background: var(--reader-line);
    }

    .sidebar-panel-title,
    .drawer-section-title {
        color: var(--reader-accent-bright);
    }

    .panel-close-btn,
    .chapter-list-item,
    .font-size-btn,
    .font-family-btn,
    .settings-select {
        color: var(--reader-muted);
        background: var(--reader-surface-raised);
        border-color: var(--reader-line);
    }

    .settings-label {
        color: #d7d1bd;
    }

    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: #514a35;
    }

    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background: var(--reader-accent);
    }

    .mobile-nav-btn {
        background: rgba(25, 24, 19, 0.94);
        border-color: var(--reader-line);
    }

    .mobile-fab:hover {
        background: var(--reader-accent-bright);
        color: #17150d;
    }

    .mobile-drawer-overlay {
        background: rgba(5, 5, 4, 0.78);
    }

    .drawer-btn {
        color: #d7d1bd;
        background: var(--reader-surface-raised);
        border-color: var(--reader-line);
    }

    .drawer-btn .icon-wrap {
        background: #29261d;
        color: var(--reader-accent-bright);
    }

    .chapter-card,
    .comments-section,
    .dark .chapter-card,
    .dark .comments-section {
        background: linear-gradient(145deg, #171612 0%, #11110f 68%, #14130f 100%);
        border-color: var(--reader-line);
        box-shadow: 0 20px 55px rgba(0, 0, 0, 0.2), inset 0 1px 0 rgba(255, 255, 255, 0.025);
    }

    .chapter-card .prose {
        --tw-prose-body: var(--reader-copy);
        --tw-prose-headings: #f1eddf;
        --tw-prose-lead: #c7c0ad;
        --tw-prose-links: var(--reader-accent-bright);
        --tw-prose-bold: #f1eddf;
        --tw-prose-counters: #b9b19d;
        --tw-prose-bullets: #b9b19d;
        --tw-prose-hr: var(--reader-line);
        --tw-prose-quotes: #e3ddcd;
        --tw-prose-quote-borders: #8c722b;
        --tw-prose-captions: #aaa391;
        --tw-prose-code: var(--reader-accent-bright);
        --tw-prose-pre-code: #e3ddcd;
        --tw-prose-pre-bg: #0a0a09;
        --tw-prose-th-borders: var(--reader-line);
        --tw-prose-td-borders: rgba(219, 204, 143, 0.1);
    }

    .chapter-divider {
        color: var(--reader-accent-bright);
    }

    .chapter-divider::before,
    .chapter-divider::after {
        background: linear-gradient(to right, transparent, rgba(212, 175, 55, 0.38), transparent);
    }

    .autoload-indicator {
        color: var(--reader-muted);
    }

    .autoload-dots span {
        background: var(--reader-accent-bright);
    }

    .mobile-chapter-indicator {
        color: var(--reader-accent-bright);
    }


</style>
@endpush

@section('content')
<div x-data="reader(@js([

    'nextChapterOrder'   => $nextChapter     ? $nextChapter->route_identifier     : '',
    'prevChapterOrder'   => $previousChapter ? $previousChapter->route_identifier : '',
    'currentChapterOrder'=> $chapter->route_identifier,
    'currentChapterSlug' => $chapter->slug,
    'allChapters'        => $allChapters,
    'novelSlug'          => $novel->slug,
    'readingSessionUrl'  => auth()->check() ? route('reading-sessions.heartbeat', $novel->id) : null,
    'novelTitle'         => $novel->title,
    'baseUrl'            => url('/'),
    'protectChapter'      => $protectContent ?? false,
    'autoLoadChapters'    => auth()->check() ? (bool) (auth()->user()->auto_load_chapters ?? true) : true,
    'translateLanguages'  => config('quoros.translate_languages'),
]))" class="mx-auto w-full max-w-5xl px-4 sm:px-6 lg:px-8 pt-6 pb-24 sm:pb-16">

    {{-- ── Reading progress bar ───────────────────── --}}
    <div id="reader-progress-bar">
        <div id="scroll-progress"></div>
    </div>

    {{-- ═══════════════════════════════════════════════
         DESKTOP SIDEBAR
    ════════════════════════════════════════════════ --}}
    <div class="reader-sidebar hidden sm:flex">

        {{-- Back to novel --}}
        <a href="{{ route('novels.show', $novel->slug) }}" class="sidebar-btn" title="Kembali ke Novel">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
            </svg>
        </a>

        <div class="sidebar-divider"></div>

        {{-- Prev chapter --}}
        <a id="sidebar-prev-link"
           href="{{ $previousChapter ? route('chapters.show', [$novel->slug, $previousChapter->route_identifier]) : '#' }}"
           class="sidebar-btn" :class="!prevChapterOrder ? 'disabled' : ''" title="Chapter Sebelumnya">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
        </a>

        {{-- Chapter list toggle --}}
        <button type="button" @click="showChapters = !showChapters; showSettings = false"
                :class="showChapters ? 'active' : ''" class="sidebar-btn" title="Daftar Chapter">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7" />
            </svg>
        </button>

        {{-- Next chapter --}}
        <a id="sidebar-next-link"
           href="{{ $nextChapter ? route('chapters.show', [$novel->slug, $nextChapter->route_identifier]) : '#' }}"
           class="sidebar-btn" :class="!nextChapterOrder ? 'disabled' : ''" title="Chapter Berikutnya">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
        </a>

        <div class="sidebar-divider"></div>

        {{-- Settings toggle --}}
        <button type="button" @click="showSettings = !showSettings; showChapters = false"
                :class="showSettings ? 'active' : ''" class="sidebar-btn" title="Pengaturan Baca">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
            </svg>
        </button>

        {{-- Chapter list panel --}}
        <div x-show="showChapters" @click.away="showChapters = false"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95 translate-x-2"
             x-transition:enter-end="opacity-100 scale-100 translate-x-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0 scale-95"
             class="sidebar-panel" x-cloak>
            <div class="sidebar-panel-header">
                <span class="sidebar-panel-title">Daftar Chapter</span>
                <button @click="showChapters = false" class="panel-close-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <div class="custom-scrollbar pr-1">
                <div class="grid gap-1">
                    <template x-for="ch in allChapters" :key="ch.order || ch.id">
                        <a :href="'{{ url('/novels/' . $novel->slug . '/read') }}/' + (ch.order > 0 ? ch.order : ch.id)"
                           class="chapter-list-item" :class="(ch.order > 0 ? ch.order : ch.id) == currentChapterOrder ? 'active' : ''">
                            <span x-text="ch.title"></span>
                        </a>
                    </template>
                </div>
            </div>
        </div>

        {{-- Settings panel --}}
        <div x-show="showSettings" @click.away="showSettings = false"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95 translate-x-2"
             x-transition:enter-end="opacity-100 scale-100 translate-x-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0 scale-95"
             class="sidebar-panel" x-cloak>
            <div class="sidebar-panel-header">
                <span class="sidebar-panel-title">Pengaturan</span>
                <button @click="showSettings = false" class="panel-close-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <div class="space-y-5 min-h-0 flex-1 overflow-y-auto">
                {{-- Font size --}}
                <div>
                    <label class="settings-label">Ukuran Teks</label>
                    <div class="flex items-center gap-1.5">
                        <template x-for="sz in [{cls:'text-sm',lbl:'S'},{cls:'text-base',lbl:'M'},{cls:'text-lg',lbl:'L'},{cls:'text-xl',lbl:'XL'}]" :key="sz.cls">
                            <button @click="updateFontSize(sz.cls)"
                                    :class="fontSize === sz.cls ? 'active' : ''"
                                    class="font-size-btn" x-text="sz.lbl"></button>
                        </template>
                    </div>
                </div>
                {{-- Font family --}}
                <div>
                    <label class="settings-label">Jenis Font</label>
                    <div class="flex flex-col gap-1.5">
                        <template x-for="ff in [
                            {id:'font-sans',   lbl:'Sans Serif',  preview:'Aa'},
                            {id:'font-serif',  lbl:'Serif',       preview:'Aa'},
                            {id:'font-mono',   lbl:'Monospace',   preview:'Aa'}
                        ]" :key="ff.id">
                            <button @click="updateFontFamily(ff.id)"
                                    :class="[fontFamily === ff.id ? 'active' : '', ff.id]"
                                    class="font-family-btn">
                                <span class="font-preview" x-text="ff.preview"></span>
                                <span x-text="ff.lbl"></span>
                            </button>
                        </template>
                    </div>
                </div>
                <div class="border-t border-slate-800/80 pt-5">
                    <label class="flex items-center justify-between gap-4 cursor-pointer">
                        <span>
                            <span class="settings-label block mb-1">Auto-load Chapter</span>
                            <span class="block text-[0.68rem] text-slate-400">Muat chapter berikutnya otomatis saat scroll.</span>
                        </span>
                        <span class="relative inline-flex shrink-0">
                            <input type="checkbox" class="peer sr-only" x-model="autoLoadChapters" @change="toggleAutoLoad()">
                            <span class="h-6 w-11 rounded-full bg-slate-700 transition-colors peer-checked:bg-white"></span>
                            <span class="absolute left-1 top-1 h-4 w-4 rounded-full bg-slate-300 transition-transform peer-checked:translate-x-5 peer-checked:bg-black"></span>
                        </span>
                    </label>
                </div>
                {{-- Bahasa terjemahan halaman (OneTag) --}}
                <div class="border-t border-slate-800/80 pt-5">
                    <label class="settings-label">Bahasa</label>
                    <select data-language-select @change="setLanguage($event.target.value)" class="settings-select">
                        <option value="">Bahasa Asli (Default)</option>
                        @foreach(config('quoros.translate_languages', []) as $lang)
                            <option value="{{ $lang['code'] }}">{{ $lang['label'] }}</option>
                        @endforeach
                    </select>
                    <p class="mt-2 text-[0.68rem] text-slate-400">Terjemahkan isi chapter ke bahasa pilihanmu.</p>
                </div>
            </div>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════
         MOBILE: BOTTOM NAV
    ════════════════════════════════════════════════ --}}
    <div class="mobile-bottom-nav">
        <a id="mobile-prev-link"
           href="{{ $previousChapter ? route('chapters.show', [$novel->slug, $previousChapter->route_identifier]) : '#' }}"
           class="mobile-nav-btn" :class="!prevChapterOrder ? 'disabled' : ''">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
            </svg>
            Sebelumnya
        </a>

        <div class="mobile-chapter-indicator" x-text="currentChapterTitle || '...'"></div>

        <a id="mobile-next-link"
           href="{{ $nextChapter ? route('chapters.show', [$novel->slug, $nextChapter->route_identifier]) : '#' }}"
           class="mobile-nav-btn" :class="!nextChapterOrder ? 'disabled' : ''">
            Berikutnya
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
            </svg>
        </a>
    </div>

    {{-- ═══════════════════════════════════════════════
         MOBILE: FAB (open drawer)
    ════════════════════════════════════════════════ --}}
    <button class="mobile-fab" @click="drawerOpen = true" aria-label="Buka Menu Baca">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h8M4 18h16"/>
        </svg>
    </button>

    {{-- ═══════════════════════════════════════════════
         MOBILE: SIDEBAR (RIGHT SIDE)
    ════════════════════════════════════════════════ --}}
    <template x-if="drawerOpen">
        <div x-cloak>
            {{-- Overlay --}}
            <div class="mobile-drawer-overlay"
                 @click="drawerOpen = false"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"></div>

            {{-- Sidebar --}}
            <div class="mobile-drawer"
                 x-transition:enter="transition ease-out duration-250"
                 x-transition:enter-start="opacity-0 translate-x-full"
                 x-transition:enter-end="opacity-100 translate-x-0"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-x-0"
                 x-transition:leave-end="opacity-0 translate-x-full">

                {{-- Sidebar Header --}}
                <div class="flex items-center justify-between mb-4 flex-shrink-0">
                    <div class="pr-4 overflow-hidden text-left">
                        <p class="text-[0.65rem] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest truncate mb-0.5">
                            {{ $novel->title }}
                        </p>
                        <h3 class="text-xs font-black text-slate-800 dark:text-white leading-tight truncate" x-text="currentChapterTitle || '{{ $chapter->title }}'">
                            {{ $chapter->title }}
                        </h3>
                    </div>
                    <button @click="drawerOpen = false" class="text-slate-400 hover:text-white p-1.5 rounded-lg hover:bg-slate-800 transition-colors flex-shrink-0" aria-label="Tutup Menu">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                {{-- Sidebar Divider --}}
                <div class="h-[1px] bg-slate-800 mb-4 flex-shrink-0"></div>

                {{-- Combined Scrollable Content --}}
                <div class="flex-1 overflow-y-auto custom-scrollbar pr-1 space-y-6">

                    {{-- Navigation Buttons --}}
                    <div>
                        <a id="sidebar-mobile-prev-link"
                           href="{{ $previousChapter ? route('chapters.show', [$novel->slug, $previousChapter->route_identifier]) : '#' }}"
                           class="drawer-btn" :class="!prevChapterOrder ? 'opacity-30 pointer-events-none' : ''">
                            <span class="icon-wrap">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" />
                                </svg>
                            </span>
                            Sebelumnya
                        </a>
                        <a id="sidebar-mobile-next-link"
                           href="{{ $nextChapter ? route('chapters.show', [$novel->slug, $nextChapter->route_identifier]) : '#' }}"
                           class="drawer-btn" :class="!nextChapterOrder ? 'opacity-30 pointer-events-none' : ''">
                            <span class="icon-wrap">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                                </svg>
                            </span>
                            Berikutnya
                        </a>
                        <a href="{{ route('novels.show', $novel->slug) }}" class="drawer-btn">
                            <span class="icon-wrap">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                </svg>
                            </span>
                            Halaman Novel
                        </a>
                    </div>

                    {{-- Reader Settings --}}
                    <div class="border-t border-slate-800/80 pt-5 space-y-4">
                        <div>
                            <label class="settings-label">Ukuran Teks</label>
                            <div class="flex items-center gap-1.5">
                                <template x-for="sz in [{cls:'text-sm',lbl:'S'},{cls:'text-base',lbl:'M'},{cls:'text-lg',lbl:'L'},{cls:'text-xl',lbl:'XL'}]" :key="sz.cls">
                                    <button @click="updateFontSize(sz.cls)"
                                            :class="fontSize === sz.cls ? 'active' : ''"
                                            class="font-size-btn" x-text="sz.lbl"></button>
                                </template>
                            </div>
                        </div>
                        <div>
                            <label class="settings-label">Jenis Font</label>
                            <div class="flex flex-col gap-1.5">
                                <template x-for="ff in [
                                    {id:'font-sans',   lbl:'Sans Serif',  preview:'Aa'},
                                    {id:'font-serif',  lbl:'Serif',       preview:'Aa'},
                                    {id:'font-mono',   lbl:'Monospace',   preview:'Aa'}
                                ]" :key="ff.id">
                                    <button @click="updateFontFamily(ff.id)"
                                            :class="[fontFamily === ff.id ? 'active' : '', ff.id]"
                                            class="font-family-btn">
                                        <span class="font-preview" x-text="ff.preview"></span>
                                        <span x-text="ff.lbl"></span>
                                    </button>
                                </template>
                            </div>
                        </div>
                        <div class="border-t border-slate-800/80 pt-5">
                            <label class="flex items-center justify-between gap-4 cursor-pointer">
                                <span>
                                    <span class="settings-label block mb-1">Auto-load Chapter</span>
                                    <span class="block text-[0.68rem] text-slate-400">Muat otomatis saat scroll.</span>
                                </span>
                                <span class="relative inline-flex shrink-0">
                                    <input type="checkbox" class="peer sr-only" x-model="autoLoadChapters" @change="toggleAutoLoad()">
                                    <span class="h-6 w-11 rounded-full bg-slate-700 transition-colors peer-checked:bg-white"></span>
                                    <span class="absolute left-1 top-1 h-4 w-4 rounded-full bg-slate-300 transition-transform peer-checked:translate-x-5 peer-checked:bg-black"></span>
                                </span>
                            </label>
                        </div>
                        {{-- Bahasa terjemahan halaman (OneTag) --}}
                        <div class="border-t border-slate-800/80 pt-5">
                            <label class="settings-label">Bahasa</label>
                            <select data-language-select @change="setLanguage($event.target.value)" class="settings-select">
                                <option value="">Bahasa Asli (Default)</option>
                                @foreach(config('quoros.translate_languages', []) as $lang)
                                    <option value="{{ $lang['code'] }}">{{ $lang['label'] }}</option>
                                @endforeach
                            </select>
                            <p class="mt-2 text-[0.68rem] text-slate-400">Terjemahkan isi chapter ke bahasa pilihanmu.</p>
                        </div>
                    </div>

                    {{-- Chapters List Section --}}
                    <div class="border-t border-slate-800/80 pt-5">
                        <label class="settings-label mb-3">Daftar Chapter</label>
                        <div class="grid gap-1 max-h-[30vh] overflow-y-auto custom-scrollbar pr-1">
                            <template x-for="ch in allChapters" :key="ch.order || ch.id">
                                <a :href="'{{ url('/novels/' . $novel->slug . '/read') }}/' + (ch.order > 0 ? ch.order : ch.id)"
                                   class="chapter-list-item" :class="(ch.order > 0 ? ch.order : ch.id) == currentChapterOrder ? 'active' : ''">
                                    <span x-text="ch.title"></span>
                                </a>
                            </template>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </template>

    {{-- ═══════════════════════════════════════════════
         CHAPTER HEADER
    ════════════════════════════════════════════════ --}}
    <div class="text-center mb-10">
        <p class="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-[0.2em] mb-3">
            {{ $novel->title }}
        </p>
        <h1 class="text-3xl md:text-4xl font-black text-slate-900 dark:text-white leading-tight tracking-tight">
            {{ $chapter->title }}
        </h1>
    </div>

    {{-- ═══════════════════════════════════════════════
         READING AREA
    ════════════════════════════════════════════════ --}}
    <div id="chapters-container">
        @if($protectContent ?? false)
            <div class="reader-print-notice" x-cloak>
                Konten ini dilindungi. Mencetak atau menyimpan sebagai PDF tidak diizinkan.
            </div>
        @endif
        <div data-slug="{{ $chapter->slug }}"
             data-order="{{ $chapter->route_identifier }}"
             data-title="{{ $chapter->title }}"
             data-prev-order="{{ $previousChapter ? $previousChapter->route_identifier : '' }}"
             data-next-order="{{ $nextChapter ? $nextChapter->route_identifier : '' }}"
             data-prev-slug="{{ $previousChapter ? $previousChapter->slug : '' }}"
             data-next-slug="{{ $nextChapter ? $nextChapter->slug : '' }}">

            <div class="chapter-card">
                <div class="{{ ($protectContent ?? false) ? 'reader-chapter-shell' : '' }}"
                     @if($protectContent ?? false) @contextmenu.prevent @endif>
                    <article :class="[fontSize, fontFamily]"
                             class="prose prose-slate dark:prose-invert max-w-none text-slate-800 dark:text-slate-200 transition-all duration-300">
                        {!! $chapterBodyHtml !!}
                    </article>
                </div>

                @if($chapter->file_path)
                    <div class="mt-12 pt-8 border-t border-slate-100 dark:border-slate-800">
                        <a href="{{ str_starts_with($chapter->file_path, 'http') ? $chapter->file_path : asset('storage/' . $chapter->file_path) }}"
                           target="_blank"
                           class="inline-flex items-center gap-3 w-full sm:w-auto justify-center px-8 py-4 bg-slate-950 dark:bg-white text-white dark:text-slate-950 font-bold rounded-2xl hover:opacity-90 transition-opacity shadow-xl shadow-slate-950/10">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                            </svg>
                            Unduh File Chapter
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════
         AUTOLOAD ZONE
    ════════════════════════════════════════════════ --}}
    <div id="autoload-trigger" class="autoload-zone">
        <template x-if="isLoading">
            <div class="autoload-indicator">
                <div class="autoload-dots">
                    <span></span><span></span><span></span>
                </div>
                <p class="autoload-text text-amber-300">Memuat chapter berikutnya…</p>
            </div>
        </template>
        <template x-if="!isLoading && nextChapterOrder">
            <div class="autoload-indicator">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 9l-7 7-7-7"/>
                </svg>
                <p class="autoload-text">Scroll untuk lanjut baca</p>
            </div>
        </template>
        <template x-if="!isLoading && !nextChapterOrder">
            <div class="autoload-indicator">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <p class="autoload-text">Akhir dari novel</p>
            </div>
        </template>
    </div>

    {{-- ═══════════════════════════════════════════════
         COMMENTS SECTION
    ════════════════════════════════════════════════ --}}
    <div class="comments-section" id="diskusi">
        <h2 class="text-lg font-bold mb-2 flex items-center gap-2.5 text-[#f2efe8]">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-[#a3a3a3]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z"/>
            </svg>
            Diskusi
            <span class="ml-auto text-sm font-semibold text-[#a3a3a3]">{{ $commentsCount ?? $chapter->comments->count() }}</span>
        </h2>
        <div class="mb-6 flex flex-wrap items-center gap-3 text-[10px] font-bold uppercase tracking-widest">
            <a href="{{ request()->fullUrlWithQuery(['sort' => 'new']) }}#diskusi"
               class="{{ ($sort ?? 'new') === 'new' ? 'text-[#c7a64a]' : 'text-[#a3a3a3] hover:text-[#f2efe8]' }} transition-colors">Terbaru</a>
            <a href="{{ request()->fullUrlWithQuery(['sort' => 'best']) }}#diskusi"
               class="{{ ($sort ?? 'new') === 'best' ? 'text-[#c7a64a]' : 'text-[#a3a3a3] hover:text-[#f2efe8]' }} transition-colors">Terbaik</a>
            <a href="{{ route('chat.index') }}" class="ml-auto text-[#c7a64a] hover:text-[#d4b65a] hover:underline transition-colors">Lounge publik</a>
        </div>

        <div x-data="{ replyParentId: null, replyName: '' }" @open-reply.window="replyParentId = $event.detail.parentId; replyName = $event.detail.name">

            @auth
                {{-- Reply form --}}
                <form x-show="replyParentId" x-cloak
                      action="{{ route('comments.store', $chapter->id) }}" method="POST"
                      class="mb-5 p-4 rounded-2xl bg-[#c7a64a]/10 border border-[#c7a64a]/25">
                    @csrf
                    <input type="hidden" name="parent_id" x-model="replyParentId">
                    <p class="text-xs font-bold text-[#c7a64a] mb-2">
                        Membalas <span x-text="replyName" class="text-[#f2efe8]"></span>
                    </p>
                    @include('partials.community-composer', [
                        'placeholder' => 'Tulis balasan…',
                        'rows' => 2,
                    ])
                    <div class="mt-2 flex gap-2 justify-end">
                        <button type="button" @click="replyParentId = null"
                                class="px-4 py-2 text-xs font-bold text-[#a3a3a3] hover:text-[#f2efe8] transition-colors">
                            Batal
                        </button>
                        <button type="submit"
                                class="px-5 py-2 text-xs font-bold bg-[#c7a64a] text-[#141414] rounded-lg hover:bg-[#d4b65a] transition-colors">
                            Kirim Balasan
                        </button>
                    </div>
                </form>

                {{-- New comment form --}}
                <form x-show="!replyParentId"
                      action="{{ route('comments.store', $chapter->id) }}" method="POST"
                      class="mb-8">
                    @csrf
                    @include('partials.community-composer', [
                        'placeholder' => 'Bagikan pendapatmu tentang chapter ini…',
                        'rows' => 3,
                    ])
                    <div class="mt-3 flex justify-end">
                        <button type="submit"
                                class="w-full sm:w-auto px-6 py-2.5 bg-[#c7a64a] text-[#141414] font-bold rounded-xl text-sm hover:bg-[#d4b65a] transition-colors shadow-lg shadow-black/20">
                            Kirim Komentar
                        </button>
                    </div>
                </form>
            @else
                <div class="mb-8 p-6 bg-white/[.03] border border-white/10 rounded-2xl text-center">
                    <p class="text-[#a3a3a3] mb-4 text-sm">Bergabung dalam diskusi?</p>
                    <a href="{{ route('login') }}"
                       class="inline-block w-full sm:w-auto px-8 py-3 bg-[#c7a64a] text-[#141414] font-bold rounded-xl text-sm hover:bg-[#d4b65a] transition-colors shadow-lg shadow-black/20">
                        Masuk Sekarang
                    </a>
                </div>
            @endauth

            <div class="space-y-6">
                @forelse($chapter->comments as $comment)
                    @include('partials.comment-item', ['comment' => $comment, 'chapter' => $chapter])
                @empty
                    <div class="py-10 text-center text-[#7a7a7a] text-sm">
                        Belum ada komentar. Jadilah yang pertama!
                    </div>
                @endforelse
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
window.quorosKeywords = @json((object) ($keywordMap ?? []));

(function () {
    const el = document.getElementById('pwa-offline-banner');
    if (!el) return;
    const sync = () => el.classList.toggle('hidden', navigator.onLine);
    sync();
    window.addEventListener('online', sync);
    window.addEventListener('offline', sync);
})();

window.reader = function (config = {}) {
    let initialFontSize   = 'text-base';
    let initialFontFamily = 'font-sans';
    try {
        initialFontSize   = localStorage.getItem('reader-font-size')   || 'text-base';
        initialFontFamily = localStorage.getItem('reader-font-family') || 'font-sans';
    } catch (e) {}

    return {
        /* ── State ──────────────────────────────── */
        fontSize:            initialFontSize,
        fontFamily:          initialFontFamily,
        showSettings:        false,
        showChapters:        false,
        sidebarOpen:         false,
        drawerOpen:          false,
        drawerTab:           'nav',
        prevChapterSlug:     config.prevChapterSlug     || '',
        currentChapterSlug:  config.currentChapterSlug  || '',
        prevChapterOrder:    config.prevChapterOrder    || '',
        nextChapterOrder:    config.nextChapterOrder    || '',
        currentChapterOrder: config.currentChapterOrder || '',
        readingSessionUrl:   config.readingSessionUrl || null,
        readingSessionUuid:  null,
        readingHeartbeat:    null,
        currentChapterTitle: '',
        allChapters:         config.allChapters         || [],
        isLoading:           false,
        isMobile:            window.innerWidth <= 640,
        novelSlug:           config.novelSlug           || '',
        novelTitle:          config.novelTitle          || '',
        baseUrl:             config.baseUrl             || '',
        protectChapter:      config.protectChapter      || false,
        autoLoadChapters:    config.autoLoadChapters !== false,
        translateLanguages:  config.translateLanguages || [],
        currentLanguage:     '',
        autoloadObserver:    null,
        scrollObserver:      null,

        /* ── Init ───────────────────────────────── */
        init() {
            this.baseUrl = (this.baseUrl || '').replace(/\/$/, '');
            try {
                const savedAutoLoad = localStorage.getItem('reader-auto-load');
                if (savedAutoLoad !== null) this.autoLoadChapters = savedAutoLoad === 'true';
            } catch (e) {}

            this.initLanguage();

            // Set initial chapter title for mobile indicator
            const firstDiv = document.querySelector('#chapters-container [data-title]');
            if (firstDiv) this.currentChapterTitle = firstDiv.dataset.title || '';

            this.$watch('fontSize',    () => this.updateAllChapters());
            this.$watch('fontFamily',  () => this.updateAllChapters());

            window.addEventListener('resize', () => {
                this.isMobile = window.innerWidth <= 640;
            });

            this.updateAllChapters();
            this.setupScrollProgress();
            this.setupScrollObserver();
            if (this.autoLoadChapters) this.setupAutoloadObserver();
            this.setupTouchGestures();

            if (this.readingSessionUrl) this.startReadingSessionTracking();

            if (this.protectChapter) this.enableScreenProtection();
        },

        /**
         * Proteksi konten chapter: blokir klik kanan, copy/cut, print, dan
         * shortcut devtools. Aktif hanya untuk pembaca (bukan pemilik/admin).
         */
        enableScreenProtection() {
            const block = (e) => { e.preventDefault(); e.stopPropagation(); return false; };

            // Klik kanan, copy, cut, dan drag gambar di seluruh dokumen.
            ['contextmenu', 'copy', 'cut', 'dragstart'].forEach(ev =>
                document.addEventListener(ev, block, true)
            );

            // Cegah seleksi teks (kecuali pada input/textarea).
            document.addEventListener('selectstart', (e) => {
                if (!e.target.closest('input, textarea')) block(e);
            }, true);

            // Shortcut keyboard sensitif: print, save, view-source, devtools, copy.
            document.addEventListener('keydown', (e) => {
                const key = (e.key || '').toLowerCase();
                const mod = e.ctrlKey || e.metaKey;
                const blocked =
                    (mod && ['c', 'x', 's', 'p', 'u'].includes(key)) ||
                    (mod && e.shiftKey && ['i', 'j', 'c'].includes(key)) ||
                    key === 'f12';
                if (blocked) block(e);
            }, true);

            // Cadangan bila dialog cetak dipicu lewat menu browser.
            window.addEventListener('beforeprint', () => {
                if (window.quorosToast) {
                    window.quorosToast.warning('Konten ini dilindungi. Mencetak tidak diizinkan.');
                }
            });
        },

        startReadingSessionTracking() {
            this.readingSessionUuid = this.newReadingSessionUuid();
            const sendHeartbeat = (ended = false, useBeacon = false) => {
                const payload = new URLSearchParams({
                    _token: document.querySelector('meta[name="csrf-token"]')?.content || '',
                    session_uuid: this.readingSessionUuid,
                    ...(ended ? { ended: '1' } : {}),
                });
                if (useBeacon && navigator.sendBeacon) {
                    navigator.sendBeacon(this.readingSessionUrl, new Blob([payload.toString()], {
                        type: 'application/x-www-form-urlencoded;charset=UTF-8',
                    }));
                    return;
                }
                fetch(this.readingSessionUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: payload.toString(),
                    keepalive: ended,
                }).catch(() => {});
            };

            // Create the session immediately so short visits are recorded too.
            sendHeartbeat();

            this.readingHeartbeat = window.setInterval(() => {
                if (document.visibilityState === 'visible') {
                    sendHeartbeat();
                }
            }, 20000);

            window.addEventListener('pagehide', () => {
                window.clearInterval(this.readingHeartbeat);
                sendHeartbeat(true, true);
            }, { once: true });
        },

        newReadingSessionUuid() {
            const randomHex = length => Array.from({ length }, () => Math.floor(Math.random() * 16).toString(16)).join('');
            return (window.crypto && crypto.randomUUID)
                ? crypto.randomUUID()
                : `${randomHex(8)}-${randomHex(4)}-4${randomHex(3)}-${(8 + Math.floor(Math.random() * 4)).toString(16)}${randomHex(3)}-${randomHex(12)}`;
        },

        setupScrollProgress() {
            window.addEventListener('scroll', () => {
                const winScroll = window.pageYOffset || document.documentElement.scrollTop;
                const height    = document.documentElement.scrollHeight - document.documentElement.clientHeight;
                if (height > 0) {
                    const pct = (winScroll / height) * 100;
                    const bar = document.getElementById('scroll-progress');
                    if (bar) bar.style.width = pct + '%';
                }
            }, { passive: true });
        },

        setupAutoloadObserver() {
            const trigger = document.getElementById('autoload-trigger');
            if (!trigger) return;
            if (this.autoloadObserver) this.autoloadObserver.disconnect();
            this.autoloadObserver = new IntersectionObserver((entries) => {
                if (entries[0].isIntersecting && !this.isLoading && this.nextChapterOrder) {
                    this.loadNextChapter();
                }
            }, { rootMargin: '400px' });
            this.autoloadObserver.observe(trigger);
        },

        toggleAutoLoad() {
            try { localStorage.setItem('reader-auto-load', String(this.autoLoadChapters)); } catch (e) {}
            if (this.autoLoadChapters) {
                this.setupAutoloadObserver();
            } else if (this.autoloadObserver) {
                this.autoloadObserver.disconnect();
                this.autoloadObserver = null;
            }
        },

        setupTouchGestures() {
            if (window.innerWidth > 640) return;
            let touchStartX = 0;
            window.addEventListener('touchstart', e => { touchStartX = e.changedTouches[0].screenX; }, { passive: true });
            window.addEventListener('touchend', e => {
                const dist = touchStartX - e.changedTouches[0].screenX;
                // Swipe left (from right to left) to open right sidebar
                if (dist > 60 && !this.drawerOpen) { this.drawerOpen = true; }
                // Swipe right (from left to right) to close right sidebar
                if (dist < -60 && this.drawerOpen) { this.drawerOpen = false; }
            }, { passive: true });
        },

        updateFontSize(size) {
            this.fontSize = size;
            try { localStorage.setItem('reader-font-size', size); } catch (e) {}
        },

        updateFontFamily(family) {
            this.fontFamily = family;
            try { localStorage.setItem('reader-font-family', family); } catch (e) {}
        },

        /* ── Terjemahan (OneTag Translate) ───────── */
        initLanguage() {
            let saved = '';
            try { saved = localStorage.getItem('onetag-translate:lang') || ''; } catch (e) {}
            this.currentLanguage = saved;
            this.$nextTick(() => {
                document.querySelectorAll('[data-language-select]').forEach(el => { el.value = saved; });
            });
            if (saved) this.applyLanguage(saved);
        },

        // Terapkan bahasa ke OneTag. Script dimuat "defer", jadi tunggu sampai siap.
        applyLanguage(code) {
            // Mode engine="browser": terjemahan hanya bisa lewat Translator API bawaan browser.
            if (code && !this.supportsBrowserTranslate()) return;
            const run = () => {
                if (!window.onetagTranslate) return false;
                if (code) window.onetagTranslate.translate(code);
                else window.onetagTranslate.restore();
                return true;
            };
            if (run()) return;
            let tries = 0;
            const timer = setInterval(() => {
                if (run() || ++tries > 50) clearInterval(timer);
            }, 100);
        },

        supportsBrowserTranslate() {
            return typeof window.Translator !== 'undefined';
        },

        setLanguage(code) {
            if (code && !this.supportsBrowserTranslate()) {
                if (window.quorosToast) {
                    window.quorosToast.warning('Browser ini belum mendukung terjemahan otomatis. Gunakan Chrome atau Edge versi terbaru.');
                }
                // Kembalikan dropdown ke pilihan yang berlaku.
                document.querySelectorAll('[data-language-select]').forEach(el => { el.value = this.currentLanguage || ''; });
                return;
            }
            this.currentLanguage = code || '';
            try {
                if (code) localStorage.setItem('onetag-translate:lang', code);
                else localStorage.removeItem('onetag-translate:lang');
            } catch (e) {}
            document.querySelectorAll('[data-language-select]').forEach(el => { el.value = code; });
            this.applyLanguage(code);
        },

        updateAllChapters() {
            this.$nextTick(() => {
                document.querySelectorAll('#chapters-container article').forEach(el => {
                    el.classList.remove('text-sm', 'text-base', 'text-lg', 'text-xl', 'font-sans', 'font-serif', 'font-mono');
                    el.classList.add(this.fontSize, this.fontFamily);
                });
            });
        },

        async loadNextChapter() {
            if (!this.nextChapterOrder || this.isLoading) return;
            this.isLoading = true;
            let loadedChapter = false;
            try {
                const url      = `${this.baseUrl}/novels/${this.novelSlug}/read/${this.nextChapterOrder}`;
                const response = await fetch(url, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                });
                if (!response.ok) {
                    if (response.status === 404) this.nextChapterOrder = null;
                    throw new Error('Network response was not ok');
                }
                const data = await response.json();
                if (!data.chapter?.content) { this.nextChapterOrder = null; return; }

                const nextOrder = data.chapter.order > 0 ? data.chapter.order : data.chapter.id;

                const div = document.createElement('div');
                div.className = 'chapter-section';
                div.dataset.slug     = data.chapter.slug;
                div.dataset.order    = nextOrder;
                div.dataset.title    = data.chapter.title;
                div.dataset.prevOrder = (data.chapter.prev_chapter_order ?? '') ;
                div.dataset.nextOrder = (data.chapter.next_chapter_order ?? '') ;
                div.dataset.prevSlug = data.chapter.prev_chapter_slug || '';
                div.dataset.nextSlug = data.chapter.next_chapter_slug || '';

                const shellOpen  = this.protectChapter ? "<div class='reader-chapter-shell'>" : '<div>';
                const shellClose = '</div>';

                div.innerHTML = `
                    <div class="chapter-divider"><span>${data.novel.title}</span></div>
                    <div class="text-center mb-10">
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-[0.2em] mb-3">${data.novel.title}</p>
                        <h1 class="text-3xl md:text-4xl font-black text-slate-900 dark:text-white leading-tight tracking-tight">${data.chapter.title}</h1>
                    </div>
                    <div class="chapter-card">
                        ${shellOpen}
                        <article class="${this.fontSize} ${this.fontFamily} prose prose-slate dark:prose-invert max-w-none text-slate-800 dark:text-slate-200 transition-all duration-300 chapter-content-article"></article>
                        ${shellClose}
                        <div class="mt-10 pt-8 border-t border-slate-100 dark:border-slate-800">
                            <a href="${url}" class="inline-flex items-center gap-2 text-sm font-bold text-amber-300 hover:text-amber-200 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z" /></svg>
                                Diskusi (${data.chapter.comments_count})
                            </a>
                        </div>
                    </div>
                `;

                div.querySelector('.chapter-content-article').innerHTML = data.chapter.content;
                document.getElementById('chapters-container').appendChild(div);

                this.nextChapterOrder = data.chapter.next_chapter_order
                    ? (data.chapter.next_chapter_order > 0 ? data.chapter.next_chapter_order : (data.chapter.next_chapter_slug ? null : null))
                    : null;
                if (data.all_chapters) this.allChapters = data.all_chapters;
                if (this.scrollObserver) this.scrollObserver.observe(div);
                loadedChapter = true;

            } catch (error) {
                console.error('Failed to load next chapter:', error);
            } finally {
                this.isLoading = false;
                if (loadedChapter && this.autoLoadChapters) this.setupAutoloadObserver();
            }
        },

        setupScrollObserver() {
            this.scrollObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting && entry.intersectionRatio > 0.1) {
                        const { slug, order, title, prevOrder, nextOrder, prevSlug, nextSlug } = entry.target.dataset;
                        if (!order) return;

                        const newUrl = `${this.baseUrl}/novels/${this.novelSlug}/read/${order}`;
                        const currentPathId = window.location.pathname.split('/').pop();
                        if (currentPathId != order) {
                            window.history.pushState({ order }, '', newUrl);
                        }

                        document.title = `${this.novelTitle} - ${title} | {{ config('app.name') }}`;
                        this.currentChapterOrder = order;
                        this.currentChapterSlug  = slug;
                        this.currentChapterTitle = title;
                        this.prevChapterOrder    = prevOrder || '';
                        this.nextChapterOrder    = nextOrder || '';

                        const prevLink             = document.getElementById('sidebar-prev-link');
                        const nextLink             = document.getElementById('sidebar-next-link');
                        const mobilePrevLink       = document.getElementById('mobile-prev-link');
                        const mobileNextLink       = document.getElementById('mobile-next-link');
                        const sidebarMobilePrevLink = document.getElementById('sidebar-mobile-prev-link');
                        const sidebarMobileNextLink = document.getElementById('sidebar-mobile-next-link');

                        if (prevLink && prevOrder) prevLink.href = `${this.baseUrl}/novels/${this.novelSlug}/read/${prevOrder}`;
                        if (nextLink && nextOrder) nextLink.href = `${this.baseUrl}/novels/${this.novelSlug}/read/${nextOrder}`;
                        if (mobilePrevLink && prevOrder) mobilePrevLink.href = `${this.baseUrl}/novels/${this.novelSlug}/read/${prevOrder}`;
                        if (mobileNextLink && nextOrder) mobileNextLink.href = `${this.baseUrl}/novels/${this.novelSlug}/read/${nextOrder}`;
                        if (sidebarMobilePrevLink && prevOrder) sidebarMobilePrevLink.href = `${this.baseUrl}/novels/${this.novelSlug}/read/${prevOrder}`;
                        if (sidebarMobileNextLink && nextOrder) sidebarMobileNextLink.href = `${this.baseUrl}/novels/${this.novelSlug}/read/${nextOrder}`;
                    }
                });
            }, { threshold: [0.1, 0.5] });

            document.querySelectorAll('#chapters-container > div, .chapter-section').forEach(div => {
                this.scrollObserver.observe(div);
            });
        }
    };
};
</script>
@endpush
