@extends('layouts.app', ['title' => 'Tambah Produk'])

@section('content')
    <section class="panel">
        <header class="panel-head">
            <div>
                <h1>Tambah Produk</h1>
                <p class="muted">Masukkan data produk baru.</p>
            </div>
        </header>
        <div class="content">
            <form method="POST" action="{{ route('produk.store') }}">
                @include('produk.form', ['submitLabel' => 'Simpan'])
            </form>
        </div>
    </section>
@endsection
