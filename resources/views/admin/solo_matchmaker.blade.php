@extends('layouts.admin')

@section('title', 'Solo Matchmaker - ' . $current_season->name)

@section('content')
<div class="container-fluid p-0">
    {{-- Alerts --}}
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
        <div class="cv-card p-3 mb-3 d-flex align-items-center gap-2" style="background: #f0fdf4; border-color: #bbf7d0;" role="status">
            <i class="bi bi-check-circle-fill" style="color: #16a34a;" aria-hidden="true"></i>
            <span class="fw-semibold" style="font-size: 0.85rem; color: #166534;">{{ session('success') }}</span>
        </div>
    @endif
    @if(session('error'))
        <div class="cv-card p-3 mb-3 d-flex align-items-center gap-2" style="background: #fef2f2; border-color: #fecaca;" role="alert">
            <i class="bi bi-exclamation-triangle-fill" style="color: #dc2626;" aria-hidden="true"></i>
            <span class="fw-semibold" style="font-size: 0.85rem; color: #991b1b;">{{ session('error') }}</span>
        </div>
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
                <li class="breadcrumb-item active fw-semibold" style="color: var(--cv-ink);" aria-current="page">Solo Matchmaker</li>
            </ol>
        </nav>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1 class="fw-bold mb-1" style="font-size: 1.6rem; letter-spacing: -0.025em; color: var(--cv-ink);">
                    Solo Matchmaker
                </h1>
                <p class="mb-0" style="font-size: 0.875rem; color: var(--cv-muted);">
                    Drag &amp; drop player ke tim. Duo/Trio otomatis terikat berdasarkan nomor WhatsApp.
                </p>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('admin.solo.suggest', $current_season->id) }}"
                   class="btn btn-sm fw-bold rounded-3 px-3 d-inline-flex align-items-center gap-2"
                   style="height: 38px; background: var(--cv-yellow); color: var(--cv-ink); border: 1px solid #eab308; font-size: 0.82rem;"
                   onclick="return confirm('Sistem akan menganalisis pool unmatched untuk membentuk kombinasi tim dengan komposisi role & duo/trio ideal secara otomatis. Lanjutkan?')">
                    <i class="bi bi-shuffle" aria-hidden="true"></i>
                    <span>Cocokkan Otomatis</span>
                </a>
                <button type="button" class="btn btn-sm fw-semibold rounded-3 px-3 d-inline-flex align-items-center gap-2 sm-btn-secondary" data-bs-toggle="modal" data-bs-target="#modalAddSolo">
                    <i class="bi bi-person-plus" aria-hidden="true"></i>
                    <span>Tambah Solo</span>
                </button>
                <button type="button" class="btn btn-sm fw-semibold rounded-3 px-3 d-inline-flex align-items-center gap-2 sm-btn-secondary" data-bs-toggle="modal" data-bs-target="#modalCreateEmptyTeam">
                    <i class="bi bi-folder-plus" aria-hidden="true"></i>
                    <span>Buat Tim</span>
                </button>
                <button type="button" class="btn btn-sm fw-semibold rounded-3 px-3 d-inline-flex align-items-center gap-2 sm-btn-secondary" data-bs-toggle="modal" data-bs-target="#modalBulkSolo">
                    <i class="bi bi-stack" aria-hidden="true"></i>
                    <span>Bulk Add</span>
                </button>
            </div>
        </div>
    </div>

    {{-- Interactive Drag & Drop Workspace --}}
    <div class="row g-3">
        {{-- Left: Unmatched Player Pool --}}
        <div class="col-12 col-xl-5">
            <section class="cv-card p-3 p-md-4 h-100" aria-label="Pool player belum tergabung">
                <div class="d-flex justify-content-between align-items-center mb-3 pb-2" style="border-bottom: 1px solid var(--cv-border);">
                    <h2 class="fw-bold mb-0" style="font-size: 0.98rem; color: var(--cv-ink);">Pool Unmatched</h2>
                    <span class="sm-count-pill tabular-nums">{{ $unmatched_players->count() }} player</span>
                </div>

                @php
                    $duoTrioCounts = $unmatched_players->groupBy('wa_number')->map->count();
                    $rolesList = ['Jungler', 'Mid Lane', 'Gold Lane', 'Exp Lane', 'Roamer'];
                @endphp

                <div class="d-flex flex-column gap-3">
                    @foreach($rolesList as $roleName)
                        @php
                            $rolePlayers = $unmatched_players->filter(function($p) use ($roleName) {
                                $playerRole = strtolower(trim($p->role));
                                $targetRole = strtolower(trim($roleName));
                                if ($targetRole === 'jungler' && in_array($playerRole, ['jungler', 'jungle', 'core'])) return true;
                                if ($targetRole === 'mid lane' && in_array($playerRole, ['mid lane', 'mid', 'midlane', 'mage'])) return true;
                                if ($targetRole === 'gold lane' && in_array($playerRole, ['gold lane', 'gold', 'goldlane', 'mm', 'marksman'])) return true;
                                if ($targetRole === 'exp lane' && in_array($playerRole, ['exp lane', 'exp', 'explane', 'fighter'])) return true;
                                if ($targetRole === 'roamer' && in_array($playerRole, ['roamer', 'roam', 'tank', 'support'])) return true;
                                return $playerRole === $targetRole;
                            });
                        @endphp

                        <div class="sm-role-box">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="sm-role-title">{{ $roleName }}</span>
                                <span class="sm-count-pill tabular-nums">{{ $rolePlayers->count() }}</span>
                            </div>

                            <div class="player-drop-zone d-flex flex-column gap-2" id="pool-{{ Str::slug($roleName) }}" data-team-id="" style="min-height: 44px;">
                                @forelse($rolePlayers as $player)
                                    @php
                                        $teamSize = $duoTrioCounts[$player->wa_number];
                                        $isDuoTrio = $teamSize > 1;
                                        $normRole = strtolower(trim($player->role));
                                        if (in_array($normRole, ['jungler', 'jungle', 'core'])) $normRole = 'Jungler';
                                        elseif (in_array($normRole, ['mid lane', 'mid', 'midlane', 'mage'])) $normRole = 'Mid Lane';
                                        elseif (in_array($normRole, ['gold lane', 'gold', 'goldlane', 'mm', 'marksman'])) $normRole = 'Gold Lane';
                                        elseif (in_array($normRole, ['exp lane', 'exp', 'explane', 'fighter'])) $normRole = 'Exp Lane';
                                        elseif (in_array($normRole, ['roamer', 'roam', 'tank', 'support'])) $normRole = 'Roamer';
                                        else $normRole = ucwords($player->role);
                                    @endphp
                                    <div class="player-card drag-item sm-player-card {{ $isDuoTrio ? 'is-linked' : 'is-solo' }}"
                                         draggable="true"
                                         data-id="{{ $player->id }}"
                                         data-wa="{{ $player->wa_number }}"
                                         data-role="{{ $normRole }}">
                                        <div class="d-flex justify-content-between align-items-center gap-2 mb-1">
                                            <span class="fw-bold tabular-nums d-inline-flex align-items-center gap-1 text-truncate" style="color: var(--cv-ink); font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: 0.78rem;">
                                                <span>{{ $player->wa_number }}</span>
                                                <button type="button" class="btn btn-link p-0 m-0 copy-btn" style="color: var(--cv-muted); line-height: 1;" onclick="copyToClipboard('{{ $player->wa_number }}', this); event.stopPropagation();" title="Salin nomor WA" aria-label="Salin nomor WA {{ $player->wa_number }}">
                                                    <i class="bi bi-clipboard" style="font-size: 0.72rem;"></i>
                                                </button>
                                            </span>
                                            <span class="sm-rank-pill">{{ $player->rank }}</span>
                                        </div>

                                        <div class="d-flex justify-content-between align-items-center gap-2">
                                            <div class="d-flex align-items-center gap-2">
                                                <span class="fw-semibold tabular-nums" style="font-size: 0.74rem; color: #047857;">Rp {{ number_format($player->amount_paid, 0, ',', '.') }}</span>
                                                @if($isDuoTrio)
                                                    <span class="sm-linked-pill" title="Terikat bersama nomor WA yang sama">
                                                        <i class="bi bi-link-45deg" aria-hidden="true"></i>{{ $teamSize == 2 ? 'Duo' : 'Trio' }}
                                                    </span>
                                                @endif
                                            </div>
                                            <div class="d-flex align-items-center gap-2">
                                                <button type="button" class="btn btn-link p-0 m-0 fw-semibold text-decoration-none" style="font-size: 0.72rem; color: var(--cv-ink-soft);" onclick="openEditPlayerModal({{ json_encode($player) }})">Edit</button>
                                                <a href="{{ route('admin.solo.delete', $player->id) }}" class="btn btn-link p-0 m-0 fw-semibold text-danger text-decoration-none" style="font-size: 0.72rem;" onclick="return confirm('Hapus player ini?')">Hapus</a>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="sm-empty-slot">Kosong</div>
                                @endforelse
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        </div>

        {{-- Right: Created Teams & Drop Zones --}}
        <div class="col-12 col-xl-7">
            <section class="cv-card p-3 p-md-4 h-100" aria-label="Daftar tim hasil pengelompokan">
                <div class="d-flex justify-content-between align-items-center mb-3 pb-2" style="border-bottom: 1px solid var(--cv-border);">
                    <h2 class="fw-bold mb-0" style="font-size: 0.98rem; color: var(--cv-ink);">Tim Terbentuk</h2>
                    <span class="sm-count-pill tabular-nums">{{ $solo_teams->count() }} tim</span>
                </div>

                <div class="row g-3">
                    @forelse($solo_teams as $team)
                        <div class="col-12 col-md-6">
                            <article class="sm-team-card h-100 d-flex flex-column">
                                <div class="sm-team-header">
                                    <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                                        <div class="d-flex align-items-center gap-1 min-w-0">
                                            <h3 class="fw-bold mb-0 text-truncate" id="team-name-title-{{ $team->id }}" style="font-size: 0.88rem; color: var(--cv-ink);">
                                                {{ $team->name }}
                                            </h3>
                                            <button type="button" class="btn sm-mini-btn" onclick="openEditTeamModal({{ json_encode($team) }})" title="Edit tim" aria-label="Edit {{ $team->name }}">
                                                <i class="bi bi-pencil-square" aria-hidden="true"></i>
                                            </button>
                                            <a href="{{ route('admin.solo.team.delete', $team->id) }}" class="btn sm-mini-btn text-danger" onclick="return confirm('Hapus tim solo ini? Seluruh anggota di dalamnya akan dikembalikan ke pool unmatched.')" title="Hapus tim" aria-label="Hapus {{ $team->name }}">
                                                <i class="bi bi-trash3" aria-hidden="true"></i>
                                            </a>
                                        </div>
                                        <span class="sm-capacity-pill tabular-nums flex-shrink-0" id="team-badge-{{ $team->id }}" data-team-count="{{ $team->players->count() }}">
                                            {{ $team->players->count() }}/5
                                        </span>
                                    </div>

                                    @php
                                        $teamRoles = $team->players->pluck('role')->map(function($r) { return strtolower(trim($r)); })->toArray();
                                        $roleMap = [
                                            'jungler' => 'JG',
                                            'mid lane' => 'MID',
                                            'gold lane' => 'GOLD',
                                            'exp lane' => 'EXP',
                                            'roamer' => 'ROAM',
                                        ];
                                    @endphp
                                    <div class="d-flex flex-wrap gap-1">
                                        @foreach($roleMap as $key => $label)
                                            @php $hasRole = in_array($key, $teamRoles); @endphp
                                            <span class="sm-role-chip {{ $hasRole ? 'filled' : '' }}" title="{{ $hasRole ? 'Role terisi' : 'Role kosong' }}">
                                                {{ $label }}
                                            </span>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="p-3 flex-grow-1 team-drop-zone" id="team-zone-{{ $team->id }}" data-team-id="{{ $team->id }}" style="min-height: 170px; background: #fafafa;">
                                    <div class="assigned-players-list d-flex flex-column gap-2">
                                        @forelse($team->players as $player)
                                            @php
                                                $isDuoTrio = $team->players->where('wa_number', $player->wa_number)->count() > 1;
                                                $normRoleAssigned = strtolower(trim($player->role));
                                                if (in_array($normRoleAssigned, ['jungler', 'jungle', 'core'])) $normRoleAssigned = 'Jungler';
                                                elseif (in_array($normRoleAssigned, ['mid lane', 'mid', 'midlane', 'mage'])) $normRoleAssigned = 'Mid Lane';
                                                elseif (in_array($normRoleAssigned, ['gold lane', 'gold', 'goldlane', 'mm', 'marksman'])) $normRoleAssigned = 'Gold Lane';
                                                elseif (in_array($normRoleAssigned, ['exp lane', 'exp', 'explane', 'fighter'])) $normRoleAssigned = 'Exp Lane';
                                                elseif (in_array($normRoleAssigned, ['roamer', 'roam', 'tank', 'support'])) $normRoleAssigned = 'Roamer';
                                                else $normRoleAssigned = ucwords($player->role);
                                            @endphp
                                            <div class="player-card drag-item sm-player-card {{ $isDuoTrio ? 'is-linked' : 'is-assigned' }}"
                                                 draggable="true"
                                                 data-id="{{ $player->id }}"
                                                 data-wa="{{ $player->wa_number }}"
                                                 data-role="{{ $normRoleAssigned }}">
                                                <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                                    <div class="min-w-0">
                                                        <div class="fw-bold tabular-nums d-inline-flex align-items-center gap-1" style="color: var(--cv-ink); font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: 0.78rem;">
                                                            <span>{{ $player->wa_number }}</span>
                                                            <button type="button" class="btn btn-link p-0 m-0 copy-btn" style="color: var(--cv-muted); line-height: 1;" onclick="copyToClipboard('{{ $player->wa_number }}', this); event.stopPropagation();" title="Salin nomor WA" aria-label="Salin nomor WA">
                                                                <i class="bi bi-clipboard" style="font-size: 0.72rem;"></i>
                                                            </button>
                                                        </div>
                                                        <div style="font-size: 0.68rem; color: var(--cv-muted);">{{ $normRoleAssigned }} · {{ $player->rank }}</div>
                                                    </div>
                                                    <button type="button" class="btn sm-mini-btn text-danger flex-shrink-0" onclick="movePlayerToPool({{ $player->id }})" title="Kembalikan ke pool" aria-label="Kembalikan ke pool">
                                                        <i class="bi bi-x-lg" style="font-size: 0.72rem;" aria-hidden="true"></i>
                                                    </button>
                                                </div>
                                                <div class="d-flex justify-content-between align-items-center pt-1 mt-1" style="border-top: 1px solid var(--cv-border);">
                                                    <span class="fw-semibold tabular-nums" style="font-size: 0.72rem; color: #047857;">Rp {{ number_format($player->amount_paid, 0, ',', '.') }}</span>
                                                    <div class="d-flex align-items-center gap-2">
                                                        <button type="button" class="btn btn-link p-0 m-0 fw-semibold text-decoration-none" style="font-size: 0.7rem; color: var(--cv-ink-soft);" onclick="openEditPlayerModal({{ json_encode($player) }})">Edit</button>
                                                        <a href="{{ route('admin.solo.delete', $player->id) }}" class="btn btn-link p-0 m-0 fw-semibold text-danger text-decoration-none" style="font-size: 0.7rem;" onclick="return confirm('Hapus player ini dari tim & database?')">Hapus</a>
                                                    </div>
                                                </div>
                                            </div>
                                        @empty
                                            <div class="sm-empty-slot py-4">Tarik player dari kiri ke sini.</div>
                                        @endforelse
                                    </div>
                                </div>

                                @if($team->players->count() > 0)
                                    <div class="px-3 py-2 text-center tabular-nums" style="border-top: 1px solid var(--cv-border); background: #fff; font-size: 0.72rem; color: var(--cv-muted);">
                                        WA Kapten: <strong style="color: var(--cv-ink);">{{ $team->wa_number }}</strong>
                                    </div>
                                @endif
                            </article>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="text-center py-5 px-3 rounded-3" style="background: #f8fafc; border: 1px dashed var(--cv-border-strong); color: var(--cv-muted);">
                                <i class="bi bi-people fs-3 d-block mb-2 opacity-50" aria-hidden="true"></i>
                                <div class="fw-bold mb-1" style="color: var(--cv-ink); font-size: 0.9rem;">Belum ada tim terbentuk</div>
                                <div style="font-size: 0.8rem;">Klik <strong>Buat Tim</strong> atau <strong>Cocokkan Otomatis</strong> di atas untuk memulai.</div>
                            </div>
                        </div>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
