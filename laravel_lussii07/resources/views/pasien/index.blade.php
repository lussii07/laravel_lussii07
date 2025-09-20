@extends('layouts.app')

@section('title', 'Data Pasien')

@section('content')
<div class="row mb-4">
    <div class="col-12 d-flex align-items-center justify-content-between">
        <h4 class="mb-0">Data Pasien</h4>
        <a href="{{ route('pasien.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i> Tambah Data
        </a>
    </div>
</div>

@if (session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="card shadow-sm">
    <div class="card-body">
        {{-- Filter Rumah Sakit --}}
        <div class="row mb-3">
            <div class="col-md-4">
                <select class="form-select" id="filter-rumahsakit">
                    <option value="">-- Semua Rumah Sakit --</option>
                    @foreach($rumahSakit as $rs)
                    <option value="{{ $rs->id }}">{{ $rs->nama_rumah_sakit }}</option>
                    @endforeach
                 </select>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle text-center">
                <thead class="table-primary">
                    <tr>
                        <th>ID</th>
                        <th>Nama Pasien</th>
                        <th>Alamat</th>
                        <th>No. Telepon</th>
                        <th>Rumah Sakit</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="pasien-table-body">
                    @forelse ($pasien as $index => $p)
                    <tr data-id="{{ $p->id }}">
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $p->nama_pasien }}</td>
                        <td>{{ $p->alamat }}</td>
                        <td>{{ $p->no_telp }}</td>
                        <td>{{ $p->rumahSakit->nama_rumah_sakit ?? '-' }}</td>
                        <td>
                            <div class="d-flex justify-content-center gap-2">
                                <a href="{{ route('pasien.show', $p->id) }}" class="btn btn-info btn-sm" title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('pasien.edit', $p->id) }}" class="btn btn-warning btn-sm" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button class="btn btn-danger btn-sm delete-btn" data-id="{{ $p->id }}" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">Belum ada data pasien</td>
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

    // Filter pasien berdasarkan Rumah Sakit
    $('#filter-rumahsakit').on('change', function() {
        var rumahSakitId = $(this).val();

        $.get("{{ route('pasien.filterByRumahSakit') }}", { rumah_sakit_id: rumahSakitId }, function(res) {
            let html = '';
            if(res.pasien.length){
                res.pasien.forEach((p, i) => {
                    html += `<tr data-id="${p.id}">
                        <td>${i+1}</td>
                        <td class="text-start">${p.nama_pasien}</td>
                        <td class="text-start">${p.alamat}</td>
                        <td>${p.no_telp}</td>
                        <td>${p.rumah_sakit ? p.rumah_sakit.nama_rumah_sakit : '-'}</td>
                        <td>
                            <div class="d-flex justify-content-center gap-2">
                                <a href="/pasien/${p.id}" class="btn btn-info btn-sm"><i class="fas fa-eye"></i></a>
                                <a href="/pasien/${p.id}/edit" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                                <button class="btn btn-danger btn-sm delete-btn" data-id="${p.id}"><i class="fas fa-trash"></i></button>
                            </div>
                        </td>
                    </tr>`;
                });
            } else {
                html = '<tr><td colspan="6" class="text-center text-muted">Belum ada data pasien</td></tr>';
            }
            $('#pasien-table-body').html(html);
        });
    });

    // Hapus pasien
    $(document).on('click', '.delete-btn', function() {
        var id = $(this).data('id');

        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Data yang dihapus tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "/pasien/" + id,
                    type: 'DELETE',
                    data: { _token: "{{ csrf_token() }}" },
                    success: function(response) {
                        Swal.fire('Terhapus!', response.message, 'success');
                        $(`tr[data-id="${id}"]`).fadeOut(500, function() { $(this).remove(); });
                        $('#pasien-table-body tr').each(function(i) { $(this).find('td:first').text(i+1); });
                    },
                    error: function(xhr) {
                        let msg = xhr.responseJSON?.message || 'Terjadi kesalahan saat menghapus data.';
                        Swal.fire('Error!', msg, 'error');
                    }
                });
            }
        });
    });

});
</script>
@endpush
