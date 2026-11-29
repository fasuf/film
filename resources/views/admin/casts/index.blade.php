@extends('admin.layout')

@section('title', 'Kelola Cast')

@section('content')
<div class="panel panel-admin">
    <div class="panel-heading clearfix">
        <span class="pull-left" style="font-size: 18px; line-height: 34px;"><i class="fa fa-users"></i> Daftar Cast / Aktor</span>
        <a href="{{ route('admin.casts.create') }}" class="btn btn-primary btn-sm pull-right">
            <i class="fa fa-plus"></i> Tambah Cast
        </a>
    </div>
    <div class="panel-body">
        <div class="table-responsive">
            <table class="table table-hover table-striped">
                <thead>
                    <tr>
                        <th style="width: 50px;">#</th>
                        <th>Nama</th>
                        <th>Umur</th>
                        <th>Bio</th>
                        <th style="width: 150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($casts as $index => $cast)
                        <tr>
                            <td>{{ $casts->firstItem() + $index }}</td>
                            <td><strong>{{ $cast->name }}</strong></td>
                            <td>{{ $cast->age }} tahun</td>
                            <td>{{ \Illuminate\Support\Str::limit($cast->bio, 80) }}</td>
                            <td>
                                <a href="{{ route('admin.casts.edit', $cast) }}" class="btn btn-warning btn-xs btn-action">
                                    <i class="fa fa-pencil"></i> Edit
                                </a>
                                <form action="{{ route('admin.casts.destroy', $cast) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus cast ini? Semua peran terkait juga akan dihapus.');">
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
                            <td colspan="5" class="text-center text-muted" style="padding: 30px;">Belum ada data cast.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="text-center">
            {{ $casts->links('pagination::bootstrap-3') }}
        </div>
    </div>
</div>
@endsection