</div>

{{-- Modal: Buat Tim Kosong --}}
<div class="modal fade" id="modalCreateEmptyTeam" tabindex="-1" aria-labelledby="createEmptyTeamLabel" aria-hidden="true" style="z-index: 1055;">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('admin.solo.createEmptyTeam', $current_season->id) }}" method="POST" class="modal-content border-0 shadow-lg rounded-4 text-start">
            @csrf
            <div class="modal-header px-4 py-3" style="border-bottom: 1px solid var(--cv-border);">
                <h2 class="fw-bold mb-0" id="createEmptyTeamLabel" style="font-size: 1rem; color: var(--cv-ink);">Buat Tim Solo Kosong</h2>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Tutup dialog"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-2">
                    <label class="sm-form-label" for="newTeamName">Nama Tim</label>
                    <input type="text" id="newTeamName" name="team_name" class="form-control sm-input" placeholder="Contoh: Solo Rangers A" required>
                </div>
                <p class="mb-0" style="font-size: 0.78rem; color: var(--cv-muted);">Tim dibuat kosong dengan status <strong>Lunas</strong>, siap diisi via drag &amp; drop.</p>
            </div>
            <div class="modal-footer px-4 py-3" style="border-top: 1px solid var(--cv-border);">
                <button type="button" class="btn btn-sm fw-semibold rounded-3 px-3 sm-btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-sm fw-bold rounded-3 px-3" style="height: 36px; background: var(--cv-yellow); color: var(--cv-ink); border: 1px solid #eab308;">Buat Tim</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal: Tambah Solo --}}
