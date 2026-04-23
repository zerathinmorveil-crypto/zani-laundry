<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;

class ServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $services = Service::query()
            ->when($request->search, function ($query, $search) {
                $query->where('nama_layanan', 'like', "%{$search}%")
                      ->orWhere('unit', 'like', "%{$search}%");
            })
            ->paginate(10); 

        return view('service.index', compact('services'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('service.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_layanan'  => 'required|string|max:255',
            'unit'          => 'required|string|max:20',
            'harga'         => 'required|numeric',
        ]);

        Service::create($data);

        return redirect()->route('service.index')->with('success', 'Data service berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $service = Service::findOrFail($id);
        return view('service.show', compact('service'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
         $service = Service::findOrFail($id);
        return view('service.edit',compact('service'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
         $service = Service::findOrFail($id);

        $data = $request->validate([
            'nama_layanan'  => 'required|string|max:255',
            'unit'          => 'required|string|max:20', 
            'harga'         => 'required|numeric',
        ]);
         $service->update($data);

        return redirect()->route('service.index')->with('success', 'Data service berhasil diperbarui.');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $service = Service::findOrFail($id);
        $service->delete();

        return redirect()->route('service.index')->with('success', 'Data service berhasil dihapus.');
    }
}
