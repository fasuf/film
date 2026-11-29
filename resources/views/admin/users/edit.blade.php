@extends('admin.layout')

@section('title', 'Edit User')

@section('content')
<div class="panel panel-admin">
    <div class="panel-heading clearfix">
        <span class="pull-left" style="font-size: 18px; line-height: 34px;"><i class="fa fa-pencil"></i> Edit User: {{ $user->name }}</span>
        <a href="{{ route('admin.users.index') }}" class="btn btn-default btn-sm pull-right">
            <i class="fa fa-arrow-left"></i> Kembali
        </a>
    </div>
    <div class="panel-body">
        @if ($user->id === Auth::id())
            <div class="alert alert-warning" style="font-size: 13px;">
                <i class="fa fa-exclamation-triangle"></i> Ini adalah akun Anda sendiri. Anda tidak dapat mengubah role Anda dari Admin.
            </div>
        @endif

        <form action="{{ route('admin.users.update', $user) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">Nama <span class="text-danger">*</span></label>
                <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $user->name) }}" maxlength="255" required>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="email">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" id="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="role_id">Role <span class="text-danger">*</span></label>
                        <select name="role_id" id="role_id" class="form-control" required {{ $user->id === Auth::id() ? 'disabled' : '' }}>
                            @foreach ($roles as $role)
                                <option value="{{ $role->id }}" {{ old('role_id', $user->role_id) == $role->id ? 'selected' : '' }}>
                                    {{ ucfirst($role->name) }}
                                </option>
                            @endforeach
                        </select>
                        @if ($user->id === Auth::id())
                            <input type="hidden" name="role_id" value="{{ $user->role_id }}">
                        @endif
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label for="password">Password Baru <small class="text-muted">(Kosongkan jika tidak ingin mengubah password. Min 8 karakter)</small></label>
                <input type="password" name="password" id="password" class="form-control" minlength="8" placeholder="Biarkan kosong jika tidak ingin mengubah">
            </div>

            <div style="margin-top: 25px;">
                <button type="submit" class="btn btn-primary">
                    <i class="fa fa-save"></i> Perbarui User
                </button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-default">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
