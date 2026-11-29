@extends('admin.layout')

@section('title', 'Kelola Film')

@section('content')
<div class="panel panel-admin">
    <div class="panel-heading clearfix">
        <span class="pull-left" style="font-size: 18px; line-height: 34px;"><i class="fa fa-film"></i> Daftar Film</span>
        <a href="{{ route('admin.films.create') }}" class="btn btn-primary btn-sm pull-right">
            <i class="fa fa-plus"></i> Tambah Film
        </a>
    </div>
    <div class="panel-body">
        <div class="table-responsive">
            <table class="table table-hover table-striped">
                <thead>
                    <tr>
                        <th style="width: 80px;">Poster</th>
                        <th>Judul</th>
                        <th>Tahun</th>
                        <th>Genre</th>
                        <th style="width: 150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($films as $film)
                        <tr>
                            <td>
                                @if ($film->poster)
                                    <img src="{{ asset($film->poster) }}" alt="{{ $film->title }}" style="width: 60px; height: 80px; object-fit: cover; border-radius: 3px; box-shadow: 0 1px 2px rgba(0,0,0,0.2);">
                                @else
                                    <div style="width: 60px; height: 80px; background: #eee; text-align: center; line-height: 80px; color: #999;">No Image</div>
                                @endif
                            </td>
                            <td>
                                <strong>{{ $film->title }}</strong>
                                <p class="text-muted small" style="margin-top: 5px; margin-bottom: 0;">{{ \Illuminate\Support\Str::limit($film->sinopsis, 90) }}</p>
                            </td>
                            <td>{{ $film->year }}</td>
                            <td>
                                <span class="label label-info">{{ $film->genre->name ?? '-' }}</span>
                            </td>
                            <td>
                                <a href="{{ route('admin.films.edit', $film) }}" class="btn btn-warning btn-xs btn-action">
                                    <i class="fa fa-pencil"></i> Edit
                                </a>
                                <form action="{{ route('admin.films.destroy', $film) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus film ini? Peran dan kritik terkait juga akan dihapus.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-xs">
                                        <i class="fa fa-trash"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted" style="padding: 30px;">Belum ada data film.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="text-center">
            {{ $films->links('pagination::bootstrap-3') }}
        </div>
    </div>
</div>
@endsection
