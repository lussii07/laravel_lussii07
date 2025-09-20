@extends('layouts.app')

@section('title', 'Tambah Data Pasien')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white py-3">
                <h5 class="card-title mb-0">
                    <i class="fas fa-plus-circle me-2"></i>Tambah Data Pasien
                </h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('pasien.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="nama_pasien" class="form-label">Nama Pasien <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('nama_pasien') is-invalid @enderror"
                               id="nama_pasien" name="nama_pasien"
                               value="{{ old('nama_pasien') }}" required>
                        @error('nama_pasien')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="alamat" class="form-label">Alamat <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('alamat') is-invalid @enderror"
                                  id="alamat" name="alamat" rows="3" required>{{ old('alamat') }}</textarea>
                        @error('alamat')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="no_telp" class="form-label">No. Telepon <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('no_telp') is-invalid @enderror"
                               id="no_telp" name="no_telp" value="{{ old('no_telp') }}" required>
                        @error('no_telp')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="rumah_sakit_id" class="form-label">Rumah Sakit <span class="text-danger">*</span></label>
                        <select class="form-select @error('rumah_sakit_id') is-invalid @enderror"
                                id="rumah_sakit_id" name="rumah_sakit_id" required>
                            <option value="">Pilih Rumah Sakit</option>
                            @foreach ($rumahSakit as $rs)
                                <option value="{{ $rs->id }}" {{ old('rumah_sakit_id') == $rs->id ? 'selected' : '' }}>
                                    {{ $rs->nama_rumah_sakit }}
                                </option>
                            @endforeach
                        </select>
                        @error('rumah_sakit_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('pasien.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i> Kembali
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i> Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
