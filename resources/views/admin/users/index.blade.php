@extends('admin.template')

@section('title', 'Data User')

@section('content')
    <div class="d-flex justify-content-between align-items-center p-3 mb-4 rounded shadow-sm top-header">
        <h3 class="fw-bold mb-0 text-white">Daftar User</h3>
        <span class="fw-semibold" style="color: #94A3B8;">Halo, {{ Auth::user()->name }}</span>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0 text-white fw-bold">Data User</h5>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-primary" id="btnBukaModalTambah">
                        + Tambah User
                    </button>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered align-middle w-100" id="tb_users">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Password</th>
                            <th>Telepon</th>
                            <th>Alamat</th>
                            <th>Role</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('modals')
    <div class="modal fade" id="modalTambahUser" tabindex="-1" aria-labelledby="modalTambahUserLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form class="modal-content" id="formTambahUser" novalidate style="background-color: #273549; color: #F1F5F9; border: 1px solid #334155;">
                <div class="modal-header" style="border-bottom: 1px solid #334155;">
                    <h5 class="modal-title text-white fw-bold" id="modalTambahUserLabel">Tambah User</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="add_name" class="form-label" style="color: #E2E8F0;">Nama <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="add_name" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="add_email" class="form-label" style="color: #E2E8F0;">Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="add_email" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="add_password" class="form-label" style="color: #E2E8F0;">Password <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" id="add_password" name="password" minlength="8" autocomplete="new-password" required>
                        <div class="form-text" style="color: #94A3B8;">Minimal 8 karakter.</div>
                    </div>
                    <div class="mb-3">
                        <label for="add_phone" class="form-label" style="color: #E2E8F0;">Telepon</label>
                        <input type="text" class="form-control" id="add_phone" name="phone">
                    </div>
                    <div class="mb-3">
                        <label for="add_address" class="form-label" style="color: #E2E8F0;">Alamat</label>
                        <input type="text" class="form-control" id="add_address" name="address">
                    </div>
                    <div class="mb-0">
                        <label for="add_role" class="form-label" style="color: #E2E8F0;">Role</label>
                        <select class="form-select" id="add_role" name="role">
                            <option value="">- Pilih role -</option>
                            <option value="admin">admin</option>
                            <option value="user">user</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer" style="border-top: 1px solid #334155;">
                    <button type="button" class="btn btn-outline-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="modalEditUser" tabindex="-1" aria-labelledby="modalEditUserLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form class="modal-content" id="formEditUser" novalidate style="background-color: #273549; color: #F1F5F9; border: 1px solid #334155;">
                <div class="modal-header" style="border-bottom: 1px solid #334155;">
                    <h5 class="modal-title text-white fw-bold" id="modalEditUserLabel">Edit User</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="edit_id" name="id">
                    <div class="mb-3">
                        <label for="edit_name" class="form-label" style="color: #E2E8F0;">Nama <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_name" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_email" class="form-label" style="color: #E2E8F0;">Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="edit_email" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_password" class="form-label" style="color: #E2E8F0;">Password Baru</label>
                        <input type="password" class="form-control" id="edit_password" name="password" minlength="8" autocomplete="new-password">
                        <div class="form-text" style="color: #94A3B8;">Kosongkan jika tidak ingin mengubah password.</div>
                    </div>
                    <div class="mb-3">
                        <label for="edit_phone" class="form-label" style="color: #E2E8F0;">Telepon</label>
                        <input type="text" class="form-control" id="edit_phone" name="phone">
                    </div>
                    <div class="mb-3">
                        <label for="edit_address" class="form-label" style="color: #E2E8F0;">Alamat</label>
                        <input type="text" class="form-control" id="edit_address" name="address">
                    </div>
                    <div class="mb-0">
                        <label for="edit_role" class="form-label" style="color: #E2E8F0;">Role</label>
                        <select class="form-select" id="edit_role" name="role">
                            <option value="">- Pilih role -</option>
                            <option value="admin">admin</option>
                            <option value="user">user</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer" style="border-top: 1px solid #334155;">
                    <button type="button" class="btn btn-outline-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
@endpush

