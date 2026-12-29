@extends('layouts.admin')

@section('title', 'Kelola ' . $current_season->name)

@section('content')
@php
    $total_pendaftar = $filtered_teams->count();
    $total_paid = $filtered_teams->where('status', 'PAID')->count();
    $total_pending = $total_pendaftar - $total_paid;
    $total_slot = $current_season->slot;

    $persen_paid = ($total_slot > 0) ? min(100, ($total_paid / $total_slot) * 100) : 0;
    $sisa_slot = max(0, $total_slot - $total_paid);

    $overSlots = $filtered_teams->where('status', 'FAILED')
        ->filter(function($t) {
            return in_array(strtoupper($t->status_tripay), ['PAID', 'BERHASIL', 'SUCCESS', 'SETTLEMENT']);
        });

    $name_counts = $filtered_teams->groupBy('name')->map->count();
    $wa_counts = $filtered_teams->groupBy('wa_number')->map->count();
    $duplicate_count = $filtered_teams->filter(function($t) use ($name_counts, $wa_counts) {
        return ($name_counts[$t->name] > 1 || $wa_counts[$t->wa_number] > 1);
    })->count();
@endphp

<div class="container-fluid p-0">
    {{-- Validation and Feedback --}}
    @if ($errors->any())
        <div class="cv-card p-3 mb-3" style="background: #fef2f2; border-color: #fecaca;" role="alert">
            <ul class="mb-0 ps-3 small fw-semibold" style="color: #991b1b;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    @if(session('success'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.mixin({
                toast: true, position: 'top-end', showConfirmButton: false,
                timer: 3000, timerProgressBar: true, background: '#ffffff', color: '#111827'
            }).fire({ icon: 'success', title: "{{ session('success') }}" });
        });
    </script>
    @endif
    @if(session('error'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.mixin({
                toast: true, position: 'top-end', showConfirmButton: false,
                timer: 4000, timerProgressBar: true, background: '#ffffff', color: '#111827'
            }).fire({ icon: 'error', title: "{{ session('error') }}" });
        });
    </script>
    @endif

    {{-- Breadcrumb & Header --}}
    <div class="mb-4">
        <nav aria-label="breadcrumb" class="mb-2">
            <ol class="breadcrumb mb-0" style="font-size: 0.8rem;">
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.seasons') }}" class="text-decoration-none fw-semibold" style="color: var(--cv-muted);">Daftar Season</a>
                </li>
                <li class="breadcrumb-item active fw-semibold" style="color: var(--cv-ink);" aria-current="page">{{ $current_season->name }}</li>
            </ol>
        </nav>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1 class="fw-bold mb-1" style="font-size: 1.6rem; letter-spacing: -0.025em; color: var(--cv-ink);">
                    {{ $current_season->name }}
                </h1>
                <p class="mb-0" style="font-size: 0.875rem; color: var(--cv-muted);">
                    Kelola peserta, verifikasi pembayaran, bracket, dan koordinasi WA.
                </p>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2">
                {{-- Primary: Kelola Bracket --}}
                <a href="{{ route('admin.season.bracket', $current_season->id) }}"
                   class="btn btn-sm fw-bold rounded-3 px-3 d-inline-flex align-items-center gap-2"
                   style="height: 38px; background: var(--cv-yellow); color: var(--cv-ink); border: 1px solid #eab308; font-size: 0.82rem;">
                    <i class="bi bi-diagram-3" aria-hidden="true"></i>
                    <span>Kelola Bracket</span>
                </a>

                {{-- Secondary: Solo Matchmaker --}}
                <a href="{{ route('admin.solo.matchmaker', $current_season->id) }}"
                   class="btn btn-sm fw-semibold rounded-3 px-3 d-inline-flex align-items-center gap-2 ds-btn-secondary">
                    <i class="bi bi-people" aria-hidden="true"></i>
                    <span>Solo Matchmaker</span>
                </a>

                {{-- Secondary: Bulk Add --}}
                <button type="button"
                        class="btn btn-sm fw-semibold rounded-3 px-3 d-inline-flex align-items-center gap-2 ds-btn-secondary"
                        data-bs-toggle="modal"
                        data-bs-target="#modalBulk">
                    <i class="bi bi-stack" aria-hidden="true"></i>
                    <span>Bulk Add</span>
                </button>

                {{-- Overflow Menu: Format WA, Sertifikat, Reset Data --}}
                <div class="dropdown">
                    <button type="button"
                            class="btn btn-sm fw-semibold rounded-3 px-3 d-inline-flex align-items-center gap-1 ds-btn-secondary"
                            data-bs-toggle="dropdown"
                            aria-expanded="false"
                            aria-label="Menu aksi lainnya">
                        <span>Lainnya</span>
                        <i class="bi bi-chevron-down" style="font-size: 0.72rem;" aria-hidden="true"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm rounded-3 p-1" style="border-color: var(--cv-border); font-size: 0.84rem; min-width: 190px;">
                        <li>
                            <button type="button" class="dropdown-item rounded-2 py-2 fw-medium d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#modalExportWA">
                                <i class="bi bi-whatsapp" style="color: #16a34a;" aria-hidden="true"></i>
                                <span>Format WA</span>
                            </button>
                        </li>
                        <li>
                            <a class="dropdown-item rounded-2 py-2 fw-medium d-flex align-items-center gap-2" href="{{ route('admin.season.certificate', $current_season->id) }}">
                                <i class="bi bi-file-earmark-pdf" aria-hidden="true"></i>
                                <span>Cetak Sertifikat</span>
                            </a>
                        </li>
                        <li><hr class="dropdown-divider my-1"></li>
                        <li>
                            <a class="dropdown-item rounded-2 py-2 fw-medium text-danger d-flex align-items-center gap-2"
                               href="{{ route('admin.team.deleteAll', $current_season->id) }}"
                               onclick="return confirm('PERINGATAN! Semua data tim di season ini akan dihapus permanen. Lanjutkan?')">
                                <i class="bi bi-trash3" aria-hidden="true"></i>
                                <span>Reset Data Tim</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    {{-- Bulk Delete Hidden Form --}}
    <form id="formBulkDelete" action="{{ route('admin.team.bulkDelete') }}" method="POST">
        @csrf
        <input type="hidden" name="team_ids" id="selectedIds">
    </form>

    {{-- Over-Slot Alert (Critical Feature Preserved) --}}
    @if($overSlots->count() > 0)
    <div class="cv-card p-3 mb-4 d-flex flex-wrap justify-content-between align-items-center gap-3"
         style="background: #fffbeb; border-color: #fde68a;" role="alert">
        <div class="d-flex align-items-center gap-3">
            <span class="d-inline-flex align-items-center justify-content-center rounded-3 flex-shrink-0"
                  style="width: 40px; height: 40px; background: #fef3c7; color: #b45309;">
                <i class="bi bi-exclamation-triangle-fill fs-5" aria-hidden="true"></i>
            </span>
            <div>
                <div class="fw-bold" style="font-size: 0.9rem; color: var(--cv-ink);">Ada Pembayaran Over-Slot</div>
                <p class="mb-0" style="font-size: 0.8rem; color: #78350f;">
                    <strong>{{ $overSlots->count() }} tim</strong> sudah membayar sukses tetapi gagal masuk karena slot penuh.
                </p>
            </div>
        </div>
        <button type="button"
                class="btn btn-sm fw-bold rounded-3 px-3"
                style="height: 36px; background: #f59e0b; color: #fff; font-size: 0.8rem;"
                data-bs-toggle="modal"
                data-bs-target="#modalOverSlot">
            Lihat Tim Over-Slot
        </button>
    </div>
    @endif

    {{-- 2 KPI Cards (Convertex Style) --}}
    <section class="row g-3 mb-4" aria-label="Ringkasan slot dan keuangan season">
        {{-- Card 1: Tim Lunas / Slot --}}
        <div class="col-12 col-lg-6">
            <article class="cv-card p-4 h-100 d-flex flex-column">
                <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                    <div>
                        <div class="ds-kpi-label mb-1">Tim Lunas / Slot</div>
                        <div class="d-flex align-items-baseline gap-2">
                            <span class="fw-bold tabular-nums" style="font-size: 1.75rem; letter-spacing: -0.025em; color: var(--cv-ink);">
                                {{ $total_paid }}
                            </span>
                            <span class="tabular-nums" style="font-size: 0.95rem; color: var(--cv-muted);">/ {{ $total_slot }} slot</span>
                        </div>
                    </div>
                    <span class="ds-icon-chip" aria-hidden="true">
                        <i class="bi bi-shield-check"></i>
                    </span>
                </div>

                <div class="ds-progress mb-3" role="progressbar" aria-valuenow="{{ round($persen_paid) }}" aria-valuemin="0" aria-valuemax="100" aria-label="Progress slot lunas">
                    <div class="ds-progress-bar" style="width: {{ $persen_paid }}%; background: {{ $persen_paid >= 90 ? '#dc2626' : '#eab308' }};"></div>
                </div>

                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-auto" style="font-size: 0.8rem;">
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <span class="ds-pill paid tabular-nums">{{ $total_paid }} Lunas</span>
                        <span class="ds-pill pending tabular-nums">{{ $total_pending }} Pending</span>
                    </div>
                    <span class="fw-semibold tabular-nums" style="color: {{ $sisa_slot <= 5 ? '#dc2626' : 'var(--cv-muted)' }};">
                        Sisa {{ $sisa_slot }} slot
                    </span>
                </div>
            </article>
        </div>

        {{-- Card 2: Pendapatan Bersih --}}
        <div class="col-12 col-lg-6">
            <article class="cv-card p-4 h-100 d-flex flex-column">
                <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                    <div>
                        <div class="ds-kpi-label mb-1">Pendapatan Bersih</div>
                        <div class="fw-bold tabular-nums" style="font-size: 1.75rem; letter-spacing: -0.025em; color: {{ $net_income >= 0 ? 'var(--cv-ink)' : '#dc2626' }};">
                            Rp {{ number_format($net_income, 0, ',', '.') }}
                        </div>
                    </div>
                    <span class="ds-icon-chip" aria-hidden="true">
                        <i class="bi bi-wallet2"></i>
                    </span>
                </div>

                <div class="row g-2 py-2 mb-2" style="border-top: 1px solid var(--cv-border); border-bottom: 1px solid var(--cv-border); font-size: 0.78rem;">
                    <div class="col-4">
                        <span class="d-block" style="color: var(--cv-muted);">Registrasi</span>
                        <strong class="tabular-nums" style="color: var(--cv-ink);">Rp {{ number_format($total_income, 0, ',', '.') }}</strong>
                    </div>
                    <div class="col-4">
                        <span class="d-block" style="color: var(--cv-muted);">Pemasukan Lain</span>
                        <strong class="tabular-nums" style="color: #047857;">+Rp {{ number_format($additional_income, 0, ',', '.') }}</strong>
                    </div>
                    <div class="col-4">
                        <span class="d-block" style="color: var(--cv-muted);">Pengeluaran</span>
                        <strong class="tabular-nums" style="color: #dc2626;">-Rp {{ number_format($total_expense, 0, ',', '.') }}</strong>
                    </div>
                </div>

                <div class="d-flex justify-content-end mt-auto pt-1">
                    <a href="{{ route('admin.season.finance.index', $current_season->id) }}"
                       class="fw-bold text-decoration-none d-inline-flex align-items-center gap-1"
                       style="font-size: 0.8rem; color: var(--cv-ink);">
                        <span>Rincian Keuangan</span>
                        <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>
            </article>
        </div>
    </section>

    {{-- Participants Table Card --}}
    <section class="cv-card overflow-hidden" aria-label="Daftar peserta season">
        {{-- Table Toolbar --}}
        <div class="p-3 p-md-4" style="border-bottom: 1px solid var(--cv-border);">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                {{-- Quick Status / Duplicate Chips --}}
                <div class="ds-segmented" role="group" aria-label="Filter cepat status peserta">
                    <button type="button" class="ds-seg-btn active" data-quick="all" onclick="setQuickFilter('all')" aria-pressed="true">
                        Semua <span class="ms-1 tabular-nums opacity-75">{{ $total_pendaftar }}</span>
                    </button>
                    <button type="button" class="ds-seg-btn" data-quick="PAID" onclick="setQuickFilter('PAID')" aria-pressed="false">
                        Lunas <span class="ms-1 tabular-nums opacity-75">{{ $total_paid }}</span>
                    </button>
                    <button type="button" class="ds-seg-btn" data-quick="PENDING" onclick="setQuickFilter('PENDING')" aria-pressed="false">
                        Pending <span class="ms-1 tabular-nums opacity-75">{{ $total_pending }}</span>
                    </button>
                    <button type="button" class="ds-seg-btn" data-quick="duplicate" onclick="setQuickFilter('duplicate')" aria-pressed="false">
                        Duplikat <span class="ms-1 tabular-nums {{ $duplicate_count > 0 ? 'text-danger fw-bold' : 'opacity-75' }}">{{ $duplicate_count }}</span>
                    </button>
                </div>

                <span class="tabular-nums" style="font-size: 0.78rem; color: var(--cv-muted);" id="tableMetaInfo">
                    Menampilkan <strong style="color: var(--cv-ink);">{{ $total_pendaftar }}</strong> pendaftar
                </span>
            </div>

            <div class="row g-2 align-items-center">
                <div class="col-12 col-md-8">
                    <div class="ds-search">
                        <label for="searchTable" class="visually-hidden">Cari nama tim, nomor WA, atau ID TRX</label>
                        <i class="bi bi-search" aria-hidden="true"></i>
                        <input type="search" id="searchTable" placeholder="Cari nama tim, nomor WA, atau ID TRX..." autocomplete="off">
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <label for="filterPayType" class="visually-hidden">Filter jalur pembayaran</label>
                    <select id="filterPayType" class="form-select ds-select">
                        <option value="all">Semua Jalur Bayar</option>
                        <option value="tripay">TriPay QRIS</option>
                        <option value="ipaymu">iPaymu QRIS</option>
                        <option value="manual">Manual QRIS</option>
                        <option value="solo">Solo Player</option>
                        <option value="admin">Admin / Bulk</option>
                    </select>
                </div>
            </div>
        </div>

        {{-- Table --}}
        <div class="table-responsive" style="max-height: 640px; overflow-y: auto;">
            <table class="table align-middle mb-0 ds-table">
                <thead>
                    <tr>
                        <th scope="col" style="width: 42px;">
                            <input type="checkbox" class="form-check-input" id="checkAll" aria-label="Pilih semua tim yang tampil">
                        </th>
                        <th scope="col" style="width: 44px;">#</th>
                        <th scope="col">Waktu Daftar</th>
                        <th scope="col">ID TRX</th>
                        <th scope="col">Nama Tim</th>
                        <th scope="col">WhatsApp</th>
                        <th scope="col">Status</th>
                        <th scope="col" class="text-end" style="width: 100px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($filtered_teams as $index => $team)
                    @php
                        $is_duplicate = ($name_counts[$team->name] > 1 || $wa_counts[$team->wa_number] > 1);

                        $payType = 'other';
                        $isIpaymu = str_contains($team->payment_method ?? '', 'qrserver') || str_contains($team->payment_method ?? '', 'ipaymu') || $team->payment_method === 'IPAYMU_QRIS';

                        if ($team->is_solo_team) {
                            $payType = 'solo';
                        } elseif (str_starts_with(strtolower($team->name), 'ymd')) {
                            $payType = 'ymd_slot';
                        } elseif (!empty($team->tripay_reference) && ($team->payment_method ?? '') !== 'GOPAY_QRIS' && !$isIpaymu) {
                            $payType = 'tripay';
                        } elseif ($isIpaymu) {
                            $payType = 'ipaymu';
                        } elseif (($team->payment_method ?? '') === 'GOPAY_QRIS') {
                            $payType = 'manual';
                        } elseif (empty($team->tripay_reference) && ($team->payment_method ?? '') !== 'GOPAY_QRIS' && !$isIpaymu) {
                            $payType = 'admin';
                        }

                        $wa = preg_replace('/[^0-9]/', '', $team->wa_number);
                        $wa_link = str_starts_with($wa, '0') ? '62' . substr($wa, 1) : (str_starts_with($wa, '8') ? '62' . $wa : $wa);
                    @endphp
                    <tr class="team-row {{ $is_duplicate ? 'is-duplicate' : '' }}"
                        data-pay-type="{{ $payType }}"
                        data-status="{{ $team->status }}">
                        <td>
                            <input type="checkbox" class="form-check-input team-checkbox" value="{{ $team->id }}" aria-label="Pilih {{ $team->name }}">
                        </td>
                        <td class="tabular-nums row-index" style="color: var(--cv-muted); font-size: 0.8rem;">{{ $index + 1 }}</td>
                        <td style="white-space: nowrap;">
                            <div class="fw-semibold tabular-nums" style="font-size: 0.82rem; color: var(--cv-ink);">{{ date('d M', strtotime($team->created_at)) }}</div>
                            <div class="tabular-nums" style="font-size: 0.72rem; color: var(--cv-muted);">{{ date('H:i', strtotime($team->created_at)) }} WIB</div>
                        </td>
                        <td class="tabular-nums fw-semibold" style="font-size: 0.8rem; color: #0891b2; white-space: nowrap;">
                            #{{ $team->trx_id }}
                        </td>
                        <td>
                            <div class="d-flex flex-wrap align-items-center gap-1">
                                <span class="fw-bold" style="color: var(--cv-ink); font-size: 0.86rem;">{{ $team->name }}</span>
                                @if($name_counts[$team->name] > 1)
                                    <span class="ds-pill dup">Duplikat</span>
                                @endif
                            </div>
                        </td>
                        <td>
                            <div class="d-flex flex-wrap align-items-center gap-2">
                                <span class="tabular-nums fw-medium" style="font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: 0.8rem; color: var(--cv-ink-soft);">
                                    {{ $team->wa_number }}
                                </span>

                                <a href="https://wa.me/{{ $wa_link }}"
                                   target="_blank"
                                   rel="noopener"
                                   class="ds-wa-btn"
                                   title="Chat WhatsApp"
                                   aria-label="Chat WhatsApp {{ $team->name }}">
                                    <i class="bi bi-whatsapp" aria-hidden="true"></i>
                                </a>

                                @if($team->is_loyal)
                                    <span class="ds-pill loyal"
                                          data-bs-toggle="tooltip"
                                          data-bs-html="true"
                                          title="<strong>Pernah ikut di:</strong><br>@foreach($team->history as $h)• {{ $h->season->name }} <i>({{ $h->name }})</i><br>@endforeach">
                                        <i class="bi bi-star-fill" style="font-size: 0.6rem;" aria-hidden="true"></i>
                                        {{ $team->history->count() }}x
                                    </span>
                                @endif

                                @if($wa_counts[$team->wa_number] > 1)
                                    <span class="ds-pill dup">WA ganda</span>
                                @endif
                            </div>
                        </td>
                        <td>
                            <span class="ds-pill {{ $team->status == 'PAID' ? 'paid' : 'pending' }}">
                                {{ $team->status == 'PAID' ? 'Lunas' : 'Pending' }}
                            </span>
                        </td>
                        <td class="text-end" style="white-space: nowrap;">
                            <button type="button"
                                    class="btn ds-icon-btn"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalEdit{{ $team->id }}"
                                    aria-label="Edit {{ $team->name }}"
                                    title="Edit">
                                <i class="bi bi-pencil-square" aria-hidden="true"></i>
                            </button>
                            <a href="{{ route('admin.team.delete', $team->id) }}"
                               class="btn ds-icon-btn text-danger ms-1"
                               onclick="return confirm('Yakin mau hapus tim {{ $team->name }}?')"
                               aria-label="Hapus {{ $team->name }}"
                               title="Hapus">
                                <i class="bi bi-trash3" aria-hidden="true"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5" style="color: var(--cv-muted); font-size: 0.86rem;">
                            Belum ada peserta terdaftar di season ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>

