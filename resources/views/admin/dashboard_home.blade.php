@extends('layouts.admin')

@section('title', 'Overview')

@section('content')
<!-- Local ApexCharts -->
<script src="{{ asset('js/apexcharts.min.js') }}"></script>

@if(session('welcome_alert'))
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 4000,
            timerProgressBar: true,
            background: '#ffffff',
            color: '#111827',
        });
        Toast.fire({
            icon: 'success',
            title: "{{ session('welcome_alert') }}"
        });
    });
</script>
@endif

@php
    $paid_ratio = $total_registered_teams > 0 ? round(($total_paid_teams / $total_registered_teams) * 100) : 0;
    $global_ratio = $global_registered_teams > 0 ? round(($global_paid_teams / $global_registered_teams) * 100) : 0;
    $has_trend_data = array_sum($chart_registered ?? []) > 0 || array_sum($chart_paid ?? []) > 0 || array_sum($chart_income ?? []) > 0;
    $active_days = max(1, $start_date->diffInDays($end_date) + 1);
@endphp

<div class="container-fluid p-0">
    {{-- Page Header (Convertex Overview Style) --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="fw-bold mb-1" style="font-size: 1.6rem; letter-spacing: -0.025em; color: var(--cv-ink);">
                Overview
            </h1>
            <p class="mb-0" style="font-size: 0.875rem; color: var(--cv-muted);">
                Ringkasan pendaftaran turnamen Yomuda Championship &amp; performa keuangan.
            </p>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            <span class="d-none d-md-inline-flex align-items-center px-3 py-2 rounded-3 fw-medium" style="font-size: 0.8rem; background: #fff; border: 1px solid var(--cv-border); color: var(--cv-ink-soft);">
                <i class="bi bi-calendar3 me-2" style="color: var(--cv-muted);" aria-hidden="true"></i>
                {{ now()->translatedFormat('l, d F Y') }}
            </span>

            <button type="button"
                    class="btn btn-sm fw-bold rounded-3 px-3 d-inline-flex align-items-center gap-2"
                    style="height: 38px; background: var(--cv-yellow); color: var(--cv-ink); border: 1px solid #eab308; font-size: 0.82rem;"
                    data-bs-toggle="modal"
                    data-bs-target="#modalAiRecapWinners">
                <i class="bi bi-stars" aria-hidden="true"></i>
                <span>AI Rekap Pemenang</span>
            </button>
        </div>
    </div>

    {{-- Clean Date Filter Bar --}}
    <section class="cv-card p-3 mb-4" aria-label="Filter rentang waktu dashboard">
        <form action="{{ route('admin.dashboard.home') }}" method="GET" class="d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div class="d-flex flex-wrap align-items-center gap-2">
                <div class="d-inline-flex align-items-center gap-2 pe-1">
                    <i class="bi bi-sliders2" style="color: var(--cv-muted);" aria-hidden="true"></i>
                    <span class="fw-bold" style="font-size: 0.8rem; color: var(--cv-ink-soft);">Periode</span>
                </div>

                <div class="input-group input-group-sm" style="width: auto;">
                    <label for="filterStartDate" class="input-group-text cv-input-addon">Mulai</label>
                    <input type="date" id="filterStartDate" name="start_date" class="form-control cv-input" value="{{ $start_date->format('Y-m-d') }}">
                </div>

                <div class="input-group input-group-sm" style="width: auto;">
                    <label for="filterEndDate" class="input-group-text cv-input-addon">Selesai</label>
                    <input type="date" id="filterEndDate" name="end_date" class="form-control cv-input" value="{{ $end_date->format('Y-m-d') }}">
                </div>

                <button type="submit" class="btn btn-sm fw-bold rounded-3 px-3" style="height: 34px; background: var(--cv-ink); color: #fff; font-size: 0.8rem;">
                    Terapkan
                </button>
            </div>

            {{-- Quick Range Presets --}}
            <div class="d-flex align-items-center gap-1 flex-wrap" role="group" aria-label="Pilihan cepat rentang tanggal">
                <a href="{{ route('admin.dashboard.home') }}"
                   class="cv-preset-btn {{ $active_days <= 7 ? 'active' : '' }}">
                    7 Hari
                </a>
                <a href="{{ route('admin.dashboard.home', ['start_date' => now()->subDays(29)->format('Y-m-d'), 'end_date' => now()->format('Y-m-d')]) }}"
                   class="cv-preset-btn {{ $active_days >= 28 && $active_days <= 31 ? 'active' : '' }}">
                    30 Hari
                </a>
                <a href="{{ route('admin.dashboard.home', ['start_date' => '2024-01-01', 'end_date' => now()->format('Y-m-d')]) }}"
                   class="cv-preset-btn {{ $active_days > 60 ? 'active' : '' }}">
                    Semua
                </a>
            </div>
        </form>
    </section>

    {{-- KPI Cards (Convertex 4-column style: crisp numbers, soft yellow icon chip, compact arrow CTA) --}}
    <section class="row g-3 mb-4" aria-label="Ringkasan metrik utama">
        {{-- KPI 1: Pendapatan Periode --}}
        <div class="col-12 col-sm-6 col-xl-3">
            <article class="cv-kpi h-100">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="cv-kpi-label">Pendapatan Periode</span>
                    <span class="cv-icon-chip" aria-hidden="true">
                        <i class="bi bi-wallet2"></i>
                    </span>
                </div>
                <div class="d-flex align-items-baseline flex-wrap gap-2 mb-2">
                    <div class="cv-kpi-value tabular-nums">Rp {{ number_format($total_income, 0, ',', '.') }}</div>
                    @if($total_income > 0)
                        <span class="cv-trend-pill positive"><i class="bi bi-arrow-up-short" aria-hidden="true"></i>Aktif</span>
                    @endif
                </div>
                <div class="d-flex justify-content-between align-items-end gap-2 mt-auto">
                    <span class="cv-kpi-sub tabular-nums">Global: Rp {{ number_format($global_income, 0, ',', '.') }}</span>
                    @if(Auth::check() && Auth::user()->hasPermission('payments'))
                    <a href="{{ route('admin.manual-payment') }}" class="cv-arrow-btn" aria-label="Lihat halaman pembayaran">
                        <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </a>
                    @endif
                </div>
            </article>
        </div>

        {{-- KPI 2: Tim Lunas Periode --}}
        <div class="col-12 col-sm-6 col-xl-3">
            <article class="cv-kpi h-100">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="cv-kpi-label">Tim Lunas (Periode)</span>
                    <span class="cv-icon-chip" aria-hidden="true">
                        <i class="bi bi-shield-check"></i>
                    </span>
                </div>
                <div class="d-flex align-items-baseline flex-wrap gap-2 mb-2">
                    <div class="cv-kpi-value tabular-nums">{{ number_format($total_paid_teams, 0, ',', '.') }}</div>
                    @if($total_registered_teams > 0)
                        <span class="cv-trend-pill positive tabular-nums">{{ $paid_ratio }}% lunas</span>
                    @endif
                </div>
                <div class="d-flex justify-content-between align-items-end gap-2 mt-auto">
                    <span class="cv-kpi-sub tabular-nums">Total: {{ number_format($global_paid_teams, 0, ',', '.') }} / {{ number_format($global_registered_teams, 0, ',', '.') }} tim</span>
                    @if(Auth::check() && Auth::user()->hasPermission('teams'))
                    <a href="{{ route('admin.teams') }}" class="cv-arrow-btn" aria-label="Lihat daftar tim">
                        <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </a>
                    @endif
                </div>
            </article>
        </div>

        {{-- KPI 3: Rasio Lunas Global --}}
        <div class="col-12 col-sm-6 col-xl-3">
            <article class="cv-kpi h-100">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="cv-kpi-label">Konversi Bayar Global</span>
                    <span class="cv-icon-chip" aria-hidden="true">
                        <i class="bi bi-graph-up-arrow"></i>
                    </span>
                </div>
                <div class="d-flex align-items-baseline flex-wrap gap-2 mb-2">
                    <div class="cv-kpi-value tabular-nums">{{ $global_ratio }}%</div>
                    <span class="cv-trend-pill teal">PAID</span>
                </div>
                <div class="d-flex justify-content-between align-items-end gap-2 mt-auto">
                    <span class="cv-kpi-sub tabular-nums">{{ number_format(max(0, $global_registered_teams - $global_paid_teams), 0, ',', '.') }} tim belum lunas</span>
                </div>
            </article>
        </div>

        {{-- KPI 4: Turnamen Aktif --}}
        <div class="col-12 col-sm-6 col-xl-3">
            <article class="cv-kpi h-100">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="cv-kpi-label">Turnamen Aktif</span>
                    <span class="cv-icon-chip" aria-hidden="true">
                        <i class="bi bi-trophy"></i>
                    </span>
                </div>
                <div class="d-flex align-items-baseline flex-wrap gap-2 mb-2">
                    <div class="cv-kpi-value tabular-nums">{{ $total_active_seasons }}</div>
                    <span class="cv-kpi-unit">Season</span>
                </div>
                <div class="d-flex justify-content-between align-items-end gap-2 mt-auto">
                    <span class="cv-kpi-sub">Sedang berjalan saat ini</span>
                    @if(Auth::check() && Auth::user()->hasPermission('seasons'))
                    <a href="{{ route('admin.seasons') }}" class="cv-arrow-btn" aria-label="Kelola semua season">
                        <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </a>
                    @endif
                </div>
            </article>
        </div>
    </section>

    {{-- Charts Row (8/4 Convertex Rhythm) --}}
    <div class="row g-3 mb-4">
        {{-- Left: Trend Chart --}}
        <div class="col-12 col-lg-8">
            <section class="cv-card p-4 h-100 d-flex flex-column" aria-labelledby="chartTitle">
                <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
                    <div>
                        <h2 class="cv-card-title mb-1" id="chartTitle">Tren Aktivitas Turnamen</h2>
                        <p class="cv-card-sub mb-0" id="chartSubTitle">Statistik pendaftaran &amp; pelunasan tim ({{ $active_days }} hari terpilih).</p>
                    </div>
                    <div class="cv-segmented" role="group" aria-label="Ganti tampilan grafik">
                        <button type="button" class="cv-seg-btn active" id="btnShowActivity" aria-pressed="true" onclick="switchChart('activity')">
                            Aktivitas Tim
                        </button>
                        <button type="button" class="cv-seg-btn" id="btnShowIncome" aria-pressed="false" onclick="switchChart('income')">
                            Pendapatan
                        </button>
                    </div>
                </div>

                <div class="position-relative flex-grow-1" style="min-height: 290px;">
                    <div id="trendChart" style="min-height: 290px;"></div>
                    @if(!$has_trend_data)
                    <div class="cv-chart-empty" role="status">
                        <span class="badge rounded-pill px-3 py-2 fw-medium" style="background: var(--cv-surface-muted); color: var(--cv-muted); border: 1px solid var(--cv-border); font-size: 0.78rem;">
                            <i class="bi bi-info-circle me-1" aria-hidden="true"></i>
                            Belum ada transaksi pada rentang ini — coba pilih <strong>30 Hari</strong> atau <strong>Semua</strong>.
                        </span>
                    </div>
                    @endif
                </div>
            </section>
        </div>

        {{-- Right: Payment Ratio Breakdown --}}
        <div class="col-12 col-lg-4">
            <section class="cv-card p-4 h-100 d-flex flex-column" aria-labelledby="ratioTitle">
                <div class="mb-3">
                    <h2 class="cv-card-title mb-1" id="ratioTitle">Rasio Pembayaran</h2>
                    <p class="cv-card-sub mb-0">Komparasi Lunas vs Pending pada periode terpilih.</p>
                </div>

                @if($total_registered_teams > 0)
                    <div class="flex-grow-1 d-flex flex-column justify-content-center">
                        <div id="statusChart" class="w-100"></div>
                    </div>
                @else
                    <div class="flex-grow-1 d-flex flex-column justify-content-center">
                        <div class="text-center py-3 mb-3">
                            <div class="mx-auto mb-2 d-flex align-items-center justify-content-center rounded-circle" style="width: 56px; height: 56px; background: var(--cv-surface-muted); border: 1px solid var(--cv-border); color: var(--cv-muted);" aria-hidden="true">
                                <i class="bi bi-pie-chart fs-4"></i>
                            </div>
                            <p class="fw-bold mb-1" style="font-size: 0.88rem; color: var(--cv-ink);">Belum ada data periode ini</p>
                            <p class="mb-0" style="font-size: 0.78rem; color: var(--cv-muted);">Perbandingan keseluruhan (global):</p>
                        </div>

                        <div class="p-3 rounded-3" style="background: var(--cv-surface-muted); border: 1px solid var(--cv-border);">
                            <div class="d-flex justify-content-between align-items-center mb-1" style="font-size: 0.8rem;">
                                <span class="fw-semibold" style="color: var(--cv-ink);">Lunas (Global)</span>
                                <span class="fw-bold tabular-nums" style="color: var(--cv-emerald);">{{ number_format($global_paid_teams, 0, ',', '.') }} Tim ({{ $global_ratio }}%)</span>
                            </div>
                            <div class="progress rounded-pill mb-3" style="height: 8px; background: #e2e8f0;" role="progressbar" aria-valuenow="{{ $global_ratio }}" aria-valuemin="0" aria-valuemax="100" aria-label="Persentase tim lunas global">
                                <div class="progress-bar rounded-pill" style="width: {{ $global_ratio }}%; background: var(--cv-yellow);"></div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-1" style="font-size: 0.8rem;">
                                <span class="fw-semibold" style="color: var(--cv-ink);">Pending (Global)</span>
                                <span class="fw-bold tabular-nums" style="color: var(--cv-muted);">{{ number_format(max(0, $global_registered_teams - $global_paid_teams), 0, ',', '.') }} Tim</span>
                            </div>
                            <div class="progress rounded-pill" style="height: 8px; background: #e2e8f0;" role="progressbar" aria-valuenow="{{ 100 - $global_ratio }}" aria-valuemin="0" aria-valuemax="100" aria-label="Persentase tim pending global">
                                <div class="progress-bar rounded-pill" style="width: {{ 100 - $global_ratio }}%; background: var(--cv-teal);"></div>
                            </div>
                        </div>
                    </div>
                @endif
            </section>
        </div>
    </div>

    {{-- Bottom Row (Balanced 7/5: Slot Table + Clean Recent Payments) --}}
    <div class="row g-3 align-items-stretch">
        {{-- Left: Keterisian Slot Turnamen --}}
        <div class="col-12 col-lg-7">
            <section class="cv-card p-4 h-100 d-flex flex-column" aria-labelledby="slotTitle">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                    <div>
                        <h2 class="cv-card-title mb-0" id="slotTitle">Keterisian Slot Turnamen</h2>
                    </div>
                    <a href="{{ route('admin.seasons') }}" class="btn btn-sm fw-bold rounded-3 px-3" style="background: var(--cv-yellow-soft); color: var(--cv-yellow-ink); border: 1px solid #fde68a; font-size: 0.78rem;">
                        Semua Season <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
                    </a>
                </div>

                {{-- Filter Controls --}}
                <div class="row g-2 mb-3 align-items-center">
                    <div class="col-12 col-sm-7">
                        <div class="cv-search-inline">
                            <label for="searchSeasonHome" class="visually-hidden">Cari nama season</label>
                            <i class="bi bi-search" aria-hidden="true"></i>
                            <input type="search" id="searchSeasonHome" placeholder="Cari nama season...">
                        </div>
                    </div>
                    <div class="col-12 col-sm-5">
                        <label for="filterStatusHome" class="visually-hidden">Filter status season</label>
                        <select id="filterStatusHome" class="form-select cv-select">
                            <option value="ACTIVE" selected>Status: Aktif</option>
                            <option value="FINISHED">Status: Selesai</option>
                            <option value="ALL">Status: Semua</option>
                        </select>
                    </div>
                </div>

                <div class="table-responsive flex-grow-1">
                    <table class="table cv-table align-middle mb-0">
                        <thead>
                            <tr>
                                <th scope="col" class="ps-3">Season</th>
                                <th scope="col">Status</th>
                                <th scope="col">Harga</th>
                                <th scope="col" style="min-width: 140px;">Progress Slot</th>
                                <th scope="col" class="text-end pe-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($seasons as $season)
                            <tr class="season-row" data-id="{{ $season->id }}" data-status="{{ $season->status }}" data-name="{{ strtolower($season->name) }}">
                                <td class="ps-3 fw-bold" style="color: var(--cv-ink);">
                                    {{ $season->name }}
                                </td>
                                <td>
                                    @if($season->status == 'ACTIVE')
                                        <span class="cv-status-pill ongoing">Aktif</span>
                                    @else
                                        <span class="cv-status-pill done">Selesai</span>
                                    @endif
                                </td>
                                <td class="fw-semibold tabular-nums" style="color: var(--cv-ink-soft); white-space: nowrap;">
                                    Rp {{ number_format($season->price, 0, ',', '.') }}
                                </td>
                                <td>
                                    @php
                                        $percent = $season->slot > 0 ? round(($season->teams_count / $season->slot) * 100) : 0;
                                        $barBg = '#0891b2';
                                        if ($percent >= 90) $barBg = '#dc2626';
                                        elseif ($percent >= 60) $barBg = '#eab308';
                                    @endphp
                                    <div class="d-flex justify-content-between mb-1 tabular-nums" style="font-size: 0.74rem;">
                                        <span style="color: var(--cv-muted);">{{ $season->teams_count }}/{{ $season->slot }}</span>
                                        <span class="fw-bold" style="color: var(--cv-ink);">{{ $percent }}%</span>
                                    </div>
                                    <div class="progress rounded-pill" style="height: 6px; background: #edf2f7;" role="progressbar" aria-valuenow="{{ $percent }}" aria-valuemin="0" aria-valuemax="100" aria-label="Progress slot {{ $season->name }}">
                                        <div class="progress-bar rounded-pill" style="width: {{ $percent }}%; background: {{ $barBg }};"></div>
                                    </div>
                                </td>
                                <td class="text-end pe-3">
                                    <a href="{{ route('admin.dashboard', $season->id) }}" class="btn btn-sm fw-bold rounded-3 px-3" style="background: var(--cv-yellow); color: var(--cv-ink); font-size: 0.74rem;">
                                        Kelola
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-5" style="color: var(--cv-muted);">
                                    Belum ada season yang dibuat.
                                </td>
                            </tr>
                            @endforelse
                            <tr id="noSearchResultHome" class="d-none">
                                <td colspan="5" class="text-center py-5">
                                    <div class="mx-auto mb-2 d-flex align-items-center justify-content-center rounded-circle" style="width: 48px; height: 48px; background: var(--cv-yellow-tint); color: var(--cv-yellow-ink);" aria-hidden="true">
                                        <i class="bi bi-trophy fs-5"></i>
                                    </div>
                                    <p class="fw-bold mb-1" style="font-size: 0.9rem; color: var(--cv-ink);">Tidak ada season aktif yang cocok</p>
                                    <p class="mb-3" style="font-size: 0.8rem; color: var(--cv-muted);">Ubah filter ke <strong>Status: Semua</strong> atau buat turnamen baru.</p>
                                    @if(Auth::check() && Auth::user()->hasPermission('seasons'))
                                    <a href="{{ route('admin.seasons') }}" class="btn btn-sm fw-bold rounded-3 px-3" style="background: var(--cv-yellow); color: var(--cv-ink); border: 1px solid #eab308; font-size: 0.8rem;">
                                        <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Kelola &amp; Buat Season
                                    </a>
                                    @endif
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        {{-- Right: Pembayaran Terbaru (Clean QRIS Label Normalization!) --}}
        <div class="col-12 col-lg-5">
            <section class="cv-card p-4 h-100 d-flex flex-column" aria-labelledby="recentPayTitle">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="cv-card-title mb-0" id="recentPayTitle">Pembayaran Terbaru</h2>
                    @if(Auth::check() && Auth::user()->hasPermission('payments'))
                    <a href="{{ route('admin.manual-payment') }}" class="text-decoration-none fw-bold" style="font-size: 0.78rem; color: var(--cv-teal);">
                        Lihat Semua <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </a>
                    @endif
                </div>

                <div class="d-flex flex-column gap-2 flex-grow-1">
                    @forelse($recent_payments as $pay)
                    @php
                        $rawMethod = (string) ($pay->payment_method ?? '');
                        $lowerMethod = strtolower($rawMethod);
                        if ($rawMethod === '' || str_contains($lowerMethod, 'qrserver') || str_contains($lowerMethod, 'http://') || str_contains($lowerMethod, 'https://')) {
                            $methodLabel = str_contains($lowerMethod, 'qrserver') || str_contains($lowerMethod, 'ipaymu') ? 'QRIS (iPaymu)' : 'QRIS / VA';
                        } elseif (str_contains($lowerMethod, 'ipaymu')) {
                            $methodLabel = 'QRIS (iPaymu)';
                        } elseif (str_contains($lowerMethod, 'gopay')) {
                            $methodLabel = 'QRIS Manual';
                        } else {
                            $methodLabel = strtoupper(str_replace('_', ' ', $rawMethod));
                        }
                    @endphp
                    <div class="cv-pay-item">
                        <div class="d-flex justify-content-between align-items-start gap-2">
                            <div class="min-w-0">
                                <div class="fw-bold text-uppercase text-truncate" style="font-size: 0.85rem; color: var(--cv-ink);">
                                    {{ $pay->name }}
                                </div>
                                <div class="d-flex flex-wrap align-items-center gap-1 mt-1" style="font-size: 0.72rem; color: var(--cv-muted);">
                                    <span class="text-truncate" style="max-width: 150px;">{{ $pay->season->name }}</span>
                                    <span aria-hidden="true">•</span>
                                    <span class="cv-method-badge">{{ $methodLabel }}</span>
                                </div>
                            </div>
                            <span class="cv-status-pill paid flex-shrink-0">Lunas</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <span style="font-size: 0.72rem; color: var(--cv-muted);">{{ $pay->updated_at->diffForHumans() }}</span>
                            <span class="fw-bold tabular-nums" style="font-size: 0.84rem; color: var(--cv-emerald);">Rp {{ number_format($pay->season->price, 0, ',', '.') }}</span>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-5 my-auto" style="color: var(--cv-muted); font-size: 0.85rem;">
                        Belum ada aktivitas pembayaran terbaru.
                    </div>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
</div>

{{-- Convertex Dashboard Styles --}}
<style>
    .cv-card {
        background: var(--cv-surface);
        border: 1px solid var(--cv-border);
        border-radius: var(--cv-radius);
        box-shadow: var(--cv-shadow-sm);
    }
    .cv-card-title {
        font-size: 1rem;
        font-weight: 700;
        letter-spacing: -0.015em;
        color: var(--cv-ink);
    }
    .cv-card-sub {
        font-size: 0.8rem;
        color: var(--cv-muted);
    }

    /* KPI Cards */
    .cv-kpi {
        background: var(--cv-surface);
        border: 1px solid var(--cv-border);
        border-radius: var(--cv-radius);
        padding: 18px 20px;
        display: flex;
        flex-direction: column;
        box-shadow: var(--cv-shadow-sm);
        transition: border-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
    }
    .cv-kpi:hover {
        border-color: #fde047;
        box-shadow: var(--cv-shadow-md);
        transform: translateY(-2px);
    }
    .cv-kpi-label {
        font-size: 0.82rem;
        font-weight: 600;
        color: var(--cv-ink-soft);
    }
    .cv-kpi-value {
        font-size: 1.55rem;
        font-weight: 800;
        letter-spacing: -0.03em;
        color: var(--cv-ink);
        line-height: 1.15;
    }
    .cv-kpi-unit {
        font-size: 0.88rem;
        font-weight: 600;
        color: var(--cv-muted);
    }
    .cv-kpi-sub {
        font-size: 0.75rem;
        font-weight: 500;
        color: var(--cv-muted);
    }
    .cv-icon-chip {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        background: var(--cv-yellow-soft);
        color: var(--cv-yellow-ink);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        flex-shrink: 0;
    }
    .cv-arrow-btn {
        width: 30px;
        height: 30px;
        border-radius: 9px;
        background: #fef08a;
        color: var(--cv-ink);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        font-size: 0.9rem;
        flex-shrink: 0;
        transition: background-color 0.18s ease, transform 0.18s ease;
    }
    .cv-arrow-btn:hover {
        background: var(--cv-yellow);
        color: var(--cv-ink);
        transform: translateX(2px);
    }
    .cv-trend-pill {
        font-size: 0.7rem;
        font-weight: 700;
        padding: 2px 8px;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        line-height: 1.4;
    }
    .cv-trend-pill.positive {
        background: var(--cv-emerald-soft);
        color: var(--cv-emerald);
    }
    .cv-trend-pill.teal {
        background: var(--cv-teal-soft);
        color: var(--cv-teal);
    }

    /* Filter Bar */
    .cv-input-addon {
        background: var(--cv-surface-muted);
        border: 1px solid var(--cv-border);
        color: var(--cv-muted);
        font-size: 0.74rem;
        font-weight: 600;
    }
    .cv-input {
        background: #ffffff;
        border: 1px solid var(--cv-border);
        color: var(--cv-ink);
        font-size: 0.8rem;
        height: 34px;
    }
    .cv-preset-btn {
        font-size: 0.76rem;
        font-weight: 700;
        padding: 6px 12px;
        border-radius: 10px;
        text-decoration: none;
        color: var(--cv-ink-soft);
        background: var(--cv-surface-muted);
        border: 1px solid var(--cv-border);
        transition: all 0.16s ease;
    }
    .cv-preset-btn:hover {
        background: var(--cv-yellow-tint);
        color: var(--cv-ink);
        border-color: #fde68a;
    }
    .cv-preset-btn.active {
        background: var(--cv-yellow-soft);
        color: var(--cv-yellow-ink);
        border-color: #facc15;
    }

    /* Chart Segmented Toggle */
    .cv-segmented {
        display: inline-flex;
        background: var(--cv-surface-muted);
        border: 1px solid var(--cv-border);
        border-radius: 10px;
        padding: 3px;
        gap: 2px;
    }
    .cv-seg-btn {
        border: 0;
        background: transparent;
        color: var(--cv-muted);
        font-size: 0.76rem;
        font-weight: 700;
        padding: 5px 12px;
        border-radius: 7px;
        cursor: pointer;
        transition: all 0.16s ease;
    }
    .cv-seg-btn.active {
        background: #ffffff;
        color: var(--cv-ink);
        box-shadow: var(--cv-shadow-sm);
    }
    .cv-chart-empty {
        position: absolute;
        inset: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        pointer-events: none;
        padding: 16px;
        text-align: center;
    }

    /* Table & Inline Search */
    .cv-search-inline {
        position: relative;
        display: flex;
        align-items: center;
    }
    .cv-search-inline i {
        position: absolute;
        left: 12px;
        color: var(--cv-muted);
        font-size: 0.85rem;
        pointer-events: none;
    }
    .cv-search-inline input {
        width: 100%;
        height: 38px;
        padding: 0 12px 0 34px;
        border-radius: 10px;
        border: 1px solid var(--cv-border);
        background: var(--cv-surface-muted);
        color: var(--cv-ink);
        font-size: 0.84rem;
    }
    .cv-search-inline input:focus {
        background: #ffffff;
        border-color: var(--cv-ink);
    }
    .cv-select {
        height: 38px;
        border-radius: 10px;
        border: 1px solid var(--cv-border);
        font-size: 0.84rem;
        color: var(--cv-ink);
        background-color: #ffffff;
    }
    .cv-table thead th {
        background: var(--cv-yellow-tint);
        color: var(--cv-yellow-ink);
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        border-bottom: 1px solid #fde68a;
        padding: 11px 10px;
    }
    .cv-table thead th:first-child {
        border-top-left-radius: 10px;
    }
    .cv-table thead th:last-child {
        border-top-right-radius: 10px;
    }
    .cv-table tbody td {
        padding: 12px 10px;
        border-bottom: 1px solid var(--cv-border);
        font-size: 0.84rem;
    }
    .cv-table tbody tr:last-child td {
        border-bottom: 0;
    }

    /* Status & Payment Badges */
    .cv-status-pill {
        display: inline-flex;
        align-items: center;
        padding: 3px 10px;
        border-radius: 999px;
        font-size: 0.68rem;
        font-weight: 700;
        letter-spacing: 0.02em;
    }
    .cv-status-pill.paid {
        background: var(--cv-emerald-soft);
        color: var(--cv-emerald);
    }
    .cv-status-pill.ongoing {
        background: var(--cv-teal-soft);
        color: var(--cv-teal);
    }
    .cv-status-pill.done {
        background: var(--cv-surface-muted);
        color: var(--cv-muted);
        border: 1px solid var(--cv-border);
    }
    .cv-method-badge {
        display: inline-flex;
        align-items: center;
        padding: 1px 7px;
        border-radius: 6px;
        background: var(--cv-surface-muted);
        border: 1px solid var(--cv-border);
        color: var(--cv-ink-soft);
        font-weight: 600;
        font-size: 0.68rem;
    }

    /* Recent Payment Item */
    .cv-pay-item {
        padding: 12px 14px;
        border-radius: 12px;
        border: 1px solid var(--cv-border);
        background: #ffffff;
        transition: border-color 0.16s ease, background-color 0.16s ease;
    }
    .cv-pay-item:hover {
        border-color: #fde68a;
        background: #fffdf5;
    }
</style>

{{-- Script ApexCharts (Convertex Palette: Teal + Warm Gold) --}}
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const fontFamily = "'Satoshi', 'Plus Jakarta Sans', sans-serif";

        var trendOptions = {
            series: [{
                name: 'Pendaftar (Baru)',
                data: @json($chart_registered)
            }, {
                name: 'Lunas (PAID)',
                data: @json($chart_paid)
            }],
            chart: {
                type: 'area',
                height: 290,
                fontFamily: fontFamily,
                toolbar: { show: false },
                zoom: { enabled: false }
            },
            colors: ['#0891b2', '#eab308'], // Convertex Teal & Warm Gold
            dataLabels: { enabled: false },
            stroke: {
                curve: 'smooth',
                width: [2.5, 2]
            },
            fill: {
                type: 'gradient',
                gradient: {
                    shadeIntensity: 1,
                    opacityFrom: 0.22,
                    opacityTo: 0.02,
                    stops: [0, 95, 100]
                }
            },
            xaxis: {
                categories: @json($chart_labels),
                axisBorder: { show: false },
                axisTicks: { show: false },
                labels: {
                    style: {
                        colors: '#5b6472',
                        fontSize: '11px',
                        fontWeight: 500
                    }
                }
            },
            yaxis: {
                labels: {
                    style: {
                        colors: '#5b6472',
                        fontSize: '11px',
                        fontWeight: 500
                    },
                    formatter: function(val) {
                        return Math.round(val) + ' Tim';
                    }
                }
            },
            grid: {
                borderColor: '#edf2f7',
                strokeDashArray: 4,
                padding: { right: 16, left: 6 }
            },
            legend: {
                position: 'top',
                horizontalAlign: 'right',
                fontWeight: 600,
                fontSize: '12px',
                labels: { colors: '#334155' },
                markers: { radius: 12 },
                itemMargin: { horizontal: 10 }
            },
            tooltip: {
                theme: 'light',
                x: { show: true },
                y: {
                    formatter: function(val) {
                        return val + ' Tim';
                    }
                }
            }
        };

        var trendChart = new ApexCharts(document.querySelector("#trendChart"), trendOptions);
        trendChart.render();

        let chartMode = 'activity';
        const dataActivity = [
            { name: 'Pendaftar (Baru)', data: @json($chart_registered) },
            { name: 'Lunas (PAID)', data: @json($chart_paid) }
        ];
        const dataIncome = [
            { name: 'Pendapatan (Rp)', data: @json($chart_income) }
        ];

        window.switchChart = function(mode) {
            if (mode === chartMode) return;
            chartMode = mode;

            const btnActivity = document.getElementById('btnShowActivity');
            const btnIncome = document.getElementById('btnShowIncome');
            const title = document.getElementById('chartTitle');
            const subTitle = document.getElementById('chartSubTitle');

            if (mode === 'activity') {
                btnActivity.classList.add('active');
                btnActivity.setAttribute('aria-pressed', 'true');
                btnIncome.classList.remove('active');
                btnIncome.setAttribute('aria-pressed', 'false');
                title.innerText = "Tren Aktivitas Turnamen";
                subTitle.innerText = "Statistik pendaftaran & pelunasan tim ({{ $active_days }} hari terpilih).";

                trendChart.updateOptions({
                    colors: ['#0891b2', '#eab308'],
                    yaxis: {
                        labels: { formatter: val => Math.round(val) + ' Tim' }
                    },
                    tooltip: {
                        y: { formatter: val => val + ' Tim' }
                    }
                });
                trendChart.updateSeries(dataActivity);
            } else {
                btnIncome.classList.add('active');
                btnIncome.setAttribute('aria-pressed', 'true');
                btnActivity.classList.remove('active');
                btnActivity.setAttribute('aria-pressed', 'false');
                title.innerText = "Tren Pendapatan Harian";
                subTitle.innerText = "Grafik nominal pembayaran lunas per hari ({{ $active_days }} hari terpilih).";

                trendChart.updateOptions({
                    colors: ['#eab308'],
                    yaxis: {
                        labels: { formatter: val => 'Rp ' + val.toLocaleString('id-ID') }
                    },
                    tooltip: {
                        y: { formatter: val => 'Rp ' + val.toLocaleString('id-ID') }
                    }
                });
                trendChart.updateSeries(dataIncome);
            }
        };

        @if($total_registered_teams > 0)
        var statusOptions = {
            series: [{{ $total_paid_teams }}, {{ $total_registered_teams - $total_paid_teams }}],
            chart: {
                type: 'donut',
                height: 260,
                fontFamily: fontFamily
            },
            labels: ['Lunas (PAID)', 'Pending'],
            colors: ['#facc15', '#0891b2'],
            legend: {
                position: 'bottom',
                fontSize: '12px',
                fontWeight: 600,
                labels: { colors: '#334155' },
                markers: { radius: 12 },
                itemMargin: { horizontal: 10, vertical: 4 }
            },
            plotOptions: {
                pie: {
                    donut: {
                        size: '74%',
                        labels: {
                            show: true,
                            total: {
                                show: true,
                                label: 'Total Tim',
                                color: '#5b6472',
                                fontSize: '12px',
                                fontWeight: 600,
                                formatter: function (w) {
                                    return w.globals.seriesTotals.reduce((a, b) => a + b, 0) + ' Tim';
                                }
                            },
                            value: {
                                color: '#111827',
                                fontSize: '20px',
                                fontWeight: 800,
                                offsetY: 4
                            }
                        }
                    }
                }
            },
            dataLabels: { enabled: false },
            stroke: { width: 0 }
        };

        var statusChart = new ApexCharts(document.querySelector("#statusChart"), statusOptions);
        statusChart.render();
        @endif

        // Season Filter
        function filterSeasonsHome() {
            const searchQuery = (document.getElementById('searchSeasonHome')?.value || '').toLowerCase();
            const selectedStatus = document.getElementById('filterStatusHome')?.value || 'ACTIVE';
            const seasonRows = document.querySelectorAll('.season-row');
            let visibleCount = 0;

            seasonRows.forEach(row => {
                const name = row.getAttribute('data-name') || '';
                const status = row.getAttribute('data-status') || '';
                const matchesSearch = name.includes(searchQuery);
                const matchesStatus = (selectedStatus === 'ALL' || status === selectedStatus);

                if (matchesSearch && matchesStatus) {
                    row.style.display = "";
                    visibleCount++;
                } else {
                    row.style.display = "none";
                }
            });

            const noResultRow = document.getElementById('noSearchResultHome');
            if (noResultRow) {
                noResultRow.classList.toggle('d-none', visibleCount !== 0);
            }
        }

        const searchInput = document.getElementById('searchSeasonHome');
        const statusSelect = document.getElementById('filterStatusHome');
        if (searchInput && statusSelect) {
            searchInput.addEventListener('input', filterSeasonsHome);
            statusSelect.addEventListener('change', filterSeasonsHome);
            filterSeasonsHome();
        }
    });
