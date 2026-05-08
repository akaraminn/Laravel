@extends('layouts.app', ['title' => 'CRUD Produk'])

@section('content')
    <section class="panel">
        <header class="panel-head">
            <div>
                <h1>CRUD Produk</h1>
                <p class="muted">Kelola data produk: tambah, lihat, ubah, dan hapus.</p>
            </div>
            <a class="btn btn-primary" href="{{ route('produk.create') }}">Tambah Produk</a>
        </header>

        <div class="content">
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Deskripsi</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($produks as $produk)
                            <tr>
                                <td>{{ $produk->nama }}</td>
                                <td>{{ $produk->deskripsi ?: '-' }}</td>
                                <td>Rp{{ number_format($produk->harga, 0, ',', '.') }}</td>
                                <td>{{ $produk->stok }}</td>
                                <td>
                                    <div class="actions">
                                        <a class="btn" href="{{ route('produk.edit', $produk) }}">Edit</a>
                                        <form method="POST" action="{{ route('produk.destroy', $produk) }}" onsubmit="return confirm('Hapus produk ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger" type="submit">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="muted">Belum ada produk.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="pagination">
                {{ $produks->links() }}
            </div>
        </div>
    </section>
@endsection