{{-- Floating Action Bar for Bulk Delete --}}
<div id="floatingActionBar" class="fixed-bottom d-none justify-content-center mb-4" style="z-index: 1040;">
    <div class="d-flex align-items-center gap-3 px-4 py-2 rounded-4 shadow-lg" style="background: var(--cv-ink); color: #fff; border: 1px solid rgba(255,255,255,0.12);">
        <span class="tabular-nums" style="font-size: 0.84rem; color: #cbd5e1;">
            <strong id="countSelectedFloat" style="color: var(--cv-yellow);">0</strong> tim terpilih
        </span>
        <button type="button" class="btn btn-sm btn-danger fw-bold rounded-3 px-3 d-inline-flex align-items-center gap-1" onclick="bulkDelete()">
            <i class="bi bi-trash3" aria-hidden="true"></i> Hapus Terpilih
        </button>
        <button type="button" class="btn btn-sm rounded-3 px-2" style="color: #cbd5e1;" onclick="deselectAll()">
            Batal
        </button>
    </div>
</div>

{{-- TEAM EDIT MODALS --}}
@foreach($filtered_teams as $team)
<div class="modal fade" id="modalEdit{{ $team->id }}" tabindex="-1" aria-labelledby="editTeamLabel{{ $team->id }}" aria-hidden="true" style="z-index: 1065;">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header px-4 py-3" style="border-bottom: 1px solid var(--cv-border);">
                <h2 class="fw-bold mb-0" id="editTeamLabel{{ $team->id }}" style="font-size: 1rem; color: var(--cv-ink);">Edit Tim: {{ $team->name }}</h2>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Tutup dialog"></button>
            </div>
            <form action="{{ route('admin.team.update', $team->id) }}" method="POST">
                @csrf
                <div class="modal-body p-4 text-start">
                    <div class="mb-3">
                        <label class="ds-form-label" for="teamName{{ $team->id }}">Nama Tim</label>
                        <input type="text" id="teamName{{ $team->id }}" name="name" class="form-control ds-input" value="{{ $team->name }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="ds-form-label" for="teamWa{{ $team->id }}">Nomor WhatsApp</label>
                        <input type="text" id="teamWa{{ $team->id }}" name="wa_number" class="form-control ds-input tabular-nums" value="{{ $team->wa_number }}" required>
                    </div>
                    <div class="mb-0">
                        <label class="ds-form-label" for="teamStatus{{ $team->id }}">Status Pembayaran</label>
                        <select id="teamStatus{{ $team->id }}" name="status" class="form-select ds-input">
                            <option value="PENDING" {{ $team->status == 'PENDING' ? 'selected' : '' }}>Pending</option>
                            <option value="PAID" {{ $team->status == 'PAID' ? 'selected' : '' }}>Lunas (PAID)</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer px-4 py-3" style="border-top: 1px solid var(--cv-border);">
                    <button type="button" class="btn btn-sm fw-semibold rounded-3 px-3 ds-btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm fw-bold rounded-3 px-3" style="height: 36px; background: var(--cv-yellow); color: var(--cv-ink); border: 1px solid #eab308;">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

