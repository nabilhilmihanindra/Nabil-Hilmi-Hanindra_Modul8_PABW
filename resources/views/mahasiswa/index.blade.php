@extends('layouts.app')
@section('title', 'CRUD Mahasiswa')
@section('content')
<div class="card">
    <div class="card-header">
        <h4>Data Mahasiswa</h4>
    </div>
    <div class="card-body">
        <button class="btn btn-primary mb-3" id="btn-tambah">
            <i class="fas fa-plus"></i> Tambah Data
        </button>

        <div class="table-responsive">
            <table class="table table-striped table-hover" id="table-mahasiswa">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>NIM</th>
                        <th>Prodi</th>
                        <th>Aksi</th>

                    </tr>
                </thead>
                <tbody>
                    {{-- Data akan diisi via AJAX --}}
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah/Edit -->
<div class="modal fade" id="modal-mahasiswa" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modal-title">Tambah Data Mahasiswa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="form-mahasiswa">
                @csrf
                <div class="modal-body">
                    <input type="hidden" id="id" name="id">

                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama</label>
                        <input type="text" class="form-control" id="nama" name="nama" required>
                    </div>

                    <div class="mb-3">
                        <label for="nim" class="form-label">NIM</label>
                        <input type="text" class="form-control" id="nim" name="nim" required>
                    </div>

                    <div class="mb-3">
                        <label for="prodi" class="form-label">Program Studi</label>
                        <input type="text" class="form-control" id="prodi" name="prodi" required>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    loadData();

    // Tombol tambah
    $('#btn-tambah').click(function() {
        $('#modal-title').text('Tambah Data Mahasiswa');
        $('#form-mahasiswa')[0].reset();
        $('#id').val('');
        $('#modal-mahasiswa').modal('show');
    });

    // Submit form tambah/edit
    $('#form-mahasiswa').submit(function(e) {
        e.preventDefault();
        let id = $('#id').val();
        let url = id ? `/mahasiswa/${id}` : '/mahasiswa';
        let method = id ? 'PUT' : 'POST';

        $.ajax({
            url: url,
            method: method,
            data: $(this).serialize(),
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                $('#modal-mahasiswa').modal('hide');
                loadData();
                alert(response.message);
            },
            error: function(xhr) {
                if (xhr.status === 419) {
                    alert('CSRF token mismatch. Silakan refresh halaman.');
                } else if (xhr.responseJSON && xhr.responseJSON.errors) {
                    $.each(xhr.responseJSON.errors, function(key, value) {
                        alert(value[0]);
                    });
                } else {
                    alert('Terjadi kesalahan pada server.');
                }
            }
        });
    });

    // Edit data
    $(document).on('click', '.btn-edit', function() {
        let id = $(this).data('id');
        $.ajax({
            url: `/mahasiswa/${id}/edit`,
            method: 'GET',
            success: function(response) {
                $('#modal-title').text('Edit Data Mahasiswa');
                $('#id').val(response.id);
                $('#nama').val(response.nama);
                $('#nim').val(response.nim);
                $('#prodi').val(response.prodi);
                $('#modal-mahasiswa').modal('show');
            }
        });
    });

    // Hapus data
    $(document).on('click', '.btn-delete', function() {
        if (confirm('Apakah Anda yakin ingin menghapus data ini?')) {
            let id = $(this).data('id');
            $.ajax({
                url: `/mahasiswa/${id}`,
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    loadData();
                    alert(response.message);
                }
            });
        }
    });
});

// Fungsi untuk memuat data
function loadData() {
    $.ajax({
        url: '/mahasiswa/get-data',
        method: 'GET',
        success: function(response) {
            let html = '';
            $.each(response.data, function(index, item) {
                html += `
                    <tr>
                        <td>${index + 1}</td>
                        <td>${item.nama}</td>
                        <td>${item.nim}</td>
                        <td>${item.prodi}</td>
                        <td class="text-center">

<td>
    <button class="btn btn-warning btn-sm btn-edit" data-id="${item.id}">
        <i class="fas fa-edit"></i> Edit
    </button>

    <button class="btn btn-danger btn-sm btn-delete" data-id="${item.id}">
        <i class="fas fa-trash"></i> Delete
    </button>
</td>


                    </tr>
                `;
            });
            $('#table-mahasiswa tbody').html(html);
        }
    });
}
</script>
@endpush
