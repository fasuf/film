@extends('admin.layout')

@section('title', 'Edit Komentar')

@section('content')
<div class="panel panel-admin">
    <div class="panel-heading clearfix">
        <span class="pull-left" style="font-size: 18px; line-height: 34px;"><i class="fa fa-pencil"></i> Edit Komentar</span>
        <a href="{{ route('admin.kritiks.index') }}" class="btn btn-default btn-sm pull-right">
            <i class="fa fa-arrow-left"></i> Kembali
        </a>
    </div>
    <div class="panel-body">
        <div class="well well-sm" style="background-color: #f9f9f9;">
            <div class="row">
                <div class="col-md-6">
                    <p style="margin-bottom: 5px;"><strong><i class="fa fa-user"></i> User:</strong></p>
                    <p class="text-muted">{{ $kritik->user->name ?? 'User Terhapus' }} ({{ $kritik->user->email ?? '-' }})</p>
                </div>
                <div class="col-md-6">
                    <p style="margin-bottom: 5px;"><strong><i class="fa fa-film"></i> Film:</strong></p>
                    <p class="text-muted">{{ $kritik->film->title ?? 'Film Terhapus' }}</p>
                </div>
            </div>
        </div>

        <form action="{{ route('admin.kritiks.update', $kritik) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="comment">Isi Komentar <span class="text-danger">*</span> <small class="text-muted">(Max 500 karakter)</small></label>
                <textarea name="comment" id="comment" rows="5" class="form-control" required maxlength="500">{{ old('comment', $kritik->comment) }}</textarea>
            </div>

            <div class="form-group">
                <label for="rating">Rating <span class="text-danger">*</span> <small class="text-muted">(1-5)</small></label>
                <select name="rating" id="rating" class="form-control" style="width: 150px;" required>
                    @for ($i = 1; $i <= 5; $i++)
                        <option value="{{ $i }}" {{ old('rating', $kritik->rating) == $i ? 'selected' : '' }}>
                            {{ $i }} - {{ ['', 'Sangat Buruk', 'Buruk', 'Cukup', 'Bagus', 'Sangat Bagus'][$i] }}
                        </option>
                    @endfor
                </select>
            </div>

            <div style="margin-top: 25px;">
                <button type="submit" class="btn btn-primary">
                    <i class="fa fa-save"></i> Perbarui Komentar
                </button>
                <a href="{{ route('admin.kritiks.index') }}" class="btn btn-default">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
