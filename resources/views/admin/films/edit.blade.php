@extends('admin.layout')

@section('title', 'Edit Film')

@section('content')
<div class="panel panel-admin">
    <div class="panel-heading clearfix">
        <span class="pull-left" style="font-size: 18px; line-height: 34px;"><i class="fa fa-pencil"></i> Edit Film: {{ $film->title }}</span>
        <a href="{{ route('admin.films.index') }}" class="btn btn-default btn-sm pull-right">
            <i class="fa fa-arrow-left"></i> Kembali
        </a>
    </div>
    <div class="panel-body">
        <form action="{{ route('admin.films.update', $film) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="title">Judul Film <span class="text-danger">*</span></label>
                <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $film->title) }}" required>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="year">Tahun Rilis <span class="text-danger">*</span></label>
                        <input type="number" name="year" id="year" class="form-control" value="{{ old('year', $film->year) }}" min="1900" max="2100" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="genre_id">Genre Film <span class="text-danger">*</span></label>
                        <select name="genre_id" id="genre_id" class="form-control" required>
                            <option value="">-- Pilih Genre --</option>
                            @foreach ($genres as $genre)
                                <option value="{{ $genre->id }}" {{ old('genre_id', $film->genre_id) == $genre->id ? 'selected' : '' }}>
                                    {{ $genre->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label for="sinopsis">Sinopsis <span class="text-danger">*</span></label>
                <textarea name="sinopsis" id="sinopsis" rows="5" class="form-control" required>{{ old('sinopsis', $film->sinopsis) }}</textarea>
            </div>

            <div class="form-group">
                <label for="poster">Ganti Poster <small class="text-muted">(Biarkan kosong jika tidak ingin mengubah poster. Format: jpg, jpeg, png, webp - Max 2MB)</small></label>
                @if ($film->poster)
                    <div style="margin-bottom: 10px;">
                        <img src="/{{ $film->poster }}" alt="{{ $film->title }}" style="width: 100px; height: 140px; object-fit: cover; border-radius: 4px; box-shadow: 0 1px 3px rgba(0,0,0,0.2);">
                        <p class="small text-muted" style="margin-top: 5px;">Poster saat ini: <code>{{ $film->poster }}</code></p>
                    </div>
                @endif
                <input type="file" name="poster" id="poster" class="form-control" accept="image/*">
            </div>

            <div style="margin-top: 25px;">
                <button type="submit" class="btn btn-primary">
                    <i class="fa fa-save"></i> Perbarui Film
                </button>
                <a href="{{ route('admin.films.index') }}" class="btn btn-default">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
