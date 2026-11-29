@extends('admin.layout')

@section('title', 'Tambah Film')

@section('content')
<div class="panel panel-admin">
    <div class="panel-heading clearfix">
        <span class="pull-left" style="font-size: 18px; line-height: 34px;"><i class="fa fa-plus"></i> Tambah Film Baru</span>
        <a href="{{ route('admin.films.index') }}" class="btn btn-default btn-sm pull-right">
            <i class="fa fa-arrow-left"></i> Kembali
        </a>
    </div>
    <div class="panel-body">
        <form action="{{ route('admin.films.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label for="title">Judul Film <span class="text-danger">*</span></label>
                <input type="text" name="title" id="title" class="form-control" value="{{ old('title') }}" required placeholder="Masukkan judul film">
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="year">Tahun Rilis <span class="text-danger">*</span></label>
                        <input type="number" name="year" id="year" class="form-control" value="{{ old('year', date('Y')) }}" min="1900" max="2100" required placeholder="Contoh: 2024">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="genre_id">Genre Film <span class="text-danger">*</span></label>
                        <select name="genre_id" id="genre_id" class="form-control" required>
                            <option value="">-- Pilih Genre --</option>
                            @foreach ($genres as $genre)
                                <option value="{{ $genre->id }}" {{ old('genre_id') == $genre->id ? 'selected' : '' }}>
                                    {{ $genre->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label for="sinopsis">Sinopsis <span class="text-danger">*</span></label>
                <textarea name="sinopsis" id="sinopsis" rows="5" class="form-control" required placeholder="Tuliskan sinopsis film...">{{ old('sinopsis') }}</textarea>
            </div>

            <div class="form-group">
                <label for="poster">Poster Film <span class="text-danger">*</span> <small class="text-muted">(jpg, jpeg, png, webp - Max 2MB)</small></label>
                <input type="file" name="poster" id="poster" class="form-control" accept="image/*" required>
            </div>

            <div style="margin-top: 25px;">
                <button type="submit" class="btn btn-primary">
                    <i class="fa fa-save"></i> Simpan Film
                </button>
                <a href="{{ route('admin.films.index') }}" class="btn btn-default">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
