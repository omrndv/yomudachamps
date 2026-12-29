@extends('layouts.admin')

@section('title', 'Keuangan ' . $current_season->name)

@section('content')
<div class="container-fluid p-0">
    {{-- Validation & Feedback --}}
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

    {{-- Breadcrumb & Header --}}
    <div class="mb-4">
        <nav aria-label="breadcrumb" class="mb-2">
            <ol class="breadcrumb mb-0" style="font-size: 0.8rem;">
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.seasons') }}" class="text-decoration-none fw-semibold" style="color: var(--cv-muted);">Daftar Season</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.dashboard', $current_season->id) }}" class="text-decoration-none fw-semibold" style="color: var(--cv-muted);">{{ $current_season->name }}</a>
                </li>
                <li class="breadcrumb-item active fw-semibold" style="color: var(--cv-ink);" aria-current="page">Keuangan</li>
            </ol>
        </nav>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1 class="fw-bold mb-1" style="font-size: 1.6rem; letter-spacing: -0.025em; color: var(--cv-ink);">
                    Keuangan {{ $current_season->name }}
                </h1>
                <p class="mb-0" style="font-size: 0.875rem; color: var(--cv-muted);">
                    Rekap pemasukan registrasi, sponsor, dan pengeluaran operasional.
                </p>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('admin.dashboard', $current_season->id) }}"
                   class="btn btn-sm fw-semibold rounded-3 px-3 d-inline-flex align-items-center gap-2 fn-btn-secondary">
                    <i class="bi bi-arrow-left" aria-hidden="true"></i>
                    <span>Kembali</span>
                </a>
                <button type="button"
                        class="btn btn-sm fw-bold rounded-3 px-3 d-inline-flex align-items-center gap-2"
                        style="height: 38px; background: var(--cv-yellow); color: var(--cv-ink); border: 1px solid #eab308; font-size: 0.82rem;"
                        data-bs-toggle="modal"
                        data-bs-target="#modalAddFinance">
                    <i class="bi bi-plus-lg" aria-hidden="true"></i>
                    <span>Tambah Transaksi</span>
                </button>
            </div>
        </div>
    </div>

    {{-- 4 KPI Cards --}}
    <section class="row g-3 mb-4" aria-label="Ringkasan keuangan season">
        {{-- Card 1: Pendapatan Bersih --}}
        <div class="col-12 col-sm-6 col-xl-3">
            <article class="cv-card p-4 h-100 d-flex flex-column">
                <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                    <span class="fn-kpi-label">Pendapatan Bersih</span>
                    <span class="fn-icon-chip" aria-hidden="true"><i class="bi bi-wallet2"></i></span>
                </div>
                <div class="fw-bold tabular-nums mb-2" style="font-size: 1.45rem; letter-spacing: -0.025em; color: {{ $net_income >= 0 ? 'var(--cv-ink)' : '#dc2626' }};">
                    Rp {{ number_format($net_income, 0, ',', '.') }}
                </div>
                <span class="mt-auto" style="font-size: 0.76rem; color: var(--cv-muted);">
                    Setelah dikurangi semua pengeluaran.
                </span>
            </article>
        </div>

        {{-- Card 2: Registrasi Gross --}}
        <div class="col-12 col-sm-6 col-xl-3">
            <article class="cv-card p-4 h-100 d-flex flex-column">
                <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                    <span class="fn-kpi-label">Registrasi (Gross)</span>
                    <span class="fn-icon-chip" aria-hidden="true"><i class="bi bi-people"></i></span>
                </div>
                <div class="fw-bold tabular-nums mb-2" style="font-size: 1.45rem; letter-spacing: -0.025em; color: var(--cv-ink);">
                    Rp {{ number_format($total_income, 0, ',', '.') }}
                </div>
                <div class="mt-auto pt-2 d-flex flex-column gap-1" style="border-top: 1px solid var(--cv-border); font-size: 0.74rem;">
                    <div class="d-flex justify-content-between"><span style="color: var(--cv-muted);">TriPay QRIS</span><strong class="tabular-nums" style="color: var(--cv-ink);">Rp {{ number_format($tripay_income, 0, ',', '.') }}</strong></div>
                    <div class="d-flex justify-content-between"><span style="color: var(--cv-muted);">iPaymu QRIS</span><strong class="tabular-nums" style="color: var(--cv-ink);">Rp {{ number_format($ipaymu_income, 0, ',', '.') }}</strong></div>
                    <div class="d-flex justify-content-between"><span style="color: var(--cv-muted);">Manual QRIS</span><strong class="tabular-nums" style="color: var(--cv-ink);">Rp {{ number_format($manual_qris_income, 0, ',', '.') }}</strong></div>
                    <div class="d-flex justify-content-between"><span style="color: var(--cv-muted);">Admin / Bulk</span><strong class="tabular-nums" style="color: var(--cv-ink);">Rp {{ number_format($manual_income, 0, ',', '.') }}</strong></div>
                    <div class="d-flex justify-content-between"><span style="color: var(--cv-muted);">Solo Player</span><strong class="tabular-nums" style="color: var(--cv-ink);">Rp {{ number_format($solo_income, 0, ',', '.') }}</strong></div>
                </div>
            </article>
        </div>

        {{-- Card 3: Pemasukan Tambahan --}}
        <div class="col-12 col-sm-6 col-xl-3">
            <article class="cv-card p-4 h-100 d-flex flex-column">
                <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                    <span class="fn-kpi-label">Pemasukan Tambahan</span>
                    <span class="fn-icon-chip" aria-hidden="true"><i class="bi bi-graph-up-arrow"></i></span>
                </div>
                <div class="fw-bold tabular-nums mb-2" style="font-size: 1.45rem; letter-spacing: -0.025em; color: #047857;">
                    +Rp {{ number_format($additional_income, 0, ',', '.') }}
                </div>
                <div class="row g-2 mt-auto pt-2" style="border-top: 1px solid var(--cv-border); font-size: 0.74rem;">
                    <div class="col-6">
                        <span class="d-block" style="color: var(--cv-muted);">Slot YMD</span>
                        <strong class="tabular-nums" style="color: var(--cv-ink);">{{ $ymd_slots_count }} slot</strong>
                    </div>
                    <div class="col-6">
                        <span class="d-block" style="color: var(--cv-muted);">Untung YMD</span>
                        <strong class="tabular-nums" style="color: #047857;">Rp {{ number_format($ymd_slots_income, 0, ',', '.') }}</strong>
                    </div>
                </div>
            </article>
        </div>

        {{-- Card 4: Total Pengeluaran --}}
        <div class="col-12 col-sm-6 col-xl-3">
            <article class="cv-card p-4 h-100 d-flex flex-column">
                <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                    <span class="fn-kpi-label">Total Pengeluaran</span>
                    <span class="fn-icon-chip" aria-hidden="true"><i class="bi bi-graph-down-arrow"></i></span>
                </div>
                <div class="fw-bold tabular-nums mb-2" style="font-size: 1.45rem; letter-spacing: -0.025em; color: #dc2626;">
                    -Rp {{ number_format($total_expense, 0, ',', '.') }}
                </div>
                <span class="mt-auto" style="font-size: 0.76rem; color: var(--cv-muted);">
                    Hadiah, operasional, dan perlengkapan.
                </span>
            </article>
        </div>
    </section>

    {{-- Ledger Table Card --}}
    <section class="cv-card overflow-hidden" aria-label="Rincian arus kas turnamen">
        <div class="p-3 p-md-4 d-flex flex-wrap justify-content-between align-items-center gap-2" style="border-bottom: 1px solid var(--cv-border);">
            <div>
                <h2 class="fw-bold mb-1" style="font-size: 1rem; color: var(--cv-ink);">Arus Kas Turnamen</h2>
                <p class="mb-0" style="font-size: 0.8rem; color: var(--cv-muted);">Transaksi otomatis dari registrasi maupun input manual.</p>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table align-middle mb-0 fn-table">
                <thead>
                    <tr>
                        <th scope="col" style="width: 180px;">Tanggal &amp; Waktu</th>
                        <th scope="col">Keterangan</th>
                        <th scope="col" style="width: 140px;">Tipe</th>
                        <th scope="col" class="text-end" style="width: 180px;">Jumlah</th>
                        <th scope="col" class="text-end" style="width: 100px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @if($total_income > 0)
                    <tr style="background: #f8fafc;">
                        <td>
                            <span class="fn-pill system">Otomatis</span>
                        </td>
                        <td class="fw-bold" style="color: var(--cv-ink);">Total Pemasukan Registrasi</td>
                        <td>
                            <span class="fn-pill income">Pemasukan</span>
                        </td>
                        <td class="text-end fw-bold tabular-nums" style="color: #047857; white-space: nowrap;">
                            +Rp {{ number_format($total_income, 0, ',', '.') }}
                        </td>
                        <td class="text-end" style="font-size: 0.76rem; color: var(--cv-muted);">Sistem</td>
                    </tr>
                    @endif

                    @forelse($finances as $finance)
                    @php
                        $displayDate = $finance->date ? date('d M Y', strtotime($finance->date)) : ($finance->created_at ? $finance->created_at->timezone('Asia/Jakarta')->format('d M Y') : '-');
                        $displayTime = $finance->created_at ? $finance->created_at->timezone('Asia/Jakarta')->format('H:i:s') : ($finance->date ? date('H:i:s', strtotime($finance->date)) : '00:00:00');
                    @endphp
                    <tr>
                        <td style="white-space: nowrap;">
                            <div class="fw-semibold tabular-nums" style="font-size: 0.82rem; color: var(--cv-ink);">{{ $displayDate }}</div>
                            <div class="tabular-nums" style="font-size: 0.72rem; color: var(--cv-muted);">{{ $displayTime }} WIB</div>
                        </td>
                        <td class="fw-semibold" style="color: var(--cv-ink);">{{ $finance->title }}</td>
                        <td>
                            @if($finance->type === 'INCOME')
                                <span class="fn-pill income">Pemasukan</span>
                            @else
                                <span class="fn-pill expense">Pengeluaran</span>
                            @endif
                        </td>
                        <td class="text-end fw-bold tabular-nums" style="color: {{ $finance->type === 'INCOME' ? '#047857' : '#dc2626' }}; white-space: nowrap;">
                            {{ $finance->type === 'INCOME' ? '+' : '-' }}Rp {{ number_format($finance->amount, 0, ',', '.') }}
                        </td>
                        <td class="text-end">
                            <form action="{{ route('admin.season.finance.delete', [$current_season->id, $finance->id]) }}" method="POST" onsubmit="return confirm('Hapus catatan transaksi ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn fn-icon-btn text-danger" aria-label="Hapus transaksi {{ $finance->title }}" title="Hapus">
                                    <i class="bi bi-trash3" aria-hidden="true"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                        @if($total_income == 0)
                        <tr>
                            <td colspan="5" class="text-center py-5" style="color: var(--cv-muted); font-size: 0.85rem;">
                                Belum ada catatan transaksi keuangan untuk season ini.
                            </td>
                        </tr>
                        @endif
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>

