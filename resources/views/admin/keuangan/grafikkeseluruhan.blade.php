<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grafik Keseluruhan - Sahabat Senja</title>
    <!-- Gunakan asset() helper untuk resources lokal di Laravel -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            background: #FAF3E0;
            padding: 2rem;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .card {
            border-radius: 15px;
            border: none;
            transition: transform 0.3s ease;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        h1 {
            color: #5a4a42;
            font-weight: 700;
            text-shadow: 1px 1px 3px rgba(0,0,0,0.1);
        }
        .chart-container {
            position: relative;
            height: 60vh;
            width: 100%;
        }
        .header-section {
            background: linear-gradient(135deg, #6a994e, #386641);
            color: white;
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .stat-card {
            background: white;
            border-radius: 10px;
            padding: 1.5rem;
            text-align: center;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            margin-bottom: 1.5rem;
        }
        .stat-card h4 {
            color: #386641;
            font-weight: 600;
        }
        .stat-card .value {
            font-size: 1.8rem;
            font-weight: 700;
            color: #2d5016;
        }
        .footer {
            text-align: center;
            margin-top: 2rem;
            color: #6c757d;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header-section">
            <h1 class="mb-2"><i class="fas fa-chart-pie me-2"></i> Grafik Keseluruhan</h1>
            <p class="mb-0">Dashboard Keuangan Sahabat Senja</p>
        </div>

        <!-- Statistik Ringkas -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="stat-card">
                    <h4>Total Pemasukan</h4>
                    <div class="value">Rp 31.150.000</div>
                    <small>6 Bulan Terakhir</small>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card">
                    <h4>Total Pengeluaran</h4>
                    <div class="value">Rp 17.600.000</div>
                    <small>6 Bulan Terakhir</small>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card">
                    <h4>Saldo Bersih</h4>
                    <div class="value">Rp 13.550.000</div>
                    <small>6 Bulan Terakhir</small>
                </div>
            </div>
        </div>

        <!-- Grafik Pemasukan & Pengeluaran -->
        <div class="card mb-4 p-4 shadow-sm">
            <h3 class="mb-3 text-dark"><i class="fas fa-chart-bar me-2"></i> Pemasukan & Pengeluaran</h3>
            <div class="chart-container">
                <canvas id="combinedChart"></canvas>
            </div>
        </div>

        <!-- Grafik Tren (Opsional) -->
        <div class="card mb-4 p-4 shadow-sm">
            <h3 class="mb-3 text-dark"><i class="fas fa-chart-line me-2"></i> Tren Keuangan</h3>
            <div class="chart-container">
                <canvas id="trendChart"></canvas>
            </div>
        </div>

        <div class="footer">
            <p>&copy; 2023 Sahabat Senja. Data diperbarui terakhir pada 15 Juli 2023.</p>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // === Grafik Pemasukan & Pengeluaran ===
            const combinedChart = document.getElementById('combinedChart');

            if (combinedChart) {
                const ctx = combinedChart.getContext('2d');
                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni'],
                        datasets: [
                            {
                                label: 'Pemasukan (Rp)',
                                data: [5250000, 4800000, 5200000, 5100000, 5300000, 5500000],
                                backgroundColor: 'rgba(25, 135, 84, 0.7)',
                                borderColor: 'rgba(25, 135, 84, 1)',
                                borderWidth: 1,
                                borderRadius: 5,
                                order: 2
                            },
                            {
                                label: 'Pengeluaran (Rp)',
                                data: [3100000, 2850000, 2800000, 2950000, 3000000, 2900000],
                                backgroundColor: 'rgba(220, 53, 69, 0.7)',
                                borderColor: 'rgba(220, 53, 69, 1)',
                                borderWidth: 1,
                                borderRadius: 5,
                                order: 1
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    callback: function(value) {
                                        return 'Rp ' + value.toLocaleString('id-ID');
                                    }
                                },
                                grid: {
                                    color: 'rgba(0,0,0,0.05)'
                                }
                            },
                            x: {
                                grid: {
                                    display: false
                                }
                            }
                        },
                        plugins: {
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return context.dataset.label + ': Rp ' + context.parsed.y.toLocaleString('id-ID');
                                    }
                                }
                            },
                            legend: {
                                position: 'top',
                            }
                        }
                    }
                });
            }

            // === Grafik Tren (Opsional) ===
            const trendChart = document.getElementById('trendChart');

            if (trendChart) {
                const ctx2 = trendChart.getContext('2d');
                new Chart(ctx2, {
                    type: 'line',
                    data: {
                        labels: ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni'],
                        datasets: [
                            {
                                label: 'Saldo Bersih (Rp)',
                                data: [2150000, 1950000, 2400000, 2150000, 2300000, 2600000],
                                backgroundColor: 'rgba(13, 110, 253, 0.1)',
                                borderColor: 'rgba(13, 110, 253, 1)',
                                borderWidth: 3,
                                tension: 0.3,
                                fill: true
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    callback: function(value) {
                                        return 'Rp ' + value.toLocaleString('id-ID');
                                    }
                                },
                                grid: {
                                    color: 'rgba(0,0,0,0.05)'
                                }
                            },
                            x: {
                                grid: {
                                    display: false
                                }
                            }
                        },
                        plugins: {
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return context.dataset.label + ': Rp ' + context.parsed.y.toLocaleString('id-ID');
                                    }
                                }
                            },
                            legend: {
                                position: 'top',
                            }
                        }
                    }
                });
            }
        });
    </script>
</body>
</html>