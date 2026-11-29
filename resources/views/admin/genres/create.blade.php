@extends('admin.layout')

@section('title', 'Tambah Genre')

@section('content')
<div class="panel panel-admin">
    <div class="panel-heading clearfix">
        <span class="pull-left" style="font-size: 18px; line-height: 34px;"><i class="fa fa-plus"></i> Tambah Genre Baru</span>
        <a href="{{ route('admin.genres.index') }}" class="btn btn-default btn-sm pull-right">
            <i class="fa fa-arrow-left"></i> Kembali
        </a>
    </div>
    <div class="panel-body">
        <form action="{{ route('admin.genres.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="name">Nama Genre <span class="text-danger">*</span></label>
                <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" required placeholder="Contoh: Action, Drama, Horor">
            </div>

            <div style="margin-top: 25px;">
                <button type="submit" class="btn btn-primary">
                    <i class="fa fa-save"></i> Simpan Genre
                </button>
                <a href="{{ route('admin.genres.index') }}" class="btn btn-default">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