<div class="modal fade" id="modalAddSolo" tabindex="-1" aria-labelledby="addSoloLabel" aria-hidden="true" style="z-index: 1055;">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('admin.solo.store', $current_season->id) }}" method="POST" class="modal-content border-0 shadow-lg rounded-4 text-start">
            @csrf
            <div class="modal-header px-4 py-3" style="border-bottom: 1px solid var(--cv-border);">
                <h2 class="fw-bold mb-0" id="addSoloLabel" style="font-size: 1rem; color: var(--cv-ink);">Tambah Solo Player</h2>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Tutup dialog"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="sm-form-label" for="addSoloWa">No. WhatsApp</label>
                    <input type="text" id="addSoloWa" name="wa_number" class="form-control sm-input tabular-nums" placeholder="081234567890" required>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="sm-form-label" for="addSoloRole">Role Utama</label>
                        <select id="addSoloRole" name="role" class="form-select sm-input" required>
                            @foreach($roles as $role)
                                <option value="{{ $role }}">{{ $role }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="sm-form-label" for="addSoloRank">Rank</label>
                        <select id="addSoloRank" name="rank" class="form-select sm-input" required>
                            @foreach($ranks as $rank)
                                <option value="{{ $rank }}">{{ $rank }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="row g-2 mb-0">
                    <div class="col-6">
                        <label class="sm-form-label" for="addSoloAmount">Nominal (Rp)</label>
                        <input type="number" id="addSoloAmount" name="amount_paid" class="form-control sm-input tabular-nums" value="8000" required>
                    </div>
                    <div class="col-6">
                        <label class="sm-form-label" for="addSoloStatus">Status</label>
                        <select id="addSoloStatus" name="status" class="form-select sm-input" required>
                            <option value="PAID">Lunas (PAID)</option>
                            <option value="PENDING">Pending</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer px-4 py-3" style="border-top: 1px solid var(--cv-border);">
                <button type="button" class="btn btn-sm fw-semibold rounded-3 px-3 sm-btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-sm fw-bold rounded-3 px-3" style="height: 36px; background: var(--cv-yellow); color: var(--cv-ink); border: 1px solid #eab308;">Simpan Player</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal: Bulk Add Solo --}}
