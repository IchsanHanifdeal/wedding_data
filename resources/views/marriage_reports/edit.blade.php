<x-main title="Edit Laporan Pernikahan">
    <div class="row">
        <div class="col-md-12">
            <div class="card card-outline card-warning">
                <div class="card-header">
                    <h3 class="card-title">Form Ubah Data Laporan Pernikahan</h3>
                </div>
                <!-- /.card-header -->
                <form action="{{ route('marriage-reports.update', $report->id_laporan) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        <!-- Administrative Section -->
                        <h5 class="text-primary border-bottom pb-2 mb-3"><i class="fas fa-file-invoice mr-1"></i> Data Administratif</h5>
                        <div class="row">
                            <div class="col-md-4 form-group">
                                <label for="nomor_akta_nikah">Nomor Akta Nikah</label>
                                <input type="text" name="nomor_akta_nikah" id="nomor_akta_nikah" class="form-control @error('nomor_akta_nikah') is-invalid @enderror" value="{{ old('nomor_akta_nikah', $report->nomor_akta_nikah) }}" placeholder="Contoh: 123/45/VIII/2026" required>
                                @error('nomor_akta_nikah')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                            <div class="col-md-4 form-group">
                                <label for="tanggal_perkawinan">Tanggal Perkawinan</label>
                                <input type="date" name="tanggal_perkawinan" id="tanggal_perkawinan" class="form-control @error('tanggal_perkawinan') is-invalid @enderror" value="{{ old('tanggal_perkawinan', $report->tanggal_perkawinan->format('Y-m-d')) }}" required>
                                @error('tanggal_perkawinan')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                            <div class="col-md-4 form-group">
                                <label for="id_kecamatan">Wilayah Kecamatan</label>
                                <select name="id_kecamatan" id="id_kecamatan" class="form-control @error('id_kecamatan') is-invalid @enderror" required>
                                    <option value="">Pilih Kecamatan...</option>
                                    @foreach($kecamatans as $k)
                                        <option value="{{ $k->id_kecamatan }}" {{ old('id_kecamatan', $report->id_kecamatan) == $k->id_kecamatan ? 'selected' : '' }}>
                                            {{ $k->nama_kecamatan }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('id_kecamatan')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <!-- Husband Section -->
                        <h5 class="text-info border-bottom pb-2 mt-3 mb-3"><i class="fas fa-male mr-1"></i> Data Suami</h5>
                        <div class="row">
                            <div class="col-md-4 form-group">
                                <label for="nama_suami">Nama Suami</label>
                                <input type="text" name="nama_suami" id="nama_suami" class="form-control @error('nama_suami') is-invalid @enderror" value="{{ old('nama_suami', $report->nama_suami) }}" placeholder="Masukkan nama lengkap suami" required>
                                @error('nama_suami')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                            <div class="col-md-4 form-group">
                                <label for="nik_suami">NIK Suami</label>
                                <input type="text" name="nik_suami" id="nik_suami" class="form-control @error('nik_suami') is-invalid @enderror" value="{{ old('nik_suami', $report->nik_suami) }}" placeholder="Masukkan NIK suami (16 digit)" maxlength="16" required>
                                @error('nik_suami')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                            <div class="col-md-4 form-group">
                                <label for="ttl_suami">Tempat, Tanggal Lahir Suami</label>
                                <input type="text" name="ttl_suami" id="ttl_suami" class="form-control @error('ttl_suami') is-invalid @enderror" value="{{ old('ttl_suami', $report->ttl_suami) }}" placeholder="Contoh: Jakarta, 12-05-1995" required>
                                @error('ttl_suami')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <!-- Wife Section -->
                        <h5 class="text-danger border-bottom pb-2 mt-3 mb-3"><i class="fas fa-female mr-1"></i> Data Istri</h5>
                        <div class="row">
                            <div class="col-md-4 form-group">
                                <label for="nama_istri">Nama Istri</label>
                                <input type="text" name="nama_istri" id="nama_istri" class="form-control @error('nama_istri') is-invalid @enderror" value="{{ old('nama_istri', $report->nama_istri) }}" placeholder="Masukkan nama lengkap istri" required>
                                @error('nama_istri')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                            <div class="col-md-4 form-group">
                                <label for="nik_istri">NIK Istri</label>
                                <input type="text" name="nik_istri" id="nik_istri" class="form-control @error('nik_istri') is-invalid @enderror" value="{{ old('nik_istri', $report->nik_istri) }}" placeholder="Masukkan NIK istri (16 digit)" maxlength="16" required>
                                @error('nik_istri')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                            <div class="col-md-4 form-group">
                                <label for="ttl_istri">Tempat, Tanggal Lahir Istri</label>
                                <input type="text" name="ttl_istri" id="ttl_istri" class="form-control @error('ttl_istri') is-invalid @enderror" value="{{ old('ttl_istri', $report->ttl_istri) }}" placeholder="Contoh: Bandung, 28-09-1997" required>
                                @error('ttl_istri')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <!-- Additional Info -->
                        <h5 class="text-secondary border-bottom pb-2 mt-3 mb-3"><i class="fas fa-info-circle mr-1"></i> Keterangan Tambahan</h5>
                        <div class="row">
                            <div class="col-md-12 form-group">
                                <label for="description">Keterangan / Catatan</label>
                                <textarea name="description" id="description" rows="3" class="form-control @error('description') is-invalid @enderror" placeholder="Catatan tambahan seperti saksi, berkas lampiran, dll (opsional)">{{ old('description', $report->description) }}</textarea>
                                @error('description')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <!-- /.card-body -->
                    <div class="card-footer text-right">
                        <a href="{{ route('marriage-reports.index') }}" class="btn btn-default mr-2">Batal</a>
                        <button type="submit" class="btn btn-warning text-white">Perbarui Laporan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-main>
