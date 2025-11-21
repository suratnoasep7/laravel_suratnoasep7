@extends('layouts.app')

@section('title', 'Data Fasilitas Kesehatan')

@section('content')
<!-- Page Header -->
<div class="page-header">
    <div class="row align-items-center">
        <div class="col-md-6">
            <h1 class="page-title">
                <i class="fas fa-hospital-alt me-2"></i>
                Data Fasilitas Kesehatan
            </h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('rumah-sakit.index') }}"><i class="fas fa-home"></i> Beranda</a></li>
                    <li class="breadcrumb-item active">Fasilitas Kesehatan</li>
                </ol>
            </nav>
        </div>
        <div class="col-md-6 text-end">
            <button class="btn btn-secondary me-2" onclick="window.print()">
                <i class="fas fa-print me-1"></i> Cetak
            </button>
            <button class="btn btn-success me-2" onclick="exportToExcel()">
                <i class="fas fa-file-excel me-1"></i> Export Excel
            </button>
            <a href="{{ route('rumah-sakit.create') }}" class="btn btn-primary">
                <i class="fas fa-plus-circle me-1"></i> Tambah Data Baru
            </a>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-3">
        <div class="stats-card primary">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted mb-1">Total Fasilitas</h6>
                    <h3 class="mb-0 fw-bold text-primary">{{ $rumahSakit->count() }}</h3>
                </div>
                <div class="card-header-icon" style="background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%); width: 50px; height: 50px;">
                    <i class="fas fa-hospital fa-2x text-white"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-3">
        <div class="stats-card success">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted mb-1">Fasilitas Aktif</h6>
                    <h3 class="mb-0 fw-bold text-success">{{ $rumahSakit->count() }}</h3>
                </div>
                <div class="card-header-icon" style="background: #10b981; width: 50px; height: 50px;">
                    <i class="fas fa-check-circle fa-2x text-white"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-3">
        <div class="stats-card warning">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted mb-1">Perlu Verifikasi</h6>
                    <h3 class="mb-0 fw-bold text-warning">0</h3>
                </div>
                <div class="card-header-icon" style="background: #f59e0b; width: 50px; height: 50px;">
                    <i class="fas fa-exclamation-triangle fa-2x text-white"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-3">
        <div class="stats-card danger">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted mb-1">Data Bulan Ini</h6>
                    <h3 class="mb-0 fw-bold text-danger">{{ $rumahSakit->count() }}</h3>
                </div>
                <div class="card-header-icon" style="background: #dc2626; width: 50px; height: 50px;">
                    <i class="fas fa-calendar-alt fa-2x text-white"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Main Card -->
