<x-main title="Laporan Pernikahan">
    <div class="row">
        <div class="col-md-12">
            <!-- Alert Messages -->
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

            <!-- Filter Card -->
            <div class="card card-outline card-info">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-search mr-1"></i> Pencarian & Filter</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('marriage-reports.index') }}" method="GET">
                        <div class="row">
                            <div class="col-md-4 form-group">
                                <label for="search">Cari Data (Nama/NIK/Akta)</label>
                                <input type="text" name="search" id="search" class="form-control" value="{{ request('search') }}" placeholder="Cari nomor akta, nama/NIK suami atau istri...">
                            </div>
                            <div class="col-md-4 form-group">
                                <label for="id_kecamatan">Kecamatan</label>
                                <select name="id_kecamatan" id="id_kecamatan" class="form-control">
                                    <option value="">Semua Kecamatan</option>
                                    @foreach($kecamatans as $k)
                                        <option value="{{ $k->id_kecamatan }}" {{ request('id_kecamatan') == $k->id_kecamatan ? 'selected' : '' }}>
                                            {{ $k->nama_kecamatan }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4 form-group">
                                <label for="status_validasi">Status Validasi</label>
                                <select name="status_validasi" id="status_validasi" class="form-control">
                                    <option value="">Semua Status</option>
                                    <option value="pending" {{ request('status_validasi') == 'pending' ? 'selected' : '' }}>PENDING</option>
                                    <option value="verified" {{ request('status_validasi') == 'verified' ? 'selected' : '' }}>TERVERIFIKASI</option>
                                    <option value="rejected" {{ request('status_validasi') == 'rejected' ? 'selected' : '' }}>DITOLAK</option>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 text-right">
                                <a href="{{ route('marriage-reports.index') }}" class="btn btn-secondary mr-2">Reset</a>
                                <button type="submit" class="btn btn-primary">Filter Data</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- List Card -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Daftar Laporan Pernikahan</h3>
                    <div class="card-tools">
                        <a href="{{ route('marriage-reports.export', request()->all()) }}" class="btn btn-sm btn-success mr-2">
                            <i class="fas fa-file-excel mr-1"></i> Export CSV
                        </a>
                        <a href="{{ route('marriage-reports.create') }}" class="btn btn-sm btn-primary">
                            <i class="fas fa-plus mr-1"></i> Tambah Laporan
                        </a>
                    </div>
                </div>
                <!-- /.card-header -->
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover text-nowrap">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nomor Akta Nikah</th>
                                <th>Tanggal Nikah</th>
                                <th>Suami</th>
                                <th>Istri</th>
                                <th>Kecamatan</th>
                                <th>Status Validasi</th>
                                <th style="width: 180px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($reports as $index => $r)
                                <tr>
                                    <td>{{ $reports->firstItem() + $index }}</td>
                                    <td><strong>{{ $r->nomor_akta_nikah }}</strong></td>
                                    <td>{{ $r->tanggal_perkawinan->format('d M Y') }}</td>
                                    <td>
                                        <div>{{ $r->nama_suami }}</div>
                                        <small class="text-muted">NIK: {{ $r->nik_suami }}</small>
                                    </td>
                                    <td>
                                        <div>{{ $r->nama_istri }}</div>
                                        <small class="text-muted">NIK: {{ $r->nik_istri }}</small>
                                    </td>
                                    <td>{{ $r->kecamatan->nama_kecamatan }}</td>
                                    <td>
                                        @if($r->status_validasi == 'verified')
                                            <span class="badge badge-success"><i class="fas fa-check-circle mr-1"></i> Terverifikasi</span>
                                        @elseif($r->status_validasi == 'rejected')
                                            <span class="badge badge-danger"><i class="fas fa-times-circle mr-1"></i> Ditolak</span>
                                        @else
                                            <span class="badge badge-warning"><i class="fas fa-clock mr-1"></i> Pending</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('marriage-reports.show', $r->id_laporan) }}" class="btn btn-xs btn-info mr-1">
                                            <i class="fas fa-eye mr-1"></i> Detail
                                        </a>

                                        @if(Auth::user()->isSuperAdmin() || $r->created_by === Auth::id())
                                            <a href="{{ route('marriage-reports.edit', $r->id_laporan) }}" class="btn btn-xs btn-warning text-white mr-1">
                                                <i class="fas fa-edit mr-1"></i> Edit
                                            </a>
                                            <button type="button" class="btn btn-xs btn-danger" data-toggle="modal" data-target="#deleteModal-{{ $r->id_laporan }}">
                                                <i class="fas fa-trash mr-1"></i> Hapus
                                            </button>

                                            <!-- Delete Confirmation Modal -->
                                            <div class="modal fade" id="deleteModal-{{ $r->id_laporan }}" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel-{{ $r->id_laporan }}" aria-hidden="true">
                                                <div class="modal-dialog" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title text-dark" id="deleteModalLabel-{{ $r->id_laporan }}">Konfirmasi Hapus</h5>
                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                <span aria-hidden="true">&times;</span>
                                                            </button>
                                                        </div>
                                                        <div class="modal-body text-dark text-left">
                                                            Apakah Anda yakin ingin menghapus laporan pernikahan dengan nomor akta <strong>{{ $r->nomor_akta_nikah }}</strong>? Tindakan ini tidak dapat dibatalkan.
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
                                                            <form action="{{ route('marriage-reports.destroy', $r->id_laporan) }}" method="POST" class="d-inline">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @else
                                            <span class="text-muted small">Milik Staff Lain</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">Belum ada data laporan pernikahan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <!-- /.card-body -->
                <div class="card-footer clearfix">
                    <div class="float-right">
                        {{ $reports->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-main>
