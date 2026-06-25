<x-main title="Pratinjau Data Migrasi (Preview)">
    <div class="row">
        <div class="col-md-12">
            <!-- Stats Alert Callout -->
            <div class="card card-outline card-warning">
                <div class="card-header">
                    <h3 class="card-title">Ringkasan Analisis Data File: <strong>{{ $fileName }}</strong></h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 text-center border-right">
                            <h4 class="text-success font-weight-bold">
                                {{ collect($previewData)->where('is_valid', true)->where('is_duplicate', false)->count() }}
                            </h4>
                            <p class="mb-0 text-muted">Data Valid & Siap Diimport</p>
                        </div>
                        <div class="col-md-4 text-center border-right">
                            <h4 class="text-warning font-weight-bold">
                                {{ collect($previewData)->where('is_duplicate', true)->count() }}
                            </h4>
                            <p class="mb-0 text-muted">Data Duplikat (Akan Dilewati)</p>
                        </div>
                        <div class="col-md-4 text-center">
                            <h4 class="text-danger font-weight-bold">
                                {{ collect($previewData)->where('is_valid', false)->where('is_duplicate', false)->count() }}
                            </h4>
                            <p class="mb-0 text-muted">Format Salah (Akan Dilewati)</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Preview Table -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Detail Pratinjau Baris Data</h3>
                </div>
                <!-- /.card-header -->
                <div class="card-body table-responsive p-0" style="max-height: 400px;">
                    <table class="table table-hover table-head-fixed text-nowrap">
                        <thead>
                            <tr>
                                <th>Baris</th>
                                <th>Nomor Akta Nikah</th>
                                <th>Tanggal Nikah</th>
                                <th>Kecamatan</th>
                                <th>Suami (NIK)</th>
                                <th>Istri (NIK)</th>
                                <th>Status Pratinjau</th>
                                <th>Keterangan Kesalahan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($previewData as $index => $item)
                                <tr class="{{ !$item['is_valid'] ? 'table-danger' : ($item['is_duplicate'] ? 'table-warning-light' : 'table-success-light') }}">
                                    <td>{{ $index + 1 }}</td>
                                    <td><strong>{{ $item['row']['nomor_akta_nikah'] ?: '-' }}</strong></td>
                                    <td>{{ $item['row']['tanggal_perkawinan'] ?: '-' }}</td>
                                    <td>{{ $item['row']['nama_kecamatan'] ?: '-' }}</td>
                                    <td>{{ $item['row']['nama_suami'] ?: '-' }} <small class="text-muted">({{ $item['row']['nik_suami'] ?: '-' }})</small></td>
                                    <td>{{ $item['row']['nama_istri'] ?: '-' }} <small class="text-muted">({{ $item['row']['nik_istri'] ?: '-' }})</small></td>
                                    <td>
                                        @if(!$item['is_valid'])
                                            <span class="badge badge-danger">Invalid Format</span>
                                        @elseif($item['is_duplicate'])
                                            <span class="badge badge-warning">Duplikat</span>
                                        @else
                                            <span class="badge badge-success">Valid</span>
                                        @endif
                                    </td>
                                    <td class="text-danger small">
                                        @if(count($item['errors']) > 0)
                                            <ul class="pl-3 mb-0">
                                                @foreach($item['errors'] as $err)
                                                    <li>{{ $err }}</li>
                                                @endforeach
                                            </ul>
                                        @else
                                            <span class="text-success"><i class="fas fa-check"></i> Siap Diimport</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <!-- /.card-body -->
                <div class="card-footer text-right">
                    <a href="{{ route('migration.index') }}" class="btn btn-default mr-2">Batal</a>
                    @if(collect($previewData)->where('is_valid', true)->where('is_duplicate', false)->count() > 0)
                        <form action="{{ route('migration.import') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-primary">Konfirmasi Import Massal</button>
                        </form>
                    @else
                        <button class="btn btn-primary" disabled>Tidak Ada Data Valid</button>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <style>
        .table-success-light {
            background-color: rgba(40, 167, 69, 0.08) !important;
        }
        .table-warning-light {
            background-color: rgba(255, 193, 7, 0.08) !important;
        }
    </style>
</x-main>
