<x-main title="Detail Laporan Pernikahan">
    <div class="row">
        <!-- Main details -->
        <div class="col-md-8">
            <!-- Flash Alert -->
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            <div class="card card-outline card-info">
                <div class="card-header">
                    <h3 class="card-title">Nomor Akta: <strong>{{ $report->nomor_akta_nikah }}</strong></h3>
                    <div class="card-tools">
                        <span class="badge {{ $report->status_validasi == 'verified' ? 'badge-success' : ($report->status_validasi == 'rejected' ? 'badge-danger' : 'badge-warning') }} p-2">
                            @if($report->status_validasi == 'verified')
                                <i class="fas fa-check-circle mr-1"></i> Terverifikasi (Verified)
                            @elseif($report->status_validasi == 'rejected')
                                <i class="fas fa-times-circle mr-1"></i> Ditolak (Rejected)
                            @else
                                <i class="fas fa-clock mr-1"></i> Pending
                            @endif
                        </span>
                    </div>
                </div>
                <div class="card-body p-0">
                    <table class="table table-striped table-bordered mb-0">
                        <tbody>
                            <tr class="bg-light">
                                <th colspan="2" class="text-primary"><i class="fas fa-file-invoice mr-1"></i> Data Administratif</th>
                            </tr>
                            <tr>
                                <th style="width: 30%;">Nomor Akta Nikah</th>
                                <td>{{ $report->nomor_akta_nikah }}</td>
                            </tr>
                            <tr>
                                <th>Tanggal Pernikahan</th>
                                <td>{{ $report->tanggal_perkawinan->format('d F Y') }}</td>
                            </tr>
                            <tr>
                                <th>Kecamatan Wilayah</th>
                                <td>{{ $report->kecamatan->nama_kecamatan }}</td>
                            </tr>

                            <tr class="bg-light">
                                <th colspan="2" class="text-info"><i class="fas fa-male mr-1"></i> Data Suami</th>
                            </tr>
                            <tr>
                                <th>Nama Lengkap Suami</th>
                                <td>{{ $report->nama_suami }}</td>
                            </tr>
                            <tr>
                                <th>NIK Suami</th>
                                <td><code>{{ $report->nik_suami }}</code></td>
                            </tr>
                            <tr>
                                <th>TTL Suami</th>
                                <td>{{ $report->ttl_suami }}</td>
                            </tr>

                            <tr class="bg-light">
                                <th colspan="2" class="text-danger"><i class="fas fa-female mr-1"></i> Data Istri</th>
                            </tr>
                            <tr>
                                <th>Nama Lengkap Istri</th>
                                <td>{{ $report->nama_istri }}</td>
                            </tr>
                            <tr>
                                <th>NIK Istri</th>
                                <td><code>{{ $report->nik_istri }}</code></td>
                            </tr>
                            <tr>
                                <th>TTL Istri</th>
                                <td>{{ $report->ttl_istri }}</td>
                            </tr>

                            <tr class="bg-light">
                                <th colspan="2" class="text-secondary"><i class="fas fa-info-circle mr-1"></i> Keterangan Lainnya</th>
                            </tr>
                            <tr>
                                <th>Keterangan / Catatan</th>
                                <td>{{ $report->description ?? '-' }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="card-footer text-right">
                    <a href="{{ route('marriage-reports.index') }}" class="btn btn-default">Kembali ke Daftar</a>
                </div>
            </div>
        </div>

        <!-- Audit Log Sidebar / Validasi Box -->
        <div class="col-md-4">
            <!-- Validation Panel (SuperAdmin Only) -->
            @if(Auth::user()->isSuperAdmin())
                <div class="card card-outline card-primary">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-user-shield mr-1"></i> Validasi Dokumen</h3>
                    </div>
                    <form action="{{ route('marriage-reports.validate', $report->id_laporan) }}" method="POST">
                        @csrf
                        <div class="card-body">
                            <div class="form-group">
                                <label for="status_validasi_select">Tentukan Keputusan Status</label>
                                <select name="status_validasi" id="status_validasi_select" class="form-control" required>
                                    <option value="verified" {{ $report->status_validasi == 'verified' ? 'selected' : '' }}>Setujui (Verify)</option>
                                    <option value="rejected" {{ $report->status_validasi == 'rejected' ? 'selected' : '' }}>Tolak (Reject)</option>
                                </select>
                            </div>
                            <p class="small text-muted mb-0">Memvalidasi dokumen ini akan menyimpan nama Anda dan waktu validasi sebagai catatan audit trail.</p>
                        </div>
                        <div class="card-footer text-right">
                            <button type="submit" class="btn btn-primary btn-sm btn-block">Simpan Keputusan</button>
                        </div>
                    </form>
                </div>
            @endif

            <!-- Audit Trail Log Details -->
            <div class="card card-outline card-secondary">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-history mr-1"></i> Jejak Audit (Audit Trail)</h3>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">
                            <div class="text-xs text-muted">Diinput Oleh</div>
                            <div class="font-weight-bold">{{ $report->creator ? $report->creator->nama : 'Sistem/CSV' }}</div>
                            <div class="text-xs text-secondary">{{ $report->created_at->format('d M Y H:i:s') }}</div>
                        </li>
                        @if($report->updated_by)
                            <li class="list-group-item">
                                <div class="text-xs text-muted">Terakhir Diperbarui Oleh</div>
                                <div class="font-weight-bold">{{ $report->updater ? $report->updater->nama : '-' }}</div>
                                <div class="text-xs text-secondary">{{ $report->updated_at->format('d M Y H:i:s') }}</div>
                            </li>
                        @endif
                        @if($report->status_validasi !== 'pending' && $report->validated_by)
                            <li class="list-group-item">
                                <div class="text-xs text-muted">Divalidasi Oleh</div>
                                <div class="font-weight-bold text-success">{{ $report->validator ? $report->validator->nama : '-' }}</div>
                                <div class="text-xs text-secondary">{{ $report->validated_at ? $report->validated_at->format('d M Y H:i:s') : '-' }}</div>
                            </li>
                        @endif
                    </ul>
                </div>
            </div>
        </div>
    </div>
</x-main>
