@extends('admin.layout')

@section('title', 'Tambah User')

@section('content')
<div class="panel panel-admin">
    <div class="panel-heading clearfix">
        <span class="pull-left" style="font-size: 18px; line-height: 34px;"><i class="fa fa-plus"></i> Tambah User Baru</span>
        <a href="{{ route('admin.users.index') }}" class="btn btn-default btn-sm pull-right">
            <i class="fa fa-arrow-left"></i> Kembali
        </a>
    </div>
    <div class="panel-body">
        <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="name">Nama <span class="text-danger">*</span></label>
                <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" maxlength="255" required placeholder="Masukkan nama lengkap">
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="email">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" required placeholder="contoh@email.com">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="role_id">Role <span class="text-danger">*</span></label>
                        <select name="role_id" id="role_id" class="form-control" required>
                            <option value="">-- Pilih Role --</option>
                            @foreach ($roles as $role)
                                <option value="{{ $role->id }}" {{ old('role_id') == $role->id ? 'selected' : '' }}>
                                    {{ ucfirst($role->name) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label for="password">Password <span class="text-danger">*</span> <small class="text-muted">(Min 8 karakter)</small></label>
                <input type="password" name="password" id="password" class="form-control" required minlength="8" placeholder="Masukkan password">
            </div>

            <div class="alert alert-info" style="font-size: 13px;">
                <i class="fa fa-info-circle"></i> User baru akan dibuatkan profil default secara otomatis.
            </div>

            <div style="margin-top: 25px;">
                <button type="submit" class="btn btn-primary">
                    <i class="fa fa-save"></i> Simpan User
                </button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-default">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