{{-- BULK IMPORT MODAL --}}
<div class="modal fade" id="modalBulk" tabindex="-1" aria-labelledby="bulkModalLabel" aria-hidden="true" style="z-index: 1055;">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header px-4 py-3" style="border-bottom: 1px solid var(--cv-border);">
                <h2 class="fw-bold mb-0" id="bulkModalLabel" style="font-size: 1rem; color: var(--cv-ink);">Import Data (Bulk Add)</h2>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Tutup dialog"></button>
            </div>
            <form action="{{ route('admin.bulk.store', $current_season->id) }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="rounded-3 p-3 mb-3 small" style="background: #f0f9ff; border: 1px solid #bae6fd; color: #0c4a6e;">
                        <strong>Format:</strong> Nama Tim [Spasi atau Tab] Nomor WA. Satu baris per tim.
                    </div>
                    <textarea name="bulk_data" class="form-control ds-input p-3" rows="10" placeholder="Contoh:&#10;GARUDA TEAM 081234567890&#10;ELANG ESPORT 089988776655" required style="font-family: ui-monospace, SFMono-Regular, Menlo, monospace;"></textarea>
                </div>
                <div class="modal-footer px-4 py-3" style="border-top: 1px solid var(--cv-border);">
                    <button type="button" class="btn btn-sm fw-semibold rounded-3 px-3 ds-btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm fw-bold rounded-3 px-3" style="height: 36px; background: var(--cv-ink); color: #fff;">Proses &amp; Tambahkan</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- EXPORT WA MODAL (Exact Broadcast Text Preserved) --}}
