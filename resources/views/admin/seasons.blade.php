@extends('layouts.admin')

@section('title', 'Daftar Season')

@section('content')
@php
    $activeSeasons = isset($activeSeasons) ? $activeSeasons : $seasons->where('status', 'ACTIVE')->values();
    $finishedSeasons = isset($finishedSeasons) ? $finishedSeasons : $seasons->where('status', 'FINISHED')->values();
    $totalArchiveCount = method_exists($finishedSeasons, 'total') ? $finishedSeasons->total() : $finishedSeasons->count();
    $totalVisibleCount = $activeSeasons->count() + $totalArchiveCount;
@endphp

<div class="container-fluid p-0">
    {{-- Page Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="fw-bold mb-1" style="font-size: 1.6rem; letter-spacing: -0.025em; color: var(--cv-ink);">
                Daftar Season
            </h1>
            <p class="mb-0" style="font-size: 0.875rem; color: var(--cv-muted);">
                Kelola turnamen aktif dan arsip season sebelumnya.
            </p>
        </div>

        <button type="button"
                class="btn btn-sm fw-bold rounded-3 px-3 d-inline-flex align-items-center gap-2"
                style="height: 38px; background: var(--cv-yellow); color: var(--cv-ink); border: 1px solid #eab308; font-size: 0.84rem;"
                data-bs-toggle="modal"
                data-bs-target="#modalTambahSeason">
            <i class="bi bi-plus-lg" aria-hidden="true"></i>
            <span>Tambah Season</span>
        </button>
    </div>

    {{-- Flash Alert --}}
    @if(session('success'))
    <div class="cv-card p-3 mb-4 d-flex align-items-center gap-2" style="background: #f0fdf4; border-color: #bbf7d0;" role="status">
        <i class="bi bi-check-circle-fill" style="color: #16a34a;" aria-hidden="true"></i>
        <span class="fw-semibold" style="font-size: 0.86rem; color: #166534;">{{ session('success') }}</span>
    </div>
    @endif

    {{-- Filters Bar --}}
    <section class="cv-card p-3 mb-4" aria-label="Filter daftar season">
        <div class="row g-2 align-items-center">
            <div class="col-12 col-md-4 col-xl-4">
                <div class="sn-search">
                    <label for="searchSeason" class="visually-hidden">Cari nama season</label>
                    <i class="bi bi-search" aria-hidden="true"></i>
                    <input type="search" id="searchSeason" placeholder="Cari nama season..." autocomplete="off">
                </div>
            </div>
            <div class="col-6 col-md-3 col-xl-2">
                <label for="filterStatus" class="visually-hidden">Filter status</label>
                <select id="filterStatus" class="form-select sn-select" onchange="applyPhpFilters()">
                    <option value="ALL" {{ $status == 'ALL' ? 'selected' : '' }}>Status: Semua</option>
                    <option value="ACTIVE" {{ $status == 'ACTIVE' ? 'selected' : '' }}>Status: Aktif</option>
                    <option value="FINISHED" {{ $status == 'FINISHED' ? 'selected' : '' }}>Status: Selesai</option>
                </select>
            </div>
            <div class="col-6 col-md-3 col-xl-2">
                <label for="filterSeries" class="visually-hidden">Filter series</label>
                <select id="filterSeries" class="form-select sn-select" onchange="applyPhpFilters()">
                    <option value="ALL" {{ $series == 'ALL' ? 'selected' : '' }}>Series: Semua</option>
                    <option value="CHAMPIONSHIP" {{ $series == 'CHAMPIONSHIP' ? 'selected' : '' }}>Championship</option>
                    <option value="FAST_TOUR" {{ $series == 'FAST_TOUR' ? 'selected' : '' }}>Fast Tour</option>
                </select>
            </div>
            <div class="col-8 col-md-2 col-xl-3">
                <label for="filterSeasonSelect" class="visually-hidden">Pilih season</label>
                <select id="filterSeasonSelect" class="form-select sn-select" onchange="applyPhpFilters()">
                    <option value="ALL" {{ $seasonId == 'ALL' ? 'selected' : '' }}>Semua Season</option>
                    @foreach($all_seasons as $s)
                        <option value="{{ $s->id }}" {{ $seasonId == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-4 col-md-12 col-xl-1 text-end">
                <span class="fw-semibold tabular-nums" style="font-size: 0.78rem; color: var(--cv-muted);" id="visibleSeasonCount">
                    {{ $totalVisibleCount }} season
                </span>
            </div>
        </div>
    </section>

    {{-- ACTIVE SEASON(S) - Featured Horizontal Card --}}
    @if($activeSeasons->count() > 0)
    <section class="mb-4" id="activeSeasonSection" aria-labelledby="activeSectionHeading">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h2 class="fw-bold mb-0" id="activeSectionHeading" style="font-size: 0.95rem; color: var(--cv-ink);">
                Season Aktif
            </h2>
        </div>

        <div class="row g-3">
            @foreach($activeSeasons as $season)
            @php
                $percent = $season->slot > 0 ? min(100, round(($season->teams_count / $season->slot) * 100)) : 0;
                $barColor = $percent >= 90 ? '#dc2626' : ($percent >= 60 ? '#eab308' : '#0891b2');
                $isSingle = $activeSeasons->count() === 1;
            @endphp
            <div class="col-12 {{ $isSingle ? '' : 'col-xl-6' }} season-filter-item"
                 data-id="{{ $season->id }}"
                 data-status="ACTIVE"
                 data-name="{{ strtolower($season->name) }}">
                <article class="sn-featured-card h-100">
                    <div class="row g-0 h-100">
                        {{-- Poster --}}
                        <div class="col-12 {{ $isSingle ? 'col-md-4 col-lg-3' : 'col-md-4' }}">
                            <a href="{{ route('admin.dashboard', $season->id) }}" class="sn-featured-poster d-block h-100 text-decoration-none">
                                @if($season->poster)
                                    <img src="{{ asset('storage/posters/' . $season->poster) }}" alt="Poster {{ $season->name }}" loading="lazy">
                                @else
                                    <div class="sn-poster-fallback">
                                        <i class="bi bi-trophy" aria-hidden="true"></i>
                                        <span>Belum ada poster</span>
                                    </div>
                                @endif
                            </a>
                        </div>

                        {{-- Content --}}
                        <div class="col-12 {{ $isSingle ? 'col-md-8 col-lg-9' : 'col-md-8' }} d-flex flex-column p-4">
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                <div class="min-w-0">
                                    <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                                        <span class="sn-pill active">Aktif</span>
                                        <span class="sn-pill {{ $season->is_open ? 'open' : 'closed' }}">
                                            {{ $season->is_open ? 'Pendaftaran buka' : 'Pendaftaran tutup' }}
                                        </span>
                                    </div>
                                    <h3 class="fw-bold mb-1" style="font-size: 1.25rem; letter-spacing: -0.02em; color: var(--cv-ink);">
                                        <a href="{{ route('admin.dashboard', $season->id) }}" class="text-decoration-none" style="color: inherit;">
                                            {{ $season->name }}
                                        </a>
                                    </h3>
                                </div>

                                <div class="dropdown flex-shrink-0">
                                    <button class="btn sn-icon-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Menu aksi {{ $season->name }}">
                                        <i class="bi bi-three-dots-vertical" aria-hidden="true"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow-sm rounded-3 p-1" style="border-color: var(--cv-border); font-size: 0.84rem;">
                                        <li>
                                            <a class="dropdown-item rounded-2 py-2 fw-medium" href="#" data-bs-toggle="modal" data-bs-target="#modalEditSeason{{ $season->id }}">
                                                <i class="bi bi-pencil-square me-2" aria-hidden="true"></i>Edit Season
                                            </a>
                                        </li>
                                        <li><hr class="dropdown-divider my-1"></li>
                                        <li>
                                            <a class="dropdown-item rounded-2 py-2 fw-medium text-danger" href="{{ route('admin.seasons.delete', $season->id) }}" onclick="return confirm('Hapus season ini akan menghapus SEMUA data tim di dalamnya secara permanen. Lanjutkan?')">
                                                <i class="bi bi-trash3 me-2" aria-hidden="true"></i>Hapus Season
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            {{-- Meta Row --}}
                            <div class="row g-3 my-1">
                                <div class="col-6 col-sm-4">
                                    <div class="sn-meta-label">Prize Pool</div>
                                    <div class="sn-meta-val">{{ $season->prize_pool ?? 'Belum diatur' }}</div>
                                </div>
                                <div class="col-6 col-sm-4">
                                    <div class="sn-meta-label">Biaya Daftar</div>
                                    <div class="sn-meta-val tabular-nums">Rp {{ number_format($season->price, 0, ',', '.') }}</div>
                                </div>
                                <div class="col-12 col-sm-4">
                                    <div class="sn-meta-label">Jadwal</div>
                                    <div class="sn-meta-val">{{ $season->date_info }}</div>
                                </div>
                            </div>

                            {{-- Slot Progress --}}
                            <div class="mt-3 mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-1" style="font-size: 0.78rem;">
                                    <span style="color: var(--cv-muted);">Slot terdaftar</span>
                                    <span class="fw-bold tabular-nums" style="color: var(--cv-ink);">
                                        {{ $season->teams_count }} / {{ $season->slot }}
                                        <span class="fw-medium ms-1" style="color: var(--cv-muted);">({{ $percent }}%)</span>
                                    </span>
                                </div>
                                <div class="sn-progress" role="progressbar" aria-valuenow="{{ $percent }}" aria-valuemin="0" aria-valuemax="100" aria-label="Progress slot {{ $season->name }}">
                                    <div class="sn-progress-bar" style="width: {{ $percent }}%; background: {{ $barColor }};"></div>
                                </div>
                            </div>

                            {{-- Actions --}}
                            <div class="d-flex flex-wrap align-items-center gap-2 mt-auto pt-2">
                                <a href="{{ route('admin.dashboard', $season->id) }}"
                                   class="btn btn-sm fw-bold rounded-3 px-3 d-inline-flex align-items-center gap-2"
                                   style="height: 36px; background: var(--cv-yellow); color: var(--cv-ink); border: 1px solid #eab308; font-size: 0.82rem;">
                                    <span>Kelola Turnamen</span>
                                    <i class="bi bi-arrow-right" aria-hidden="true"></i>
                                </a>
                                <button type="button"
                                        class="btn btn-sm fw-semibold rounded-3 px-3 d-inline-flex align-items-center gap-2"
                                        style="height: 36px; background: #fff; color: var(--cv-ink); border: 1px solid var(--cv-border-strong); font-size: 0.82rem;"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalEditSeason{{ $season->id }}">
                                    <i class="bi bi-pencil-square" aria-hidden="true"></i>
                                    <span>Edit</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </article>
            </div>
            @endforeach
        </div>
    </section>
    @endif

    {{-- FINISHED SEASONS (Archive with Table / Grid Toggle) --}}
    @if($finishedSeasons->count() > 0)
    <section id="finishedSeasonSection" aria-labelledby="archiveSectionHeading">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div class="d-flex align-items-center gap-2">
                <h2 class="fw-bold mb-0" id="archiveSectionHeading" style="font-size: 0.95rem; color: var(--cv-ink);">
                    Arsip Season Selesai
                </h2>
                <span class="sn-count-pill tabular-nums">{{ $totalArchiveCount }}</span>
            </div>

            <div class="sn-view-toggle" role="group" aria-label="Ubah tampilan arsip season">
                <button type="button" class="sn-toggle-btn active" id="btnViewTable" onclick="setArchiveView('table')" aria-pressed="true" title="Tampilan Tabel">
                    <i class="bi bi-list-ul" aria-hidden="true"></i>
                    <span>Tabel</span>
                </button>
                <button type="button" class="sn-toggle-btn" id="btnViewGrid" onclick="setArchiveView('grid')" aria-pressed="false" title="Tampilan Grid">
                    <i class="bi bi-grid" aria-hidden="true"></i>
                    <span>Grid</span>
                </button>
            </div>
        </div>

        {{-- TABLE VIEW (Default) --}}
        <div id="archiveTableView" class="cv-card overflow-hidden">
            <div class="table-responsive">
                <table class="table align-middle mb-0 sn-table">
                    <thead>
                        <tr>
                            <th scope="col">Season</th>
                            <th scope="col">Jadwal</th>
                            <th scope="col">Prize Pool</th>
                            <th scope="col">Harga</th>
                            <th scope="col" style="min-width: 145px;">Slot</th>
                            <th scope="col">Status</th>
                            <th scope="col" class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($finishedSeasons as $season)
                        @php
                            $percent = $season->slot > 0 ? min(100, round(($season->teams_count / $season->slot) * 100)) : 0;
                        @endphp
                        <tr class="season-filter-item archive-row"
                            data-id="{{ $season->id }}"
                            data-status="FINISHED"
                            data-name="{{ strtolower($season->name) }}">
                            <td>
                                <a href="{{ route('admin.dashboard', $season->id) }}" class="d-flex align-items-center gap-3 text-decoration-none">
                                    <div class="sn-thumb flex-shrink-0">
                                        @if($season->poster)
                                            <img src="{{ asset('storage/posters/' . $season->poster) }}" alt="" loading="lazy">
                                        @else
                                            <i class="bi bi-trophy" aria-hidden="true"></i>
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <div class="fw-bold text-truncate" style="color: var(--cv-ink); font-size: 0.86rem; max-width: 240px;">
                                            {{ $season->name }}
                                        </div>
                                        <div style="font-size: 0.72rem; color: var(--cv-muted);">Selesai</div>
                                    </div>
                                </a>
                            </td>
                            <td style="font-size: 0.82rem; color: var(--cv-ink-soft); white-space: nowrap;">
                                {{ $season->date_info }}
                            </td>
                            <td style="font-size: 0.82rem; color: var(--cv-ink-soft); white-space: nowrap;">
                                {{ $season->prize_pool ?? '-' }}
                            </td>
                            <td class="fw-semibold tabular-nums" style="font-size: 0.82rem; color: var(--cv-ink); white-space: nowrap;">
                                Rp {{ number_format($season->price, 0, ',', '.') }}
                            </td>
                            <td>
                                <div class="d-flex justify-content-between mb-1" style="font-size: 0.74rem;">
                                    <span class="tabular-nums" style="color: var(--cv-muted);">{{ $season->teams_count }}/{{ $season->slot }}</span>
                                    <span class="fw-bold tabular-nums" style="color: var(--cv-ink);">{{ $percent }}%</span>
                                </div>
                                <div class="sn-progress">
                                    <div class="sn-progress-bar" style="width: {{ $percent }}%; background: #94a3b8;"></div>
                                </div>
                            </td>
                            <td>
                                <span class="sn-pill {{ $season->is_open ? 'open' : 'closed' }}">
                                    {{ $season->is_open ? 'Buka' : 'Tutup' }}
                                </span>
                            </td>
                            <td class="text-end" style="white-space: nowrap;">
                                <a href="{{ route('admin.dashboard', $season->id) }}" class="btn btn-sm fw-semibold rounded-3 px-2 py-1" style="background: #f1f5f9; color: var(--cv-ink); font-size: 0.76rem;">
                                    Lihat
                                </a>
                                <button type="button" class="btn sn-icon-btn ms-1" data-bs-toggle="modal" data-bs-target="#modalEditSeason{{ $season->id }}" aria-label="Edit {{ $season->name }}" title="Edit">
                                    <i class="bi bi-pencil-square" aria-hidden="true"></i>
                                </button>
                                <a href="{{ route('admin.seasons.delete', $season->id) }}" class="btn sn-icon-btn text-danger ms-1" onclick="return confirm('Hapus season ini akan menghapus SEMUA data tim di dalamnya secara permanen. Lanjutkan?')" aria-label="Hapus {{ $season->name }}" title="Hapus">
                                    <i class="bi bi-trash3" aria-hidden="true"></i>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- GRID VIEW --}}
        <div id="archiveGridView" class="row g-3 d-none">
            @foreach($finishedSeasons as $season)
            @php
                $percent = $season->slot > 0 ? min(100, round(($season->teams_count / $season->slot) * 100)) : 0;
            @endphp
            <div class="col-12 col-sm-6 col-lg-4 col-xl-3 season-filter-item archive-card"
                 data-id="{{ $season->id }}"
                 data-status="FINISHED"
                 data-name="{{ strtolower($season->name) }}">
                <article class="sn-grid-card h-100 d-flex flex-column">
                    <div class="position-relative">
                        <a href="{{ route('admin.dashboard', $season->id) }}" class="sn-grid-poster d-block text-decoration-none">
                            @if($season->poster)
                                <img src="{{ asset('storage/posters/' . $season->poster) }}" alt="Poster {{ $season->name }}" loading="lazy">
                            @else
                                <div class="sn-poster-fallback">
                                    <i class="bi bi-trophy" aria-hidden="true"></i>
                                    <span>Tanpa poster</span>
                                </div>
                            @endif
                        </a>
                        <span class="sn-pill finished position-absolute" style="top: 10px; left: 10px;">Selesai</span>
                        <div class="dropdown position-absolute" style="top: 10px; right: 10px;">
                            <button class="btn sn-glass-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Menu aksi {{ $season->name }}">
                                <i class="bi bi-three-dots-vertical" aria-hidden="true"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm rounded-3 p-1" style="border-color: var(--cv-border); font-size: 0.84rem;">
                                <li>
                                    <a class="dropdown-item rounded-2 py-2 fw-medium" href="#" data-bs-toggle="modal" data-bs-target="#modalEditSeason{{ $season->id }}">
                                        <i class="bi bi-pencil-square me-2" aria-hidden="true"></i>Edit Season
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider my-1"></li>
                                <li>
                                    <a class="dropdown-item rounded-2 py-2 fw-medium text-danger" href="{{ route('admin.seasons.delete', $season->id) }}" onclick="return confirm('Hapus season ini akan menghapus SEMUA data tim di dalamnya secara permanen. Lanjutkan?')">
                                        <i class="bi bi-trash3 me-2" aria-hidden="true"></i>Hapus Season
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="p-3 d-flex flex-column flex-grow-1">
                        <h3 class="fw-bold text-truncate mb-1" style="font-size: 0.92rem; color: var(--cv-ink);">
                            <a href="{{ route('admin.dashboard', $season->id) }}" class="text-decoration-none" style="color: inherit;">
                                {{ $season->name }}
                            </a>
                        </h3>
                        <div class="mb-2" style="font-size: 0.78rem; color: var(--cv-muted);">
                            {{ $season->prize_pool ?? 'Prize pool belum diatur' }}
                        </div>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1" style="font-size: 0.72rem;">
                                <span style="color: var(--cv-muted);">Slot</span>
                                <span class="fw-bold tabular-nums" style="color: var(--cv-ink);">{{ $season->teams_count }}/{{ $season->slot }}</span>
                            </div>
                            <div class="sn-progress">
                                <div class="sn-progress-bar" style="width: {{ $percent }}%; background: #94a3b8;"></div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-auto pt-2" style="border-top: 1px solid var(--cv-border); font-size: 0.78rem;">
                            <span class="fw-semibold tabular-nums" style="color: var(--cv-ink);">Rp {{ number_format($season->price, 0, ',', '.') }}</span>
                            <a href="{{ route('admin.dashboard', $season->id) }}" class="fw-semibold text-decoration-none" style="color: var(--cv-ink-soft);">
                                Lihat <i class="bi bi-chevron-right" aria-hidden="true"></i>
                            </a>
                        </div>
                    </div>
                </article>
            </div>
            @endforeach
        </div>

        {{-- Archive Pagination (5 per halaman) --}}
        @if(method_exists($finishedSeasons, 'hasPages') && $finishedSeasons->hasPages())
        <nav class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3 pt-1" aria-label="Navigasi halaman arsip season">
            <span class="tabular-nums" style="font-size: 0.78rem; color: var(--cv-muted);">
                Menampilkan {{ $finishedSeasons->firstItem() }}–{{ $finishedSeasons->lastItem() }} dari {{ $finishedSeasons->total() }} arsip (terbaru dibuat)
            </span>

            <div class="d-inline-flex align-items-center gap-1 flex-wrap">
                @if($finishedSeasons->onFirstPage())
                    <span class="sn-page-btn disabled" aria-disabled="true">
                        <i class="bi bi-chevron-left" aria-hidden="true"></i>
                    </span>
                @else
                    <a href="{{ $finishedSeasons->previousPageUrl() }}" class="sn-page-btn" aria-label="Halaman sebelumnya">
                        <i class="bi bi-chevron-left" aria-hidden="true"></i>
                    </a>
                @endif

                @foreach($finishedSeasons->getUrlRange(1, $finishedSeasons->lastPage()) as $page => $url)
                    @if($page == $finishedSeasons->currentPage())
                        <span class="sn-page-btn active tabular-nums" aria-current="page">{{ $page }}</span>
                    @elseif($page == 1 || $page == $finishedSeasons->lastPage() || abs($page - $finishedSeasons->currentPage()) <= 1)
                        <a href="{{ $url }}" class="sn-page-btn tabular-nums">{{ $page }}</a>
                    @elseif(abs($page - $finishedSeasons->currentPage()) == 2)
                        <span class="px-1" style="color: var(--cv-muted); font-size: 0.8rem;">&hellip;</span>
                    @endif
                @endforeach

                @if($finishedSeasons->hasMorePages())
                    <a href="{{ $finishedSeasons->nextPageUrl() }}" class="sn-page-btn" aria-label="Halaman berikutnya">
                        <i class="bi bi-chevron-right" aria-hidden="true"></i>
                    </a>
                @else
                    <span class="sn-page-btn disabled" aria-disabled="true">
                        <i class="bi bi-chevron-right" aria-hidden="true"></i>
                    </span>
                @endif
            </div>
        </nav>
        @endif
    </section>
    @endif

    {{-- PHP Empty State (0 seasons returned from server) --}}
    @if($totalVisibleCount === 0)
    <div class="cv-card text-center py-5 px-3">
        <div class="mx-auto mb-3 d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 48px; height: 48px; background: #f1f5f9; color: #64748b;">
            <i class="bi bi-trophy fs-5" aria-hidden="true"></i>
        </div>
        <h2 class="fw-bold mb-1" style="font-size: 1rem; color: var(--cv-ink);">Belum ada season yang sesuai</h2>
        <p class="mb-3" style="font-size: 0.85rem; color: var(--cv-muted);">Ubah filter pencarian atau buat season turnamen baru.</p>
        <div class="d-inline-flex gap-2">
            <a href="{{ route('admin.seasons') }}" class="btn btn-sm fw-semibold rounded-3 px-3" style="background: #fff; color: var(--cv-ink); border: 1px solid var(--cv-border-strong);">
                Reset Filter
            </a>
            <button type="button" class="btn btn-sm fw-bold rounded-3 px-3" style="background: var(--cv-yellow); color: var(--cv-ink); border: 1px solid #eab308;" data-bs-toggle="modal" data-bs-target="#modalTambahSeason">
                + Tambah Season
            </button>
        </div>
    </div>
    @endif

    {{-- Client-Side Search Empty State --}}
    <div id="noSearchResult" class="cv-card text-center py-5 px-3 d-none">
        <div class="mx-auto mb-3 d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 48px; height: 48px; background: #f1f5f9; color: #64748b;">
            <i class="bi bi-search fs-5" aria-hidden="true"></i>
        </div>
        <h2 class="fw-bold mb-1" style="font-size: 1rem; color: var(--cv-ink);">Season tidak ditemukan</h2>
        <p class="mb-0" style="font-size: 0.85rem; color: var(--cv-muted);">Tidak ada nama season yang cocok dengan kata kunci pencarian.</p>
    </div>
</div>

{{-- EDIT MODALS (Rendered once per season) --}}
@foreach($seasons as $season)
<div class="modal fade" id="modalEditSeason{{ $season->id }}" tabindex="-1" aria-labelledby="editSeasonLabel{{ $season->id }}" aria-hidden="true" style="z-index: 1055;">
    <div class="modal-dialog modal-dialog-centered text-start">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header px-4 py-3" style="border-bottom: 1px solid var(--cv-border);">
                <h2 class="fw-bold mb-0" id="editSeasonLabel{{ $season->id }}" style="font-size: 1rem; color: var(--cv-ink);">
                    Edit {{ $season->name }}
                </h2>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Tutup dialog"></button>
            </div>
            <form action="{{ route('admin.seasons.update', $season->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-4">
                    <div class="row g-3 mb-3">
                        <div class="col-md-7">
                            <label class="sn-form-label" for="editName{{ $season->id }}">Nama Season</label>
                            <input type="text" id="editName{{ $season->id }}" name="name" class="form-control sn-input" value="{{ $season->name }}" required>
                        </div>
                        <div class="col-md-5">
                            <label class="sn-form-label" for="editStatus{{ $season->id }}">Status</label>
                            <select id="editStatus{{ $season->id }}" name="status" class="form-select sn-input">
                                <option value="ACTIVE" {{ $season->status == 'ACTIVE' ? 'selected' : '' }}>Aktif</option>
                                <option value="FINISHED" {{ $season->status == 'FINISHED' ? 'selected' : '' }}>Selesai</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="sn-form-label" for="editPrize{{ $season->id }}">Prize Pool</label>
                        <input type="text" id="editPrize{{ $season->id }}" name="prize_pool" class="form-control sn-input" value="{{ $season->prize_pool }}">
                    </div>

                    <div class="mb-3">
                        <label class="sn-form-label" for="editPoster{{ $season->id }}">Ganti Poster</label>
                        <input type="file" id="editPoster{{ $season->id }}" name="poster" class="form-control sn-input" accept="image/*" onchange="previewImage(this, 'editPosterPreview{{ $season->id }}')">
                        <div class="mt-2">
                            <img id="editPosterPreview{{ $season->id }}" src="{{ $season->poster ? asset('storage/posters/' . $season->poster) : '' }}" alt="Preview poster {{ $season->name }}" class="rounded-3 border" loading="lazy" style="max-height: 120px; border-color: var(--cv-border) !important; {{ $season->poster ? '' : 'display: none;' }}">
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="sn-form-label" for="editPrice{{ $season->id }}">Harga (Rp)</label>
                            <input type="number" id="editPrice{{ $season->id }}" name="price" class="form-control sn-input tabular-nums" value="{{ $season->price }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="sn-form-label" for="editSlot{{ $season->id }}">Total Slot</label>
                            <input type="number" id="editSlot{{ $season->id }}" name="slot" class="form-control sn-input tabular-nums" value="{{ $season->slot }}" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="sn-form-label" for="editDate{{ $season->id }}">Keterangan Waktu</label>
                        <input type="text" id="editDate{{ $season->id }}" name="date_info" class="form-control sn-input" value="{{ $season->date_info }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="sn-form-label" for="editWa{{ $season->id }}">Link Grup WhatsApp</label>
                        <input type="url" id="editWa{{ $season->id }}" name="wa_link" class="form-control sn-input" value="{{ $season->wa_link }}">
                    </div>

                    <div class="mb-3">
                        <label class="sn-form-label" for="editRules{{ $season->id }}">Link Rules (Google Drive PDF)</label>
                        <input type="url" id="editRules{{ $season->id }}" name="rules_link" class="form-control sn-input" value="{{ $season->rules_link }}">
                    </div>

                    <div class="mb-3">
                        <label class="sn-form-label" for="editSchedule{{ $season->id }}">Informasi Jadwal (Opsional)</label>
                        <textarea id="editSchedule{{ $season->id }}" name="schedule_info" class="form-control sn-input" rows="3" placeholder="Contoh:&#10;Babak 1: 20:00 - 20:40 WIB&#10;Babak 2: 20:40 - 21:20 WIB">{{ $season->schedule_info }}</textarea>
                    </div>

                    <div class="mb-0">
                        <label class="sn-form-label" for="editOpen{{ $season->id }}">Pendaftaran</label>
                        <select id="editOpen{{ $season->id }}" name="is_open" class="form-select sn-input">
                            <option value="1" {{ $season->is_open ? 'selected' : '' }}>Buka</option>
                            <option value="0" {{ !$season->is_open ? 'selected' : '' }}>Tutup</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer px-4 py-3" style="border-top: 1px solid var(--cv-border);">
                    <button type="button" class="btn btn-sm fw-semibold rounded-3 px-3" style="height: 36px; background: #fff; color: var(--cv-ink); border: 1px solid var(--cv-border-strong);" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm fw-bold rounded-3 px-3" style="height: 36px; background: var(--cv-yellow); color: var(--cv-ink); border: 1px solid #eab308;">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

{{-- MODAL TAMBAH SEASON --}}
<div class="modal fade" id="modalTambahSeason" tabindex="-1" aria-labelledby="tambahSeasonLabel" aria-hidden="true" style="z-index: 1055;">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header px-4 py-3" style="border-bottom: 1px solid var(--cv-border);">
                <h2 class="fw-bold mb-0" id="tambahSeasonLabel" style="font-size: 1rem; color: var(--cv-ink);">
                    Buat Season Baru
                </h2>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Tutup dialog"></button>
            </div>
            <form action="{{ route('admin.seasons.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="sn-form-label" for="addName">Nama Season</label>
                        <input type="text" id="addName" name="name" class="form-control sn-input" placeholder="Contoh: Season 13" required>
                    </div>

                    <div class="mb-3">
                        <label class="sn-form-label" for="addPrize">Prize Pool</label>
                        <input type="text" id="addPrize" name="prize_pool" class="form-control sn-input" placeholder="Contoh: Rp 1.000.000" required>
                    </div>

                    <div class="mb-3">
                        <label class="sn-form-label" for="addPoster">Upload Poster</label>
                        <input type="file" id="addPoster" name="poster" class="form-control sn-input" accept="image/*" required onchange="previewImage(this, 'addPosterPreview')">
                        <div class="mt-2">
                            <img id="addPosterPreview" src="" alt="Preview poster baru" class="rounded-3 border" style="max-height: 120px; border-color: var(--cv-border) !important; display: none;">
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="sn-form-label" for="addPrice">Harga (Rp)</label>
                            <input type="number" id="addPrice" name="price" class="form-control sn-input tabular-nums" placeholder="10000" required>
                        </div>
                        <div class="col-md-6">
                            <label class="sn-form-label" for="addSlot">Total Slot</label>
                            <input type="number" id="addSlot" name="slot" class="form-control sn-input tabular-nums" placeholder="32" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="sn-form-label" for="addDate">Keterangan Waktu</label>
                        <input type="text" id="addDate" name="date_info" class="form-control sn-input" placeholder="Contoh: 21 - 25 Jan 2026" required>
                    </div>

                    <div class="mb-3">
                        <label class="sn-form-label" for="addWa">Link Grup WhatsApp</label>
                        <input type="url" id="addWa" name="wa_link" class="form-control sn-input" placeholder="https://chat.whatsapp.com/...">
                    </div>

                    <div class="mb-3">
                        <label class="sn-form-label" for="addRules">Link Rules (Google Drive PDF)</label>
                        <input type="url" id="addRules" name="rules_link" class="form-control sn-input" placeholder="https://drive.google.com/...">
                    </div>

                    <div class="mb-0">
                        <label class="sn-form-label" for="addSchedule">Informasi Jadwal (Opsional)</label>
                        <textarea id="addSchedule" name="schedule_info" class="form-control sn-input" rows="3" placeholder="Contoh:&#10;Babak 1: 20:00 - 20:40 WIB&#10;Babak 2: 20:40 - 21:20 WIB"></textarea>
                    </div>
                </div>
                <div class="modal-footer px-4 py-3" style="border-top: 1px solid var(--cv-border);">
                    <button type="button" class="btn btn-sm fw-semibold rounded-3 px-3" style="height: 36px; background: #fff; color: var(--cv-ink); border: 1px solid var(--cv-border-strong);" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm fw-bold rounded-3 px-3" style="height: 36px; background: var(--cv-yellow); color: var(--cv-ink); border: 1px solid #eab308;">Simpan Season</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .cv-card {
        background: var(--cv-surface);
        border: 1px solid var(--cv-border);
        border-radius: 16px;
        box-shadow: var(--cv-shadow-sm);
    }

    /* Filter Bar */
    .sn-search {
        position: relative;
        display: flex;
        align-items: center;
    }
    .sn-search i {
        position: absolute;
        left: 12px;
        color: var(--cv-muted);
        font-size: 0.85rem;
        pointer-events: none;
    }
    .sn-search input {
        width: 100%;
        height: 38px;
        padding: 0 12px 0 34px;
        background: #f8fafc;
        border: 1px solid var(--cv-border);
        border-radius: 10px;
        font-size: 0.84rem;
        color: var(--cv-ink);
        transition: background-color 0.16s ease, border-color 0.16s ease;
    }
    .sn-search input:focus {
        background: #fff;
        border-color: var(--cv-ink);
        outline: none;
        box-shadow: 0 0 0 3px rgba(250, 204, 21, 0.35);
    }
    .sn-select {
        height: 38px;
        background-color: #f8fafc;
        border: 1px solid var(--cv-border);
        border-radius: 10px;
        font-size: 0.84rem;
        color: var(--cv-ink);
    }
    .sn-select:focus {
        background-color: #fff;
        border-color: var(--cv-ink);
        box-shadow: 0 0 0 3px rgba(250, 204, 21, 0.35);
    }

    /* Featured Active Card */
    .sn-featured-card {
        background: var(--cv-surface);
        border: 1px solid var(--cv-border);
        border-radius: 16px;
        overflow: hidden;
        box-shadow: var(--cv-shadow-sm);
    }
    .sn-featured-poster {
        background: #0f172a;
        min-height: 210px;
        max-height: 320px;
        overflow: hidden;
        position: relative;
    }
    .sn-featured-poster img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center top;
        display: block;
    }
    .sn-poster-fallback {
        width: 100%;
        height: 100%;
        min-height: 180px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 6px;
        background: #f1f5f9;
        color: #64748b;
        font-size: 0.78rem;
        font-weight: 600;
    }
    .sn-poster-fallback i {
        font-size: 1.5rem;
    }
    .sn-meta-label {
        font-size: 0.72rem;
        color: var(--cv-muted);
        margin-bottom: 2px;
    }
    .sn-meta-val {
        font-size: 0.88rem;
        font-weight: 700;
        color: var(--cv-ink);
    }

    /* Progress Bar */
    .sn-progress {
        height: 7px;
        border-radius: 999px;
        background: #edf2f7;
        overflow: hidden;
    }
    .sn-progress-bar {
        height: 100%;
        border-radius: 999px;
        transition: width 0.3s ease;
    }

    /* Pills */
    .sn-pill {
        display: inline-flex;
        align-items: center;
        padding: 3px 10px;
        border-radius: 999px;
        font-size: 0.72rem;
        font-weight: 700;
    }
    .sn-pill.active {
        background: var(--cv-yellow-soft);
        color: var(--cv-yellow-ink);
    }
    .sn-pill.open {
        background: #ecfdf5;
        color: #047857;
    }
    .sn-pill.closed {
        background: #fef2f2;
        color: #b91c1c;
    }
    .sn-pill.finished {
        background: rgba(255, 255, 255, 0.92);
        color: #334155;
        border: 1px solid var(--cv-border);
    }
    .sn-count-pill {
        display: inline-flex;
        align-items: center;
        padding: 2px 8px;
        border-radius: 999px;
        background: #f1f5f9;
        color: var(--cv-muted);
        font-size: 0.74rem;
        font-weight: 700;
    }

    /* View Toggle */
    .sn-view-toggle {
        display: inline-flex;
        padding: 3px;
        background: #f1f5f9;
        border-radius: 10px;
        border: 1px solid var(--cv-border);
        gap: 2px;
    }
    .sn-toggle-btn {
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
    .sn-toggle-btn.active {
        background: #fff;
        color: var(--cv-ink);
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.08);
    }

    /* Archive Table */
    .sn-table thead th {
        background: #fffbeb;
        color: var(--cv-yellow-ink);
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        padding: 12px 16px;
        border-bottom: 1px solid #fde68a;
        white-space: nowrap;
    }
    .sn-table tbody td {
        padding: 12px 16px;
        border-bottom: 1px solid var(--cv-border);
    }
    .sn-table tbody tr:last-child td {
        border-bottom: 0;
    }
    .sn-table tbody tr:hover {
        background: #fafafa;
    }
    .sn-thumb {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        overflow: hidden;
        background: #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #64748b;
    }
    .sn-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center top;
        filter: grayscale(20%);
    }

    /* Archive Grid Cards */
    .sn-grid-card {
        background: var(--cv-surface);
        border: 1px solid var(--cv-border);
        border-radius: 16px;
        overflow: hidden;
        box-shadow: var(--cv-shadow-sm);
        transition: border-color 0.18s ease, box-shadow 0.18s ease, transform 0.18s ease;
    }
    .sn-grid-card:hover {
        border-color: var(--cv-border-strong);
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.06);
        transform: translateY(-2px);
    }
    .sn-grid-poster {
        height: 155px;
        overflow: hidden;
        background: #f1f5f9;
    }
    .sn-grid-poster img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center top;
        filter: grayscale(28%);
        transition: transform 0.25s ease, filter 0.25s ease;
    }
    .sn-grid-card:hover .sn-grid-poster img {
        transform: scale(1.03);
        filter: grayscale(0%);
    }

    /* Icon Buttons */
    .sn-icon-btn {
        width: 32px;
        height: 32px;
        padding: 0;
        border-radius: 8px;
        background: transparent;
        border: 1px solid transparent;
        color: var(--cv-muted);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: background-color 0.16s ease, color 0.16s ease;
    }
    .sn-icon-btn:hover {
        background: #f1f5f9;
        color: var(--cv-ink);
    }
    .sn-glass-btn {
        width: 30px;
        height: 30px;
        padding: 0;
        border-radius: 8px;
        background: rgba(15, 23, 42, 0.65);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: #fff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .sn-glass-btn:hover {
        background: rgba(15, 23, 42, 0.85);
        color: #fff;
    }

    /* Modals */
    .sn-form-label {
        display: block;
        font-size: 0.76rem;
        font-weight: 700;
        color: var(--cv-ink-soft);
        margin-bottom: 5px;
    }
    .sn-input {
        font-size: 0.85rem;
        border-radius: 10px;
        border: 1px solid var(--cv-border);
        background-color: #f8fafc;
        color: var(--cv-ink);
        padding: 8px 12px;
    }
    .sn-input:focus {
        background-color: #fff;
        border-color: var(--cv-ink);
        box-shadow: 0 0 0 3px rgba(250, 204, 21, 0.35);
    }

    /* Pagination */
    .sn-page-btn {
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
        transition: background-color 0.16s ease, border-color 0.16s ease;
    }
    .sn-page-btn:hover:not(.disabled):not(.active) {
        background: #f8fafc;
        border-color: var(--cv-border-strong);
        color: var(--cv-ink);
    }
    .sn-page-btn.active {
        background: var(--cv-yellow);
        border-color: #eab308;
        color: var(--cv-ink);
        font-weight: 700;
    }
    .sn-page-btn.disabled {
        color: #cbd5e1;
        background: #f8fafc;
        cursor: not-allowed;
    }
