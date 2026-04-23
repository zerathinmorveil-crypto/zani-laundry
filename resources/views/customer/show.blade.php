@extends('adminlte::page')

@section('title', 'Detail Customer')

@section('content_header')
    <h1>Detail Customer</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
            <div class="row">
                {{-- KOLOM KIRI: FOTO --}}
                <div class="col-md-4 d-flex justify-content-center align-items-start">
                    @if($customer->foto)
                        {{-- Menampilkan foto jika ada --}}
                        <img src="{{ asset('storage/' . $customer->foto) }}" 
                             alt="Foto {{ $customer->nama_customer }}" 
                             class="img-fluid rounded shadow-sm" 
                             style="max-width: 100%; max-height: 400px;">
                    @else
                        {{-- Placeholder jika tidak ada foto --}}
                        <div class="text-center">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($customer->nama_customer) }}&background=random" 
                                 class="img-fluid rounded-circle mb-3" 
                                 style="width: 150px;">
                            <p class="text-muted">Tidak ada foto</p>
                        </div>
                    @endif
                </div>

                {{-- KOLOM KANAN: DATA --}}
                <div class="col-md-8">
                    <table class="table table-striped table-bordered">
                        <tr>
                            <th style="width: 200px">Nama Customer</th>
                            <td>{{ $customer->nama_customer }}</td>
                        </tr>
                        <tr>
                            <th>NO_TELEPON</th>
                            <td>{{ $customer->no_telepon }}</td>
                        </tr>
                        <tr>
                            <th>Alamat</th>
                            <td>{{ $customer->alamat }}</td>
                        </tr>

                    <div class="mt-4">
                        <a href="{{ route('customer.edit', $customer->id) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="{{ route('customer.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop