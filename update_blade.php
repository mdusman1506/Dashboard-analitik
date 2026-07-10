<?php
$file = 'd:/xampp/htdocs/dashboard-analitik/resources/views/dashboard.blade.php';
$content = file_get_contents($file);

// We need to inject the Offcanvas button into the Top Navbar
$navbar_search = '<div class="input-group" style="max-width: 350px;">';
$navbar_replacement = '
    <button class="btn btn-primary shadow-sm rounded-circle me-3" type="button" data-bs-toggle="offcanvas" data-bs-target="#filterOffcanvas" title="Advanced Filters">
        <i class="fas fa-filter"></i>
    </button>
    <div class="input-group" style="max-width: 350px;">';
$content = str_replace($navbar_search, $navbar_replacement, $content);

// We need to remove the old inline filter form and add Nav Tabs
$old_header_start = '<div class="d-flex justify-content-between align-items-center mb-4 animate-fade delay-1">';
$old_header_end = '<!-- KPI CARDS -->';

// Find the exact old header block
$pos_start = strpos($content, $old_header_start);
$pos_end = strpos($content, $old_header_end);

if ($pos_start !== false && $pos_end !== false) {
    $new_header_and_tabs = '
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
    ';
    
    $content = substr_replace($content, $new_header_and_tabs, $pos_start, $pos_end - $pos_start);
}

// Now we wrap the Product sections in Tab 2
$adv_analytics_start = '<!-- ADVANCED ANALYTICS (SCATTER & POLAR) -->';
$tab2_start = '
                    </div> <!-- END TAB 1 -->
                    
                    <!-- TAB 2: PRODUCTS -->
                    <div class="tab-pane fade" id="product" role="tabpanel">
                        ' . $adv_analytics_start;
$content = str_replace($adv_analytics_start, $tab2_start, $content);

// Move the Bar Chart (Produk) into Tab 2 as well (it is after TOP & BOTTOM PERFORMANCE)
// Wait, Top & Bottom Performance is before Bar Chart. 
// Tab 2 ends before DataTables.
$datatables_start = '<!-- DATATABLES -->';
$tab3_start = '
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
                    
                    ' . $datatables_start;
$content = str_replace($datatables_start, $tab3_start, $content);

// Add the Offcanvas UI right before the footer
$footer_start = '<footer ';
$offcanvas_html = '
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
                
                <footer ';
$content = str_replace($footer_start, $offcanvas_html, $content);

// Add JS variables for new charts
$js_var_search = 'const dataScatter = @json($scatter_data);';
$js_var_replacement = 'const dataScatter = @json($scatter_data);
        const dataKota = @json($kota_data);
        const dataPembayaran = @json($pembayaran_data);';
$content = str_replace($js_var_search, $js_var_replacement, $content);

// Add Chart JS logic for new charts right before Dark Mode Logic
$dark_mode_start = '// Dark Mode Logic (Enterprise Level)';
$new_charts_js = '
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

        ' . $dark_mode_start;
$content = str_replace($dark_mode_start, $new_charts_js, $content);

// Need to add Bootstrap JS for Tabs and Offcanvas
$head_end = '</head>';
$bootstrap_js = '
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</head>';
$content = str_replace($head_end, $bootstrap_js, $content);

file_put_contents($file, $content);
echo "dashboard.blade.php updated successfully!";
?>
