@extends('admin.layout')

@section('title', 'Tambah Peran')

@section('content')
<div class="panel panel-admin">
    <div class="panel-heading clearfix">
        <span class="pull-left" style="font-size: 18px; line-height: 34px;"><i class="fa fa-plus"></i> Tambah Peran Baru</span>
        <a href="{{ route('admin.perans.index') }}" class="btn btn-default btn-sm pull-right">
            <i class="fa fa-arrow-left"></i> Kembali
        </a>
    </div>
    <div class="panel-body">
        <form action="{{ route('admin.perans.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="actor">Nama Karakter / Tokoh (Actor) <span class="text-danger">*</span></label>
                <input type="text" name="actor" id="actor" class="form-control" value="{{ old('actor') }}" required placeholder="Contoh: Iron Man, Batman, John Doe">
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="film_id">Film <span class="text-danger">*</span></label>
                        <select name="film_id" id="film_id" class="form-control" required>
                            <option value="">-- Pilih Film --</option>
                            @foreach ($films as $film)
                                <option value="{{ $film->id }}" {{ old('film_id') == $film->id ? 'selected' : '' }}>
                                    {{ $film->title }} ({{ $film->year }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="cast_id">Pemeran (Cast) <span class="text-danger">*</span></label>
                        <select name="cast_id" id="cast_id" class="form-control" required>
                            <option value="">-- Pilih Cast / Aktor --</option>
                            @foreach ($casts as $cast)
                                <option value="{{ $cast->id }}" {{ old('cast_id') == $cast->id ? 'selected' : '' }}>
                                    {{ $cast->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <div style="margin-top: 25px;">
                <button type="submit" class="btn btn-primary">
                    <i class="fa fa-save"></i> Simpan Peran
                </button>
                <a href="{{ route('admin.perans.index') }}" class="btn btn-default">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