<div class="modal fade" id="modalBulkSolo" tabindex="-1" aria-labelledby="bulkSoloLabel" aria-hidden="true" style="z-index: 1055;">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('admin.solo.bulkStore', $current_season->id) }}" method="POST" class="modal-content border-0 shadow-lg rounded-4 text-start">
            @csrf
            <div class="modal-header px-4 py-3" style="border-bottom: 1px solid var(--cv-border);">
                <h2 class="fw-bold mb-0" id="bulkSoloLabel" style="font-size: 1rem; color: var(--cv-ink);">Bulk Add Solo Players</h2>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Tutup dialog"></button>
            </div>
            <div class="modal-body p-4">
                <div class="rounded-3 p-2 px-3 mb-3 small" style="background: #f0f9ff; border: 1px solid #bae6fd; color: #0c4a6e;">
                    Format per baris: <code>No. WA | Role | Rank</code>
                </div>
                <div class="mb-3">
                    <textarea name="bulk_data" class="form-control sm-input" rows="6" placeholder="08123456789 | Roamer | Legend&#10;08122233344 | Gold Lane | Mythic" required style="font-family: ui-monospace, SFMono-Regular, Menlo, monospace;"></textarea>
                </div>
                <div class="row g-2 mb-0">
                    <div class="col-6">
                        <label class="sm-form-label" for="bulkSoloAmount">Nominal per Player</label>
                        <input type="number" id="bulkSoloAmount" name="default_amount" class="form-control sm-input tabular-nums" value="8000" required>
                    </div>
                    <div class="col-6">
                        <label class="sm-form-label" for="bulkSoloStatus">Status Default</label>
                        <select id="bulkSoloStatus" name="default_status" class="form-select sm-input" required>
                            <option value="PAID">Lunas (PAID)</option>
                            <option value="PENDING">Pending</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer px-4 py-3" style="border-top: 1px solid var(--cv-border);">
                <button type="button" class="btn btn-sm fw-semibold rounded-3 px-3 sm-btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-sm fw-bold rounded-3 px-3" style="height: 36px; background: var(--cv-ink); color: #fff;">Import Players</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal: Edit Solo Player --}}
