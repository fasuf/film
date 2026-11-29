@extends('admin.layout')

@section('title', 'Kelola Genre')

@section('content')
<div class="panel panel-admin">
    <div class="panel-heading clearfix">
        <span class="pull-left" style="font-size: 18px; line-height: 34px;"><i class="fa fa-tags"></i> Daftar Genre</span>
        <a href="{{ route('admin.genres.create') }}" class="btn btn-primary btn-sm pull-right">
            <i class="fa fa-plus"></i> Tambah Genre
        </a>
    </div>
    <div class="panel-body">
        <div class="table-responsive">
            <table class="table table-hover table-striped">
                <thead>
                    <tr>
                        <th style="width: 50px;">#</th>
                        <th>Nama Genre</th>
                        <th>Jumlah Film Terkait</th>
                        <th style="width: 150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($genres as $index => $genre)
                        <tr>
                            <td>{{ $genres->firstItem() + $index }}</td>
                            <td><strong>{{ $genre->name }}</strong></td>
                            <td>
                                <span class="badge" style="background-color: #337ab7;">{{ $genre->films_count ?? $genre->films()->count() }} film</span>
                            </td>
                            <td>
                                <a href="{{ route('admin.genres.edit', $genre) }}" class="btn btn-warning btn-xs btn-action">
                                    <i class="fa fa-pencil"></i> Edit
                                </a>
                                <form action="{{ route('admin.genres.destroy', $genre) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus genre ini?');">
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
                            <td colspan="4" class="text-center text-muted" style="padding: 30px;">Belum ada data genre.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="text-center">
            {{ $genres->links('pagination::bootstrap-3') }}
        </div>
    </div>
</div>
@endsection
