@extends('layouts.admin')

@section('title', 'Laporan Skor - ' . $season->name)

@section('content')
@php
    $countAll = $reports->count();
    $countPending = $reports->where('status', 'PENDING')->count();
    $countApproved = $reports->where('status', 'APPROVED')->count();
    $countRejected = $reports->where('status', 'REJECTED')->count();
@endphp

<div class="container-fluid p-0">
    {{-- Breadcrumb & Header --}}
    <div class="mb-4">
        <nav aria-label="breadcrumb" class="mb-2">
            <ol class="breadcrumb mb-0" style="font-size: 0.8rem;">
                <li class="breadcrumb-item"><a href="{{ route('admin.seasons') }}" class="text-decoration-none fw-semibold" style="color: var(--cv-muted);">Daftar Season</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard', $season->id) }}" class="text-decoration-none fw-semibold" style="color: var(--cv-muted);">{{ $season->name }}</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.season.bracket', $season->id) }}" class="text-decoration-none fw-semibold" style="color: var(--cv-muted);">Bracket</a></li>
                <li class="breadcrumb-item active fw-semibold" style="color: var(--cv-ink);" aria-current="page">Laporan Skor</li>
            </ol>
        </nav>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1 class="fw-bold mb-1" style="font-size: 1.6rem; letter-spacing: -0.025em; color: var(--cv-ink);">
                    Laporan Skor
                </h1>
                <p class="mb-0" style="font-size: 0.875rem; color: var(--cv-muted);">
                    Verifikasi hasil tanding dan bukti screenshot untuk {{ $season->name }}.
                </p>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('admin.season.bracket', $season->id) }}"
                   class="btn btn-sm fw-semibold rounded-3 px-3 d-inline-flex align-items-center gap-2 mr-btn-secondary">
                    <i class="bi bi-arrow-left" aria-hidden="true"></i>
                    <span>Kelola Bagan</span>
                </a>

                @if($countAll > 0)
                    <form action="{{ route('admin.season.match-reports.clear-all', $season->id) }}" method="POST" onsubmit="return confirm('PERINGATAN! Ini akan menghapus semua data laporan tanding beserta berkas bukti screenshot fisik di server untuk menghemat storage. Lanjutkan?')">
                        @csrf
                        <button type="submit" class="btn btn-sm fw-bold rounded-3 px-3 d-inline-flex align-items-center gap-2" style="height: 38px; background: #dc2626; color: #fff; font-size: 0.82rem;">
                            <i class="bi bi-trash3" aria-hidden="true"></i>
                            <span>Hapus Semua</span>
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    {{-- Main Card (Toolbar + Table) --}}
    <section class="cv-card overflow-hidden" aria-label="Daftar laporan hasil tanding">
        {{-- Toolbar --}}
        <div class="p-3 p-md-4 d-flex flex-wrap justify-content-between align-items-center gap-3" style="border-bottom: 1px solid var(--cv-border);">
            <div class="mr-segmented" id="reportTabs" role="tablist" aria-label="Filter status laporan">
                <button type="button" class="mr-seg-btn active" id="tab-all" data-status="ALL" role="tab" aria-selected="true">
                    Semua <span class="mr-seg-count tabular-nums">{{ $countAll }}</span>
                </button>
                <button type="button" class="mr-seg-btn" id="tab-pending" data-status="PENDING" role="tab" aria-selected="false">
                    Menunggu <span class="mr-seg-count tabular-nums">{{ $countPending }}</span>
                </button>
                <button type="button" class="mr-seg-btn" id="tab-approved" data-status="APPROVED" role="tab" aria-selected="false">
                    Disetujui <span class="mr-seg-count tabular-nums">{{ $countApproved }}</span>
                </button>
                <button type="button" class="mr-seg-btn" id="tab-rejected" data-status="REJECTED" role="tab" aria-selected="false">
                    Ditolak <span class="mr-seg-count tabular-nums">{{ $countRejected }}</span>
                </button>
            </div>

            <div class="mr-search">
                <label for="reportSearchTeam" class="visually-hidden">Cari nama tim pelapor atau tanding</label>
                <i class="bi bi-search" aria-hidden="true"></i>
                <input type="search" id="reportSearchTeam" placeholder="Cari nama tim..." autocomplete="off">
            </div>
        </div>

        {{-- Table --}}
        <div class="table-responsive">
            <table class="table align-middle mb-0 mr-table">
                <thead>
                    <tr>
                        <th scope="col">Waktu Kirim</th>
                        <th scope="col">Pertandingan</th>
                        <th scope="col" class="text-center">Skor</th>
                        <th scope="col">Pelapor</th>
                        <th scope="col">Bukti</th>
                        <th scope="col">Status</th>
                        <th scope="col" class="text-end">Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reports as $report)
                        @php
                            $slot = $report->bracket->season->slot ?? 8;
                            $tr = (int)log($slot, 2);
                            $rNum = $report->bracket->round_number;
                            if ($rNum == $tr) {
                                $rLabel = "Grand Final";
                            } elseif ($rNum == $tr - 1 && $tr > 1) {
                                $rLabel = "Semifinal";
                            } else {
                                $rLabel = "Babak " . $rNum;
                            }
                            $wa = preg_replace('/[^0-9]/', '', $report->reporterTeam->wa_number ?? '');
                        @endphp
                        <tr data-status="{{ $report->status }}" id="report-row-{{ $report->id }}" class="report-row">
                            <td class="tabular-nums" style="white-space: nowrap; font-size: 0.8rem; color: var(--cv-muted);">
                                <div class="fw-semibold" style="color: var(--cv-ink);">{{ $report->created_at->format('d M Y') }}</div>
                                <div style="font-size: 0.72rem;">{{ $report->created_at->format('H:i') }} WIB</div>
                            </td>
                            <td>
                                <div class="fw-bold report-match-text" style="color: var(--cv-ink); font-size: 0.86rem;">
                                    {{ $report->bracket->team1->name ?? 'TBD' }}
                                    <span class="fw-normal px-1" style="color: var(--cv-muted);">vs</span>
                                    {{ $report->bracket->team2->name ?? 'TBD' }}
                                </div>
                                <div style="font-size: 0.74rem; color: var(--cv-muted);">
                                    {{ $rLabel }} · Match {{ $report->bracket->match_number }}
                                </div>
                            </td>
                            <td class="text-center fw-bold tabular-nums" style="font-size: 1rem; color: var(--cv-ink); white-space: nowrap;">
                                {{ $report->score_team1 }} - {{ $report->score_team2 }}
                            </td>
                            <td>
                                <div class="fw-semibold report-reporter-text" style="color: var(--cv-ink); font-size: 0.84rem;">{{ $report->reporterTeam->name }}</div>
                                <a href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener" class="text-decoration-none tabular-nums" style="font-size: 0.76rem; color: #16a34a;">
                                    <i class="bi bi-whatsapp me-1" aria-hidden="true"></i>{{ $report->reporterTeam->wa_number }}
                                </a>
                            </td>
                            <td>
                                @if($report->image_proof)
                                    <a href="#" class="preview-trigger text-decoration-none" data-img="{{ $report->image_proof }}">
                                        <span class="mr-proof-btn">
                                            <i class="bi bi-image" aria-hidden="true"></i>
                                            <span>Lihat Bukti</span>
                                        </span>
                                    </a>
                                    @if($report->ai_status)
                                        <div class="mt-1" style="font-size: 0.7rem;">
                                            @if($report->ai_status === 'AUTO_APPROVED_OCR')
                                                <span class="fw-semibold" style="color: #16a34a;">OCR: VICTORY</span>
                                            @elseif($report->ai_status === 'FLAGGED_ANOMALY')
                                                <span class="fw-semibold" style="color: #dc2626;">OCR: Anomali</span>
                                            @else
                                                <span style="color: var(--cv-muted);">{{ $report->ai_status }}</span>
                                            @endif
                                        </div>
                                    @endif
                                @else
                                    <span style="font-size: 0.76rem; color: var(--cv-muted);">Tidak ada</span>
                                @endif
                            </td>
                            <td>
                                @if($report->status === 'PENDING')
                                    <span class="mr-pill pending">Pending</span>
                                @elseif($report->status === 'APPROVED')
                                    @if($report->is_auto_approved && !$report->admin_reviewed_at)
                                        <span class="mr-pill pending" title="Otomatis dari OCR, menunggu review admin">Otomatis</span>
                                        <div class="mt-1 fw-semibold" style="font-size: 0.68rem; color: #dc2626;">Belum direview</div>
                                    @elseif($report->is_auto_approved && $report->admin_reviewed_at)
                                        <span class="mr-pill approved">Terverifikasi</span>
                                    @else
                                        <span class="mr-pill approved">Disetujui</span>
                                    @endif
                                @else
                                    <span class="mr-pill rejected">Ditolak</span>
                                @endif
                            </td>
                            <td class="text-end" style="white-space: nowrap;">
                                @if($report->status === 'PENDING')
                                    <div class="d-inline-flex gap-1">
                                        <form action="{{ route('admin.match-report.approve', $report->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin skor dan bukti sudah sesuai? Bagan otomatis ter-update!')">
                                            @csrf
                                            <button type="submit" class="btn btn-sm fw-bold rounded-3 px-3" style="background: #15803d; color: #fff; font-size: 0.76rem;">
                                                Terima
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.match-report.reject', $report->id) }}" method="POST" onsubmit="return confirm('Tolak laporan skor ini?')">
                                            @csrf
                                            <button type="submit" class="btn btn-sm fw-semibold rounded-3 px-3" style="background: transparent; color: #dc2626; border: 1px solid #dc2626; font-size: 0.76rem;">
                                                Tolak
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <div class="d-inline-flex gap-1 align-items-center">
                                        @if($report->status === 'APPROVED' && $report->is_auto_approved && !$report->admin_reviewed_at)
                                            <form action="{{ route('admin.match-report.verify-pass', $report->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-sm fw-bold rounded-3 px-2" style="background: #15803d; color: #fff; font-size: 0.74rem;" title="Konfirmasi bukti valid">
                                                    Verifikasi
                                                </button>
                                            </form>
                                        @endif
                                        <form action="{{ route('admin.match-report.rollback', $report->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan verifikasi laporan ini? Bagan pertandingan akan di-reset kembali!')">
                                            @csrf
                                            <button type="submit" class="btn btn-sm fw-semibold rounded-3 px-2 mr-btn-secondary" style="height: 30px; font-size: 0.74rem;" title="Kembalikan ke Pending">
                                                Reset
                                            </button>
                                        </form>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr id="row-empty-state">
                            <td colspan="7" class="text-center py-5">
                                <div class="mx-auto mb-3 d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 48px; height: 48px; background: var(--cv-surface-muted); color: var(--cv-muted);">
                                    <i class="bi bi-journal-x fs-5" aria-hidden="true"></i>
                                </div>
                                <div class="fw-bold mb-1" style="font-size: 0.95rem; color: var(--cv-ink);">Belum ada laporan laga</div>
                                <p class="mb-0" style="font-size: 0.82rem; color: var(--cv-muted);">Peserta belum mengirimkan laporan skor untuk season ini.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>

{{-- Image Zoom Preview Modal --}}
<div class="modal fade" id="modalImagePreview" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 bg-transparent">
            <div class="modal-header border-0 pb-0 justify-content-end p-2">
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup preview"></button>
            </div>
            <div class="modal-body p-0 text-center">
                <img id="previewImageSrc" src="" alt="Bukti screenshot pertandingan" class="img-fluid rounded-4 shadow-lg" style="max-height: 85vh; object-fit: contain;">
            </div>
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
    .mr-btn-secondary {
        height: 38px;
        background: var(--cv-surface);
        color: var(--cv-ink);
        border: 1px solid var(--cv-border-strong);
        font-size: 0.82rem;
    }
    .mr-btn-secondary:hover {
        background: var(--cv-surface-muted);
        color: var(--cv-ink);
    }
    .mr-segmented {
        display: inline-flex;
        flex-wrap: wrap;
        padding: 3px;
        background: var(--cv-surface-muted);
        border: 1px solid var(--cv-border);
        border-radius: 10px;
        gap: 2px;
    }
    .mr-seg-btn {
        border: 0;
        background: transparent;
        color: var(--cv-muted);
        font-size: 0.8rem;
        font-weight: 600;
        padding: 6px 12px;
        border-radius: 7px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: background-color 0.16s ease, color 0.16s ease;
    }
    .mr-seg-btn:hover {
        color: var(--cv-ink);
    }
    .mr-seg-btn.active {
        background: var(--cv-surface);
        color: var(--cv-ink);
        font-weight: 700;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.08);
    }
    .mr-seg-count {
        font-size: 0.72rem;
        opacity: 0.75;
    }
    .mr-search {
        position: relative;
        display: flex;
        align-items: center;
        min-width: 240px;
        flex: 0 1 280px;
    }
    .mr-search i {
        position: absolute;
        left: 12px;
        color: var(--cv-muted);
        font-size: 0.85rem;
        pointer-events: none;
    }
    .mr-search input {
        width: 100%;
        height: 38px;
        padding: 0 12px 0 34px;
        background: var(--cv-surface-muted);
        border: 1px solid var(--cv-border);
        border-radius: 10px;
        font-size: 0.84rem;
        color: var(--cv-ink);
    }
    .mr-search input:focus {
        outline: none;
        border-color: var(--cv-yellow);
        box-shadow: 0 0 0 3px rgba(242, 196, 56, 0.25);
    }
    .mr-table thead th {
        background: var(--cv-surface-muted);
        color: var(--cv-ink-soft);
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        padding: 12px 16px;
        border-bottom: 1px solid var(--cv-border);
        white-space: nowrap;
    }
    .mr-table tbody td {
        padding: 14px 16px;
        border-bottom: 1px solid var(--cv-border);
        font-size: 0.84rem;
    }
    .mr-table tbody tr:last-child td {
        border-bottom: 0;
    }
    .mr-table tbody tr:hover {
        background: rgba(148, 163, 184, 0.05);
    }
    .mr-proof-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 10px;
        border-radius: 8px;
        background: var(--cv-surface-muted);
        border: 1px solid var(--cv-border-strong);
        color: var(--cv-ink);
        font-size: 0.74rem;
        font-weight: 600;
    }
    .mr-pill {
        display: inline-flex;
        align-items: center;
        padding: 3px 10px;
        border-radius: 999px;
        font-size: 0.72rem;
        font-weight: 700;
        white-space: nowrap;
    }
    .mr-pill.pending {
        background: #d97706;
        color: #fff;
    }
    .mr-pill.approved {
        background: #15803d;
        color: #fff;
    }
    .mr-pill.rejected {
        background: #dc2626;
        color: #fff;
    }
