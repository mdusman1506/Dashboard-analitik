<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Professional Analytics | Usman</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- DataTables & Buttons CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap5.min.css">
    
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f1f5f9;
        }

        /* ANIMATIONS */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade {
            animation: fadeInUp 0.7s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            opacity: 0;
        }
        .delay-1 { animation-delay: 0.1s; }
        .delay-2 { animation-delay: 0.2s; }
        .delay-3 { animation-delay: 0.3s; }
        .delay-4 { animation-delay: 0.4s; }

        /* SIDEBAR OPTIMIZATION */
        .sidebar {
            background: #0f172a;
            min-height: 100vh;
            color: white;
            padding-top: 20px;
            width: 16.666667%;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
            z-index: 10;
        }

        .nav-link {
            color: #94a3b8;
            margin-bottom: 8px;
            transition: all 0.3s ease;
            padding: 12px 20px;
            display: flex;
            align-items: center;
            font-size: 0.95rem;
            border-radius: 8px;
            font-weight: 500;
        }

        .nav-link:hover,
        .nav-link.active {
            color: white;
            background: #334155;
            transform: translateX(5px);
        }

        .nav-link i {
            width: 25px;
            font-size: 1.1rem;
        }

        body {
            background-color: #f4f7fe;
            color: #334155;
        }

        /* CARD & UI PREMIUM */
        .card {
            border: 1px solid rgba(255, 255, 255, 0.8);
            border-radius: 24px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.04);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.08);
            border-color: rgba(99, 102, 241, 0.3);
        }

        .kpi-card {
            border-left: 6px solid #6366f1;
        }

        .glass-header {
            background: rgba(255, 255, 255, 0.6) !important;
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }

        .bg-gradient-primary {
            background: linear-gradient(135deg, #1e3a8a, #3b82f6);
            color: white;
        }

        .table-responsive {
            max-height: 400px;
            overflow-y: auto;
        }
        
        .table {
            border-collapse: separate;
            border-spacing: 0 8px;
        }
        
        .table tbody tr {
            box-shadow: 0 2px 10px rgba(0,0,0,0.02);
            border-radius: 12px;
            transition: all 0.2s ease;
        }
        
        .table tbody tr:hover {
            background-color: rgba(99, 102, 241, 0.05) !important;
            transform: scale(1.01);
        }

        .dt-buttons .btn {
            border-radius: 8px;
            font-size: 0.85rem;
            margin-right: 5px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            transition: all 0.3s;
        }
        
        .dt-buttons .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(0,0,0,0.1);
        }

        footer {
            font-size: 0.85rem;
            border-top: 1px solid #e2e8f0;
            padding-top: 20px;
            margin-top: 50px;
        }

        /* Enterprise Dark Mode Overrides */
        [data-bs-theme="dark"] body { 
            background: radial-gradient(circle at top left, #1e293b, #0f172a) !important; 
            color: #f8fafc !important; 
        }
        [data-bs-theme="dark"] .bg-white, [data-bs-theme="dark"] .bg-light { 
            background-color: transparent !important; 
            color: #f8fafc !important; 
        }
        [data-bs-theme="dark"] .glass-header {
            background: rgba(15, 23, 42, 0.6) !important;
            border-color: rgba(255, 255, 255, 0.05);
        }
        [data-bs-theme="dark"] .text-dark { color: #f8fafc !important; }
        [data-bs-theme="dark"] .text-muted, [data-bs-theme="dark"] .text-secondary { color: #94a3b8 !important; }
        [data-bs-theme="dark"] .card { 
            background: rgba(30, 41, 59, 0.7) !important; 
            border-color: rgba(255, 255, 255, 0.05) !important; 
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
        }
        [data-bs-theme="dark"] .card:hover {
            border-color: rgba(99, 102, 241, 0.5) !important;
        }
        [data-bs-theme="dark"] .table-light th, [data-bs-theme="dark"] .table-light td, [data-bs-theme="dark"] .table th, [data-bs-theme="dark"] .table td { 
            background-color: transparent !important; 
            color: #e2e8f0 !important; 
            border-color: #334155 !important; 
        }
        [data-bs-theme="dark"] .table, [data-bs-theme="dark"] .list-group-item { 
            background-color: transparent !important; 
            color: #cbd5e1 !important; 
            border-color: #334155 !important; 
        }
        [data-bs-theme="dark"] .table tbody tr:hover {
            background-color: rgba(255, 255, 255, 0.03) !important;
        }
        [data-bs-theme="dark"] .form-control, [data-bs-theme="dark"] .form-select { 
            background-color: rgba(15, 23, 42, 0.8) !important; 
            border-color: #334155 !important; 
            color: white !important; 
        }
        [data-bs-theme="dark"] .sidebar {
            border-right: 1px solid rgba(255,255,255,0.05) !important;
        }
        [data-bs-theme="dark"] .btn-light {
            background-color: rgba(255, 255, 255, 0.1) !important;
            color: #f8fafc !important;
            border-color: rgba(255, 255, 255, 0.2) !important;
        }
        [data-bs-theme="dark"] .btn-light:hover {
            background-color: rgba(255, 255, 255, 0.2) !important;
        }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body>

    <div class="container-fluid">
        <div class="row">
            <div class="col-md-2 sidebar d-none d-md-block position-fixed px-3">
                <div class="text-center mb-5 mt-3">
                    <h4 class="fw-bold d-flex align-items-center justify-content-center gap-2">
                        <div class="bg-primary text-white rounded p-2 shadow" style="width:40px;height:40px;display:flex;align-items:center;justify-content:center;">
                            <i class="fas fa-chart-pie"></i>
                        </div>
                        USMAN.BI
                    </h4>
                </div>
                <nav class="nav flex-column gap-2">
                    <a class="nav-link active" href="/"><i class="fas fa-home"></i> Dashboard</a>
                    <p class="text-uppercase small fw-bold mt-4 mb-2 ms-3" style="color: #94a3b8; letter-spacing:1px;font-size:0.7rem;">Ekspor Data</p>
                    <a class="nav-link" href="{{ route('preview.excel') }}">
                        <i class="fas fa-file-excel text-success"></i> Excel Report
                    </a>
                    <a class="nav-link" href="{{ route('preview.pdf') }}" target="_blank">
                        <i class="fas fa-file-pdf text-danger"></i> PDF Report
                    </a>
                </nav>
            </div>

            <div class="col-md-10 offset-md-2 p-4">
                
                <!-- TOP NAVBAR -->
                <div class="d-flex justify-content-between align-items-center mb-4 p-3 shadow-sm animate-fade glass-header" style="border-radius:24px; position: sticky; top: 20px; z-index: 1020;">
                    
    <button class="btn btn-primary shadow-sm rounded-circle me-3" type="button" data-bs-toggle="offcanvas" data-bs-target="#filterOffcanvas" title="Advanced Filters">
        <i class="fas fa-filter"></i>
    </button>
    <div class="input-group" style="max-width: 350px;">
                        <span class="input-group-text bg-light border-0 rounded-start-pill ps-4"><i class="fas fa-search text-muted"></i></span>
                        <input type="text" class="form-control bg-light border-0 rounded-end-pill py-2 shadow-none" placeholder="Cari insight data...">
                    </div>
                    <div class="d-flex align-items-center gap-4">
                        <button class="btn btn-light rounded-circle shadow-sm border d-flex justify-content-center align-items-center" style="width:40px;height:40px;" id="darkModeToggle" title="Toggle Dark Mode">
                            <i class="fas fa-moon text-dark"></i>
                        </button>
                        <div class="position-relative" style="cursor:pointer;">
                            <i class="fas fa-bell fs-5 text-secondary hover-primary"></i>
                            <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle"></span>
                        </div>
                        <div class="d-flex align-items-center gap-3 border-start ps-4" style="cursor:pointer;">
                            <div class="text-end d-none d-md-block">
                                <p class="mb-0 fw-bold text-dark" style="font-size: 0.9rem;">Muhammad Usman</p>
                                <p class="mb-0 text-muted" style="font-size: 0.75rem;">Lead Data Analyst</p>
                            </div>
                            <img src="https://ui-avatars.com/api/?name=Usman&background=3b82f6&color=fff&rounded=true" alt="User" width="42" class="shadow-sm">
                        </div>
                    </div>
                </div>

                
                <!-- HEADER & TABS -->
                <div class="d-flex justify-content-between align-items-end mb-4 animate-fade delay-1 border-bottom pb-3">
                    <div>
                        <h3 class="fw-bold text-dark mb-1">Enterprise Analytics</h3>
                        <p class="text-muted small mb-0">
                            <i class="fas fa-clock me-1"></i> Update terakhir: {{ date("d F Y") }} | <span class="text-success fw-bold"><i class="fas fa-check-circle"></i> Terverifikasi</span>
                        </p>
                    </div>
                    <!-- NAV TABS -->
                    <ul class="nav nav-pills gap-2" id="dashboardTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active rounded-pill fw-bold px-4" id="overview-tab" data-bs-toggle="tab" data-bs-target="#overview" type="button" role="tab"><i class="fas fa-chart-line me-2"></i>Overview</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link rounded-pill fw-bold px-4" id="product-tab" data-bs-toggle="tab" data-bs-target="#product" type="button" role="tab"><i class="fas fa-box-open me-2"></i>Products</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link rounded-pill fw-bold px-4" id="customer-tab" data-bs-toggle="tab" data-bs-target="#customer" type="button" role="tab"><i class="fas fa-users me-2"></i>Customers</button>
                        </li>
                    </ul>
                </div>

                <!-- TAB CONTENT -->
                <div class="tab-content" id="dashboardTabsContent">
                    
                    <!-- TAB 1: OVERVIEW -->
                    <div class="tab-pane fade show active" id="overview" role="tabpanel">
    <!-- KPI CARDS -->
                <div class="row g-3 mb-4 text-nowrap animate-fade delay-1">
                    <div class="col-md-3">
                        <div class="card kpi-card p-4 h-100 position-relative overflow-hidden">
                            <div class="position-absolute top-0 end-0 p-3 opacity-10"><i class="fas fa-wallet fa-4x"></i></div>
                            <small class="text-muted fw-bold">TOTAL REVENUE</small>
                            <h4 class="fw-bold mt-2 mb-0 text-primary">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</h4>
                            <div class="mt-2">
                                <span class="badge {{ $stats['growth_rev'] >= 0 ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }} px-2 py-1 rounded-pill">
                                    <i class="fas {{ $stats['growth_rev'] >= 0 ? 'fa-arrow-up' : 'fa-arrow-down' }} me-1"></i> {{ abs($stats['growth_rev']) }}% vs Last Month
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card p-4 h-100 position-relative overflow-hidden" style="border-left: 5px solid #10b981;">
                            <div class="position-absolute top-0 end-0 p-3 opacity-10"><i class="fas fa-box fa-4x"></i></div>
                            <small class="text-muted fw-bold">TOTAL TERJUAL</small>
                            <h4 class="fw-bold mt-2 mb-0" style="color: #10b981;">{{ number_format($stats['total_qty']) }} <span class="fs-6 text-muted">Unit</span></h4>
                            <div class="mt-2">
                                <span class="badge {{ $stats['growth_qty'] >= 0 ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }} px-2 py-1 rounded-pill">
                                    <i class="fas {{ $stats['growth_qty'] >= 0 ? 'fa-arrow-up' : 'fa-arrow-down' }} me-1"></i> {{ abs($stats['growth_qty']) }}% vs Last Month
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card p-4 h-100 position-relative overflow-hidden" style="border-left: 5px solid #f59e0b;">
                            <div class="position-absolute top-0 end-0 p-3 opacity-10"><i class="fas fa-tag fa-4x"></i></div>
                            <small class="text-muted fw-bold">AVERAGE PRICE</small>
                            <h4 class="fw-bold mt-2 mb-0" style="color: #f59e0b;">Rp {{ number_format($stats['avg_trx'], 0, ',', '.') }}</h4>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card p-4 h-100 position-relative overflow-hidden" style="border-left: 5px solid #06b6d4;">
                            <div class="position-absolute top-0 end-0 p-3 opacity-10"><i class="fas fa-receipt fa-4x"></i></div>
                            <small class="text-muted fw-bold">TOTAL TRANSAKSI</small>
                            <h4 class="fw-bold mt-2 mb-0" style="color: #06b6d4;">{{ $stats['count'] }} <span class="fs-6 text-muted">Data</span></h4>
                        </div>
                    </div>
                </div>

                <!-- MAIN CHARTS -->
                <div class="row mb-4 animate-fade delay-2">
                    <div class="col-md-8">
                        <div class="card p-4 h-100">
                            <h6 class="fw-bold text-muted mb-3"><i class="fas fa-chart-area me-2 text-primary"></i>Tren Pendapatan Bulanan</h6>
                            <div style="height: 250px; position: relative; width: 100%;">
                                <canvas id="lineChart"></canvas>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card p-4 h-100 text-center bg-gradient-primary border-0 shadow-lg text-white position-relative overflow-hidden">
                            <div class="position-absolute top-0 end-0 p-3 opacity-10"><i class="fas fa-chart-pie fa-5x"></i></div>
                            <h6 class="fw-bold mb-1"><i class="fas fa-lightbulb text-warning"></i> Distribusi Kategori</h6>
                            <hr class="border-light opacity-25">
                            <div style="height: 190px; position: relative; width: 100%;"><canvas id="pieChart"></canvas></div>
                            <div class="mt-3">
                                <span class="badge bg-white text-primary px-3 py-2 shadow-sm border-0 rounded-pill">
                                    <i class="fas fa-trophy me-1 text-warning"></i> Kategori Unggulan: {{ $kategori->sortByDesc('total')->first()->kategori ?? '-' }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                
                    </div> <!-- END TAB 1 -->
                    
                    <!-- TAB 2: PRODUCTS -->
                    <div class="tab-pane fade" id="product" role="tabpanel">
                        <!-- ADVANCED ANALYTICS (SCATTER & POLAR) -->
                <div class="row mb-4 animate-fade delay-3">
                    <div class="col-md-6 mb-4">
                        <div class="card p-4 h-100">
                            <h6 class="fw-bold text-muted mb-3"><i class="fas fa-project-diagram me-2 text-primary"></i>Korelasi Harga vs Kuantitas Terjual (Scatter)</h6>
                            <div style="height: 250px; position: relative; width: 100%;">
                                <canvas id="scatterChart"></canvas>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <div class="card p-4 h-100">
                            <h6 class="fw-bold text-muted mb-3"><i class="fas fa-dharmachakra me-2 text-success"></i>Analisis Kategori (Polar Area)</h6>
                            <div style="height: 250px; position: relative; width: 100%;">
                                <canvas id="polarChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TOP & BOTTOM PERFORMANCE -->
                <div class="row mb-4 animate-fade delay-3">
                    <div class="col-md-6 mb-4">
                        <div class="card p-4 h-100 shadow-sm border-top border-success border-4">
                            <h6 class="fw-bold text-dark mb-3"><i class="fas fa-arrow-up text-success me-2"></i>Top 5 Produk Terlaris</h6>
                            <ul class="list-group list-group-flush">
                                @foreach($top_produk as $tp)
                                <li class="list-group-item d-flex justify-content-between align-items-center border-0 px-0 py-3 border-bottom">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="bg-light-success text-success rounded-circle d-flex align-items-center justify-content-center" style="width:40px;height:40px;background:#d1fae5;">
                                            <i class="fas fa-star"></i>
                                        </div>
                                        <span class="fw-bold text-dark">{{ $tp->produk }}</span>
                                    </div>
                                    <div class="text-end">
                                        <span class="fw-bold text-success d-block">Rp {{ number_format($tp->total, 0, ',', '.') }}</span>
                                        <small class="text-muted">{{ $tp->qty }} Unit Terjual</small>
                                    </div>
                                </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <div class="card p-4 h-100 shadow-sm border-top border-danger border-4">
                            <h6 class="fw-bold text-dark mb-3"><i class="fas fa-arrow-down text-danger me-2"></i>5 Produk Paling Sedikit Terjual</h6>
                            <ul class="list-group list-group-flush">
                                @foreach($bottom_produk as $bp)
                                <li class="list-group-item d-flex justify-content-between align-items-center border-0 px-0 py-3 border-bottom">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="bg-light-danger text-danger rounded-circle d-flex align-items-center justify-content-center" style="width:40px;height:40px;background:#fee2e2;">
                                            <i class="fas fa-exclamation-triangle"></i>
                                        </div>
                                        <span class="fw-bold text-dark">{{ $bp->produk }}</span>
                                    </div>
                                    <div class="text-end">
                                        <span class="fw-bold text-danger d-block">Rp {{ number_format($bp->total, 0, ',', '.') }}</span>
                                        <small class="text-muted">{{ $bp->qty }} Unit Terjual</small>
                                    </div>
                                </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- BAR CHART (PENJUALAN PRODUK) -->
                <div class="row mb-4 animate-fade delay-4">
                    <div class="col-md-8">
                        <div class="card p-4 h-100">
                            <h6 class="fw-bold text-muted mb-3"><i class="fas fa-box-open me-2 text-primary"></i>Komparasi Total Penjualan per Produk</h6>
                            <div style="height: 300px; position: relative; width: 100%;">
                                <canvas id="barChart1"></canvas>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card p-4 h-100 shadow-sm border-0">
                            <h6 class="fw-bold text-dark mb-3"><i class="fas fa-bolt text-warning me-2"></i>Live Activity Feed</h6>
                            <div class="overflow-auto" style="max-height: 300px;">
                                <ul class="list-group list-group-flush">
                                    @foreach($recent_trx as $trx)
                                    <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-3 border-bottom">
                                        <div>
                                            <small class="text-muted d-block"><i class="far fa-clock me-1"></i>{{ date('d M Y', strtotime($trx->tanggal)) }}</small>
                                            <span class="fw-bold text-dark d-block">Transaksi #{{ $trx->id }}</span>
                                            <small class="text-secondary">Terjual <b>{{ $trx->jumlah }} unit</b> {{ $trx->produk }}</small>
                                        </div>
                                        <div class="text-end">
                                            <span class="badge bg-primary-subtle text-primary rounded-pill">Rp {{ number_format($trx->total, 0, ',', '.') }}</span>
                                        </div>
                                    </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                
                    </div> <!-- END TAB 2 -->
                    
                    <!-- TAB 3: CUSTOMERS & REGION -->
                    <div class="tab-pane fade" id="customer" role="tabpanel">
                        <div class="row mb-4 animate-fade delay-2">
                            <div class="col-md-8">
                                <div class="card p-4 h-100">
                                    <h6 class="fw-bold text-muted mb-3"><i class="fas fa-map-marker-alt me-2 text-danger"></i>Penjualan Berdasarkan Region (Kota)</h6>
                                    <div style="height: 350px; position: relative; width: 100%;">
                                        <canvas id="kotaChart"></canvas>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card p-4 h-100">
                                    <h6 class="fw-bold text-muted mb-3"><i class="fas fa-wallet me-2 text-success"></i>Metode Pembayaran</h6>
                                    <div style="height: 350px; position: relative; width: 100%;">
                                        <canvas id="pembayaranChart"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> <!-- END TAB 3 -->
                    
                    <!-- BACK TO MAIN CONTAINER FOR DATATABLES (Visible across all tabs or put it outside tab content) -->
                    </div> <!-- END TAB CONTENT -->
                    
                    <!-- DATATABLES -->
                <div class="card p-4 shadow-sm border-0 mb-4 animate-fade delay-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h6 class="fw-bold text-dark mb-0"><i class="fas fa-database me-2 text-primary"></i>Master Data Transaksi Lengkap</h6>
                    </div>
                    <div class="table-responsive" style="max-height: 500px;">
                        <table id="tabelPenjualan" class="table table-hover align-middle" style="width:100%">
                            <thead class="table-light text-nowrap sticky-top">
                                <tr>
                                    <th>No</th>
                                    <th>Tanggal</th>
                                    <th>Produk</th>
                                    <th>Kategori</th>
                                    <th class="text-center">Qty</th>
                                    <th class="text-end">Total (Rp)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($data_mentah as $index => $row)
                                <tr class="text-nowrap">
                                    <td class="text-muted">{{ $index + 1 }}</td>
                                    <td>{{ $row->tanggal }}</td>
                                    <td class="fw-semibold">{{ $row->produk }}</td>
                                    <td><span class="badge bg-light text-dark border">{{ $row->kategori }}</span></td>
                                    <td class="text-center">
                                        <span class="badge rounded-pill {{ $row->jumlah > 10 ? 'bg-success' : 'bg-secondary' }}">{{ $row->jumlah }}</span>
                                    </td>
                                    <td class="fw-bold text-end text-primary">Rp {{ number_format($row->total, 0, ',', '.') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                
                <!-- OFFCANVAS ADVANCED FILTER -->
                <div class="offcanvas offcanvas-end" tabindex="-1" id="filterOffcanvas" aria-labelledby="filterOffcanvasLabel">
                    <div class="offcanvas-header border-bottom">
                        <h5 class="offcanvas-title fw-bold text-dark" id="filterOffcanvasLabel"><i class="fas fa-filter text-primary me-2"></i>Advanced Filters</h5>
                        <button type="button" class="btn-close shadow-none" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                    </div>
                    <div class="offcanvas-body">
                        <form action="/" method="GET" class="d-flex flex-column gap-4">
                            <div>
                                <label class="form-label fw-bold text-muted small mb-1">Rentang Tanggal</label>
                                <input type="date" name="start_date" class="form-control mb-2" value="{{ request("start_date") }}" title="Mulai Tanggal">
                                <input type="date" name="end_date" class="form-control" value="{{ request("end_date") }}" title="Sampai Tanggal">
                            </div>
                            
                            <div>
                                <label class="form-label fw-bold text-muted small mb-1">Kategori Produk</label>
                                <select name="filter_kategori" class="form-select">
                                    <option value="">Semua Kategori</option>
                                    @foreach($list_kategori as $kat)
                                    <option value="{{ $kat->kategori }}" {{ request("filter_kategori") == $kat->kategori ? "selected" : "" }}>{{ $kat->kategori }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="form-label fw-bold text-muted small mb-1">Region (Kota)</label>
                                <select name="filter_kota" class="form-select">
                                    <option value="">Semua Kota</option>
                                    @foreach($list_kota as $kota)
                                    <option value="{{ $kota->kota }}" {{ request("filter_kota") == $kota->kota ? "selected" : "" }}>{{ $kota->kota }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="form-label fw-bold text-muted small mb-1">Metode Pembayaran</label>
                                <select name="filter_pembayaran" class="form-select">
                                    <option value="">Semua Metode</option>
                                    @foreach($list_pembayaran as $pay)
                                    <option value="{{ $pay->metode_pembayaran }}" {{ request("filter_pembayaran") == $pay->metode_pembayaran ? "selected" : "" }}>{{ $pay->metode_pembayaran }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mt-auto pt-3 border-top d-flex gap-2">
                                <button type="submit" class="btn btn-primary w-100 fw-bold shadow-sm">Terapkan Filter</button>
                                <a href="/" class="btn btn-light shadow-sm text-danger" title="Reset"><i class="fas fa-trash"></i></a>
                            </div>
                        </form>
                    </div>
                </div>
                
                <footer class="text-center pb-4 text-muted animate-fade delay-4">
                    <p class="mb-1">Corporate Analytics Dashboard &copy; {{ date('Y') }}</p>
                    <p class="fw-bold text-dark">Muhammad Usman - Universitas Dian Nusantara</p>
                </footer>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            // Initialize DataTables with Export Buttons
            $('#tabelPenjualan').DataTable({
                "pageLength": 10,
                "dom": '<"row"<"col-md-6"B><"col-md-6"f>>rt<"row"<"col-md-6"i><"col-md-6"p>>',
                "buttons": [
                    { extend: 'copy', className: 'btn btn-light border shadow-sm text-dark' },
                    { extend: 'csv', className: 'btn btn-light border shadow-sm text-dark' },
                    { extend: 'excel', className: 'btn btn-success border-0 shadow-sm' },
                    { extend: 'pdf', className: 'btn btn-danger border-0 shadow-sm' },
                    { extend: 'print', className: 'btn btn-info border-0 shadow-sm text-white' }
                ],
                "language": {
                    "search": "Cari Cepat:",
                    "lengthMenu": "Tampilkan _MENU_ data"
                }
            });
        });

        const vibrantColors = ['#3b82f6', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6', '#06b6d4', '#ec4899'];
        const dataProduk = @json($produk);
        const dataKategori = @json($kategori);
        const dataTren = @json($tren);
        const dataForecast = @json($forecast);
        const dataScatter = @json($scatter_data);
        const dataKota = @json($kota_data);
        const dataPembayaran = @json($pembayaran_data);

        // 1. Line Chart Sleek
        const lineChartObj = new Chart(document.getElementById('lineChart'), {
            type: 'line',
            data: {
                labels: dataForecast.map(item => item.bulan),
                datasets: [
                    {
                        label: 'Total Revenue (Rp)',
                        data: dataTren.map(item => item.total),
                        borderColor: '#3b82f6',
                        backgroundColor: 'rgba(59, 130, 246, 0.15)',
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#ffffff',
                        pointBorderColor: '#3b82f6',
                        pointBorderWidth: 2,
                        pointRadius: 5,
                        pointHoverRadius: 7
                    },
                    {
                        label: 'Trend Forecast (MA)',
                        data: dataForecast.map(item => item.total),
                        borderColor: '#f59e0b',
                        borderWidth: 2,
                        borderDash: [5, 5],
                        fill: false,
                        tension: 0.4,
                        pointBackgroundColor: '#ffffff',
                        pointBorderColor: '#f59e0b',
                        pointRadius: 4
                    }
                ]
            },
            options: {
                maintainAspectRatio: false,
                plugins: { legend: { display: true, position: 'bottom' } },
                scales: {
                    y: { beginAtZero: true, grid: { borderDash: [5, 5] } },
                    x: { grid: { display: false } }
                }
            }
        });

        // 2. Bar Chart (Produk)
        new Chart(document.getElementById('barChart1'), {
            type: 'bar',
            data: {
                labels: dataProduk.map(item => item.produk),
                datasets: [{
                    label: 'Pendapatan',
                    data: dataProduk.map(item => item.total),
                    backgroundColor: '#3b82f6',
                    borderRadius: 6,
                    barPercentage: 0.7
                }]
            },
            options: {
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { grid: { borderDash: [5, 5] } },
                    x: { grid: { display: false } }
                }
            }
        });

        // 3. Scatter Chart (Korelasi Harga & Qty)
        const scatterPoints = dataScatter.map(item => ({ x: item.x, y: item.y, produk: item.produk }));
        new Chart(document.getElementById('scatterChart'), {
            type: 'scatter',
            data: {
                datasets: [{
                    label: 'Sebaran Transaksi',
                    data: scatterPoints,
                    backgroundColor: 'rgba(239, 68, 68, 0.7)',
                    borderColor: '#ef4444',
                    pointRadius: 6,
                    pointHoverRadius: 9
                }]
            },
            options: {
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(ctx) {
                                let d = ctx.raw;
                                return d.produk + ' (Harga: Rp' + d.x.toLocaleString() + ' | Qty: ' + d.y + ')';
                            }
                        }
                    }
                },
                scales: {
                    x: { title: { display: true, text: 'Harga Satuan (Rp)', font: {weight: 'bold'} } },
                    y: { title: { display: true, text: 'Kuantitas Dibeli (Unit)', font: {weight: 'bold'} } }
                }
            }
        });

        // 4. Polar Area Chart (Kategori)
        new Chart(document.getElementById('polarChart'), {
            type: 'polarArea',
            data: {
                labels: dataKategori.map(item => item.kategori),
                datasets: [{
                    data: dataKategori.map(item => item.total),
                    backgroundColor: ['rgba(59, 130, 246, 0.7)', 'rgba(16, 185, 129, 0.7)', 'rgba(245, 158, 11, 0.7)', 'rgba(139, 92, 246, 0.7)'],
                    borderWidth: 2
                }]
            },
            options: {
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'right' }
                }
            }
        });

        // 5. Doughnut Insight
        new Chart(document.getElementById('pieChart'), {
            type: 'doughnut',
            data: {
                labels: dataKategori.map(item => item.kategori),
                datasets: [{
                    data: dataKategori.map(item => item.total),
                    backgroundColor: ['#ffffff', '#fcd34d', '#6ee7b7', '#93c5fd', '#fca5a5', '#c4b5fd'],
                    borderWidth: 0,
                    hoverOffset: 10
                }]
            },
            options: {
                cutout: '75%',
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { color: 'white', padding: 20, font: { size: 11, family: "'Inter', sans-serif" } }
                    }
                }
            }
        });

        
        // 6. Horizontal Bar Chart (Kota)
        new Chart(document.getElementById("kotaChart"), {
            type: "bar",
            data: {
                labels: dataKota.map(item => item.kota),
                datasets: [{
                    label: "Total Pendapatan (Rp)",
                    data: dataKota.map(item => item.total),
                    backgroundColor: "#ef4444",
                    borderRadius: 6
                }]
            },
            options: {
                indexAxis: "y",
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { grid: { borderDash: [5, 5] } },
                    y: { grid: { display: false } }
                }
            }
        });

        // 7. Doughnut Chart (Metode Pembayaran)
        new Chart(document.getElementById("pembayaranChart"), {
            type: "doughnut",
            data: {
                labels: dataPembayaran.map(item => item.metode_pembayaran),
                datasets: [{
                    data: dataPembayaran.map(item => item.trx_count),
                    backgroundColor: ["#10b981", "#3b82f6", "#f59e0b", "#6366f1"],
                    borderWidth: 0,
                    hoverOffset: 10
                }]
            },
            options: {
                cutout: "65%",
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: "bottom" },
                    tooltip: {
                        callbacks: {
                            label: function(ctx) {
                                let label = ctx.label || "";
                                let val = ctx.raw;
                                return label + ": " + val + " Transaksi";
                            }
                        }
                    }
                }
            }
        });

        // Dark Mode Logic (Enterprise Level)
        const darkModeBtn = document.getElementById('darkModeToggle');
        const icon = darkModeBtn.querySelector('i');
        const htmlElement = document.documentElement;
        
        darkModeBtn.addEventListener('click', () => {
            const isDark = htmlElement.getAttribute('data-bs-theme') === 'dark';
            htmlElement.setAttribute('data-bs-theme', isDark ? 'light' : 'dark');
            
            if(!isDark) { // Switching to Dark Mode
                icon.classList.remove('fa-moon', 'text-dark');
                icon.classList.add('fa-sun', 'text-warning');
                darkModeBtn.classList.replace('btn-light', 'btn-dark');
                darkModeBtn.classList.add('border-secondary');
                Chart.defaults.color = '#cbd5e1';
                Chart.defaults.scale.grid.color = 'rgba(255, 255, 255, 0.1)';
            } else { // Switching to Light Mode
                icon.classList.remove('fa-sun', 'text-warning');
                icon.classList.add('fa-moon', 'text-dark');
                darkModeBtn.classList.replace('btn-dark', 'btn-light');
                darkModeBtn.classList.remove('border-secondary');
                Chart.defaults.color = '#64748b';
                Chart.defaults.scale.grid.color = 'rgba(0, 0, 0, 0.1)';
            }
            
            // Re-render all charts
            Object.values(Chart.instances).forEach(chart => {
                chart.update();
            });
        });
    </script>
</body>
</html>