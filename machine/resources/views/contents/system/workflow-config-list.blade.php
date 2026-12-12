@extends('layouts.main')

@section('content')
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row align-items-center mb-2">
                <div class="col-md-8">
                    <h1 class="m-0">Data Alur Pengajuan</h1>
                    <small class="text-muted">Daftar konfigurasi alur yang sudah tersimpan.</small>
                </div>
                <div class="col-md-4 text-md-right mt-2 mt-md-0">
                    <a href="{{ route('system.workflow-config') }}" class="btn btn-success">
                        <i class="fas fa-plus mr-1"></i> Tambah Konfigurasi
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-body table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th style="width: 60px;">No.</th>
                                <th>Divisi Pemroses</th>
                                <th>Jenis Layanan</th>
                                <th style="width: 140px;">Jumlah Tahapan</th>
                                <th style="width: 180px;">Terakhir Diubah</th>
                                <th style="width: 100px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($workflowConfigs as $index => $config)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $config->nama_divisi }}</td>
                                    <td>{{ $config->nama_layanan }}</td>
                                    <td>{{ $config->jumlah_tahapan }} tahapan</td>
                                    <td>{{ $config->updated_at ? date('d-m-Y H:i', strtotime($config->updated_at)) : '-' }}</td>
                                    <td class="text-center">
                                        <a
                                            href="{{ route('system.workflow-config.edit', $config->id) }}"
                                            class="btn btn-sm btn-outline-success"
                                            title="Ubah konfigurasi"
                                        >
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        Belum ada konfigurasi alur pengajuan yang tersimpan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
