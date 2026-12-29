@extends('layouts.admin')

@section('title', 'Catatan Admin')

@section('content')
<div class="container-fluid p-0">
    {{-- Page Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="fw-bold mb-1" style="font-size: 1.6rem; letter-spacing: -0.025em; color: var(--cv-ink);">
                Catatan Admin
            </h1>
            <p class="mb-0" style="font-size: 0.875rem; color: var(--cv-muted);">
                Memo dan koordinasi internal tim.
            </p>
        </div>

        <button type="button"
                class="btn btn-sm fw-bold rounded-3 px-3 d-inline-flex align-items-center gap-2"
                style="height: 38px; background: var(--cv-yellow); color: var(--cv-ink); border: 1px solid #eab308; font-size: 0.84rem;"
                onclick="createNewNote()">
            <i class="bi bi-plus-lg" aria-hidden="true"></i>
            <span>Catatan Baru</span>
        </button>
    </div>

    <div class="row g-3">
        {{-- Left: Notes List --}}
        <div class="col-12 col-lg-4 col-xl-3">
            <section class="cv-card p-3 h-100 d-flex flex-column" aria-label="Daftar catatan admin">
                <div class="nt-search mb-3">
                    <label for="searchNotes" class="visually-hidden">Cari judul catatan</label>
                    <i class="bi bi-search" aria-hidden="true"></i>
                    <input type="search" id="searchNotes" placeholder="Cari catatan..." autocomplete="off">
                </div>

                <div class="nt-list flex-grow-1" id="notesList">
                    @forelse($all_notes as $n)
                        @php
                            $excerpt = trim(strip_tags($n->content ?? ''));
                            $excerpt = mb_strlen($excerpt) > 64 ? mb_substr($excerpt, 0, 64) . '…' : ($excerpt ?: 'Belum ada isi catatan.');
                            $isActive = isset($current_note) && $current_note->id == $n->id;
                        @endphp
                        <a href="{{ route('admin.notes.index', ['id' => $n->id]) }}"
                           class="nt-item note-item-link {{ $isActive ? 'active' : '' }}"
                           data-title="{{ strtolower($n->title ?? '') }}"
                           @if($isActive) aria-current="true" @endif>
                            <div class="nt-item-title text-truncate">{{ $n->title ?: 'Tanpa Judul' }}</div>
                            <div class="nt-item-excerpt">{{ $excerpt }}</div>
                            <div class="nt-item-time tabular-nums">
                                {{ date('d M Y, H:i', strtotime($n->updated_at)) }}
                            </div>
                        </a>
                    @empty
                        <div class="text-center py-5 px-2" style="color: var(--cv-muted);">
                            <i class="bi bi-journal-text fs-4 d-block mb-2 opacity-50" aria-hidden="true"></i>
                            <div style="font-size: 0.82rem;">Belum ada catatan.</div>
                        </div>
                    @endforelse
                </div>
            </section>
        </div>

        {{-- Right: Editor Panel --}}
        <div class="col-12 col-lg-8 col-xl-9">
            @if(isset($current_note))
                <section class="cv-card nt-editor d-flex flex-column" aria-label="Editor catatan">
                    {{-- Header --}}
                    <div class="nt-editor-header d-flex justify-content-between align-items-center gap-3">
                        <label for="noteTitle" class="visually-hidden">Judul catatan</label>
                        <input type="text"
                               id="noteTitle"
                               class="nt-title-input"
                               value="{{ $current_note->title }}"
                               placeholder="Judul catatan...">

                        <button type="button"
                                class="btn nt-delete-btn flex-shrink-0"
                                onclick="deleteNote({{ $current_note->id }})"
                                title="Hapus catatan"
                                aria-label="Hapus catatan">
                            <i class="bi bi-trash3" aria-hidden="true"></i>
                        </button>
                    </div>

                    {{-- Body --}}
                    <div class="nt-editor-body flex-grow-1 d-flex flex-column">
                        <label for="adminNoteArea" class="visually-hidden">Isi catatan</label>
                        <textarea id="adminNoteArea"
                                  class="nt-textarea flex-grow-1"
                                  placeholder="Tulis rencana turnamen, catatan koordinasi, atau memo internal di sini...">{{ $current_note->content }}</textarea>
                    </div>

                    {{-- Footer --}}
                    <div class="nt-editor-footer d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div class="d-flex flex-wrap align-items-center gap-3">
                            <span id="save-status" class="nt-status saved">
                                <i class="bi bi-check2" aria-hidden="true"></i>
                                <span>Tersimpan</span>
                            </span>
                            <span class="tabular-nums" style="font-size: 0.76rem; color: var(--cv-muted);">
                                Diperbarui <strong id="last-updated" style="color: var(--cv-ink-soft);">{{ date('d M Y H:i', strtotime($current_note->updated_at)) }}</strong>
                            </span>
                        </div>

                        <button type="button"
                                id="manualSave"
                                class="btn btn-sm fw-bold rounded-3 px-3 d-inline-flex align-items-center gap-2"
                                style="height: 36px; background: var(--cv-ink); color: #fff; font-size: 0.8rem;">
                            <i class="bi bi-check-lg" aria-hidden="true"></i>
                            <span>Simpan</span>
                        </button>
                    </div>
                </section>
            @else
                <section class="cv-card nt-editor d-flex flex-column justify-content-center align-items-center text-center p-5">
                    <div class="mb-3 d-inline-flex align-items-center justify-content-center rounded-circle"
                         style="width: 52px; height: 52px; background: #f1f5f9; color: #64748b;">
                        <i class="bi bi-journal-text fs-4" aria-hidden="true"></i>
                    </div>
                    <h2 class="fw-bold mb-1" style="font-size: 1.05rem; color: var(--cv-ink);">Belum ada catatan dipilih</h2>
                    <p class="mb-3" style="font-size: 0.85rem; color: var(--cv-muted); max-width: 320px;">
                        Pilih catatan di sebelah kiri atau buat catatan baru untuk mulai menulis.
                    </p>
                    <button type="button"
                            class="btn btn-sm fw-bold rounded-3 px-3 d-inline-flex align-items-center gap-2"
                            style="height: 36px; background: var(--cv-yellow); color: var(--cv-ink); border: 1px solid #eab308; font-size: 0.82rem;"
                            onclick="createNewNote()">
                        <i class="bi bi-plus-lg" aria-hidden="true"></i>
                        <span>Buat Catatan Baru</span>
                    </button>
                </section>
            @endif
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
    .nt-search {
        position: relative;
        display: flex;
        align-items: center;
    }
    .nt-search i {
        position: absolute;
        left: 12px;
        color: var(--cv-muted);
        font-size: 0.85rem;
        pointer-events: none;
    }
    .nt-search input {
        width: 100%;
        height: 38px;
        padding: 0 12px 0 34px;
        background: #f8fafc;
        border: 1px solid var(--cv-border);
        border-radius: 10px;
        font-size: 0.84rem;
        color: var(--cv-ink);
    }
    .nt-search input:focus {
        background: #fff;
        border-color: var(--cv-ink);
        outline: none;
        box-shadow: 0 0 0 3px rgba(250, 204, 21, 0.35);
    }
    .nt-list {
        max-height: calc(100vh - 280px);
        overflow-y: auto;
        display: flex;
        flex-direction: column;
        gap: 8px;
        padding-right: 2px;
    }
    .nt-item {
        display: block;
        text-decoration: none;
        padding: 12px 14px;
        border-radius: 12px;
        border: 1px solid var(--cv-border);
        background: #fff;
        transition: background-color 0.16s ease, border-color 0.16s ease;
    }
    .nt-item:hover {
        background: #f8fafc;
        border-color: var(--cv-border-strong);
    }
    .nt-item.active {
        background: linear-gradient(90deg, #fef9c3 0%, #fffef5 100%);
        border-color: #fde047;
    }
    .nt-item-title {
        font-size: 0.86rem;
        font-weight: 700;
        color: var(--cv-ink);
        margin-bottom: 3px;
    }
    .nt-item-excerpt {
        font-size: 0.76rem;
        color: var(--cv-muted);
        line-height: 1.4;
        margin-bottom: 6px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .nt-item-time {
        font-size: 0.7rem;
        font-weight: 600;
        color: var(--cv-muted);
    }
    .nt-item.active .nt-item-time {
        color: var(--cv-yellow-ink);
    }

    /* Editor */
    .nt-editor {
        min-height: calc(100vh - 210px);
        overflow: hidden;
    }
    .nt-editor-header {
        padding: 20px 24px;
        border-bottom: 1px solid var(--cv-border);
    }
    .nt-title-input {
        width: 100%;
        border: 0;
        outline: none;
        background: transparent;
        font-size: 1.35rem;
        font-weight: 700;
        letter-spacing: -0.02em;
        color: var(--cv-ink);
        padding: 0;
    }
    .nt-title-input::placeholder {
        color: #94a3b8;
    }
    .nt-delete-btn {
        width: 36px;
        height: 36px;
        padding: 0;
        border-radius: 10px;
        border: 1px solid var(--cv-border);
        background: #fff;
        color: #dc2626;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .nt-delete-btn:hover {
        background: #fef2f2;
        border-color: #fecaca;
        color: #b91c1c;
    }
    .nt-editor-body {
        padding: 20px 24px;
    }
    .nt-textarea {
        width: 100%;
        min-height: 340px;
        border: 0;
        outline: none;
        resize: none;
        background: transparent;
        font-size: 0.92rem;
        line-height: 1.75;
        color: var(--cv-ink-soft);
        padding: 0;
    }
    .nt-textarea::placeholder {
        color: #94a3b8;
    }
    .nt-editor-footer {
        padding: 14px 24px;
        border-top: 1px solid var(--cv-border);
        background: #fafafa;
    }
    .nt-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 0.74rem;
        font-weight: 700;
    }
    .nt-status.saved {
        background: #ecfdf5;
        color: #047857;
    }
    .nt-status.saving {
        background: var(--cv-yellow-soft);
        color: var(--cv-yellow-ink);
    }
    .nt-status.error {
        background: #fef2f2;
        color: #b91c1c;
    }

    @media (max-width: 991.98px) {
        .nt-list {
            max-height: 240px;
        }
        .nt-editor {
            min-height: 460px;
        }
        .nt-editor-header, .nt-editor-body, .nt-editor-footer {
            padding: 16px;
        }
        .nt-title-input {
            font-size: 1.15rem;
        }
        .nt-textarea {
            min-height: 260px;
        }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchNotes');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const query = this.value.toLowerCase().trim();
            document.querySelectorAll('.note-item-link').forEach(card => {
                const title = card.getAttribute('data-title') || '';
                card.style.display = title.includes(query) ? 'block' : 'none';
            });
        });
    }

    const noteArea = document.getElementById('adminNoteArea');
    const noteTitle = document.getElementById('noteTitle');
    const saveStatus = document.getElementById('save-status');
    const lastUpdated = document.getElementById('last-updated');
    let timeout = null;

    function setStatus(state, text) {
        if (!saveStatus) return;
        saveStatus.className = 'nt-status ' + state;
        if (state === 'saving') {
            saveStatus.innerHTML = '<span class="spinner-border spinner-border-sm" style="width:12px;height:12px;" role="status" aria-hidden="true"></span><span>' + text + '</span>';
        } else if (state === 'error') {
            saveStatus.innerHTML = '<i class="bi bi-x-circle" aria-hidden="true"></i><span>' + text + '</span>';
        } else {
            saveStatus.innerHTML = '<i class="bi bi-check2" aria-hidden="true"></i><span>' + text + '</span>';
        }
    }

    function saveNote(withAlert = false) {
        if (!noteArea || !noteTitle) return;
        setStatus('saving', 'Menyimpan...');

        fetch("{{ route('admin.notes.update', $current_note->id ?? 0) }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                title: noteTitle.value || 'Tanpa Judul',
                content: noteArea.value
            })
        })
        .then(response => {
            if (!response.ok) throw new Error('Network error');
            return response.json();
        })
        .then(data => {
            setStatus('saved', 'Tersimpan');
            if (data.updated_at && lastUpdated) {
                lastUpdated.innerText = data.updated_at;
            }

            const activeCard = document.querySelector('.nt-item.active');
            if (activeCard) {
                const titleVal = noteTitle.value || 'Tanpa Judul';
                const titleEl = activeCard.querySelector('.nt-item-title');
                const excerptEl = activeCard.querySelector('.nt-item-excerpt');
                if (titleEl) titleEl.innerText = titleVal;
                activeCard.setAttribute('data-title', titleVal.toLowerCase());
                if (excerptEl) {
                    const plainText = noteArea.value.replace(/<\/?[^>]+(>|$)/g, '').trim();
                    excerptEl.innerText = plainText.length > 64 ? plainText.substring(0, 64) + '…' : (plainText || 'Belum ada isi catatan.');
                }
            }

            if (withAlert) {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: 'Catatan disimpan',
                    showConfirmButton: false,
                    timer: 1500,
                    background: '#ffffff',
                    color: '#111827'
                });
            }
        })
        .catch(() => {
            setStatus('error', 'Gagal menyimpan');
        });
    }

    if (noteArea && noteTitle) {
        [noteArea, noteTitle].forEach(el => {
            el.addEventListener('input', () => {
                clearTimeout(timeout);
                setStatus('saving', 'Mengetik...');
                timeout = setTimeout(() => saveNote(false), 1800);
            });
        });

        const manualSaveBtn = document.getElementById('manualSave');
        if (manualSaveBtn) {
            manualSaveBtn.addEventListener('click', () => saveNote(true));
        }
    }
});

function createNewNote() {
    Swal.fire({
        title: 'Judul Catatan Baru',
        input: 'text',
        inputPlaceholder: 'Misal: Rencana Sponsor Turnamen...',
        showCancelButton: true,
        confirmButtonText: 'Buat Catatan',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#facc15',
        cancelButtonColor: '#64748b',
        background: '#ffffff',
        color: '#111827',
        customClass: {
            confirmButton: 'btn btn-sm fw-bold rounded-3 px-3 text-dark',
            cancelButton: 'btn btn-sm fw-semibold rounded-3 px-3'
        }
    }).then((result) => {
        if (result.isConfirmed && result.value && result.value.trim()) {
            window.location.href = "{{ route('admin.notes.store') }}?title=" + encodeURIComponent(result.value.trim());
        }
    });
}

function deleteNote(id) {
    Swal.fire({
        title: 'Hapus catatan ini?',
        text: 'Konten catatan akan hilang secara permanen.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#64748b',
        background: '#ffffff',
        color: '#111827'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = "/admin/notes/delete/" + id;
        }
    });
}
</script>
@endsection