</script>

{{-- MODAL AI RECAP WINNERS --}}
<div class="modal fade" id="modalAiRecapWinners" tabindex="-1" aria-labelledby="modalAiRecapTitle" aria-hidden="true" style="z-index: 1055;">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4 text-dark">
            <div class="modal-header p-3 px-4" style="border-bottom: 1px solid var(--cv-border);">
                <h2 class="fw-bold mb-0 d-flex align-items-center gap-2" id="modalAiRecapTitle" style="font-size: 1.05rem; color: var(--cv-ink);">
                    <i class="bi bi-stars" style="color: #eab308;" aria-hidden="true"></i> AI Rangkuman &amp; Analisis Juara Season
                </h2>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Tutup dialog"></button>
            </div>
            <div class="modal-body p-4" style="max-height: 70vh; overflow-y: auto;">
                <div id="aiRecapContent" class="lh-base" role="status" aria-live="polite">
                    <div class="text-center py-5">
                        <div class="spinner-border text-warning mb-3" role="status" style="width: 2.5rem; height: 2.5rem;"></div>
                        <p class="fw-semibold mb-0" style="color: var(--cv-muted);">AI sedang mengumpulkan data pemenang dan menyusun laporan analisis...</p>
                    </div>
                </div>
            </div>
            <div class="modal-footer p-3 px-4" style="border-top: 1px solid var(--cv-border);">
                <button type="button" class="btn btn-light rounded-3 px-4 fw-semibold" style="font-size: 0.84rem;" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>
