@extends('adminlte::page')

@section('title', 'Tambah Transaksi')

@section('content_header')
    <h1>Tambah Transaksi Baru</h1>
@stop

@section('content')
<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">Form Transaksi Laundry</h3>
    </div>

    <form action="{{ route('transaksi.store') }}" method="POST">
        @csrf
        <div class="card-body">

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="row">
                <div class="col-md-6">
                    <label>Customer</label>
                    <select name="customer_id" class="form-control" required>
                        <option value="">-- Pilih --</option>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}">
                                {{ $customer->nama_customer }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label>Service</label>
                    <select name="service_id" id="service_id" class="form-control" required>
                        <option value="">-- Pilih --</option>
                        @foreach($services as $service)
                            <option value="{{ $service->id }}" data-harga="{{ $service->harga }}">
                                {{ $service->nama_layanan }} (Rp {{ number_format($service->harga) }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <br>

            <div class="row">
                <div class="col-md-4">
                    <label>Berat</label>
                    <input type="number" name="berat" id="berat" class="form-control" step="0.1" required>
                </div>

                <div class="col-md-4">
                    <label>Total Bayar</label>
                    <input type="text" id="total_bayar" class="form-control" readonly>
                </div>
            </div>

            <br>

            <div class="row">
                <div class="col-md-4">
                    <label>Tanggal Transaksi</label>
                    <input type="date" name="tgl_transaksi" class="form-control" required>
                </div>

                <div class="col-md-4">
                    <label>Tanggal Ambil</label>
                    <input type="date" name="tgl_ambil" class="form-control" required>
                </div>

                <div class="col-md-4">
                    <label>Metode Bayar</label>
                    <select name="metode_bayar" class="form-control">
                        <option value="Tunai">Tunai</option>
                        <option value="Transfer">Transfer</option>
                        <option value="QRIS">QRIS</option>
                    </select>
                </div>
            </div>

        </div>

        <div class="card-footer text-right">
            <button class="btn btn-success">Simpan</button>
        </div>
    </form>
</div>
@stop

@section('js')
<script>
const service = document.getElementById('service_id');
const berat = document.getElementById('berat');
const total = document.getElementById('total_bayar');

function hitung() {
    let harga = service.options[service.selectedIndex]?.dataset.harga || 0;
    let kg = berat.value || 0;

    total.value = 'Rp ' + (harga * kg).toLocaleString('id-ID');
}

service.addEventListener('change', hitung);
berat.addEventListener('input', hitung);
</script>
@stop