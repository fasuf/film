@extends('admin.layout')

@section('title', 'Tambah Cast')

@section('content')
<div class="panel panel-admin">
    <div class="panel-heading clearfix">
        <span class="pull-left" style="font-size: 18px; line-height: 34px;"><i class="fa fa-plus"></i> Tambah Cast Baru</span>
        <a href="{{ route('admin.casts.index') }}" class="btn btn-default btn-sm pull-right">
            <i class="fa fa-arrow-left"></i> Kembali
        </a>
    </div>
    <div class="panel-body">
        <form action="{{ route('admin.casts.store') }}" method="POST">
            @csrf

            <div class="row">
                <div class="col-md-8">
                    <div class="form-group">
                        <label for="name">Nama Cast / Aktor <span class="text-danger">*</span> <small class="text-muted">(Max 45 karakter)</small></label>
                        <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" maxlength="45" required placeholder="Masukkan nama cast">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="age">Umur <span class="text-danger">*</span></label>
                        <input type="number" name="age" id="age" class="form-control" value="{{ old('age') }}" min="0" required placeholder="Contoh: 30">
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label for="bio">Biografi <span class="text-danger">*</span></label>
                <textarea name="bio" id="bio" rows="5" class="form-control" required placeholder="Tuliskan biografi singkat...">{{ old('bio') }}</textarea>
            </div>

            <div style="margin-top: 25px;">
                <button type="submit" class="btn btn-primary">
                    <i class="fa fa-save"></i> Simpan Cast
                </button>
                <a href="{{ route('admin.casts.index') }}" class="btn btn-default">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