<div class="modal fade" id="modalExportWA" tabindex="-1" aria-labelledby="exportWaLabel" aria-hidden="true" style="z-index: 1055;">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header px-4 py-3" style="border-bottom: 1px solid var(--cv-border);">
                <h2 class="fw-bold mb-0 d-flex align-items-center gap-2" id="exportWaLabel" style="font-size: 1rem; color: var(--cv-ink);">
                    <i class="bi bi-whatsapp" style="color: #16a34a;" aria-hidden="true"></i> Format Salin WA
                </h2>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Tutup dialog"></button>
            </div>
            <div class="modal-body p-4" style="background: #f8fafc;">
                <p class="small mb-2" style="color: var(--cv-muted);">Salin daftar nomor WA di bawah untuk broadcast grup koordinasi:</p>
                <textarea id="textPengumuman" class="form-control ds-input p-3" rows="12" readonly
                    style="font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: 13px; resize: none; background: #fff; line-height: 1.5;">📢 PENGUMUMAN NOMOR WHATSAPP PERWAKILAN TIM

Berikut adalah daftar nomor WhatsApp perwakilan setiap tim.
Tim yang berada di bracket atas wajib membuat room dan mengundang tim lawan.

@forelse($paid_teams as $key => $team)
{{ $team->name }} --- {{ $team->wa_number }}
@if(($key + 1) % 10 == 0)

