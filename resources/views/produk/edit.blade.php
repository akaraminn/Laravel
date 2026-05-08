@extends('layouts.app', ['title' => 'Edit Produk'])

@section('content')
    <section class="panel">
        <header class="panel-head">
            <div>
                <h1>Edit Produk</h1>
                <p class="muted">Perbarui data {{ $produk->nama }}.</p>
            </div>
        </header>
        <div class="content">
            <form method="POST" action="{{ route('produk.update', $produk) }}">
                @method('PUT')
                @include('produk.form', ['submitLabel' => 'Perbarui'])
            </form>
        </div>
    </section>
@endsection
