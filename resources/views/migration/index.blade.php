<x-main title="Migrasi Data Pernikahan (CSV)">
    <div class="row">
        <!-- Upload Form -->
        <div class="col-md-5">
            <!-- Flash Message Alerts -->
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-file-upload mr-1"></i> Upload File CSV</h3>
                </div>
                <form action="{{ route('migration.preview') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="card-body">
                        <div class="form-group">
                            <label for="csv_file">Pilih File CSV</label>
                            <div class="input-group">
                                <div class="custom-file">
                                    <input type="file" class="custom-file-input @error('csv_file') is-invalid @enderror" name="csv_file" id="csv_file" required accept=".csv,.txt">
                                    <label class="custom-file-label" for="csv_file">Browse file...</label>
                                </div>
                            </div>
                            @error('csv_file')
                                <span class="text-danger small"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <div class="callout callout-info mt-3 mb-0">
                            <h5>Format CSV yang Diterima</h5>
                            <p class="small mb-1">File CSV harus memiliki 9 kolom data berurutan tanpa baris header:</p>
                            <ol class="small pl-3 mb-0">
                                <li><code>tanggal_perkawinan</code> (YYYY-MM-DD)</li>
                                <li><code>nama_suami</code></li>
                                <li><code>nik_suami</code> (16 digit)</li>
                                <li><code>ttl_suami</code> (Tempat, Tgl Lahir)</li>
                                <li><code>nama_istri</code></li>
                                <li><code>nik_istri</code> (16 digit)</li>
                                <li><code>ttl_istri</code> (Tempat, Tgl Lahir)</li>
                                <li><code>nomor_akta_nikah</code> (unik)</li>
                                <li><code>nama_kecamatan</code> (harus sesuai database)</li>
                            </ol>
                        </div>
                    </div>
                    <div class="card-footer text-right">
                        <button type="submit" class="btn btn-primary btn-block">Pratinjau Data (Preview)</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Migration Logs History -->
        <div class="col-md-7">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Riwayat Migrasi Data</h3>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover text-nowrap">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama File</th>
                                <th>Berhasil</th>
                                <th>Gagal</th>
                                <th>Duplikat</th>
                                <th>Diimport Oleh</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($logs as $index => $log)
                                <tr>
                                    <td>{{ $logs->firstItem() + $index }}</td>
                                    <td><i class="fas fa-file-csv text-muted mr-1"></i> {{ $log->file_name }}</td>
                                    <td><span class="badge badge-success">{{ $log->success_count }}</span></td>
                                    <td><span class="badge badge-danger">{{ $log->fail_count }}</span></td>
                                    <td><span class="badge badge-warning">{{ $log->duplicate_count }}</span></td>
                                    <td>{{ $log->uploader ? $log->uploader->nama : 'System' }}</td>
                                    <td>{{ $log->created_at->format('d M Y H:i') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">Belum ada riwayat migrasi data.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="card-footer clearfix">
                    <div class="float-right">
                        {{ $logs->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        // Display selected filename in Bootstrap custom file input
        $('#csv_file').on('change',function(){
            var fileName = $(this).val().replace('C:\\fakepath\\', "");
            $(this).next('.custom-file-label').html(fileName);
        })
    </script>
    @endpush
</x-main>
