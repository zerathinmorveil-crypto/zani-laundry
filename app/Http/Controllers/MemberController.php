<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Member;
use Illuminate\Support\Facades\Storage;

class MemberController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
         $members = Member::query()
            ->when($request->search, function ($query, $search) {
                $query->where('nama_customer', 'like', "%{$search}%")
                      ->orWhere('kode', 'like', "%{$search}%");
            })
            ->paginate(10);

        return view('member.index', compact('members'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         return view('member.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       $data = $request->validate([
            'nama_customer' => 'required|string|max:255',
            'kode'          => 'required|unique:members,kode',
            'no_telepon'    => 'required|unique:members,no_telepon',
            'alamat'        => 'nullable|string',
        ]);

        Member::create($data);

        return redirect()->route('member.index') ->with('success', 'Data member berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Member $member)
    {
         return view('member.show', compact('member'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Member $member)
    {
         return view('member.edit',compact('member'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Member $member)
    {
        $data = $request->validate([
            'nama_customer' => 'required|string|max:255',
            'kode'          => 'required|unique:members,kode,' . $member->id,
            'no_telepon'    => 'required|unique:members,no_telepon,' . $member->id,
            'alamat'        => 'nullable|string',
        ]);

        $member->update($data);

        return redirect()->route('member.index')->with('success', 'Data member berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Member $member)
    {
        $member->delete();

        return redirect()->route('member.index')->with('success', 'Data member berhasil dihapus.');
    }
}
