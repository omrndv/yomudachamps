@extends('layouts.admin')

@section('title', 'Daftar Team')

@section('content')
@php
    $loyalCount = $teams->filter(function($t) { return $t->loyalty_count > 1; })->count();
@endphp

<div class="container-fluid p-0">
    {{-- Page Header --}}
    <div class="mb-4">
        <h1 class="fw-bold mb-1" style="font-size: 1.6rem; letter-spacing: -0.025em; color: var(--cv-ink);">
            Daftar Team
        </h1>
        <p class="mb-0" style="font-size: 0.875rem; color: var(--cv-muted);">
            Pencarian dan riwayat peserta lintas semua season.
        </p>
    </div>

    {{-- Filter Bar --}}
    <section class="cv-card p-3 mb-4" aria-label="Filter direktori tim">
        <form action="{{ route('admin.teams') }}" method="GET">
            <div class="row g-2 align-items-end">
                <div class="col-12 col-md-3">
                    <label for="tdSeason" class="td-label">Season</label>
                    <select id="tdSeason" name="season_id" class="form-select td-input">
                        <option value="">Semua Season</option>
                        @foreach($seasons as $s)
                            <option value="{{ $s->id }}" {{ isset($season_id) && $season_id == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-2">
                    <label for="tdStatus" class="td-label">Status</label>
                    <select id="tdStatus" name="status" class="form-select td-input">
                        <option value="">Semua</option>
                        <option value="PAID" {{ isset($status) && $status == 'PAID' ? 'selected' : '' }}>Lunas</option>
                        <option value="PENDING" {{ isset($status) && $status == 'PENDING' ? 'selected' : '' }}>Pending</option>
                    </select>
                </div>
                <div class="col-12 col-md-5">
                    <label for="tdSearch" class="td-label">Cari Tim / WA / ID TRX</label>
                    <div class="td-search">
                        <i class="bi bi-search" aria-hidden="true"></i>
                        <input type="search" id="tdSearch" name="search" placeholder="Nama tim, nomor WA, atau ID TRX..." value="{{ request('search') }}" autocomplete="off">
                    </div>
                </div>
                <div class="col-12 col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-sm fw-bold rounded-3 flex-grow-1" style="height: 38px; background: var(--cv-ink); color: #fff; font-size: 0.82rem;">
                        Terapkan
                    </button>
                    <a href="{{ route('admin.teams') }}" class="btn btn-sm td-reset-btn" title="Reset filter" aria-label="Reset filter">
                        <i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
        </form>
    </section>

    {{-- 2 KPI Cards --}}
    <section class="row g-3 mb-4" aria-label="Ringkasan hasil filter tim">
        <div class="col-12 col-sm-6">
            <article class="cv-card p-4 h-100 d-flex flex-column">
                <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                    <div>
                        <div class="td-kpi-label mb-1">Total Registrasi</div>
                        <div class="d-flex align-items-baseline gap-2">
                            <span class="fw-bold tabular-nums" style="font-size: 1.7rem; letter-spacing: -0.025em; color: var(--cv-ink);">
                                {{ number_format($teams->total(), 0, ',', '.') }}
                            </span>
                            <span style="font-size: 0.85rem; color: var(--cv-muted);">data</span>
                        </div>
                    </div>
                    <span class="td-icon-chip" aria-hidden="true">
                        <i class="bi bi-people"></i>
                    </span>
                </div>
                <span class="mt-auto" style="font-size: 0.78rem; color: var(--cv-muted);">Sesuai filter yang aktif saat ini.</span>
            </article>
        </div>

        <div class="col-12 col-sm-6">
            <article class="cv-card p-4 h-100 d-flex flex-column">
                <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                    <div>
                        <div class="td-kpi-label mb-1">Tim Loyal (Halaman Ini)</div>
                        <div class="d-flex align-items-baseline gap-2">
                            <span class="fw-bold tabular-nums" style="font-size: 1.7rem; letter-spacing: -0.025em; color: var(--cv-ink);">
                                {{ $loyalCount }}
                            </span>
                            <span style="font-size: 0.85rem; color: var(--cv-muted);">tim</span>
                        </div>
                    </div>
                    <span class="td-icon-chip" aria-hidden="true">
                        <i class="bi bi-star"></i>
                    </span>
                </div>
                <span class="mt-auto" style="font-size: 0.78rem; color: var(--cv-muted);">Pernah mendaftar di lebih dari 1 season.</span>
            </article>
        </div>
    </section>

    {{-- Section Title + View Toggle --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div class="d-flex align-items-center gap-2">
            <h2 class="fw-bold mb-0" style="font-size: 0.95rem; color: var(--cv-ink);">Hasil Pendaftaran</h2>
            <span class="td-count-pill tabular-nums">{{ $teams->total() }}</span>
        </div>

        <div class="td-view-toggle" role="group" aria-label="Ubah tampilan daftar tim">
            <button type="button" class="td-toggle-btn" id="btnViewTable" onclick="switchView('table')" aria-pressed="true">
                <i class="bi bi-list-ul" aria-hidden="true"></i>
                <span>Tabel</span>
            </button>
            <button type="button" class="td-toggle-btn" id="btnViewGrid" onclick="switchView('grid')" aria-pressed="false">
                <i class="bi bi-grid" aria-hidden="true"></i>
                <span>Kartu</span>
            </button>
        </div>
    </div>

    {{-- TABLE VIEW --}}
    <div id="tableViewContainer" class="cv-card overflow-hidden mb-3">
        <div class="table-responsive">
            <table class="table align-middle mb-0 td-table">
                <thead>
                    <tr>
                        <th scope="col" class="text-center" style="width: 52px;">#</th>
                        <th scope="col">Tim &amp; ID</th>
                        <th scope="col">WhatsApp</th>
                        <th scope="col">Season</th>
                        <th scope="col">Waktu Daftar</th>
                        <th scope="col">Status</th>
                        <th scope="col" class="text-end">Loyalitas</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($teams as $team)
                    @php
                        $wa = preg_replace('/[^0-9]/', '', $team->wa_number);
                        $wa_link = str_starts_with($wa, '0') ? '62' . substr($wa, 1) : (str_starts_with($wa, '8') ? '62' . $wa : $wa);
                    @endphp
                    <tr>
                        <td class="text-center tabular-nums" style="color: var(--cv-muted); font-size: 0.8rem;">
                            {{ ($teams->currentPage() - 1) * $teams->perPage() + $loop->iteration }}
                        </td>
                        <td>
                            <div class="fw-bold searchable-text" style="color: var(--cv-ink); font-size: 0.86rem;">{{ $team->name }}</div>
                            <div class="tabular-nums" style="font-size: 0.74rem; color: #0891b2;">
                                #<span class="searchable-text">{{ $team->trx_id }}</span>
                            </div>
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <span class="tabular-nums searchable-text" style="font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: 0.8rem; color: var(--cv-ink-soft);">
                                    {{ $team->wa_number }}
                                </span>
                                <a href="https://wa.me/{{ $wa_link }}" target="_blank" rel="noopener" class="td-wa-btn" title="Chat WhatsApp" aria-label="Chat WhatsApp {{ $team->name }}">
                                    <i class="bi bi-whatsapp" aria-hidden="true"></i>
                                </a>
                            </div>
                        </td>
                        <td>
                            <a href="{{ route('admin.dashboard', $team->season->id) }}" class="td-season-link">
                                {{ $team->season->name }}
                            </a>
                        </td>
                        <td style="white-space: nowrap;">
                            <div class="fw-semibold tabular-nums" style="font-size: 0.82rem; color: var(--cv-ink);">{{ $team->created_at->format('d M Y') }}</div>
                            <div class="tabular-nums" style="font-size: 0.72rem; color: var(--cv-muted);">{{ $team->created_at->format('H:i') }} WIB</div>
                        </td>
                        <td>
                            <span class="td-pill {{ $team->status == 'PAID' ? 'paid' : 'pending' }}">
                                {{ $team->status == 'PAID' ? 'Lunas' : 'Pending' }}
                            </span>
                        </td>
                        <td class="text-end" style="white-space: nowrap;">
                            @if($team->loyalty_count > 1)
                                @php
                                    $popover_content = '<ul class="list-unstyled mb-0 text-start" style="min-width: 190px;">';
                                    foreach($team->history as $hist) {
                                        $badgeColor = $hist->status == 'PAID' ? 'background:#ecfdf5;color:#047857;' : 'background:#fef9c3;color:#854d0e;';
                                        $popover_content .= '<li class="mb-2 pb-2" style="border-bottom:1px solid #e2e8f0;">';
                                        $popover_content .= '<div class="fw-bold" style="font-size:0.78rem;color:#111827;">' . e($hist->season->name) . '</div>';
                                        $popover_content .= '<div class="d-flex justify-content-between align-items-center mt-1">';
                                        $popover_content .= '<span style="font-size:0.72rem;color:#64748b;">' . e($hist->name) . '</span>';
                                        $popover_content .= '<span style="' . $badgeColor . 'font-size:0.62rem;font-weight:700;padding:1px 6px;border-radius:999px;">' . ($hist->status == 'PAID' ? 'Lunas' : 'Pending') . '</span>';
                                        $popover_content .= '</div></li>';
                                    }
                                    $popover_content .= '</ul>';
                                @endphp
                                <button type="button" class="td-pill loyal border-0"
                                        data-bs-toggle="popover"
                                        data-bs-title="Riwayat Turnamen"
                                        data-bs-content="{{ $popover_content }}"
                                        data-bs-trigger="focus">
                                    <i class="bi bi-star-fill" style="font-size: 0.6rem;" aria-hidden="true"></i>
                                    {{ $team->loyalty_count }}x
                                </button>
                            @else
                                <span style="font-size: 0.76rem; color: var(--cv-muted);">Baru</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5" style="color: var(--cv-muted);">
                            <div class="fw-bold mb-1" style="color: var(--cv-ink);">Tidak ada tim ditemukan</div>
                            <div style="font-size: 0.82rem;">Coba ubah kata kunci pencarian atau reset filter.</div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- GRID VIEW --}}
    <div id="gridViewContainer" class="d-none mb-3">
        <div class="row g-3">
            @forelse($teams as $team)
            @php
                $wa = preg_replace('/[^0-9]/', '', $team->wa_number);
                $wa_link = str_starts_with($wa, '0') ? '62' . substr($wa, 1) : (str_starts_with($wa, '8') ? '62' . $wa : $wa);
            @endphp
            <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
                <article class="cv-card p-3 h-100 d-flex flex-column td-grid-card">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                        <a href="{{ route('admin.dashboard', $team->season->id) }}" class="td-season-link text-truncate" style="max-width: 170px;">
                            {{ $team->season->name }}
                        </a>
                        <span class="td-pill {{ $team->status == 'PAID' ? 'paid' : 'pending' }} flex-shrink-0">
                            {{ $team->status == 'PAID' ? 'Lunas' : 'Pending' }}
                        </span>
                    </div>

                    <div class="mb-3">
                        <div class="fw-bold text-truncate searchable-text" style="color: var(--cv-ink); font-size: 0.94rem;">{{ $team->name }}</div>
                        <div class="tabular-nums" style="font-size: 0.74rem; color: #0891b2;">
                            #<span class="searchable-text">{{ $team->trx_id }}</span>
                        </div>
                    </div>

                    <div class="rounded-3 p-2 mb-3" style="background: #f8fafc; border: 1px solid var(--cv-border); font-size: 0.78rem;">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span style="color: var(--cv-muted);">WA</span>
                            <div class="d-flex align-items-center gap-1">
                                <span class="tabular-nums searchable-text" style="font-family: ui-monospace, SFMono-Regular, Menlo, monospace; color: var(--cv-ink);">{{ $team->wa_number }}</span>
                                <a href="https://wa.me/{{ $wa_link }}" target="_blank" rel="noopener" class="td-wa-btn" style="width: 20px; height: 20px; font-size: 0.65rem;" title="Chat WhatsApp">
                                    <i class="bi bi-whatsapp" aria-hidden="true"></i>
                                </a>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span style="color: var(--cv-muted);">Daftar</span>
                            <span class="tabular-nums fw-semibold" style="color: var(--cv-ink-soft);">{{ $team->created_at->format('d M Y, H:i') }}</span>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-auto pt-2" style="border-top: 1px solid var(--cv-border); font-size: 0.76rem;">
                        <span style="color: var(--cv-muted);">Loyalitas</span>
                        @if($team->loyalty_count > 1)
                            <span class="td-pill loyal">
                                <i class="bi bi-star-fill" style="font-size: 0.6rem;" aria-hidden="true"></i>
                                {{ $team->loyalty_count }}x
                            </span>
                        @else
                            <span style="color: var(--cv-muted);">Baru</span>
                        @endif
                    </div>
                </article>
            </div>
            @empty
            <div class="col-12">
                <div class="cv-card text-center py-5" style="color: var(--cv-muted);">
                    <div class="fw-bold mb-1" style="color: var(--cv-ink);">Tidak ada tim ditemukan</div>
                    <div style="font-size: 0.82rem;">Coba ubah kata kunci pencarian atau reset filter.</div>
                </div>
            </div>
            @endforelse
        </div>
    </div>

    {{-- Custom Convertex Pagination --}}
    @if($teams->hasPages())
    <nav class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3" aria-label="Navigasi halaman daftar tim">
        <span class="tabular-nums" style="font-size: 0.78rem; color: var(--cv-muted);">
            Menampilkan {{ $teams->firstItem() }}–{{ $teams->lastItem() }} dari {{ number_format($teams->total(), 0, ',', '.') }} registrasi
        </span>

        <div class="d-inline-flex align-items-center gap-1 flex-wrap">
            @if($teams->onFirstPage())
                <span class="td-page-btn disabled" aria-disabled="true"><i class="bi bi-chevron-left" aria-hidden="true"></i></span>
            @else
                <a href="{{ $teams->previousPageUrl() }}" class="td-page-btn" aria-label="Halaman sebelumnya"><i class="bi bi-chevron-left" aria-hidden="true"></i></a>
            @endif

            @foreach($teams->getUrlRange(1, $teams->lastPage()) as $page => $url)
                @if($page == $teams->currentPage())
                    <span class="td-page-btn active tabular-nums" aria-current="page">{{ $page }}</span>
                @elseif($page == 1 || $page == $teams->lastPage() || abs($page - $teams->currentPage()) <= 1)
                    <a href="{{ $url }}" class="td-page-btn tabular-nums">{{ $page }}</a>
                @elseif(abs($page - $teams->currentPage()) == 2)
                    <span class="px-1" style="color: var(--cv-muted); font-size: 0.8rem;">&hellip;</span>
                @endif
            @endforeach

            @if($teams->hasMorePages())
                <a href="{{ $teams->nextPageUrl() }}" class="td-page-btn" aria-label="Halaman berikutnya"><i class="bi bi-chevron-right" aria-hidden="true"></i></a>
            @else
                <span class="td-page-btn disabled" aria-disabled="true"><i class="bi bi-chevron-right" aria-hidden="true"></i></span>
            @endif
        </div>
    </nav>
    @endif
</div>

<style>
    .cv-card {
        background: var(--cv-surface);
        border: 1px solid var(--cv-border);
        border-radius: 16px;
        box-shadow: var(--cv-shadow-sm);
    }
    .td-label {
        display: block;
        font-size: 0.72rem;
        font-weight: 700;
        color: var(--cv-muted);
        margin-bottom: 4px;
    }
    .td-input {
        height: 38px;
        font-size: 0.84rem;
        border-radius: 10px;
        border: 1px solid var(--cv-border);
        background-color: #f8fafc;
        color: var(--cv-ink);
    }
    .td-input:focus {
        background-color: #fff;
        border-color: var(--cv-ink);
        box-shadow: 0 0 0 3px rgba(250, 204, 21, 0.35);
    }
    .td-search {
        position: relative;
        display: flex;
        align-items: center;
    }
    .td-search i {
        position: absolute;
        left: 12px;
        color: var(--cv-muted);
        font-size: 0.85rem;
        pointer-events: none;
    }
    .td-search input {
        width: 100%;
        height: 38px;
        padding: 0 12px 0 34px;
        background: #f8fafc;
        border: 1px solid var(--cv-border);
        border-radius: 10px;
        font-size: 0.84rem;
        color: var(--cv-ink);
    }
    .td-search input:focus {
        background: #fff;
        border-color: var(--cv-ink);
        outline: none;
        box-shadow: 0 0 0 3px rgba(250, 204, 21, 0.35);
    }
    .td-reset-btn {
        width: 38px;
        height: 38px;
        padding: 0;
        border-radius: 10px;
        background: #fff;
        border: 1px solid var(--cv-border-strong);
        color: var(--cv-muted);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .td-reset-btn:hover {
        background: #f8fafc;
        color: var(--cv-ink);
    }
    .td-kpi-label {
        font-size: 0.8rem;
        font-weight: 600;
        color: var(--cv-muted);
    }
    .td-icon-chip {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        background: #f1f5f9;
        color: #475569;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        flex-shrink: 0;
    }
    .td-count-pill {
        display: inline-flex;
        align-items: center;
        padding: 2px 8px;
        border-radius: 999px;
        background: #f1f5f9;
        color: var(--cv-muted);
        font-size: 0.74rem;
        font-weight: 700;
    }
    .td-view-toggle {
        display: inline-flex;
        padding: 3px;
        background: #f1f5f9;
        border-radius: 10px;
        border: 1px solid var(--cv-border);
        gap: 2px;
    }
    .td-toggle-btn {
        border: 0;
        background: transparent;
        color: var(--cv-muted);
        font-size: 0.78rem;
        font-weight: 600;
        padding: 5px 10px;
        border-radius: 7px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: background-color 0.16s ease, color 0.16s ease;
    }
    .td-toggle-btn.active {
        background: #fff;
        color: var(--cv-ink);
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.08);
    }
    .td-table thead th {
        background: #fffbeb;
        color: var(--cv-yellow-ink);
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        padding: 12px 14px;
        border-bottom: 1px solid #fde68a;
        white-space: nowrap;
    }
    .td-table tbody td {
        padding: 12px 14px;
        border-bottom: 1px solid var(--cv-border);
        font-size: 0.84rem;
    }
    .td-table tbody tr:last-child td {
        border-bottom: 0;
    }
    .td-table tbody tr:hover {
        background: #fafafa;
    }
    .td-season-link {
        display: inline-block;
        padding: 3px 9px;
        border-radius: 8px;
        background: #f1f5f9;
        color: var(--cv-ink-soft);
        font-size: 0.76rem;
        font-weight: 600;
        text-decoration: none;
    }
    .td-season-link:hover {
        background: var(--cv-yellow-soft);
        color: var(--cv-yellow-ink);
    }
    .td-pill {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 9px;
        border-radius: 999px;
        font-size: 0.72rem;
        font-weight: 700;
        white-space: nowrap;
    }
    .td-pill.paid {
        background: #ecfdf5;
        color: #047857;
    }
    .td-pill.pending {
        background: var(--cv-yellow-soft);
        color: var(--cv-yellow-ink);
    }
    .td-pill.loyal {
        background: #eff6ff;
        color: #1d4ed8;
        cursor: pointer;
    }
    .td-wa-btn {
        width: 24px;
        height: 24px;
        border-radius: 999px;
        background: #ecfdf5;
        color: #16a34a;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.74rem;
        text-decoration: none;
        flex-shrink: 0;
    }
    .td-wa-btn:hover {
        background: #16a34a;
        color: #fff;
    }
    .td-grid-card {
        transition: border-color 0.18s ease, transform 0.18s ease, box-shadow 0.18s ease;
    }
    .td-grid-card:hover {
        border-color: var(--cv-border-strong);
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.05);
    }
    .td-page-btn {
        min-width: 32px;
        height: 32px;
        padding: 0 8px;
        border-radius: 8px;
        border: 1px solid var(--cv-border);
        background: #fff;
        color: var(--cv-ink);
        font-size: 0.78rem;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .td-page-btn:hover:not(.disabled):not(.active) {
        background: #f8fafc;
        border-color: var(--cv-border-strong);
        color: var(--cv-ink);
    }
    .td-page-btn.active {
        background: var(--cv-yellow);
        border-color: #eab308;
        color: var(--cv-ink);
        font-weight: 700;
    }
    .td-page-btn.disabled {
        color: #cbd5e1;
        background: #f8fafc;
        cursor: not-allowed;
    }
    .popover {
        border: 1px solid var(--cv-border) !important;
        box-shadow: 0 10px 25px rgba(15, 23, 42, 0.08) !important;
        border-radius: 12px !important;
    }
    .popover-header {
        background: #fffbeb !important;
        border-bottom: 1px solid #fde68a !important;
        font-weight: 700;
        font-size: 0.8rem;
        color: var(--cv-yellow-ink);
    }
</style>

<script>
    function switchView(mode) {
        const tableView = document.getElementById('tableViewContainer');
        const gridView = document.getElementById('gridViewContainer');
        const btnTable = document.getElementById('btnViewTable');
        const btnGrid = document.getElementById('btnViewGrid');
        if (!tableView || !gridView) return;

        const isGrid = mode === 'grid';
        tableView.classList.toggle('d-none', isGrid);
        gridView.classList.toggle('d-none', !isGrid);
        btnTable.classList.toggle('active', !isGrid);
        btnTable.setAttribute('aria-pressed', String(!isGrid));
        btnGrid.classList.toggle('active', isGrid);
        btnGrid.setAttribute('aria-pressed', String(isGrid));

        try {
            localStorage.setItem('ymd_teams_view_mode', mode);
        } catch (e) {}
    }

    (function() {
        let mode = 'table';
        try {
            mode = localStorage.getItem('ymd_teams_view_mode') || 'table';
        } catch (e) {}
        switchView(mode === 'grid' ? 'grid' : 'table');
    })();

    document.addEventListener("DOMContentLoaded", function() {
        document.querySelectorAll('[data-bs-toggle="popover"]').forEach(el => {
            new bootstrap.Popover(el, { html: true, container: 'body' });
        });

        const searchParams = new URLSearchParams(window.location.search);
        const searchQuery = searchParams.get('search');
        if (searchQuery && searchQuery.trim() !== '') {
            const term = searchQuery.trim().replace(/[-\/\\^$*+?.()|[\]{}]/g, '\\$&');
            const regex = new RegExp(`(${term})`, 'gi');
            document.querySelectorAll('.searchable-text').forEach(element => {
                const originalText = element.textContent;
                if (originalText.toLowerCase().includes(searchQuery.toLowerCase())) {
                    element.innerHTML = originalText.replace(regex, '<mark style="background:#fef08a;color:#111827;padding:0 2px;border-radius:3px;font-weight:700;">$1</mark>');
                }
            });
        }
    });
</script>
@endsection
