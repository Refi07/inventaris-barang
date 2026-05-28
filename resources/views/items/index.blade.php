@extends('layouts.app')
@section('title', 'Daftar Barang')

@section('content')
<div class="card shadow">
    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
        <h4 class="mb-0"><i class="fas fa-boxes me-2"></i>Daftar Barang</h4>
        <!-- Tombol Tambah Barang -->
        <a href="{{ route('items.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus-circle me-1"></i>Tambah Barang
        </a>
    </div>
    <div class="card-body">
        
        <!-- Notifikasi Sukses Jika Ada Aksi CRUD -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th width="5%">No</th>
                        <th width="15%">Kode</th>
                        <th width="30%">Nama Barang</th>
                        <th width="15%">Kategori</th>
                        <th width="15%">Harga</th>
                        <th width="10%">Stok</th>
                        <th width="10%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $index => $item)
                        <tr>
                            {{-- Penomoran Otomatis Mendukung Pagination --}}
                            <td>{{ $items->firstItem() + $index }}</td>
                            <td><span class="badge bg-secondary">{{ $item->code }}</span></td>
                            <td><strong>{{ $item->name }}</strong></td>
                            <td>{{ $item->category->name ?? 'Tanpa Kategori' }}</td>
                            <td>Rp {{ number_format($item->price ?? 0, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge {{ $item->stock > 10 ? 'bg-success' : 'bg-danger' }}">
                                    {{ $item->stock }} pcs
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="d-flex gap-2 justify-content-center">
                                    <!-- Tombol Edit Warna Kuning -->
                                    <a href="{{ route('items.edit', $item) }}" class="btn btn-sm btn-warning" title="Edit Barang">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>

                                    <!-- Tombol Hapus Warna Merah -->
                                    <form action="{{ route('items.destroy', $item) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus barang {{ $item->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Hapus Barang">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                <i class="fas fa-box-open fa-2x mb-2 d-block"></i>Belum ada data barang.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination / Pembagian Halaman Otomatis -->
        <div class="d-flex justify-content-center mt-3">
            {{ $items->links() }}
        </div>

    </div>
</div>
@endsection