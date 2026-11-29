@extends('admin.layout')

@section('title', 'Kelola Peran')

@section('content')
<div class="panel panel-admin">
    <div class="panel-heading clearfix">
        <span class="pull-left" style="font-size: 18px; line-height: 34px;"><i class="fa fa-user-secret"></i> Daftar Peran</span>
        <a href="{{ route('admin.perans.create') }}" class="btn btn-primary btn-sm pull-right">
            <i class="fa fa-plus"></i> Tambah Peran
        </a>
    </div>
    <div class="panel-body">
        <div class="table-responsive">
            <table class="table table-hover table-striped">
                <thead>
                    <tr>
                        <th style="width: 50px;">#</th>
                        <th>Karakter / Tokoh (Actor)</th>
                        <th>Film</th>
                        <th>Pemeran (Cast)</th>
                        <th style="width: 150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($perans as $index => $peran)
                        <tr>
                            <td>{{ $perans->firstItem() + $index }}</td>
                            <td><strong>{{ $peran->actor }}</strong></td>
                            <td>{{ $peran->film->title ?? '-' }}</td>
                            <td>{{ $peran->cast->name ?? '-' }}</td>
                            <td>
                                <a href="{{ route('admin.perans.edit', $peran) }}" class="btn btn-warning btn-xs btn-action">
                                    <i class="fa fa-pencil"></i> Edit
                                </a>
                                <form action="{{ route('admin.perans.destroy', $peran) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus peran ini?');">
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
                            <td colspan="5" class="text-center text-muted" style="padding: 30px;">Belum ada data peran.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="text-center">
            {{ $perans->links('pagination::bootstrap-3') }}
        </div>
    </div>
</div>
@endsection