@push('scripts')
    <script>
        $(function () {
            const apiHeaders = {
                'Authorization': 'Bearer ' + API_TOKEN,
                'Accept': 'application/json'
            };

            const formatField = (val) => {
                if (val === null || val === undefined) return '-';
                const str = String(val).trim();
                if (str === '') return '-';
                return $('<div>').text(str).html();
            };

            const $modalTambah = $('#modalTambahUser');
            const $formTambah = $('#formTambahUser');
            const $modalEdit = $('#modalEditUser');
            const $formEdit = $('#formEditUser');

            const getModalInstance = ($el) => {
                if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                    return bootstrap.Modal.getOrCreateInstance($el[0]);
                }
                return null;
            };

            const showModal = ($el) => {
                const inst = getModalInstance($el);
                if (inst) {
                    inst.show();
                } else {
                    $el.addClass('show').css('display', 'block').removeAttr('aria-hidden');
                }
            };

            const hideModal = ($el) => {
                const inst = getModalInstance($el);
                if (inst) {
                    inst.hide();
                } else {
                    $el.removeClass('show').css('display', 'none').attr('aria-hidden', 'true');
                    $('.modal-backdrop').remove();
                }
            };

            $('#btnBukaModalTambah').on('click', function (e) {
                e.preventDefault();
                showModal($modalTambah);
            });

            const table = $('#tb_users').DataTable({
                ajax: {
                    url: @json(route('list-users')),
                    dataSrc: function (json) {
                        if (Array.isArray(json)) return json;
                        if (Array.isArray(json.data)) return json.data;
                        return [];
                    },
                    headers: apiHeaders,
                    error: function (xhr) {
                        AppAjax.toastError(xhr);
                    }
                },
                columns: [
                    { data: null, render: (data, type, row, meta) => meta.row + 1 },
                    { data: 'name', render: (data, type, row) => formatField(row.name) },
                    { data: 'email', render: (data, type, row) => formatField(row.email) },
                    {
                        data: 'password',
                        defaultContent: '********',
                        render: (data, type, row) => (row.password || row.id) ? '********' : '-'
                    },
                    {
                        data: 'phone',
                        defaultContent: '-',
                        render: (data, type, row) => formatField(row.phone ?? row.no_hp ?? row.telepon)
                    },
                    {
                        data: 'address',
                        defaultContent: '-',
                        render: (data, type, row) => formatField(row.address ?? row.alamat)
                    },
                    {
                        data: 'role',
                        defaultContent: '-',
                        render: (data, type, row) => formatField(row.role)
                    },
                    {
                        data: 'id',
                        orderable: false,
                        render: (id) => `
                            <div class="d-flex gap-1">
                                <button type="button" class="btn btn-warning btn-sm btn-edit" data-id="${id}">Edit</button>
                                <button type="button" class="btn btn-danger btn-sm btn-hapus" data-id="${id}">Hapus</button>
                            </div>
                        `
                    }
                ]
            });

            $formTambah.on('submit', function (event) {
                event.preventDefault();

                if ($formTambah.data('busy')) return;
                $formTambah.data('busy', true);

                const $button = $formTambah.find('[type="submit"]');
                $button.prop('disabled', true).text('Menyimpan...');

                if (window.AppAjax && typeof AppAjax.clearErrors === 'function') {
                    AppAjax.clearErrors($formTambah);
                } else {
                    $formTambah.find('.is-invalid').removeClass('is-invalid');
                    $formTambah.find('.invalid-feedback').remove();
                }

                const payload = {};
                $formTambah.serializeArray().forEach(({ name, value }) => {
                    payload[name] = value.trim() === '' ? null : value;
                });

                const token = (typeof API_TOKEN !== 'undefined' && API_TOKEN)
                    ? API_TOKEN
                    : ($('meta[name="api-token"]').attr('content') || '');

                $.ajax({
                    url: @json(url('/api/user')),
                    method: 'POST',
                    headers: {
                        'Authorization': 'Bearer ' + token,
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') || ''
                    },
                    contentType: 'application/json',
                    data: JSON.stringify(payload),
                    dataType: 'json'
                })
                    .done(function (response) {
                        if (typeof toastr !== 'undefined') {
                            toastr.success(response.message || 'User berhasil dibuat.');
                        }
                        $formTambah[0].reset();
                        hideModal($modalTambah);
                        table.ajax.reload(null, false);
                    })
                    .fail(function (xhr) {
                        if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                            if (window.AppAjax && typeof AppAjax.showErrors === 'function') {
                                AppAjax.showErrors($formTambah, xhr.responseJSON.errors);
                            } else {
                                Object.entries(xhr.responseJSON.errors).forEach(([field, msgs]) => {
                                    const $input = $formTambah.find(`[name="${field}"]`);
                                    $input.addClass('is-invalid');
                                    $input.after(`<div class="invalid-feedback d-block">${Array.isArray(msgs) ? msgs[0] : msgs}</div>`);
                                });
                            }
                        }

                        const errMsg = xhr.responseJSON?.message || `Gagal menyimpan user (HTTP ${xhr.status}).`;
                        if (typeof toastr !== 'undefined') {
                            toastr.error(errMsg);
                        } else {
                            alert(errMsg);
                        }
                    })
                    .always(function () {
                        $formTambah.data('busy', false);
                        $button.prop('disabled', false).text('Simpan');
                    });
            });

            $('#tb_users').on('click', '.btn-edit', function () {
                const $btn = $(this);
                const id = $btn.data('id');
                if (!id || $btn.data('busy')) return;

                $btn.data('busy', true).prop('disabled', true);
                AppAjax.clearErrors($formEdit);
                $formEdit[0].reset();

                $.ajax({
                    url: @json(url('/api/user')) + '/' + id,
                    method: 'GET',
                    headers: apiHeaders,
                    dataType: 'json'
                })
                    .done(function (response) {
                        const user = response.data || response;
                        $('#edit_id').val(user.id ?? id);
                        $('#edit_name').val(user.name ?? '');
                        $('#edit_email').val(user.email ?? '');
                        $('#edit_password').val('');
                        $('#edit_phone').val(user.phone ?? '');
                        $('#edit_address').val(user.address ?? '');
                        $('#edit_role').val(user.role ?? '');

                        showModal($modalEdit);
                    })
                    .fail(function (xhr) {
                        AppAjax.toastError(xhr);
                    })
                    .always(function () {
                        $btn.data('busy', false).prop('disabled', false);
                    });
            });

            $formEdit.on('submit', function (event) {
                event.preventDefault();

                if ($formEdit.data('busy')) return;
                $formEdit.data('busy', true);

                const id = $('#edit_id').val();
                const $button = $formEdit.find('[type="submit"]');
                $button.prop('disabled', true).text('Mengupdate...');
                AppAjax.clearErrors($formEdit);

                const payload = {};
                $formEdit.serializeArray().forEach(({ name, value }) => {
                    if (name === 'id') return;
                    if (name === 'password' && value.trim() === '') return;
                    payload[name] = value.trim() === '' ? null : value;
                });

                $.ajax({
                    url: @json(url('/api/user')) + '/' + id,
                    method: 'PUT',
                    headers: apiHeaders,
                    contentType: 'application/json',
                    data: JSON.stringify(payload),
                    dataType: 'json'
                })
                    .done(function (response) {
                        toastr.success(response.message || 'User berhasil diperbarui.');
                        $formEdit[0].reset();
                        hideModal($modalEdit);
                        table.ajax.reload(null, false);
                    })
                    .fail(function (xhr) {
                        if (xhr.status === 422 && xhr.responseJSON) {
                            AppAjax.showErrors($formEdit, xhr.responseJSON.errors);
                        }
                        AppAjax.toastError(xhr);
                    })
                    .always(function () {
                        $formEdit.data('busy', false);
                        $button.prop('disabled', false).text('Update');
                    });
            });

            $('#tb_users').on('click', '.btn-hapus', function () {
                const $button = $(this);

                AppAjax.destroy('/api/user/' + $button.data('id'), {
                    confirmText: 'Apakah Anda yakin ingin menghapus user ini?',
                    headers: apiHeaders,
                    button: $button
                }).done(function () {
                    table.ajax.reload(null, false);
                });
            });

            $modalTambah.on('hidden.bs.modal', function () {
                AppAjax.clearErrors($formTambah);
            });

            $modalEdit.on('hidden.bs.modal', function () {
                AppAjax.clearErrors($formEdit);
            });

            setInterval(function () {
                if (document.hidden || $modalTambah.hasClass('show') || $modalEdit.hasClass('show')) return;
                table.ajax.reload(null, false);
            }, 5000);
        });
    </script>
@endpush