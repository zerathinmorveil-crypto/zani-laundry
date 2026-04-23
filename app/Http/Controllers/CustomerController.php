<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use Illuminate\Support\Facades\Storage;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $customers = Customer::query()
            ->when($request->search, function ($query, $search) {
                $query->where('nama_customer', 'like', "%{$search}%")
                      ->orWhere('no_telepon', 'like', "%{$search}%");
            })
            ->paginate(10); 

        return view('customer.index', compact('customers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('customer.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $data = $request->validate([
            'nama_customer' => 'required|string|max:255',
            'no_telepon'    => 'required|string|unique:customers|max:20',
            'alamat'        => 'required|string|max:100',
        ]);

        Customer::create($data);

        return redirect()->route('customer.index')->with('success', 'Data customer berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Customer $customer)
    {
        return view('customer.show', compact('customer'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Customer $customer)
    {
        return view('customer.edit',compact('customer'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $customer = Customer::findOrFail($id);

         $data = $request->validate([
            'nama_customer' => 'required|string|max:255',
            'no_telepon'    => 'required|string|max:20|unique:customers,no_telepon,'.$customer->id, 
            'alamat'        => 'required|string|max:100',
        ]);

        $customer->update($data);

        return redirect()->route('customer.index')->with('success', 'Data customer berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Customer $customer)
    {
         $customer->delete();

        return redirect()->route('customer.index')->with('success', 'Data customer berhasil dihapus.');
    }
}
