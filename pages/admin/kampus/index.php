<?php
Session::role_include('admin');
?>

<?php Component::flush(); ?>
    <button type="button" class="btn-admin-primary admin-user-add" onclick="openAddKampusModal()">
        <i data-lucide="plus" aria-hidden="true"></i>Tambah Data
    </button>
<?php $actionBtn = Component::endFlush(); ?>

<?php
Component::include('admin/header', [
    'activeTab' => 'kampus',
    'title' => 'Manajemen Kampus',
    'subtitle' => 'Kelola daftar kampus yang dapat dipilih pengguna dan dipakai sebagai filter katalog.',
    'actionBtn' => $actionBtn
]);
?>

<section id="view-kampus" class="admin-view-panel active">
    <div class="admin-table-card">
        <div class="admin-table-responsive">
            <table class="admin-table" id="admin-campus-table" data-query-url="<?= esc(route('/admin/kampus/get')) ?>">
                <thead>
                    <tr>
                        <th style="width: 70px;">No.</th>
                        <th>Nama</th>
                        <th>Jumlah Pengguna</th>
                        <th style="width: 170px; text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</section>

<div id="modalKampus" class="admin-modal-backdrop">
    <div class="admin-modal-card">
        <div class="admin-modal-header">
            <h2 id="kampusModalTitle" class="admin-modal-title">TAMBAH KAMPUS</h2>
            <button type="button" class="admin-modal-close" onclick="closeModal('modalKampus')" aria-label="Tutup">&times;</button>
        </div>
        <form id="kampusForm" method="post" action="<?= esc(route('/admin/kampus/post')) ?>">
            <input type="hidden" name="target" value="create">
            <input type="hidden" name="id" value="">
            <div class="admin-modal-body">
                <div class="admin-form-group">
                    <label class="admin-form-label" for="kampusNama">Nama Kampus <span class="req">*</span></label>
                    <input type="text" name="nama" id="kampusNama" required class="admin-form-input" placeholder="Universitas Brawijaya">
                </div>
            </div>
            <div class="admin-modal-footer">
                <button type="button" class="btn-admin-secondary" onclick="closeModal('modalKampus')">Batal</button>
                <button type="submit" class="btn-admin-primary" id="kampusSaveButton">Simpan</button>
            </div>
        </form>
    </div>
</div>

<?php Component::flush(); ?>
<script>
    function openAddKampusModal() {
        const form = document.getElementById('kampusForm');
        if (!form) return;
        form.reset();
        form.elements.id.value = '';
        form.elements.target.value = 'create';
        document.getElementById('kampusModalTitle').textContent = 'TAMBAH KAMPUS';
        document.getElementById('kampusSaveButton').textContent = 'Tambah';
        openModal('modalKampus');
    }

    function openEditKampusModal(campus) {
        const form = document.getElementById('kampusForm');
        if (!form) return;
        form.elements.target.value = 'update';
        form.elements.id.value = campus.id;
        form.elements.nama.value = campus.nama;
        document.getElementById('kampusModalTitle').textContent = 'EDIT KAMPUS';
        document.getElementById('kampusSaveButton').textContent = 'Simpan';
        openModal('modalKampus');
    }

    const campusTable = document.getElementById('admin-campus-table');
    const queryUrl = campusTable.dataset.queryUrl;
    new DataTable(campusTable, {
        processing: true,
        serverSide: true,
        ajax: queryUrl + '?query=table',
        columns: [
            { data: null, orderable: false, searchable: false, render: (_data, _type, _row, meta) => Number(meta.settings?._iDisplayStart ?? 0) + Number(meta.row ?? 0) + 1 },
            { data: 'nama', render: value => esc(value) },
            { data: 'jmlPengguna', render: value => esc(value) },
            { data: null, orderable: false, searchable: false, render: (_data, _type, row) => `<div class="admin-action-group"><button type="button" class="btn-action btn-action-edit" data-id="${Number(row.id)}"><i data-lucide="pencil" aria-hidden="true"></i>Edit</button><form method="post" action="<?= esc(route('/admin/kampus/post')) ?>" class="campus-delete-form" style="display:inline"><input type="hidden" name="target" value="delete"><input type="hidden" name="id" value="${Number(row.id)}"><button type="submit" class="btn-action btn-action-danger"><i data-lucide="trash-2" aria-hidden="true"></i>Hapus</button></form></div>` }
        ],
        drawCallback: () => {
            lucide.createIcons();
            document.querySelectorAll('.campus-delete-form').forEach(form => {
                if (form.dataset.confirmBound) return;
                form.dataset.confirmBound = 'true';
                form.addEventListener('submit', async event => {
                    event.preventDefault();
                    const result = await Swal.fire({ title: 'Hapus kampus?', text: 'Kampus hanya dapat dihapus jika belum dipakai pengguna.', icon: 'warning', showCancelButton: true, confirmButtonText: 'Hapus', cancelButtonText: 'Batal' });
                    if (result.isConfirmed) form.submit();
                });
            });
        },
        layout: { topStart: 'pageLength', topEnd: 'search', bottomStart: 'info', bottomEnd: { paging: { firstLast: false } } },
        language: { emptyTable: 'Belum ada kampus.', processing: 'Memuat kampus…' }
    });

    campusTable.addEventListener('click', async event => {
        const button = event.target.closest('.btn-action-edit[data-id]');
        if (!button) return;
        button.disabled = true;
        try {
            const response = await fetch(`${queryUrl}?${new URLSearchParams({ query: 'single', id: button.dataset.id })}`, {
                headers: { Accept: 'application/json' }
            });
            const campus = await response.json();
            if (!response.ok) throw new Error(campus.error || 'Gagal memuat kampus.');
            openEditKampusModal(campus);
        } catch (error) {
            Swal.fire('Gagal memuat kampus', error.message, 'error');
        } finally {
            button.disabled = false;
        }
    });
</script>
<?php $scripts = Component::endFlush(); ?>
<?php Component::include('admin/footer', ['scripts' => $scripts]); ?>