@endif
@empty
(Belum ada tim dengan status PAID)
@endforelse</textarea>
            </div>
            <div class="modal-footer px-4 py-3" style="border-top: 1px solid var(--cv-border);">
                <button type="button" class="btn fw-bold rounded-3 w-100 py-2" style="background: #16a34a; color: #fff; font-size: 0.85rem;" onclick="copyToClipboard('textPengumuman')">
                    <i class="bi bi-clipboard-check me-2" aria-hidden="true"></i>Salin Teks Sekarang
                </button>
            </div>
        </div>
    </div>
</div>

{{-- EXPORT BRACKET MODAL (Preserved) --}}
<div class="modal fade" id="modalExportBracket" tabindex="-1" aria-labelledby="exportBracketLabel" aria-hidden="true" style="z-index: 1055;">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header px-4 py-3" style="border-bottom: 1px solid var(--cv-border);">
                <h2 class="fw-bold mb-0" id="exportBracketLabel" style="font-size: 1rem; color: var(--cv-ink);">List Bracket {{ $current_season->name }}</h2>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Tutup dialog"></button>
            </div>
            <div class="modal-body p-4" style="background: #f8fafc;">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="small fw-semibold" style="color: var(--cv-muted);">Format: Per Baris</span>
                    <span class="ds-pill paid tabular-nums">{{ $paid_teams->count() }} tim</span>
                </div>
                <textarea id="textBracketOnly" class="form-control ds-input p-3 fw-semibold" rows="12" readonly
                    style="font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: 13px; background: #fff; resize: none;">@foreach($paid_teams as $team){{ $team->name }}&#10;@endforeach</textarea>
            </div>
            <div class="modal-footer px-4 py-3" style="border-top: 1px solid var(--cv-border);">
                <button type="button" class="btn fw-bold rounded-3 w-100 py-2" style="background: var(--cv-yellow); color: var(--cv-ink); border: 1px solid #eab308; font-size: 0.85rem;" onclick="copyToClipboard('textBracketOnly')">
                    <i class="bi bi-clipboard-check me-2" aria-hidden="true"></i>Salin List Nama Tim
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Modal Over-Slot --}}
@if($overSlots->count() > 0)
<div class="modal fade" id="modalOverSlot" tabindex="-1" aria-labelledby="overSlotLabel" aria-hidden="true" style="z-index: 1060;">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header px-4 py-3" style="border-bottom: 1px solid #fecaca; background: #fef2f2;">
                <h2 class="fw-bold mb-0 d-flex align-items-center gap-2" id="overSlotLabel" style="font-size: 1rem; color: #991b1b;">
                    <i class="bi bi-exclamation-triangle-fill" aria-hidden="true"></i> Laporan Pembayaran Over-Slot
                </h2>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Tutup dialog"></button>
            </div>
            <div class="modal-body p-4">
                <p class="small mb-3" style="color: var(--cv-muted);">
                    Tim di bawah ini sudah membayar sukses di payment gateway, tetapi slot sudah penuh sebelum terverifikasi. Hubungi untuk refund manual.
                </p>
                <div class="table-responsive rounded-3 border" style="border-color: var(--cv-border) !important;">
                    <table class="table align-middle mb-0 ds-table">
                        <thead>
                            <tr>
                                <th>Nama Tim</th>
                                <th>WhatsApp</th>
                                <th>Metode</th>
                                <th>TRX ID</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($overSlots as $osTeam)
                            <tr>
                                <td class="fw-bold" style="color: var(--cv-ink);">{{ $osTeam->name }}</td>
                                <td>
                                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $osTeam->wa_number) }}" target="_blank" rel="noopener" class="text-decoration-none fw-semibold tabular-nums" style="color: #16a34a; font-size: 0.8rem;">
                                        <i class="bi bi-whatsapp me-1" aria-hidden="true"></i>{{ $osTeam->wa_number }}
                                    </a>
                                </td>
                                <td>
                                    <span class="ds-pill" style="background: #f1f5f9; color: #475569;">
                                        {{ str_contains($osTeam->payment_method ?? '', 'http') ? 'iPaymu' : ($osTeam->payment_method ?? 'TriPay') }}
                                    </span>
                                </td>
                                <td class="tabular-nums fw-bold text-danger">{{ $osTeam->trx_id }}</td>
                                <td class="text-end">
                                    <a href="{{ route('admin.team.delete', $osTeam->id) }}" class="btn btn-sm btn-danger rounded-3 px-2 py-1" onclick="return confirm('Hapus tim over-slot ini dari daftar?')">
                                        Hapus
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer px-4 py-3" style="border-top: 1px solid var(--cv-border);">
                <button type="button" class="btn btn-sm fw-semibold rounded-3 px-3 ds-btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endif