</style>

<script>
    function previewImage(input, previewId) {
        const preview = document.getElementById(previewId);
        if (!preview) return;
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function (e) {
                preview.src = e.target.result;
                preview.style.display = 'inline-block';
            };
            reader.readAsDataURL(input.files[0]);
        } else {
            preview.src = '';
            preview.style.display = 'none';
        }
    }

    function applyPhpFilters() {
        const status = document.getElementById('filterStatus').value;
        const seasonId = document.getElementById('filterSeasonSelect').value;
        const series = document.getElementById('filterSeries').value;
        window.location.href = `?status=${encodeURIComponent(status)}&season_id=${encodeURIComponent(seasonId)}&series=${encodeURIComponent(series)}`;
    }

    function setArchiveView(mode) {
        const tableView = document.getElementById('archiveTableView');
        const gridView = document.getElementById('archiveGridView');
        const btnTable = document.getElementById('btnViewTable');
        const btnGrid = document.getElementById('btnViewGrid');
        if (!tableView || !gridView || !btnTable || !btnGrid) return;

        const isGrid = mode === 'grid';
        tableView.classList.toggle('d-none', isGrid);
        gridView.classList.toggle('d-none', !isGrid);
        btnTable.classList.toggle('active', !isGrid);
        btnTable.setAttribute('aria-pressed', String(!isGrid));
        btnGrid.classList.toggle('active', isGrid);
        btnGrid.setAttribute('aria-pressed', String(isGrid));

        try {
            localStorage.setItem('ymd_seasons_archive_view', mode);
        } catch (e) {}
    }

    function filterSeasons() {
        const searchInput = document.getElementById('searchSeason');
        const query = (searchInput ? searchInput.value : '').toLowerCase().trim();

        const activeItems = document.querySelectorAll('#activeSeasonSection .season-filter-item');
        let activeVisible = 0;
        activeItems.forEach(item => {
            const match = (item.getAttribute('data-name') || '').includes(query);
            item.classList.toggle('d-none', !match);
            if (match) activeVisible++;
        });

        const archiveRows = document.querySelectorAll('.archive-row');
        let archiveVisible = 0;
        archiveRows.forEach(row => {
            const match = (row.getAttribute('data-name') || '').includes(query);
            row.classList.toggle('d-none', !match);
            if (match) archiveVisible++;
        });

        const archiveCards = document.querySelectorAll('.archive-card');
        archiveCards.forEach(card => {
            const match = (card.getAttribute('data-name') || '').includes(query);
            card.classList.toggle('d-none', !match);
        });

        const activeSection = document.getElementById('activeSeasonSection');
        if (activeSection) {
            activeSection.classList.toggle('d-none', activeVisible === 0);
        }

        const finishedSection = document.getElementById('finishedSeasonSection');
        if (finishedSection) {
            finishedSection.classList.toggle('d-none', archiveVisible === 0);
        }

        const totalVisible = activeVisible + archiveVisible;
        const countEl = document.getElementById('visibleSeasonCount');
        if (countEl) {
            countEl.textContent = `${totalVisible} season`;
        }

        const noResult = document.getElementById('noSearchResult');
        const hasAnyServerItems = {{ $totalVisibleCount > 0 ? 'true' : 'false' }};
        if (noResult && hasAnyServerItems) {
            noResult.classList.toggle('d-none', totalVisible !== 0);
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        let savedMode = 'table';
        try {
            savedMode = localStorage.getItem('ymd_seasons_archive_view') || 'table';
        } catch (e) {}
        setArchiveView(savedMode === 'grid' ? 'grid' : 'table');

        const searchInput = document.getElementById('searchSeason');
        if (searchInput) {
            searchInput.addEventListener('input', filterSeasons);
        }
    });
</script>
@endsection
