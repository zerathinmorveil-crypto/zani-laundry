@extends('adminlte::page')

@section('title', 'Edit Transaksi')

@section('content_header')
    <h1>Edit Transaksi Laundry</h1>
@stop

@section('content')

<div class="card card-warning">
    <div class="card-header">
        <h3 class="card-title">Form Edit Transaksi</h3>
    </div>

    <form action="{{ route('transaksi.update', $transaksi->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="card-body">

            {{-- ERROR VALIDATION --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- CUSTOMER & SERVICE --}}
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Customer</label>
                        <select name="customer_id" id="customer_id" class="form-control" required>
                            <option value="">-- Pilih Customer --</option>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}" 
                                    {{ $transaksi->customer_id == $customer->id ? 'selected' : '' }}>
                                    {{ $customer->nama_customer }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label>Service</label>
                        <select name="service_id" id="service" class="form-control" required>
                            <option value="">-- Pilih Service --</option>
                            @foreach($services as $service)
                                <option value="{{ $service->id }}" 
                                    data-harga="{{ $service->harga }}"
                                    {{ $transaksi->service_id == $service->id ? 'selected' : '' }}>
                                    {{ $service->nama_layanan }}
                                    (Rp {{ number_format($service->harga,0,',','.') }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            {{-- BERAT & TOTAL BAYAR --}}
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Berat (Kg)</label>
                        <input type="number"
                               name="berat"
                               id="berat"
                               class="form-control"
                               step="0.1"
                               value="{{ $transaksi->berat }}"
                               required>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label>Total Bayar</label>
                        <input type="text" id="total_bayar" class="form-control" readonly
                               value="{{ 'Rp '.number_format($transaksi->total_bayar,0,',','.') }}">
                    </div>
                </div>
            </div>

            {{-- TANGGAL & METODE --}}
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Tanggal Transaksi</label>
                        <input type="date" name="tgl_transaksi" class="form-control"
                               value="{{ $transaksi->tgl_transaksi->format('Y-m-d') }}" required>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label>Estimasi Selesai</label>
                        <input type="date" name="tgl_ambil" class="form-control"
                               value="{{ $transaksi->tgl_ambil->format('Y-m-d') }}" required>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label>Metode Transaksi</label>
                        <select name="metode_bayar" class="form-control" required>
                            <option value="Tunai" {{ $transaksi->metode_bayar=='Tunai'?'selected':'' }}>Tunai</option>
                            <option value="Transfer" {{ $transaksi->metode_bayar=='Transfer'?'selected':'' }}>Transfer</option>
                            <option value="QRIS" {{ $transaksi->metode_bayar=='QRIS'?'selected':'' }}>QRIS</option>
                        </select>
                    </div>
                </div>
            </div>

        </div>

        {{-- FOOTER --}}
        <div class="card-footer text-right">
            <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">
                Kembali
            </a>
            <button type="submit" class="btn btn-success">
                <i class="fas fa-save"></i> Simpan
            </button>
        </div>
    </form>
</div>

@stop

@section('js')
<script>
    const service = document.getElementById('service');
    const berat = document.getElementById('berat');
    const totalField = document.getElementById('total_bayar');
    const customerSelect = document.getElementById('customer_id');

    function hitungTotal() {
        const selectedOption = service.options[service.selectedIndex];
        const harga = selectedOption.getAttribute('data-harga');
        const beratValue = parseFloat(berat.value);

        if (!harga || !beratValue) {
            totalField.value = "";
            return;
        }

        // Cek member
        const customerId = customerSelect.value;
        let isMember = false;

        @foreach($customers as $c)
            if(customerId == '{{ $c->id }}' && {{ $c->is_member ? 'true' : 'false' }}) {
                isMember = true;
            }
        @endforeach

        let total = harga * beratValue;
        if(isMember) total = total * 0.9; // diskon 10%

        totalField.value = "Rp " + total.toLocaleString('id-ID');
    }

    service.addEventListener('change', hitungTotal);
    berat.addEventListener('input', hitungTotal);
    customerSelect.addEventListener('change', hitungTotal);

    // Hitung total saat halaman load
    document.addEventListener('DOMContentLoaded', hitungTotal);
</script>
@stop