{{-- ADD FINANCE MODAL --}}
<div class="modal fade" id="modalAddFinance" tabindex="-1" aria-labelledby="addFinanceLabel" aria-hidden="true" style="z-index: 1055;">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header px-4 py-3" style="border-bottom: 1px solid var(--cv-border);">
                <h2 class="fw-bold mb-0" id="addFinanceLabel" style="font-size: 1rem; color: var(--cv-ink);">Tambah Transaksi</h2>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Tutup dialog"></button>
            </div>
            <form action="{{ route('admin.season.finance.store', $current_season->id) }}" method="POST">
                @csrf
                <div class="modal-body p-4 text-start">
                    <div class="mb-3">
                        <label class="fn-form-label" for="fnType">Tipe Transaksi</label>
                        <select id="fnType" name="type" class="form-select fn-input" required>
                            <option value="INCOME">Pemasukan Tambahan (Sponsor, donasi, dll)</option>
                            <option value="EXPENSE">Pengeluaran (Hadiah, operasional, dll)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="fn-form-label" for="fnTitle">Keterangan</label>
                        <input type="text" id="fnTitle" name="title" class="form-control fn-input" placeholder="Contoh: Sponsor Brand X, Beli Trophy" required>
                    </div>
                    <div class="mb-3">
                        <label class="fn-form-label" for="fnAmount">Jumlah (Rp)</label>
                        <div class="input-group">
                            <span class="input-group-text" style="border-radius: 10px 0 0 10px; background: #f1f5f9; border: 1px solid var(--cv-border); font-size: 0.84rem; font-weight: 700; color: var(--cv-muted);">Rp</span>
                            <input type="number" id="fnAmount" name="amount" class="form-control fn-input tabular-nums" style="border-radius: 0 10px 10px 0;" placeholder="500000" min="0" required>
                        </div>
                    </div>
                    <div class="mb-0">
                        <label class="fn-form-label" for="fnDate">Tanggal &amp; Waktu</label>
                        <input type="datetime-local" id="fnDate" name="date" class="form-control fn-input tabular-nums" value="{{ now()->timezone('Asia/Jakarta')->format('Y-m-d\TH:i:s') }}" step="1">
                        <div class="mt-1" style="font-size: 0.72rem; color: var(--cv-muted);">Termasuk tanggal, jam, menit, dan detik transaksi.</div>
                    </div>
                </div>
                <div class="modal-footer px-4 py-3" style="border-top: 1px solid var(--cv-border);">
                    <button type="button" class="btn btn-sm fw-semibold rounded-3 px-3 fn-btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm fw-bold rounded-3 px-3" style="height: 36px; background: var(--cv-yellow); color: var(--cv-ink); border: 1px solid #eab308;">Simpan Transaksi</button>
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
    .fn-btn-secondary {
        height: 38px;
        background: #fff;
        color: var(--cv-ink);
        border: 1px solid var(--cv-border-strong);
        font-size: 0.82rem;
    }
    .fn-btn-secondary:hover {
        background: #f8fafc;
        color: var(--cv-ink);
    }
    .fn-kpi-label {
        font-size: 0.8rem;
        font-weight: 600;
        color: var(--cv-muted);
    }
    .fn-icon-chip {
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
    .fn-table thead th {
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
    .fn-table tbody td {
        padding: 12px 16px;
        border-bottom: 1px solid var(--cv-border);
        font-size: 0.84rem;
    }
    .fn-table tbody tr:last-child td {
        border-bottom: 0;
    }
    .fn-table tbody tr:hover {
        background: #fafafa;
    }
    .fn-pill {
        display: inline-flex;
        align-items: center;
        padding: 3px 9px;
        border-radius: 999px;
        font-size: 0.72rem;
        font-weight: 700;
        white-space: nowrap;
    }
    .fn-pill.income {
        background: #ecfdf5;
        color: #047857;
    }
    .fn-pill.expense {
        background: #fef2f2;
        color: #b91c1c;
    }
    .fn-pill.system {
        background: #f1f5f9;
        color: #475569;
    }
    .fn-icon-btn {
        width: 30px;
        height: 30px;
        padding: 0;
        border-radius: 8px;
        background: transparent;
        border: 1px solid transparent;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .fn-icon-btn:hover {
        background: #fef2f2;
    }
    .fn-form-label {
        display: block;
        font-size: 0.76rem;
        font-weight: 700;
        color: var(--cv-ink-soft);
        margin-bottom: 5px;
    }
    .fn-input {
        font-size: 0.85rem;
        border-radius: 10px;
        border: 1px solid var(--cv-border);
        background-color: #f8fafc;
        color: var(--cv-ink);
        padding: 8px 12px;
    }
    .fn-input:focus {
        background-color: #fff;
        border-color: var(--cv-ink);
        box-shadow: 0 0 0 3px rgba(250, 204, 21, 0.35);
    }
</style>
@endsection
