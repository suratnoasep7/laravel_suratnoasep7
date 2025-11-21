@extends('layouts.app')

@section('title', 'Data Pasien')

@section('content')
<div class="row mb-3">
    <div class="col-md-6">
        <h2>Data Pasien</h2>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('pasien.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Data
        </a>
    </div>
</div>

<div class="card mb-3">
    <div class="card-body">
        <div class="row">
            <div class="col-md-4">
                <label for="filter_rumah_sakit" class="form-label">Filter Berdasarkan Rumah Sakit:</label>
                <select id="filter_rumah_sakit" class="form-select">
                    <option value="">Semua Rumah Sakit</option>
                    @foreach($rumahSakit as $rs)
                    <option value="{{ $rs->id }}">{{ $rs->nama_rumah_sakit }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Pasien</th>
                        <th>Alamat</th>
                        <th>No Telepon</th>
                        <th>Rumah Sakit</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="table-body">
                    @forelse($pasien as $p)
                    <tr id="row-{{ $p->id }}">
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $p->nama_pasien }}</td>
                        <td>{{ $p->alamat }}</td>
                        <td>{{ $p->no_telpon }}</td>
                        <td>{{ $p->rumahSakit->nama_rumah_sakit }}</td>
                        <td>
                            <a href="{{ route('pasien.edit', $p->id) }}" class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            <button type="button" class="btn btn-sm btn-danger btn-delete" data-id="{{ $p->id }}">
                                <i class="bi bi-trash"></i> Hapus
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr id="no-data">
                        <td colspan="6" class="text-center">Tidak ada data</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Filter dengan AJAX
    $('#filter_rumah_sakit').change(function() {
        const rumahSakitId = $(this).val();

        $.ajax({
            url: '{{ route("pasien.filter.ajax") }}',
            type: 'GET',
            data: {
                rumah_sakit_id: rumahSakitId
            },
            success: function(response) {
                if (response.success) {
                    let html = '';

                    if (response.data.length > 0) {
                        response.data.forEach(function(item, index) {
                            html += `
                                <tr id="row-${item.id}">
                                    <td>${index + 1}</td>
                                    <td>${item.nama_pasien}</td>
                                    <td>${item.alamat}</td>
                                    <td>${item.no_telpon}</td>
                                    <td>${item.rumah_sakit.nama_rumah_sakit}</td>
                                    <td>
                                        <a href="/pasien/${item.id}/edit" class="btn btn-sm btn-warning">
                                            <i class="bi bi-pencil"></i> Edit
                                        </a>
                                        <button type="button" class="btn btn-sm btn-danger btn-delete" data-id="${item.id}">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </td>
                                </tr>
                            `;
                        });
                    } else {
                        html = '<tr id="no-data"><td colspan="6" class="text-center">Tidak ada data</td></tr>';
                    }

                    $('#table-body').html(html);
                }
            },
            error: function(xhr) {
                alert('Gagal memuat data');
            }
        });
    });

    // Delete dengan AJAX
    $(document).on('click', '.btn-delete', function() {
        const id = $(this).data('id');

        if (confirm('Apakah Anda yakin ingin menghapus data ini?')) {
            $.ajax({
                url: '/pasien/' + id + '/ajax',
                type: 'DELETE',
                success: function(response) {
                    if (response.success) {
                        $('#row-' + id).fadeOut(300, function() {
                            $(this).remove();

                            if ($('#table-body tr').length === 0) {
                                $('#table-body').html('<tr id="no-data"><td colspan="6" class="text-center">Tidak ada data</td></tr>');
                            }
                        });
                        alert(response.message);
                    }
                },
                error: function(xhr) {
                    alert('Gagal menghapus data');
                }
            });
        }
    });
});
</script>
@endpush
