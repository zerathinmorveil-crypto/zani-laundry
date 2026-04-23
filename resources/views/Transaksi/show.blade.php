@extends('adminlte::page')

@section('title', 'Detail Transaksi')

@section('content_header')
    <h1>Detail Transaksi</h1>
@stop

@section('content')

<div class="card card-info">
    <div class="card-header">
        <h3 class="card-title">Informasi Transaksi</h3>
        <div class="card-tools">
            <a href="{{ route('transaksi.index') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <div class="card-body">

        <table class="table table-bordered">
            <tr>
                <th width="30%">Nama Customer</th>
                <td>{{ $transaksi->nama_customer ?? 'anggi }}</td>
            </tr>
            <tr>
                <th>Nama Layanan</th>
                <td>{{ $transaksi->nama_layanan ?? 'cuci_kering' }}</td>
            </tr>
            <tr>
                <th>Berat</th>
                <td>{{ $transaksi->berat }} Kg</td>
            </tr>
            <tr>
                <th>Total Bayar</th>
                <td>
                    <strong class="text-success">
                        Rp {{ number_format($transaksi->total_bayar, 0, ',', '.') }}
                    </strong>
                </td>
            </tr>
            <tr>
                <th>Tanggal Transaksi</th>
                <td>
                    {{ \Carbon\Carbon::parse($transaksi->tgl_transaksi)->format('d/m/Y') }}
                </td>
            </tr>
            <tr>
                <th>Estimasi Selesai</th>
                <td>
                    {{ \Carbon\Carbon::parse($transaksi->tgl_ambil)->format('d/m/Y') }}
                </td>
            </tr>
            <tr>
                <th>Metode Transaksi</th>
                <td>
                    <span class="badge badge-info">
                        {{ $transaksi->metode_bayar }}
                    </span>
                </td>
            </tr>
        </table>

    </div>
</div>

@stop