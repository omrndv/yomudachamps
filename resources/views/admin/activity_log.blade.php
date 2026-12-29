@extends('layouts.admin')

@section('title', 'Log Aktivitas Admin')

@section('content')
<div class="container-fluid p-0">
    {{-- Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="fw-bold mb-1" style="font-size: 1.6rem; letter-spacing: -0.025em; color: var(--cv-ink);">
                Log Aktivitas Admin
            </h1>
            <p class="mb-0" style="font-size: 0.875rem; color: var(--cv-muted);">
                Audit log aktivitas, pelacakan IP address, sistem operasi, browser, dan waktu perubahan sistem.
            </p>
        </div>
        <form action="{{ route('admin.activity-log.clear') }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus seluruh log aktivitas secara permanen? Tindakan ini tidak dapat dibatalkan.');">
            @csrf
            <button type="submit" class="btn btn-sm fw-bold rounded-3 px-3 d-inline-flex align-items-center gap-2 al-btn-danger">
                <i class="bi bi-trash3" aria-hidden="true"></i>
                <span>Bersihkan Semua Log</span>
            </button>
        </form>
    </div>

    {{-- Main Card (Tabs + Table) --}}
    <section class="cv-card overflow-hidden" aria-label="Daftar log aktivitas admin">
        {{-- Tabs Filter --}}
        <div class="p-3 p-md-4" style="border-bottom: 1px solid var(--cv-border);">
            <div class="al-segmented" role="tablist" aria-label="Filter kategori log">
                <a href="{{ route('admin.activity-log', ['type' => 'login']) }}" class="al-seg-btn {{ $type === 'login' ? 'active' : '' }}" role="tab" aria-selected="{{ $type === 'login' ? 'true' : 'false' }}">
                    <i class="bi bi-box-arrow-in-right" aria-hidden="true"></i>
                    <span>Log Login &amp; Logout</span>
                </a>
                <a href="{{ route('admin.activity-log', ['type' => 'tambah']) }}" class="al-seg-btn {{ $type === 'tambah' ? 'active' : '' }}" role="tab" aria-selected="{{ $type === 'tambah' ? 'true' : 'false' }}">
                    <i class="bi bi-plus-circle" aria-hidden="true"></i>
                    <span>Log Tambah Data</span>
                </a>
                <a href="{{ route('admin.activity-log', ['type' => 'ubah']) }}" class="al-seg-btn {{ $type === 'ubah' ? 'active' : '' }}" role="tab" aria-selected="{{ $type === 'ubah' ? 'true' : 'false' }}">
                    <i class="bi bi-pencil-square" aria-hidden="true"></i>
                    <span>Log Ubah Data</span>
                </a>
                <a href="{{ route('admin.activity-log', ['type' => 'hapus']) }}" class="al-seg-btn {{ $type === 'hapus' ? 'active' : '' }}" role="tab" aria-selected="{{ $type === 'hapus' ? 'true' : 'false' }}">
                    <i class="bi bi-trash3" aria-hidden="true"></i>
                    <span>Log Hapus Data</span>
                </a>
                <a href="{{ route('admin.activity-log', ['type' => 'semua']) }}" class="al-seg-btn {{ $type === 'semua' ? 'active' : '' }}" role="tab" aria-selected="{{ $type === 'semua' ? 'true' : 'false' }}">
                    <i class="bi bi-list-ul" aria-hidden="true"></i>
                    <span>Semua Aktivitas</span>
                </a>
            </div>
        </div>

        {{-- Tabel Log --}}
        <div class="table-responsive">
            <table class="table align-middle mb-0 al-table">
                <thead>
                    <tr>
                        <th scope="col" style="width: 170px;">Waktu</th>
                        <th scope="col" style="width: 150px;">Pengguna</th>
                        <th scope="col">Aktivitas</th>
                        <th scope="col" style="width: 165px;">IP Address</th>
                        <th scope="col" style="width: 240px;">Device &amp; Browser</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($activities as $activity)
                        @php
                            $activityLower = strtolower($activity->activity);
                            $isDanger = str_contains($activityLower, 'hapus') || str_contains($activityLower, 'gagal');
                            $isAdd = str_contains($activityLower, 'tambah') || str_contains($activityLower, 'membuat') || str_contains($activityLower, 'store') || str_contains($activityLower, 'create') || str_contains($activityLower, 'import');
                            $isSuccess = !$isAdd && (str_contains($activityLower, 'berhasil') || str_contains($activityLower, 'sukses'));
                            $isWarning = str_contains($activityLower, 'ubah') || str_contains($activityLower, 'perbarui') || str_contains($activityLower, 'pengaturan') || str_contains($activityLower, 'edit');
                            $deviceLower = strtolower($activity->device ?? '');
                        @endphp
                        <tr>
                            <td class="tabular-nums" style="white-space: nowrap;">
                                <div class="fw-semibold" style="color: var(--cv-ink); font-size: 0.82rem;">
                                    {{ $activity->created_at->format('d M Y') }}
                                </div>
                                <div style="color: var(--cv-muted); font-size: 0.74rem;">
                                    {{ $activity->created_at->format('H:i:s') }} WIB
                                </div>
                            </td>
                            <td>
                                <span class="al-user-pill">
                                    <i class="bi bi-person-circle" style="color: var(--cv-yellow-ink);" aria-hidden="true"></i>
                                    <span>{{ $activity->user ? $activity->user->username : 'System/Guest' }}</span>
                                </span>
                            </td>
                            <td>
                                <div class="d-flex align-items-start align-items-sm-center gap-2 flex-column flex-sm-row">
                                    @if($isDanger)
                                        <span class="al-pill danger">Hapus</span>
                                    @elseif($isAdd)
                                        <span class="al-pill success">Tambah</span>
                                    @elseif($isSuccess)
                                        <span class="al-pill success">Sukses</span>
                                    @elseif($isWarning)
                                        <span class="al-pill warning">Ubah</span>
                                    @else
                                        <span class="al-pill info">Info</span>
                                    @endif
                                    <span class="fw-medium" style="color: var(--cv-ink); font-size: 0.85rem; line-height: 1.45;">
                                        {{ $activity->activity }}
                                    </span>
                                </div>
                            </td>
                            <td class="font-monospace tabular-nums" style="font-size: 0.78rem; color: var(--cv-ink-soft); white-space: nowrap;">
                                <i class="bi bi-geo-alt me-1" style="color: var(--cv-muted);" aria-hidden="true"></i>{{ $activity->ip_address ?? '-' }}
                            </td>
                            <td style="font-size: 0.8rem; color: var(--cv-ink-soft);">
                                @if(str_contains($deviceLower, 'mac'))
                                    <i class="bi bi-apple me-1" style="color: var(--cv-ink);" title="Mac OS" aria-hidden="true"></i>
                                @elseif(str_contains($deviceLower, 'windows'))
                                    <i class="bi bi-windows me-1" style="color: #0284c7;" title="Windows OS" aria-hidden="true"></i>
                                @elseif(str_contains($deviceLower, 'android'))
                                    <i class="bi bi-android me-1" style="color: #16a34a;" title="Android" aria-hidden="true"></i>
                                @elseif(str_contains($deviceLower, 'ios') || str_contains($deviceLower, 'iphone'))
                                    <i class="bi bi-phone-fill me-1" style="color: var(--cv-ink);" title="iOS Device" aria-hidden="true"></i>
                                @else
                                    <i class="bi bi-laptop me-1" style="color: var(--cv-muted);" aria-hidden="true"></i>
                                @endif
                                <span>{{ $activity->device ?? 'Unknown Device' }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-5 text-center">
                                <div class="py-4">
                                    <i class="bi bi-journal-x d-block mb-2" style="font-size: 2rem; color: var(--cv-muted);" aria-hidden="true"></i>
                                    <div class="fw-bold mb-1" style="color: var(--cv-ink); font-size: 0.92rem;">Belum Ada Log Aktivitas</div>
                                    <div style="color: var(--cv-muted); font-size: 0.82rem;">Belum ada data aktivitas yang terekam pada kategori ini.</div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($activities->hasPages())
            <div class="px-3 px-md-4 py-3" style="border-top: 1px solid var(--cv-border); background: var(--cv-surface);">
                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
                    <div class="small tabular-nums" style="color: var(--cv-muted);">
                        Menampilkan {{ $activities->firstItem() }}–{{ $activities->lastItem() }} dari {{ $activities->total() }} entri log
                    </div>
                    <div>
                        {{ $activities->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        @endif
    </section>
</div>

<style>
    .al-btn-danger {
        height: 38px;
        background: transparent;
        color: #dc2626;
        border: 1px solid rgba(220, 38, 38, 0.35);
        font-size: 0.82rem;
        transition: background-color 0.16s ease, color 0.16s ease, border-color 0.16s ease;
    }
    .al-btn-danger:hover {
        background: #dc2626;
        color: #ffffff;
        border-color: #dc2626;
    }
    html[data-theme="dark"] .al-btn-danger {
        color: #fca5a5;
        border-color: rgba(248, 113, 113, 0.35);
        background: rgba(220, 38, 38, 0.1);
    }
    html[data-theme="dark"] .al-btn-danger:hover {
        background: #dc2626;
        color: #ffffff;
        border-color: #dc2626;
    }

    .al-segmented {
        display: inline-flex;
        flex-wrap: nowrap;
        max-width: 100%;
        overflow-x: auto;
        scrollbar-width: none;
        padding: 3px;
        background: var(--cv-surface-muted);
        border: 1px solid var(--cv-border);
        border-radius: 10px;
        gap: 2px;
    }
    .al-segmented::-webkit-scrollbar { display: none; }
    .al-seg-btn {
        border: 0;
        background: transparent;
        color: var(--cv-muted);
        font-size: 0.8rem;
        font-weight: 600;
        padding: 7px 13px;
        border-radius: 7px;
        white-space: nowrap;
        text-decoration: none !important;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: background-color 0.16s ease, color 0.16s ease;
    }
    .al-seg-btn:hover {
        color: var(--cv-ink);
    }
    .al-seg-btn.active {
        background: var(--cv-surface);
        color: var(--cv-ink);
        font-weight: 700;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.08);
    }
    html[data-theme="dark"] .al-seg-btn.active {
        background: var(--cv-yellow);
        color: #14171d;
    }

    .al-table thead th {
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
    .al-table tbody td {
        padding: 14px 16px;
        border-bottom: 1px solid var(--cv-border);
        font-size: 0.84rem;
        vertical-align: middle;
        background: transparent;
    }
    .al-table tbody tr:last-child td {
        border-bottom: 0;
    }
    .al-table tbody tr:hover td {
        background: rgba(148, 163, 184, 0.05);
    }

    .al-user-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 10px;
        border-radius: 999px;
        background: var(--cv-surface-muted);
        border: 1px solid var(--cv-border-strong);
        color: var(--cv-ink);
        font-size: 0.76rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .al-pill {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 66px;
        padding: 3px 10px;
        border-radius: 999px;
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.03em;
        text-transform: uppercase;
        white-space: nowrap;
        flex-shrink: 0;
    }
    .al-pill.danger {
        background: #dc2626;
        color: #ffffff;
    }
    .al-pill.success {
        background: #15803d;
        color: #ffffff;
    }
    .al-pill.warning {
        background: #d97706;
        color: #ffffff;
    }
    .al-pill.info {
        background: #0e7490;
        color: #ffffff;
    }
</style>
@endsection
