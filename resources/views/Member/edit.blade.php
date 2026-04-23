@extends('adminlte::page')

@section('title', 'Edit Member')

@section('content_header')
    <h1>Edit Member</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
            <form action="{{ route('member.update', $member->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="nama_customer">Nama Customer</label>
                    <input type="text" name="nama_customer" class="form-control" id="nama_customer" value="{{ $member->nama_customer }}" required>
                </div>

                <div class="form-group">
                    <label for="kode">Kode</label>
                    <input type="text" name="kode" class="form-control" id="nis" value="{{ $member->kode }}" required>
                </div>

                <div class="form-group">
                    <label for="no_telepon">no_telepon</label>
                    <input type="text" name="no_telepon" class="form-control" id="no_telepon" value="{{ $member->no_telepon }}">
                </div>

                <div class="form-group">
                    <label for="alamat">alamat</label>
                    <input type="text" name="alamat" class="form-control" id="alamat" value="{{ $member->alamat }}">
                </div>

                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('member.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
@stop