<div class="card card-custom">
    <div class="card-header-custom">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <i class="fas fa-list me-2"></i>
                <span>Daftar Fasilitas Kesehatan</span>
            </div>
            <div>
                <span class="badge bg-light text-dark">
                    <i class="fas fa-database me-1"></i>
                    {{ $rumahSakit->count() }} Data
                </span>
            </div>
        </div>
    </div>
    <div class="card-body">
        <!-- Search and Filter Section -->
        <div class="row mb-3">
            <div class="col-md-6">
                <div class="input-group">
                    <span class="input-group-text bg-light">
                        <i class="fas fa-search"></i>
                    </span>
                    <input type="text" class="form-control" id="searchInput" placeholder="Cari nama fasilitas, alamat, atau telepon...">
                </div>
            </div>
            <div class="col-md-3">
                <select class="form-select" id="filterStatus">
                    <option value="">Semua Status</option>
                    <option value="aktif">Aktif</option>
                    <option value="nonaktif">Non-Aktif</option>
                </select>
            </div>
            <div class="col-md-3">
                <select class="form-select" id="entriesPerPage">
                    <option value="10">10 per halaman</option>
                    <option value="25">25 per halaman</option>
                    <option value="50">50 per halaman</option>
                    <option value="100">100 per halaman</option>
                </select>
            </div>
        </div>

        <!-- Table Section -->
        <div class="table-responsive">
            <table class="table table-hover align-middle" id="dataTable">
                <thead class="table-light">
                    <tr>
                        <th width="5%" class="text-center">
                            <input type="checkbox" id="selectAll" class="form-check-input">
                        </th>
                        <th width="5%" class="text-center">No</th>
                        <th width="25%">
                            <i class="fas fa-hospital-alt text-primary me-1"></i>
                            Nama Fasilitas Kesehatan
                        </th>
                        <th width="25%">
                            <i class="fas fa-map-marker-alt text-primary me-1"></i>
                            Alamat
                        </th>
                        <th width="15%">
                            <i class="fas fa-envelope text-primary me-1"></i>
                            Email
                        </th>
                        <th width="12%">
                            <i class="fas fa-phone text-primary me-1"></i>
                            Telepon
                        </th>
                        <th width="10%" class="text-center">
                            <i class="fas fa-circle text-success me-1"></i>
                            Status
                        </th>
                        <th width="15%" class="text-center">
                            <i class="fas fa-cog text-primary me-1"></i>
                            Aksi
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rumahSakit as $index => $rs)
                    <tr id="row-{{ $rs->id }}" class="data-row">
                        <td class="text-center">
                            <input type="checkbox" class="form-check-input row-checkbox" value="{{ $rs->id }}">
                        </td>
                        <td class="text-center fw-bold text-muted">{{ $index + 1 }}</td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="avatar-icon me-2">
                                    <i class="fas fa-hospital"></i>
                                </div>
                                <div>
                                    <div class="fw-bold text-dark">{{ $rs->nama_rumah_sakit }}</div>
                                    <small class="text-muted">
                                        <i class="fas fa-clock me-1"></i>
                                        Terdaftar: {{ $rs->created_at ? $rs->created_at->format('d M Y') : '-' }}
                                    </small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <i class="fas fa-map-marker-alt text-danger me-1"></i>
                            {{ Str::limit($rs->alamat, 50) }}
                        </td>
                        <td>
                            <a href="mailto:{{ $rs->email }}" class="text-decoration-none">
                                <i class="fas fa-envelope me-1"></i>
                                {{ $rs->email }}
                            </a>
                        </td>
                        <td>
                            <a href="tel:{{ $rs->telepon }}" class="text-decoration-none">
                                <i class="fas fa-phone-alt me-1"></i>
                                {{ $rs->telepon }}
                            </a>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-success">
                                <i class="fas fa-check-circle me-1"></i>
                                Aktif
                            </span>
                        </td>
                        <td class="text-center">
                            <div class="btn-group" role="group">
                                <button type="button" class="btn btn-sm btn-info" data-bs-toggle="tooltip" title="Detail" onclick="showDetail({{ $rs->id }})">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <a href="{{ route('rumah-sakit.edit', $rs->id) }}" class="btn btn-sm btn-warning" data-bs-toggle="tooltip" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-danger btn-delete" data-id="{{ $rs->id }}" data-name="{{ $rs->nama_rumah_sakit }}" data-bs-toggle="tooltip" title="Hapus">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5">
                            <div class="empty-state">
                                <i class="fas fa-inbox fa-4x text-muted mb-3"></i>
                                <h5 class="text-muted">Belum Ada Data</h5>
                                <p class="text-muted">Silakan tambahkan data fasilitas kesehatan baru</p>
                                <a href="{{ route('rumah-sakit.create') }}" class="btn btn-primary mt-2">
                                    <i class="fas fa-plus-circle me-1"></i> Tambah Data
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination Info -->
        @if($rumahSakit->count() > 0)
        <div class="row mt-3">
            <div class="col-md-6">
                <div class="text-muted">
                    <i class="fas fa-info-circle me-1"></i>
                    Menampilkan <strong>{{ $rumahSakit->count() }}</strong> dari <strong>{{ $rumahSakit->count() }}</strong> data
                </div>
            </div>
            <div class="col-md-6">
                <div class="d-flex justify-content-end gap-2">
                    <button class="btn btn-sm btn-outline-danger" id="btnBulkDelete" style="display: none;">
                        <i class="fas fa-trash me-1"></i> Hapus Terpilih (<span id="selectedCount">0</span>)
                    </button>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

<!-- Detail Modal -->
<div class="modal fade" id="detailModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="fas fa-info-circle me-2"></i>
                    Detail Fasilitas Kesehatan
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="detailContent">
                <div class="text-center py-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i> Tutup
                </button>
            </div>
        </div>
    </div>
</div>

<style>
.avatar-icon {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
}

.table th {
    background-color: #f8fafc;
    color: #1e3a8a;
    font-weight: 600;
    border-bottom: 2px solid #1e3a8a;
    text-transform: uppercase;
    font-size: 0.85rem;
    letter-spacing: 0.5px;
}

.table tbody tr {
    transition: all 0.3s;
}

