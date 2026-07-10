<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Siap Ekspor Excel | Usman</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f1f5f9;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }

        .card-confirm {
            border-radius: 20px;
            border: none;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 600px;
        }

        .info-box {
            background: #e0f2fe;
            border-radius: 12px;
            padding: 20px;
            border: 1px solid #bae6fd;
        }

        .text-nowrap-custom {
            white-space: nowrap;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 d-flex justify-content-center">
                <div class="card card-confirm p-5 bg-white text-center">
                    <div class="mb-4">
                        <i class="fas fa-file-excel fa-5x text-success"></i>
                    </div>
                    <h2 class="fw-bold mb-3">Laporan Excel Siap Dihasilkan</h2>
                    <p class="text-muted mb-4 px-md-5">Sistem telah menyiapkan seluruh data transaksi untuk diekspor ke format Microsoft Excel (.xls).</p>

                    <div class="info-box text-start mb-4 mx-auto" style="display: inline-block;">
                        <div class="text-nowrap-custom mb-1"><i class="fas fa-file-signature text-primary me-2"></i><strong>Nama File:</strong> Laporan_Penjualan_Specialist.xls</div>
                        <div class="text-nowrap-custom mb-1"><i class="fas fa-database text-primary me-2"></i><strong>Data:</strong> Seluruh Transaksi Terverifikasi</div>
                        <div class="text-nowrap-custom"><i class="fas fa-check-circle text-primary me-2"></i><strong>Status:</strong> Siap untuk diunduh</div>
                    </div>

                    <div class="d-flex justify-content-center gap-3">
                        <a href="/" class="btn btn-light px-4 border">Batal</a>
                        <a href="{{ route('export.excel') }}" class="btn btn-success px-5 fw-bold shadow-sm">
                            <i class="fas fa-download me-2"></i>Mulai Unduh Sekarang
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>