<style>
    .cv-card {
        background: var(--cv-surface);
        border: 1px solid var(--cv-border);
        border-radius: 16px;
        box-shadow: var(--cv-shadow-sm);
    }
    .ds-btn-secondary {
        height: 38px;
        background: #fff;
        color: var(--cv-ink);
        border: 1px solid var(--cv-border-strong);
        font-size: 0.82rem;
        transition: background-color 0.16s ease, border-color 0.16s ease;
    }
    .ds-btn-secondary:hover {
        background: #f8fafc;
        color: var(--cv-ink);
    }
    .ds-kpi-label {
        font-size: 0.8rem;
        font-weight: 600;
        color: var(--cv-muted);
    }
    .ds-icon-chip {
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
    .ds-progress {
        height: 8px;
        border-radius: 999px;
        background: #edf2f7;
        overflow: hidden;
    }
    .ds-progress-bar {
        height: 100%;
        border-radius: 999px;
        transition: width 0.3s ease;
    }
    .ds-pill {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 9px;
        border-radius: 999px;
        font-size: 0.72rem;
        font-weight: 700;
        white-space: nowrap;
    }
    .ds-pill.paid {
        background: #ecfdf5;
        color: #047857;
    }
    .ds-pill.pending {
        background: var(--cv-yellow-soft);
        color: var(--cv-yellow-ink);
    }
    .ds-pill.dup {
        background: #fef2f2;
        color: #b91c1c;
    }
    .ds-pill.loyal {
        background: #eff6ff;
        color: #1d4ed8;
        cursor: help;
    }
    .ds-segmented {
        display: inline-flex;
        flex-wrap: wrap;
        padding: 3px;
        background: #f1f5f9;
        border: 1px solid var(--cv-border);
        border-radius: 10px;
        gap: 2px;
    }
    .ds-seg-btn {
        border: 0;
        background: transparent;
        color: var(--cv-muted);
        font-size: 0.78rem;
        font-weight: 600;
        padding: 5px 11px;
        border-radius: 7px;
        transition: background-color 0.16s ease, color 0.16s ease;
    }
    .ds-seg-btn.active {
        background: #fff;
        color: var(--cv-ink);
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.08);
    }
    .ds-search {
        position: relative;
        display: flex;
        align-items: center;
    }
    .ds-search i {
        position: absolute;
        left: 12px;
        color: var(--cv-muted);
        font-size: 0.85rem;
        pointer-events: none;
    }
    .ds-search input {
        width: 100%;
        height: 38px;
        padding: 0 12px 0 34px;
        background: #f8fafc;
        border: 1px solid var(--cv-border);
        border-radius: 10px;
        font-size: 0.84rem;
        color: var(--cv-ink);
    }
    .ds-search input:focus {
        background: #fff;
        border-color: var(--cv-ink);
        outline: none;
        box-shadow: 0 0 0 3px rgba(250, 204, 21, 0.35);
    }
    .ds-select, .ds-input {
        font-size: 0.84rem;
        border-radius: 10px;
        border: 1px solid var(--cv-border);
        background-color: #f8fafc;
        color: var(--cv-ink);
    }
    .ds-select {
        height: 38px;
    }
    .ds-select:focus, .ds-input:focus {
        background-color: #fff;
        border-color: var(--cv-ink);
        box-shadow: 0 0 0 3px rgba(250, 204, 21, 0.35);
    }
    .ds-table thead th {
        position: sticky;
        top: 0;
        z-index: 2;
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
    .ds-table tbody td {
        padding: 10px 14px;
        border-bottom: 1px solid var(--cv-border);
        font-size: 0.84rem;
    }
    .ds-table tbody tr:last-child td {
        border-bottom: 0;
    }
    .ds-table tbody tr:hover {
        background: #fafafa;
    }
    .ds-table tbody tr.is-duplicate {
        background: rgba(239, 68, 68, 0.03);
        box-shadow: inset 3px 0 0 #ef4444;
    }
    .ds-wa-btn {
        width: 24px;
        height: 24px;
        border-radius: 999px;
        background: #ecfdf5;
        color: #16a34a;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.75rem;
        text-decoration: none;
        transition: background-color 0.16s ease, color 0.16s ease;
    }
    .ds-wa-btn:hover {
        background: #16a34a;
        color: #fff;
    }
    .ds-icon-btn {
        width: 30px;
        height: 30px;
        padding: 0;
        border-radius: 8px;
        background: transparent;
        border: 1px solid transparent;
        color: var(--cv-muted);
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .ds-icon-btn:hover {
        background: #f1f5f9;
        color: var(--cv-ink);
    }
    .ds-form-label {
        display: block;
        font-size: 0.76rem;
        font-weight: 700;
        color: var(--cv-ink-soft);
        margin-bottom: 5px;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => {
            new bootstrap.Tooltip(el);
        });
    });

    const checkAll = document.getElementById('checkAll');
    const checkboxes = document.querySelectorAll('.team-checkbox');
    const floatingActionBar = document.getElementById('floatingActionBar');
    const countSelectedFloat = document.getElementById('countSelectedFloat');
    let quickFilter = 'all';

    function setQuickFilter(mode) {
        quickFilter = mode;
        document.querySelectorAll('.ds-seg-btn').forEach(btn => {
            const active = btn.getAttribute('data-quick') === mode;
            btn.classList.toggle('active', active);
            btn.setAttribute('aria-pressed', String(active));
        });
        filterTable();
    }

    function updateFloatingActionBar() {
        const checkedCount = document.querySelectorAll('.team-checkbox:checked').length;
        floatingActionBar.classList.toggle('d-none', checkedCount === 0);
        floatingActionBar.classList.toggle('d-flex', checkedCount > 0);
        if (countSelectedFloat) countSelectedFloat.innerText = checkedCount;
    }

    function deselectAll() {
        checkboxes.forEach(cb => cb.checked = false);
        if (checkAll) checkAll.checked = false;
        updateFloatingActionBar();
    }

    if (checkAll) {
        checkAll.addEventListener('change', function() {
            checkboxes.forEach(cb => {
                const row = cb.closest('tr');
                if (row.style.display !== 'none') cb.checked = this.checked;
            });
            updateFloatingActionBar();
        });
    }

    checkboxes.forEach(cb => cb.addEventListener('change', updateFloatingActionBar));

    function bulkDelete() {
        const selectedIds = Array.from(document.querySelectorAll('.team-checkbox:checked')).map(cb => cb.value);
        Swal.fire({
            title: 'Hapus Tim?',
            text: `Yakin ingin menghapus ${selectedIds.length} tim terpilih?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('selectedIds').value = JSON.stringify(selectedIds);
                document.getElementById('formBulkDelete').submit();
            }
        });
    }

    function filterTable() {
        const textFilter = document.getElementById('searchTable').value.toLowerCase();
        const typeFilter = document.getElementById('filterPayType').value;
        const rows = document.querySelectorAll('.team-row');
        let visibleCount = 0;

        rows.forEach(row => {
            const text = row.innerText.toLowerCase();
            const rowType = row.getAttribute('data-pay-type');
            const rowStatus = row.getAttribute('data-status');

            const matchesText = text.includes(textFilter);
            const matchesType = (typeFilter === 'all' || (rowType === typeFilter && rowStatus === 'PAID'));
            const matchesQuick = (quickFilter === 'all')
                || (quickFilter === 'duplicate' && row.classList.contains('is-duplicate'))
                || (quickFilter === rowStatus);

            if (matchesText && matchesType && matchesQuick) {
                row.style.display = "";
                visibleCount++;
                const indexTd = row.querySelector('.row-index');
                if (indexTd) indexTd.innerText = visibleCount;
            } else {
                row.style.display = "none";
            }
        });

        document.getElementById('tableMetaInfo').innerHTML =
            `Menampilkan <strong style="color: var(--cv-ink);">${visibleCount}</strong> dari <strong>${rows.length}</strong> pendaftar`;
        updateFloatingActionBar();
    }

    document.getElementById('searchTable').addEventListener('input', filterTable);
    document.getElementById('filterPayType').addEventListener('change', filterTable);

    function copyToClipboard(elementId) {
        const copyText = document.getElementById(elementId);
        copyText.select();
        copyText.setSelectionRange(0, 99999);
        navigator.clipboard.writeText(copyText.value).then(() => {
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: 'Teks berhasil disalin',
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true
            });
        });
    }
</script>
@endsection