<script>
    document.getElementById('modalAiRecapWinners').addEventListener('show.bs.modal', function () {
        const contentEl = document.getElementById('aiRecapContent');
        contentEl.innerHTML = `
            <div class="text-center py-5">
                <div class="spinner-border text-warning mb-3" role="status" style="width: 2.5rem; height: 2.5rem;"></div>
                <p class="fw-semibold mb-0" style="color: var(--cv-muted);">AI sedang menganalisis data bagan turnamen dan merekap sejarah pemenang...</p>
            </div>
        `;
        fetch("{{ route('admin.ai.recap_winners') }}")
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    if (data.markdown) {
                        contentEl.innerHTML = `<div class="markdown-body" style="font-size: 0.9rem; color: var(--cv-ink);">${marked.parse(data.markdown)}</div>`;
                    } else if (data.html) {
                        contentEl.innerHTML = data.html;
                    }
                } else {
                    contentEl.innerHTML = data.html || `<div class="alert alert-danger border-0 rounded-3 mb-0"><i class="bi bi-exclamation-triangle-fill me-2"></i>Gagal memuat rekap pemenang AI.</div>`;
                }
            })
            .catch(() => {
                contentEl.innerHTML = `<div class="alert alert-danger border-0 rounded-3 mb-0"><i class="bi bi-exclamation-triangle-fill me-2"></i>Terjadi kesalahan koneksi saat memanggil AI.</div>`;
            });
    });
</script>
@endsection