</style>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const modalPreview = new bootstrap.Modal(document.getElementById('modalImagePreview'));
        const previewImg = document.getElementById('previewImageSrc');

        document.querySelectorAll('.preview-trigger').forEach(trigger => {
            const src = trigger.getAttribute('data-img');
            if (src) {
                const img = new Image();
                img.src = src;
            }
            trigger.addEventListener('click', function(e) {
                e.preventDefault();
                previewImg.src = this.getAttribute('data-img');
                modalPreview.show();
            });
        });

        const tabButtons = document.querySelectorAll('#reportTabs button');
        const searchInput = document.getElementById('reportSearchTeam');
        const rows = document.querySelectorAll('tbody tr.report-row');
        const emptyState = document.getElementById('row-empty-state');

        function filterReports() {
            const activeTab = document.querySelector('#reportTabs button.active');
            const status = activeTab ? activeTab.getAttribute('data-status') : 'ALL';
            const query = searchInput ? searchInput.value.toLowerCase().trim() : '';
            let visibleRows = 0;

            rows.forEach(row => {
                const rowStatus = row.getAttribute('data-status');
                const matchText = (row.innerText || '').toLowerCase();
                const matchesStatus = (status === 'ALL' || rowStatus === status);
                const matchesSearch = (query === '' || matchText.includes(query));

                if (matchesStatus && matchesSearch) {
                    row.style.display = '';
                    visibleRows++;
                } else {
                    row.style.display = 'none';
                }
            });

            if (emptyState) {
                emptyState.style.display = (visibleRows === 0) ? '' : 'none';
            }
        }

        tabButtons.forEach(button => {
            button.addEventListener('click', function() {
                tabButtons.forEach(btn => {
                    btn.classList.remove('active');
                    btn.setAttribute('aria-selected', 'false');
                });
                this.classList.add('active');
                this.setAttribute('aria-selected', 'true');
                filterReports();
            });
        });

        if (searchInput) {
            searchInput.addEventListener('input', filterReports);
        }

        function playNewReportChime() {
            try {
                const audioCtx = new (window.AudioContext || window.webkitAudioContext)();
                [
                    { freq: 659.25, t: 0, dur: 0.35, v: 0.25 },
                    { freq: 987.77, t: 0.12, dur: 0.4, v: 0.25 },
                    { freq: 1318.51, t: 0.24, dur: 0.6, v: 0.3 }
                ].forEach(n => {
                    const osc = audioCtx.createOscillator();
                    const gain = audioCtx.createGain();
                    osc.type = 'sine';
                    osc.frequency.setValueAtTime(n.freq, audioCtx.currentTime);
                    gain.gain.setValueAtTime(0, audioCtx.currentTime);
                    gain.gain.linearRampToValueAtTime(n.v, audioCtx.currentTime + n.t + 0.03);
                    gain.gain.exponentialRampToValueAtTime(0.01, audioCtx.currentTime + n.t + n.dur);
                    osc.connect(gain);
                    gain.connect(audioCtx.destination);
                    osc.start(audioCtx.currentTime + n.t);
                    osc.stop(audioCtx.currentTime + n.t + n.dur + 0.05);
                });
            } catch (e) {}
        }

        let knownReportIds = new Set();
        document.querySelectorAll('tbody tr[data-status]').forEach(row => {
            const idStr = row.getAttribute('id');
            if (idStr) knownReportIds.add(idStr.replace('report-row-', ''));
        });

        setInterval(function() {
            fetch("{{ route('admin.season.match-reports.poll', $season->id) }}")
                .then(r => r.json())
                .then(data => {
                    let hasNew = false;
                    (data.reports || []).forEach(r => {
                        if (!knownReportIds.has(String(r.id))) {
                            knownReportIds.add(String(r.id));
                            if (r.status === 'PENDING') hasNew = true;
                        }
                    });
                    if (hasNew) {
                        playNewReportChime();
                        setTimeout(() => window.location.reload(), 800);
                    }
                })
                .catch(() => {});
        }, 8000);
    });
</script>
@endpush
