@extends('layouts.app')

@section('title', 'Detail Data Rumah Sakit')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card shadow-sm">
            <div class="card-header bg-info text-white py-3">
                <h5 class="card-title mb-0">
                    <i class="fas fa-hospital me-2"></i>Detail Data Rumah Sakit
                </h5>
            </div>
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-borderless">
                        <tr>
                            <th width="30%" class="text-nowrap">Nama Rumah Sakit</th>
                            <td width="5%">:</td>
                            <td>{{ $rumahSakit->nama_rumah_sakit }}</td>
                        </tr>
                        <tr>
                            <th class="text-nowrap">Alamat</th>
                            <td>:</td>
                            <td>{{ $rumahSakit->alamat }}</td>
                        </tr>
                        <tr>
                            <th class="text-nowrap">Email</th>
                            <td>:</td>
                            <td>{{ $rumahSakit->email ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th class="text-nowrap">Telepon</th>
                            <td>:</td>
                            <td>{{ $rumahSakit->telepon }}</td>
                        </tr>
                    </table>
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('rumah-sakit.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
