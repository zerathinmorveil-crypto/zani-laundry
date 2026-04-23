<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Customer;
use App\Models\Service;
use App\Models\Member;
use Barryvdh\DomPdf\Facade\Pdf;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    /**
     * Menampilkan daftar transaksi dengan fitur pencarian nama customer.
     */
    public function index(Request $request)
    {
        $transaksis = Transaksi::with(['customer', 'service'])
            ->when($request->search, function ($query, $search) {
        $query->whereHas('customer', function ($q) use ($search) {
            $q->where('nama_customer', 'like', "%{$search}%");
        })
        ->orWhereHas('service', function ($q) use ($search) {
            $q->where('nama_service', 'like', "%{$search}%");
        });
    })
    ->paginate(10);

        return view('transaksi.index', compact('transaksis'));
    }

    /**
     * Menampilkan form tambah transaksi.
     */
    public function create()
    {
        $customers = Customer::all();
        $services = Service::all();
        return view('transaksi.create', compact('customers', 'services'));
    }

    /**
     * Menyimpan transaksi baru dengan kalkulasi harga otomatis.
     */
    public function store(Request $request)
{
    $data = $request->validate([
    'customer_id' => 'required|exists:members,id',
    'service_id'     => 'required|exists:services,id',
    'berat'          => 'required|numeric|min:0.1',
    'tgl_transaksi'  => 'required|date',
    'tgl_ambil'      => 'required|date',
    'metode_bayar'   => 'required',
]);

    $service = Service::findOrFail($request->service_id);
    $customer = Customer::findOrFail($request->customer_id);

    // Hitung total
    $total = $service->harga * $request->berat;

    // Cek member berdasarkan no_hp customer
    $isMember = Member::where('id', $customer->id)->exists();

    // Diskon 10% jika member
    $data['total_bayar'] = $isMember ? $total * 0.9 : $total;

    Transaksi::create($data);

    return redirect()->route('transaksi.index')
                     ->with('success', 'Transaksi berhasil disimpan.');
}

    /**
     * Menampilkan form edit transaksi.
     */
    public function edit(Transaksi $transaksi)
    {
        $customers = Customer::all();
        $services = Service::all();
        return view('transaksi.edit', compact('transaksi', 'customers', 'services'));
    }

    /**
     * Memperbarui transaksi dan menghitung ulang total harga.
     */
    public function update(Request $request, Transaksi $transaksi)
    {
        $data = $request->validate([
            'customer_id'    => 'required|exists:customers,id',
            'service_id'     => 'required|exists:services,id',
            'berat'          => 'required|numeric|min:0.1',
            'tgl_transaksi'  => 'required|date',
            'tgl_ambil'      => 'required|date',
            'metode_bayar'   => 'required',
        ]);

        $service = Service::findOrFail($request->service_id);
        $customer = Customer::findOrFail($request->customer_id);

        // --- RUMUS HARGA ---
        $total = $service->harga * $request->berat;

        // Cek Member agar harga terupdate jika status member berubah
        $isMember = Member::where('nama_customer', $customer->nama_customer)->exists();
        $data['total_bayar'] = $isMember ? $total * 0.9 : $total;

        $transaksi->update($data);

        return redirect()->route('transaksi.index')
                         ->with('success', 'Data transaksi berhasil diperbarui.');
    }

    /**
     * Menghapus data transaksi.
     */
    public function destroy(Transaksi $transaksi)
    {
        $transaksi->delete();
        return redirect()->route('transaksi.index')
                         ->with('success', 'Data transaksi telah dihapus.');
    }

    /**
     * Menampilkan detail transaksi (opsional)
     */
    public function show(Transaksi $transaksi)
    {
        return view('transaksi.show', compact('transaksi'));
    }
}