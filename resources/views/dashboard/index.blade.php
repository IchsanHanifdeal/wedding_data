<x-main title="Dashboard Statistik Pernikahan">
    <!-- Filter Section -->
    <div class="row">
        <div class="col-md-12">
            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-filter mr-1"></i> Filter Data</h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('dashboard') }}" method="GET">
                        <div class="row">
                            <div class="col-md-3 col-sm-6 form-group">
                                <label for="start_date">Tanggal Mulai</label>
                                <input type="date" name="start_date" id="start_date" class="form-control" value="{{ request('start_date') }}">
                            </div>
                            <div class="col-md-3 col-sm-6 form-group">
                                <label for="end_date">Tanggal Selesai</label>
                                <input type="date" name="end_date" id="end_date" class="form-control" value="{{ request('end_date') }}">
                            </div>
                            <div class="col-md-3 col-sm-6 form-group">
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
                            <div class="col-md-3 col-sm-6 form-group">
                                <label for="status_validasi">Status Validasi</label>
                                <select name="status_validasi" id="status_validasi" class="form-control">
                                    <option value="">Semua Status</option>
                                    <option value="pending" {{ request('status_validasi') == 'pending' ? 'selected' : '' }}>PENDING</option>
                                    <option value="verified" {{ request('status_validasi') == 'verified' ? 'selected' : '' }}>TERVERIFIKASI (VERIFIED)</option>
                                    <option value="rejected" {{ request('status_validasi') == 'rejected' ? 'selected' : '' }}>DITOLAK (REJECTED)</option>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 text-right">
                                <a href="{{ route('dashboard') }}" class="btn btn-secondary mr-2">Reset</a>
                                <button type="submit" class="btn btn-primary">Terapkan Filter</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Small Boxes (Stats) -->
    <div class="row">
        <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>{{ $totalReports }}</h3>
                    <p>Total Laporan</p>
                </div>
                <div class="icon">
                    <i class="fas fa-file-invoice"></i>
                </div>
                <a href="{{ route('marriage-reports.index') }}" class="small-box-footer">Lihat Semua <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>{{ $verifiedReports }}</h3>
                    <p>Tervalidasi (Verified)</p>
                </div>
                <div class="icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <a href="{{ route('marriage-reports.index', ['status_validasi' => 'verified']) }}" class="small-box-footer">Lihat Detail <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3>{{ $pendingReports }}</h3>
                    <p>Pending (Belum Validasi)</p>
                </div>
                <div class="icon">
                    <i class="fas fa-clock"></i>
                </div>
                <a href="{{ route('marriage-reports.index', ['status_validasi' => 'pending']) }}" class="small-box-footer">Lihat Detail <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="small-box bg-danger">
                <div class="inner">
                    <h3>{{ $rejectedReports }}</h3>
                    <p>Ditolak (Rejected)</p>
                </div>
                <div class="icon">
                    <i class="fas fa-times-circle"></i>
                </div>
                <a href="{{ route('marriage-reports.index', ['status_validasi' => 'rejected']) }}" class="small-box-footer">Lihat Detail <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>
    </div>

    <!-- Charts -->
    <div class="row">
        <!-- Monthly Trend Chart -->
        <div class="col-md-8">
            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-area mr-1"></i>
                        Tren Bulanan Laporan Pernikahan
                    </h3>
                </div>
                <div class="card-body">
                    <div class="chart">
                        <canvas id="monthlyChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kecamatan Distribution Chart -->
        <div class="col-md-4">
            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-pie mr-1"></i>
                        Distribusi per Kecamatan
                    </h3>
                </div>
                <div class="card-body">
                    <div class="chart">
                        <canvas id="kecamatanChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Audit Log Activity Section -->
    <div class="row">
        <div class="col-md-12">
            <div class="card card-outline card-secondary">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-history mr-1"></i> Log Aktivitas Sistem (10 Terakhir)</h3>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover text-nowrap">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama User</th>
                                <th>Role</th>
                                <th>Aktivitas</th>
                                <th>IP Address</th>
                                <th>Waktu</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentLogs as $index => $log)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $log->user ? $log->user->nama : 'System' }}</td>
                                    <td>
                                        <span class="badge {{ $log->user && $log->user->isSuperAdmin() ? 'badge-primary' : 'badge-secondary' }}">
                                            {{ $log->user ? $log->user->role : 'Guest' }}
                                        </span>
                                    </td>
                                    <td>{{ $log->aktivitas }}</td>
                                    <td><code>{{ $log->ip_address }}</code></td>
                                    <td>{{ $log->created_at->diffForHumans() }} ({{ $log->created_at->format('d M Y H:i:s') }})</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted">Belum ada aktivitas yang tercatat.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        $(function () {
            var monthlyData = @json($monthlyData);
            var months = [];
            var totals = [];
            
            monthlyData.forEach(function(item) {
                months.push(item.month);
                totals.push(item.total);
            });

            var monthlyChartCanvas = $('#monthlyChart').get(0).getContext('2d');
            var monthlyChartData = {
                labels: months.length > 0 ? months : ['No Data'],
                datasets: [
                    {
                        label: 'Jumlah Pernikahan',
                        backgroundColor: 'rgba(60,141,188,0.2)',
                        borderColor: 'rgba(60,141,188,1)',
                        pointRadius: 4,
                        pointBackgroundColor: 'rgba(60,141,188,1)',
                        pointBorderColor: '#fff',
                        pointHoverBackgroundColor: '#fff',
                        pointHoverBorderColor: 'rgba(60,141,188,1)',
                        data: totals.length > 0 ? totals : [0],
                        fill: true,
                        tension: 0.1
                    }
                ]
            };

            var monthlyChartOptions = {
                maintainAspectRatio: false,
                responsive: true,
                legend: {
                    display: false
                },
                scales: {
                    xAxes: [{
                        gridLines: {
                            display: false,
                        }
                    }],
                    yAxes: [{
                        ticks: {
                            beginAtZero: true,
                            precision: 0
                        },
                        gridLines: {
                            display: true,
                        }
                    }]
                }
            };

            new Chart(monthlyChartCanvas, {
                type: 'line',
                data: monthlyChartData,
                options: monthlyChartOptions
            });

            var kecamatanData = @json($kecamatanData);
            var kecNames = [];
            var kecTotals = [];
            var colors = ['#f56954', '#00a65a', '#f39c12', '#00c0ef', '#3c8dbc', '#d2d6de', '#6f42c1', '#fd7e14'];

            kecamatanData.forEach(function(item) {
                kecNames.push(item.nama_kecamatan);
                kecTotals.push(item.total);
            });

            var kecamatanChartCanvas = $('#kecamatanChart').get(0).getContext('2d');
            var kecamatanChartData = {
                labels: kecNames.length > 0 ? kecNames : ['Tidak ada data'],
                datasets: [
                    {
                        data: kecTotals.length > 0 ? kecTotals : [1],
                        backgroundColor: kecTotals.length > 0 ? colors.slice(0, kecTotals.length) : ['#d2d6de'],
                    }
                ]
            };

            var kecamatanChartOptions = {
                maintainAspectRatio: false,
                responsive: true,
                legend: {
                    position: 'bottom',
                    labels: {
                        boxWidth: 12
                    }
                }
            };

            new Chart(kecamatanChartCanvas, {
                type: 'doughnut',
                data: kecamatanChartData,
                options: kecamatanChartOptions
            });
        });
    </script>
    @endpush
</x-main>
