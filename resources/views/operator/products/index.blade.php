@extends('layouts.app')

@section('title', 'Operator - Kelola Produk Lokal')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between border-b border-theme pb-4">
        <div>
            <h1 class="text-2xl font-bold heading-font text-white">🏷️ Kelola Katalog Produk &amp; Stok (Operator)</h1>
            <p class="text-xs text-gray-400">Tambah, ubah harga/stok, unggah gambar produk, atau nonaktifkan item katalog.</p>
        </div>
        <a href="{{ route('products.index') }}" class="px-4 py-2 rounded-lg bg-darkBg border border-theme text-xs text-brandBlue">Lihat Katalog Customer</a>
    </div>

    <!-- Add Product Form -->
    <form method="POST" action="{{ route('operator.products.store') }}" enctype="multipart/form-data" class="bg-surface border border-theme rounded-2xl p-5 space-y-4 text-xs">
        @csrf
        <h2 class="font-bold text-white text-sm">Tambah Produk Lokal Baru</h2>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div>
                <label class="block text-gray-400 mb-1">Kategori *</label>
                <select name="category_id" required class="w-full px-3 py-2 rounded-lg bg-darkBg border border-theme text-white">
                    @foreach($categories as $c)
                    <option value="{{ $c->id }}">{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-gray-400 mb-1">Nama Produk *</label>
                <input type="text" name="name" required placeholder="Contoh: Kopi Gayo Premium" class="w-full px-3 py-2 rounded-lg bg-darkBg border border-theme text-white">
            </div>
            <div>
                <label class="block text-gray-400 mb-1">SKU Unik *</label>
                <input type="text" name="sku" required placeholder="CT-PROD-009" class="w-full px-3 py-2 rounded-lg bg-darkBg border border-theme text-white">
            </div>
            <div>
                <label class="block text-gray-400 mb-1">Harga (Rp) *</label>
                <input type="number" name="price" required min="100" class="w-full px-3 py-2 rounded-lg bg-darkBg border border-theme text-white">
            </div>
            <div>
                <label class="block text-gray-400 mb-1">Stok *</label>
                <input type="number" name="stock" required min="0" class="w-full px-3 py-2 rounded-lg bg-darkBg border border-theme text-white">
            </div>
            <div>
                <label class="block text-gray-400 mb-1">Satuan *</label>
                <input type="text" name="unit" value="kg" required class="w-full px-3 py-2 rounded-lg bg-darkBg border border-theme text-white">
            </div>
            <div>
                <label class="block text-gray-400 mb-1">Daerah Asal</label>
                <input type="text" name="origin_region" placeholder="Aceh Tengah" class="w-full px-3 py-2 rounded-lg bg-darkBg border border-theme text-white">
            </div>
            <div>
                <label class="block text-gray-400 mb-1">Upload Gambar (JPG/PNG/WebP)</label>
                <input type="file" name="image" accept="image/*" class="w-full px-2 py-1.5 rounded-lg bg-darkBg border border-theme text-gray-300">
            </div>
            <div>
                <label class="block text-gray-400 mb-1">Deskripsi *</label>
                <input type="text" name="description" required class="w-full px-3 py-2 rounded-lg bg-darkBg border border-theme text-white">
            </div>
        </div>
        <button type="submit" class="px-5 py-2 rounded-lg bg-brandBlue text-darkBg font-bold hover:brightness-110 transition">
            + Simpan Produk ke Katalog
        </button>
    </form>

    <!-- Product List -->
    <div class="bg-surface border border-theme rounded-2xl overflow-hidden text-xs">
        <table class="w-full text-left">
            <thead class="bg-darkBg/60 border-b border-theme text-gray-400 font-mono uppercase">
                <tr>
                    <th class="p-3.5">Produk</th>
                    <th class="p-3.5">SKU</th>
                    <th class="p-3.5">Harga (Rp) &amp; Stok</th>
                    <th class="p-3.5 text-right">Hapus</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-theme/60 text-gray-200">
                @foreach($products as $p)
                <tr>
                    <td class="p-3.5">
                        <div class="flex items-center gap-3">
                            <img src="{{ $p->image_url }}" class="w-12 h-12 rounded-lg object-cover border border-theme">
                            <div>
                                <div class="font-bold text-white">{{ $p->name }}</div>
                                <div class="text-[10px] text-gray-400">{{ $p->category?->name }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="p-3.5 font-mono">{{ $p->sku }}</td>
                    <td class="p-3.5">
                        <form method="POST" action="{{ route('operator.products.update', $p) }}" class="flex flex-wrap items-center gap-2">
                            @csrf @method('PUT')
                            <input type="hidden" name="name" value="{{ $p->name }}">
                            <input type="hidden" name="unit" value="{{ $p->unit }}">
                            <input type="number" name="price" value="{{ $p->price }}" class="w-24 px-2 py-1 rounded bg-darkBg border border-theme text-white font-mono">
                            <input type="number" name="stock" value="{{ $p->stock }}" class="w-16 px-2 py-1 rounded bg-darkBg border border-theme text-white font-mono">
                            <label class="inline-flex items-center gap-1">
                                <input type="checkbox" name="is_active" value="1" {{ $p->is_active ? 'checked' : '' }}>
                                <span>Aktif</span>
                            </label>
                            <button type="submit" class="px-2.5 py-1 rounded bg-brandBlue/20 text-brandBlue font-bold hover:bg-brandBlue/30">Simpan</button>
                        </form>
                    </td>
                    <td class="p-3.5 text-right">
                        <form method="POST" action="{{ route('operator.products.destroy', $p) }}" onsubmit="return confirm('Hapus produk ini?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-rose-400 hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{ $products->links() }}
</div>
@endsection