<div class="modal fade" id="modalEditSoloPlayer" tabindex="-1" aria-labelledby="editSoloLabel" aria-hidden="true" style="z-index: 1055;">
    <div class="modal-dialog modal-dialog-centered">
        <form id="formEditSolo" method="POST" class="modal-content border-0 shadow-lg rounded-4 text-start">
            @csrf
            <div class="modal-header px-4 py-3" style="border-bottom: 1px solid var(--cv-border);">
                <h2 class="fw-bold mb-0" id="editSoloLabel" style="font-size: 1rem; color: var(--cv-ink);">Edit Solo Player</h2>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Tutup dialog"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="sm-form-label" for="edit_wa_number">No. WhatsApp</label>
                    <input type="text" name="wa_number" id="edit_wa_number" class="form-control sm-input tabular-nums" required>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="sm-form-label" for="edit_role">Role Utama</label>
                        <select name="role" id="edit_role" class="form-select sm-input" required>
                            @foreach($roles as $role)
                                <option value="{{ $role }}">{{ $role }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="sm-form-label" for="edit_rank">Rank</label>
                        <select name="rank" id="edit_rank" class="form-select sm-input" required>
                            @foreach($ranks as $rank)
                                <option value="{{ $rank }}">{{ $rank }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="row g-2 mb-0">
                    <div class="col-6">
                        <label class="sm-form-label" for="edit_amount_paid">Nominal (Rp)</label>
                        <input type="number" name="amount_paid" id="edit_amount_paid" class="form-control sm-input tabular-nums" required>
                    </div>
                    <div class="col-6">
                        <label class="sm-form-label" for="edit_status">Status</label>
                        <select name="status" id="edit_status" class="form-select sm-input" required>
                            <option value="PAID">Lunas (PAID)</option>
                            <option value="PENDING">Pending</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer px-4 py-3" style="border-top: 1px solid var(--cv-border);">
                <button type="button" class="btn btn-sm fw-semibold rounded-3 px-3 sm-btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-sm fw-bold rounded-3 px-3" style="height: 36px; background: var(--cv-yellow); color: var(--cv-ink); border: 1px solid #eab308;">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal: Edit Team Details --}}
<div class="modal fade" id="modalEditTeamDetails" tabindex="-1" aria-labelledby="editTeamDetailsLabel" aria-hidden="true" style="z-index: 1055;">
    <div class="modal-dialog modal-dialog-centered">
        <form id="formEditTeamDetails" method="POST" class="modal-content border-0 shadow-lg rounded-4 text-start">
            @csrf
            <div class="modal-header px-4 py-3" style="border-bottom: 1px solid var(--cv-border);">
                <h2 class="fw-bold mb-0" id="editTeamDetailsLabel" style="font-size: 1rem; color: var(--cv-ink);">Edit Detail Tim Solo</h2>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Tutup dialog"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="sm-form-label" for="edit_team_name_input">Nama Tim</label>
                    <input type="text" name="name" id="edit_team_name_input" class="form-control sm-input" required>
                </div>
                <div class="mb-0">
                    <label class="sm-form-label" for="edit_team_wa_input">WhatsApp Perwakilan</label>
                    <input type="text" name="wa_number" id="edit_team_wa_input" class="form-control sm-input tabular-nums" required>
                </div>
            </div>
            <div class="modal-footer px-4 py-3" style="border-top: 1px solid var(--cv-border);">
                <button type="button" class="btn btn-sm fw-semibold rounded-3 px-3 sm-btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-sm fw-bold rounded-3 px-3" style="height: 36px; background: var(--cv-yellow); color: var(--cv-ink); border: 1px solid #eab308;">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<style>
    .cv-card {
        background: var(--cv-surface);
        border: 1px solid var(--cv-border);
        border-radius: 16px;
        box-shadow: var(--cv-shadow-sm);
    }
    .sm-btn-secondary {
        height: 38px;
        background: #fff;
        color: var(--cv-ink);
        border: 1px solid var(--cv-border-strong);
        font-size: 0.82rem;
    }
    .sm-btn-secondary:hover {
        background: #f8fafc;
        color: var(--cv-ink);
    }
    .sm-count-pill {
        display: inline-flex;
        align-items: center;
        padding: 2px 8px;
        border-radius: 999px;
        background: #f1f5f9;
        color: var(--cv-muted);
        font-size: 0.72rem;
        font-weight: 700;
    }
    .sm-role-box {
        padding: 12px;
        background: #f8fafc;
        border: 1px solid var(--cv-border);
        border-radius: 12px;
    }
    .sm-role-title {
        font-size: 0.74rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: var(--cv-ink-soft);
    }
    .sm-player-card {
        padding: 10px 12px;
        background: #fff;
        border: 1px solid var(--cv-border);
        border-left: 3px solid #eab308;
        border-radius: 10px;
        cursor: grab;
        transition: border-color 0.16s ease, box-shadow 0.16s ease, opacity 0.16s ease;
    }
    .sm-player-card.is-linked {
        border-left-color: #7c3aed;
    }
    .sm-player-card.is-assigned {
        border-left-color: #0891b2;
    }
    .sm-player-card:active {
        cursor: grabbing;
    }
    .sm-rank-pill {
        display: inline-flex;
        padding: 2px 7px;
        border-radius: 6px;
        background: #f1f5f9;
        color: var(--cv-ink-soft);
        font-size: 0.66rem;
        font-weight: 700;
        white-space: nowrap;
    }
    .sm-linked-pill {
        display: inline-flex;
        align-items: center;
        gap: 2px;
        padding: 1px 6px;
        border-radius: 999px;
        background: #f5f3ff;
        color: #6d28d9;
        font-size: 0.66rem;
        font-weight: 700;
    }
    .sm-team-card {
        border: 1px solid var(--cv-border);
        border-radius: 14px;
        overflow: hidden;
        background: #fff;
    }
    .sm-team-header {
        padding: 12px 14px;
        background: #fffbeb;
        border-bottom: 1px solid #fde68a;
    }
    .sm-capacity-pill {
        padding: 2px 8px;
        border-radius: 999px;
        background: var(--cv-ink);
        color: #fff;
        font-size: 0.7rem;
        font-weight: 700;
    }
    .sm-role-chip {
        display: inline-flex;
        padding: 2px 7px;
        border-radius: 6px;
        background: #fff;
        border: 1px solid #e2e8f0;
        color: #64748b;
        font-size: 0.64rem;
        font-weight: 700;
    }
    .sm-role-chip.filled {
        background: #ecfdf5;
        border-color: #a7f3d0;
        color: #047857;
    }
    .sm-mini-btn {
        width: 24px;
        height: 24px;
        padding: 0;
        border-radius: 6px;
        border: 0;
        background: transparent;
        color: var(--cv-muted);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.78rem;
    }
    .sm-mini-btn:hover {
        background: rgba(15, 23, 42, 0.06);
        color: var(--cv-ink);
    }
    .sm-empty-slot {
        text-align: center;
        padding: 10px;
        border-radius: 10px;
        border: 1px dashed #cbd5e1;
        font-size: 0.76rem;
        color: var(--cv-muted);
    }
    .sm-form-label {
        display: block;
        font-size: 0.76rem;
        font-weight: 700;
        color: var(--cv-ink-soft);
        margin-bottom: 5px;
    }
    .sm-input {
        font-size: 0.85rem;
        border-radius: 10px;
        border: 1px solid var(--cv-border);
        background-color: #f8fafc;
        color: var(--cv-ink);
        padding: 8px 12px;
    }
    .sm-input:focus {
        background-color: #fff;
        border-color: var(--cv-ink);
        box-shadow: 0 0 0 3px rgba(250, 204, 21, 0.35);
    }

    /* Drag states */
    .drag-item.dragging-active { opacity: 0.45; transform: scale(0.97); }
    .drag-over { background-color: #fef9c3 !important; outline: 2px dashed #eab308; outline-offset: -4px; }
    .team-drop-zone.zone-invalid-capacity,
    .team-drop-zone.zone-invalid-role {
        background-color: #fef2f2 !important;
        outline: 2px dashed #ef4444;
        outline-offset: -4px;
    }
    .team-drop-zone.zone-invalid-capacity::after {
        content: "Slot tidak cukup";
        display: block;
        text-align: center;
        color: #dc2626;
        font-size: 0.74rem;
        font-weight: 700;
        margin-top: 8px;
    }
    .team-drop-zone.zone-invalid-role::after {
        content: "Role bentrok";
        display: block;
        text-align: center;
        color: #dc2626;
        font-size: 0.74rem;
        font-weight: 700;
        margin-top: 8px;
    }
    .duotrio-highlight {
        border-color: #7c3aed !important;
        box-shadow: 0 0 0 2px rgba(124, 58, 237, 0.25) !important;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const draggables = document.querySelectorAll('.drag-item');
        const dropZones = document.querySelectorAll('.team-drop-zone');

        draggables.forEach(draggable => {
            const wa = draggable.getAttribute('data-wa');
            const playerId = draggable.getAttribute('data-id');

            draggable.addEventListener('mouseenter', () => {
                if (wa && wa !== '-') {
                    const mates = document.querySelectorAll(`.drag-item[data-wa="${wa}"]`);
                    if (mates.length > 1) {
                        mates.forEach(m => m.classList.add('duotrio-highlight'));
                    }
                }
            });

            draggable.addEventListener('mouseleave', () => {
                document.querySelectorAll('.duotrio-highlight').forEach(h => h.classList.remove('duotrio-highlight'));
            });

            draggable.addEventListener('dragstart', (e) => {
                draggable.classList.add('dragging-active');
                const mates = document.querySelectorAll(`.drag-item[data-wa="${wa}"]`);
                const ids = [];
                const roles = [];
                mates.forEach(mate => {
                    ids.push(mate.getAttribute('data-id'));
                    const rAttr = mate.getAttribute('data-role');
                    roles.push(rAttr ? rAttr.toLowerCase().trim() : 'roamer');
                });

                e.dataTransfer.setData('text/plain', JSON.stringify({
                    player_id: playerId,
                    wa_number: wa,
                    mate_ids: ids,
                    roles: roles
                }));

                dropZones.forEach(zone => {
                    const cardEl = zone.closest('.sm-team-card');
                    const countEl = cardEl ? cardEl.querySelector('[data-team-count]') : null;
                    const currentPlayersCount = countEl ? parseInt(countEl.getAttribute('data-team-count'), 10) : 0;

                    if (currentPlayersCount + ids.length > 5) {
                        zone.classList.add('zone-invalid-capacity');
                        return;
                    }

                    const existingRoles = [];
                    zone.querySelectorAll('.drag-item').forEach(card => {
                        if (ids.includes(card.getAttribute('data-id'))) return;
                        const cardRole = card.getAttribute('data-role');
                        if (cardRole) existingRoles.push(cardRole.toLowerCase().trim());
                    });

                    let conflict = false;
                    roles.forEach(r => { if (existingRoles.includes(r)) conflict = true; });
                    if (new Set(roles).size !== roles.length) conflict = true;

                    if (conflict) zone.classList.add('zone-invalid-role');
                });
            });

            draggable.addEventListener('dragend', () => {
                draggable.classList.remove('dragging-active');
                dropZones.forEach(zone => zone.classList.remove('zone-invalid-capacity', 'zone-invalid-role'));
            });
        });

        dropZones.forEach(zone => {
            zone.addEventListener('dragover', (e) => {
                e.preventDefault();
                if (!zone.classList.contains('zone-invalid-capacity') && !zone.classList.contains('zone-invalid-role')) {
                    zone.classList.add('drag-over');
                }
            });

            zone.addEventListener('dragleave', () => zone.classList.remove('drag-over'));

            zone.addEventListener('drop', (e) => {
                e.preventDefault();
                zone.classList.remove('drag-over');

                if (zone.classList.contains('zone-invalid-capacity')) {
                    alert('Gagal! Slot tim tidak mencukupi untuk memasukkan kelompok ini.');
                    return;
                }
                if (zone.classList.contains('zone-invalid-role')) {
                    alert('Gagal! Role bentrok dengan player yang sudah ada di tim ini.');
                    return;
                }

                try {
                    const data = JSON.parse(e.dataTransfer.getData('text/plain'));
                    const teamId = zone.getAttribute('data-team-id');
                    updatePlayerTeamAPI(data.player_id, teamId);
                } catch (err) {
                    console.error('Drop parsing error', err);
                }
            });
        });
    });

    function movePlayerToPool(playerId) {
        updatePlayerTeamAPI(playerId, null);
    }

    function updatePlayerTeamAPI(playerId, teamId) {
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        fetch("{{ route('admin.solo.updatePlayerTeam', $current_season->id) }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({ player_id: playerId, team_id: teamId })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                window.location.reload();
            } else {
                alert(data.message || 'Gagal memindahkan player.');
            }
        })
        .catch(() => alert('Terjadi kesalahan jaringan.'));
    }

    function openEditPlayerModal(player) {
        const form = document.getElementById('formEditSolo');
        form.action = `/admin/solo-matchmaker/update/${player.id}`;
        document.getElementById('edit_wa_number').value = player.wa_number;
        document.getElementById('edit_role').value = player.role;
        document.getElementById('edit_rank').value = player.rank;
        document.getElementById('edit_amount_paid').value = player.amount_paid;
        document.getElementById('edit_status').value = player.status;
        new bootstrap.Modal(document.getElementById('modalEditSoloPlayer')).show();
    }

    function openEditTeamModal(team) {
        const form = document.getElementById('formEditTeamDetails');
        form.action = `/admin/solo-matchmaker/team/update/${team.id}`;
        document.getElementById('edit_team_name_input').value = team.name;
        document.getElementById('edit_team_wa_input').value = team.wa_number;
        new bootstrap.Modal(document.getElementById('modalEditTeamDetails')).show();
    }

    function copyToClipboard(text, element) {
        if (!navigator.clipboard) {
            const textArea = document.createElement('textarea');
            textArea.value = text;
            document.body.appendChild(textArea);
            textArea.focus();
            textArea.select();
            try {
                document.execCommand('copy');
                showCopySuccess(element);
            } catch (err) {}
            document.body.removeChild(textArea);
            return;
        }
        navigator.clipboard.writeText(text).then(() => showCopySuccess(element));
    }

    function showCopySuccess(element) {
        const originalHTML = element.innerHTML;
        element.innerHTML = '<i class="bi bi-check2" style="color:#16a34a;"></i>';
        setTimeout(() => { element.innerHTML = originalHTML; }, 1500);
    }
</script>
@endsection
