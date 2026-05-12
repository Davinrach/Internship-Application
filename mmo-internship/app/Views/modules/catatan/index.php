<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<!-- Quill.js dari unpkg (alternatif CDN) -->
<link href="https://unpkg.com/quill@1.3.7/dist/quill.snow.css" rel="stylesheet">

<style>
    .note-input-container {
        max-width: 600px;
        margin: 0 auto 40px auto;
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 8px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.2);
        transition: box-shadow 0.2s;
        overflow: hidden;
    }
    .note-input-container:focus-within {
        box-shadow: 0 3px 8px rgba(0,0,0,0.3);
    }
    .input-collapsed {
        padding: 12px 16px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        cursor: text;
        color: var(--text-secondary);
        font-weight: 500;
    }
    .input-expanded { display: none; }

    /* Quill Dark Mode */
    #editor-container {
        min-height: 100px;
        border: none !important;
        font-size: 0.95rem;
        font-family: 'Poppins', sans-serif !important;
    }
    .ql-toolbar.ql-snow {
        border: none !important;
        border-top: 1px solid var(--border-color) !important;
        padding: 8px !important;
        background: rgba(0,0,0,0.05) !important;
    }
    .ql-snow .ql-stroke { stroke: var(--text-secondary) !important; }
    .ql-snow .ql-fill { fill: var(--text-secondary) !important; }
    .ql-snow .ql-picker { color: var(--text-secondary) !important; }
    .ql-container.ql-snow { border: none !important; }
    .ql-editor { color: var(--text-primary); }
    .ql-editor.ql-blank::before { color: var(--text-secondary) !important; font-style: normal !important; }

    /* Section Titles */
    .notes-section-title {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        color: var(--text-secondary);
        margin: 30px 0 12px 5px;
        font-weight: 600;
    }

    /* Notes Grid */
    .notes-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
        gap: 15px;
        align-items: start;
        margin-bottom: 10px;
    }

    /* Note Card */
    .keep-card {
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: 8px;
        padding: 15px 15px 10px 15px;
        position: relative;   /* <-- PENTING: parent untuk pin absolute */
        transition: box-shadow 0.2s;
        cursor: pointer;
        word-wrap: break-word;
    }
    .keep-card:hover { box-shadow: 0 2px 10px rgba(0,0,0,0.35); }
    /* Tampilkan pin & aksi saat hover */
    .keep-card:hover .pin-btn-card { opacity: 1; }
    .keep-card:hover .card-actions { opacity: 1; }

    /* === PIN BUTTON === */
    /* Form wrapper yang diposisikan absolute di sudut kanan atas kartu */
    .pin-form {
        position: absolute;
        top: 8px;
        right: 8px;
        margin: 0;
        z-index: 5;
    }
    .pin-btn-card {
        opacity: 0;           /* Tersembunyi by default (belum di-pin) */
        transition: opacity 0.2s, color 0.2s;
        background: none;
        border: none;
        cursor: pointer;
        color: var(--text-secondary);
        font-size: 1rem;
        padding: 4px;
        line-height: 1;
        display: block;
    }
    /* Saat SUDAH di-pin: SELALU terlihat & berwarna accent */
    .pin-btn-card.is-pinned {
        opacity: 1;
        color: var(--accent-color);
    }
    /* Saat BELUM di-pin: muncul saat hover kartu */
    .keep-card:hover .pin-btn-card { opacity: 1; }
    .pin-btn-card:hover { color: var(--accent-color); }

    /* Card Actions (bottom) */
    .card-actions {
        opacity: 0;
        display: flex;
        gap: 8px;
        margin-top: 12px;
        padding-top: 8px;
        border-top: 1px solid var(--border-color);
        transition: opacity 0.2s;
    }
    .action-btn {
        background: none;
        border: none;
        color: var(--text-secondary);
        cursor: pointer;
        font-size: 0.8rem;
        padding: 4px 8px;
        border-radius: 4px;
        display: flex; align-items: center; gap: 4px;
        transition: 0.15s;
        font-family: 'Poppins', sans-serif;
    }
    .action-btn:hover { background: rgba(127,127,127,0.15); color: var(--text-primary); }

    /* Form input inside editor area */
    .note-title-input {
        width: 100%;
        border: none;
        background: transparent;
        padding: 12px 40px 12px 16px;
        font-size: 1.05rem;
        font-weight: 600;
        color: var(--text-primary);
        outline: none;
        font-family: 'Poppins', sans-serif;
        box-sizing: border-box;
    }

    /* Dark mode cards */
    [data-theme="dark"] .note-input-container,
    [data-theme="dark"] .keep-card { background: #1e293b; }

    /* Image inside cards */
    .keep-card img { max-width: 100%; height: auto; border-radius: 4px; margin: 4px 0; }
</style>

<!-- Page Title -->
<div style="margin-bottom: 30px; text-align: center;">
    <h2 style="margin: 0; font-size: 1.4rem; font-weight: 600; color: var(--text-primary);">Catatan Pribadi</h2>
</div>

<!-- ===== INPUT AREA ===== -->
<div class="note-input-container" id="keep-input-wrapper">
    <!-- Collapsed Bar -->
    <div class="input-collapsed" id="input-placeholder" onclick="expandInput()">
        <span>Buat catatan...</span>
        <div style="display:flex; gap:15px;">
            <i class="fi fi-rr-check-box"></i>
            <i class="fi fi-rr-brush"></i>
            <i class="fi fi-rr-picture"></i>
        </div>
    </div>

    <!-- Expanded Editor -->
    <div class="input-expanded" id="input-full">
        <form action="<?= base_url('mmo-internship/catatan/store') ?>" method="post" id="note-form">
            <input type="hidden" name="id"         id="edit_note_id">
            <input type="hidden" name="content"    id="note_content_hidden">
            <input type="hidden" name="is_pinned"  id="is_pinned_input" value="0">

            <!-- Title row + pin toggle -->
            <div style="position: relative;">
                <input type="text" name="title" id="note_title" class="note-title-input" placeholder="Judul" autocomplete="off">
                <button type="button" id="pin-btn-form" onclick="togglePinForm()"
                    style="position:absolute; top:50%; right:10px; transform:translateY(-50%);
                           background:none; border:none; cursor:pointer; font-size:1rem;
                           color:var(--text-secondary); transition:color 0.2s;">
                    <i class="fi fi-rr-thumbtack"></i>
                </button>
            </div>

            <!-- Quill Editor -->
            <div id="editor-container"></div>

            <!-- Footer buttons -->
            <div style="display:flex; justify-content:flex-end; gap:10px; padding:10px 16px;">
                <button type="button" onclick="collapseInput()"
                    style="background:none; border:none; cursor:pointer; font-weight:600; font-size:0.85rem; color:var(--text-secondary); font-family:'Poppins',sans-serif; padding:6px 12px;">
                    Tutup
                </button>
                <button type="submit"
                    style="background:var(--accent-color); border:none; cursor:pointer; font-weight:600; font-size:0.85rem; color:white; font-family:'Poppins',sans-serif; padding:6px 16px; border-radius:6px;">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<?php
    $pinnedNotes = array_filter($notes, fn($n) => in_array($n['is_pinned'], [true, 1, 't', 'true', '1'], true));
    $otherNotes  = array_filter($notes, fn($n) => !in_array($n['is_pinned'], [true, 1, 't', 'true', '1'], true));
?>

<!-- ===== PINNED SECTION ===== -->
<?php if (!empty($pinnedNotes)): ?>
    <div class="notes-section-title">📌 Disematkan</div>
    <div class="notes-grid">
        <?php foreach ($pinnedNotes as $note): ?>
            <div class="keep-card" onclick="editNote(<?= htmlspecialchars(json_encode($note)) ?>)">
                <!-- Form pin: position:absolute diletakkan di FORM bukan button -->
                <form class="pin-form" action="<?= base_url('mmo-internship/catatan/toggle-pin/'.$note['id']) ?>" method="post" onclick="event.stopPropagation()">
                    <button type="submit" class="pin-btn-card is-pinned" title="Lepas sematan">
                        <i class="fi fi-rr-thumbtack"></i>
                    </button>
                </form>

                <?php if ($note['title']): ?>
                    <h4 style="margin:0 30px 8px 0; font-size:1rem; font-weight:600; color:var(--text-primary);"><?= esc($note['title']) ?></h4>
                <?php endif; ?>

                <div style="font-size:0.88rem; color:var(--text-secondary); line-height:1.5; max-height:200px; overflow:hidden;">
                    <?= $note['content'] ?>
                </div>

                <div class="card-actions">
                    <form action="<?= base_url('mmo-internship/catatan/delete/'.$note['id']) ?>" method="post" onclick="event.stopPropagation()">
                        <button type="submit" class="action-btn" style="color:var(--danger);">
                            <i class="fi fi-rr-trash"></i> Hapus
                        </button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <div class="notes-section-title">Lainnya</div>
<?php endif; ?>

<!-- ===== OTHER SECTION ===== -->
<div class="notes-grid">
    <?php foreach ($otherNotes as $note): ?>
        <div class="keep-card" onclick="editNote(<?= htmlspecialchars(json_encode($note)) ?>)">
            <!-- Form pin: position:absolute diletakkan di FORM bukan button -->
            <form class="pin-form" action="<?= base_url('mmo-internship/catatan/toggle-pin/'.$note['id']) ?>" method="post" onclick="event.stopPropagation()">
                <button type="submit" class="pin-btn-card" title="Sematkan catatan ini">
                    <i class="fi fi-rr-thumbtack"></i>
                </button>
            </form>

            <?php if ($note['title']): ?>
                <h4 style="margin:0 30px 8px 0; font-size:1rem; font-weight:600; color:var(--text-primary);"><?= esc($note['title']) ?></h4>
            <?php endif; ?>

            <div style="font-size:0.88rem; color:var(--text-secondary); line-height:1.5; max-height:200px; overflow:hidden;">
                <?= $note['content'] ?>
            </div>

            <div class="card-actions">
                <form action="<?= base_url('mmo-internship/catatan/delete/'.$note['id']) ?>" method="post" onclick="event.stopPropagation()">
                    <button type="submit" class="action-btn" style="color:var(--danger);">
                        <i class="fi fi-rr-trash"></i> Hapus
                    </button>
                </form>
            </div>
        </div>
    <?php endforeach; ?>

    <?php if (empty($notes)): ?>
        <div style="grid-column:1/-1; text-align:center; padding:60px 20px; border:2px dashed var(--border-color); border-radius:12px;">
            <i class="fi fi-rr-document" style="font-size:2.5rem; color:var(--text-secondary); display:block; margin-bottom:12px;"></i>
            <p style="color:var(--text-secondary); margin:0;">Anda belum memiliki catatan. Mulai tulis ide Anda!</p>
        </div>
    <?php endif; ?>
</div>

<!-- Quill JS dari unpkg -->
<script src="https://unpkg.com/quill@1.3.7/dist/quill.js"></script>
<script>
    var quill = new Quill('#editor-container', {
        theme: 'snow',
        placeholder: 'Tulis catatan...',
        modules: {
            toolbar: [
                ['bold', 'italic', 'underline'],
                [{ list: 'ordered' }, { list: 'bullet' }],
                ['link', 'image', 'clean']
            ]
        }
    });

    const placeholder  = document.getElementById('input-placeholder');
    const fullInput    = document.getElementById('input-full');
    const wrapper      = document.getElementById('keep-input-wrapper');
    const pinBtnForm   = document.getElementById('pin-btn-form');
    const isPinnedInp  = document.getElementById('is_pinned_input');

    function expandInput() {
        placeholder.style.display = 'none';
        fullInput.style.display   = 'block';
        quill.focus();
    }

    function collapseInput() {
        placeholder.style.display = 'flex';
        fullInput.style.display   = 'none';
        document.getElementById('edit_note_id').value = '';
        document.getElementById('note_title').value   = '';
        quill.setContents([]);
        isPinnedInp.value    = '0';
        pinBtnForm.style.color = '';
    }

    function togglePinForm() {
        if (isPinnedInp.value === '1') {
            isPinnedInp.value      = '0';
            pinBtnForm.style.color = '';
        } else {
            isPinnedInp.value      = '1';
            pinBtnForm.style.color = 'var(--accent-color)';
        }
    }

    function editNote(note) {
        expandInput();
        document.getElementById('edit_note_id').value = note.id;
        document.getElementById('note_title').value   = note.title;
        quill.clipboard.dangerouslyPasteHTML(note.content || '');

        const pinned = [true, 1, 't', 'true', '1'].includes(note.is_pinned);
        isPinnedInp.value      = pinned ? '1' : '0';
        pinBtnForm.style.color = pinned ? 'var(--accent-color)' : '';

        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    document.getElementById('note-form').onsubmit = function () {
        document.getElementById('note_content_hidden').value = quill.root.innerHTML;
        return true;
    };

    /* Tutup editor jika klik di luar & kosong */
    document.addEventListener('mousedown', function (e) {
        if (!wrapper.contains(e.target) && fullInput.style.display === 'block') {
            if (!document.getElementById('note_title').value.trim() && !quill.getText().trim())
                collapseInput();
        }
    });
</script>
<?= $this->endSection() ?>
