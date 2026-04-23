@extends('adminlte::page')

@section('title', 'Detail Member')

@section('content_header')
    <h1>Detail Member</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
            <div class="row">
                {{-- KOLOM KIRI: FOTO --}}
                <div class="col-md-4 d-flex justify-content-center align-items-start">
                    @if($member->foto)
                        {{-- Menampilkan foto jika ada --}}
                        <img src="{{ asset('storage/' . $member->foto) }}" 
                             alt="Foto {{ $member->nama_customer }}" 
                             class="img-fluid rounded shadow-sm" 
                             style="max-width: 100%; max-height: 400px;">
                    @else
                        {{-- Placeholder jika tidak ada foto --}}
                        <div class="text-center">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($member->nama_customer) }}&background=random" 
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
                            <th style="width: 200px">Nama_Customer</th>
                            <td>{{ $member->nama_customer }}</td>
                        </tr>
                        <tr>
                            <th>kode</th>
                            <td>{{ $member->kode }}</td>
                        </tr>
                        <tr>
                            <th>no_telepon</th>
                            <td>{{ $member->no_telepon }}</td>
                        </tr>
                        <tr>
                            <th>alamat</th>
                            <td>{{ $member->alamat }}</td>
                        </tr>
                        <tr>
                        <tr>
                            <th>Terdaftar Pada</th>
                            <td>{{ $member->created_at->format('d F Y') }}</td>
                        </tr>
                    </table>

                    <div class="mt-4">
                        <a href="{{ route('member.edit', $member->id) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="{{ route('member.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop