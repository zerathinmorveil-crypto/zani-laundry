@extends('adminlte::page')

@section('title', 'Data Transaksi')

@section('content_header')
    <h1>Data Transaksi</h1>
@stop

@section('content')
<div class="card">

    {{-- HEADER --}}
    <div class="card-header">
        <h3 class="card-title">Daftar Transaksi</h3>
        <div class="card-tools">
            <a href="{{ route('transaksi.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Tambah Transaksi
            </a>
        </div>
    </div>

    {{-- SEARCH & ALERT --}}
    <div class="card-body pb-0">
        <form action="{{ route('transaksi.index') }}" method="GET" class="mb-3">
            <div class="input-group">
                <input type="text" 
                       name="search" 
                       class="form-control"
                       placeholder="Cari nama customer..."
                       value="{{ request('search') }}">

                <div class="input-group-append">
                    <button class="btn btn-primary">
                        <i class="fas fa-search"></i> Cari
                    </button>
                </div>
            </div>
        </form>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
    </div>

    {{-- TABLE --}}
    <div class="card-body table-responsive p-0">
        <table class="table table-hover text-nowrap">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Customer</th>
                    <th>Service</th>
                    <th>Berat</th>
                    <th>Total Bayar</th>
                    <th>Tgl Transaksi</th>
                    <th>Metode</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>

                @forelse ($transaksis as $key => $transaksi)
                <tr>
                    <td>{{ $transaksis->firstItem() + $key }}</td>

                    {{-- RELASI CUSTOMER --}}
                    <td>{{ $transaksi->customer->nama_customer ?? '-' }}</td>

                    {{-- RELASI SERVICE --}}
                    <td>{{ $transaksi->service->nama_layanan ?? 'cuci_kering' }}</td>
                    <td>{{ $transaksi->berat }} Kg</td>

                    {{-- TOTAL LANGSUNG DARI DATABASE --}}
                    <td>
                        Rp {{ number_format($transaksi->total_bayar, 0, ',', '.') }}
                    </td>

                    <td>
                        {{ \Carbon\Carbon::parse($transaksi->tgl_transaksi)->format('d/m/Y') }}
                    </td>

                    <td>
                        <span class="badge badge-info">
                            {{ $transaksi->metode_bayar }}
                        </span>
                    </td>

                    <td>
                        <a href="{{ route('transaksi.show', $transaksi->id) }}"
                           class="btn btn-info btn-sm">
                            <i class="fas fa-eye"></i>
                        </a>

                        <a href="{{ route('transaksi.edit', $transaksi->id) }}"
                           class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i>
                        </a>

                        <form action="{{ route('transaksi.destroy', $transaksi->id) }}"
                              method="POST"
                              style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin hapus?')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>

                @empty
                <tr>
                    <td colspan="8" class="text-center">
                        Data tidak ditemukan
                    </td>
                </tr>
                @endforelse

            </tbody>
        </table>
    </div>

    {{-- PAGINATION --}}
    <div class="card-footer">
        {{ $transaksis->links() }}
    </div>

</div>
@stop