.table tbody tr:hover {
    background-color: #f1f5f9;
    transform: scale(1.01);
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.btn-group .btn {
    margin: 0 2px;
}

.empty-state {
    padding: 2rem;
}

.badge {
    padding: 0.5rem 0.75rem;
    font-weight: 500;
}

@media print {
    .btn, .page-header .col-md-6:last-child, .card-header-custom {
        display: none !important;
    }

    .table {
        font-size: 0.8rem;
    }
}
</style>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Search functionality
    $('#searchInput').on('keyup', function() {
        const value = $(this).val().toLowerCase();
        $('.data-row').filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
        });
        updateRowNumbers();
    });

    // Filter by status
    $('#filterStatus').on('change', function() {
        const value = $(this).val().toLowerCase();
        if (value === '') {
            $('.data-row').show();
        } else {
            $('.data-row').each(function() {
                const status = $(this).find('.badge').text().toLowerCase();
                $(this).toggle(status.indexOf(value) > -1);
            });
        }
        updateRowNumbers();
    });

    // Select all checkboxes
    $('#selectAll').on('change', function() {
        const isChecked = $(this).prop('checked');
        $('.row-checkbox').prop('checked', isChecked);
        updateBulkDeleteButton();
    });

    // Individual checkbox change
    $('.row-checkbox').on('change', function() {
        updateBulkDeleteButton();
        const allChecked = $('.row-checkbox:checked').length === $('.row-checkbox').length;
        $('#selectAll').prop('checked', allChecked);
    });

    // Update bulk delete button visibility
    function updateBulkDeleteButton() {
        const selectedCount = $('.row-checkbox:checked').length;
        $('#selectedCount').text(selectedCount);
        if (selectedCount > 0) {
            $('#btnBulkDelete').show();
        } else {
            $('#btnBulkDelete').hide();
        }
    }

    // Bulk delete
    $('#btnBulkDelete').on('click', function() {
        const selectedIds = [];
        $('.row-checkbox:checked').each(function() {
            selectedIds.push($(this).val());
        });

        if (confirm(`Apakah Anda yakin ingin menghapus ${selectedIds.length} data yang dipilih?\n\nPeringatan: Tindakan ini tidak dapat dibatalkan!`)) {
            showLoading();

            // Delete each selected item
            let deletePromises = [];
            selectedIds.forEach(id => {
                deletePromises.push(
                    $.ajax({
                        url: '/rumah-sakit/' + id + '/ajax',
                        type: 'DELETE'
                    })
                );
            });

            Promise.all(deletePromises)
                .then(responses => {
                    hideLoading();
                    selectedIds.forEach(id => {
                        $('#row-' + id).fadeOut(300, function() {
                            $(this).remove();
                            updateRowNumbers();
                        });
                    });
                    showToast('success', `Berhasil menghapus ${selectedIds.length} data`);
                    $('#selectAll').prop('checked', false);
                    updateBulkDeleteButton();
                })
                .catch(error => {
                    hideLoading();
                    showToast('error', 'Gagal menghapus beberapa data');
                });
        }
    });

    // Delete single item
    $('.btn-delete').on('click', function() {
        const id = $(this).data('id');
        const name = $(this).data('name');

        if (confirm(`Apakah Anda yakin ingin menghapus data:\n\n"${name}"?\n\nPeringatan: Tindakan ini tidak dapat dibatalkan!`)) {
            showLoading();

            $.ajax({
                url: '/rumah-sakit/' + id + '/ajax',
                type: 'DELETE',
                success: function(response) {
                    hideLoading();
                    if (response.success) {
                        $('#row-' + id).fadeOut(300, function() {
                            $(this).remove();
                            updateRowNumbers();
                            showToast('success', 'Data berhasil dihapus');
                        });
                    } else {
                        showToast('error', response.message || 'Gagal menghapus data');
                    }
                },
                error: function(xhr) {
                    hideLoading();
                    let errorMessage = 'Gagal menghapus data';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    }
                    showToast('error', errorMessage);
                }
            });
        }
    });

    // Update row numbers after filtering/deleting
    function updateRowNumbers() {
        $('.data-row:visible').each(function(index) {
            $(this).find('td:eq(1)').text(index + 1);
        });
    }

    // Export to Excel (simple version)
    window.exportToExcel = function() {
        showToast('info', 'Fitur export Excel akan segera tersedia');
    };

    // Show detail modal
    window.showDetail = function(id) {
        $('#detailModal').modal('show');
        $('#detailContent').html(`
            <div class="text-center py-4">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-2 text-muted">Memuat data...</p>
            </div>
        `);

        // Simulate loading detail (replace with actual AJAX call)
        setTimeout(() => {
            const row = $('#row-' + id);
            const name = row.find('td:eq(2)').text().trim();
            const address = row.find('td:eq(3)').text().trim();
            const email = row.find('td:eq(4)').text().trim();
            const phone = row.find('td:eq(5)').text().trim();

            $('#detailContent').html(`
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h5 class="text-primary mb-3">
                                    <i class="fas fa-hospital me-2"></i>${name}
                                </h5>
                                <hr>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="fw-bold text-muted small">ALAMAT</label>
                                        <p class="mb-0"><i class="fas fa-map-marker-alt text-danger me-2"></i>${address}</p>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="fw-bold text-muted small">EMAIL</label>
                                        <p class="mb-0"><i class="fas fa-envelope text-primary me-2"></i>${email}</p>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="fw-bold text-muted small">TELEPON</label>
                                        <p class="mb-0"><i class="fas fa-phone text-success me-2"></i>${phone}</p>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="fw-bold text-muted small">STATUS</label>
                                        <p class="mb-0"><span class="badge bg-success"><i class="fas fa-check-circle me-1"></i>Aktif</span></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `);
        }, 500);
    };
});
</script>
@endpush
