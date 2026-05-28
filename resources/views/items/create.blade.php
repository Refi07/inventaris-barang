<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Barang - Toko Ku</title>
    <link href="https://jsdelivr.net" rel="stylesheet">
    <link rel="stylesheet" href="https://cloudflare.com">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="#">Toko Ku - Inventaris</a>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0"><i class="fas fa-plus-circle me-2"></i>Form Tambah Barang</h4>
                    </div>
                    <div class="card-body">
                        {{-- Formulir mengarah ke rute store dengan metode POST --}}
                        <form action="{{ route('items.store') }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label fw-bold">Nama Barang *</label>
                                <input type="text" name="name" class="form-control" placeholder="Contoh: Lampu LED" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Kode Barang *</label>
                                <input type="text" name="code" class="form-control" placeholder="Contoh: BRG-001" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Stok *</label>
                                <input type="number" name="stock" class="form-control" placeholder="0" min="0" required>
                            </div>

                            <div class="d-flex justify-content-between mt-4">
                                <a href="{{ route('items.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left me-2"></i>Kembali
                                </a>
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-save me-2"></i>Simpan Barang
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>