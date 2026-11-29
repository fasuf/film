@extends('admin.layout')

@section('title', 'Kelola Komentar')

@section('content')
<div class="panel panel-admin">
    <div class="panel-heading clearfix">
        <span class="pull-left" style="font-size: 18px; line-height: 34px;"><i class="fa fa-comments"></i> Daftar Komentar / Kritik</span>
    </div>
    <div class="panel-body">
        <div class="table-responsive">
            <table class="table table-hover table-striped">
                <thead>
                    <tr>
                        <th style="width: 50px;">#</th>
                        <th>User</th>
                        <th>Film</th>
                        <th>Isi Komentar</th>
                        <th style="width: 100px;">Rating</th>
                        <th style="width: 150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kritiks as $index => $kritik)
                        <tr>
                            <td>{{ $kritiks->firstItem() + $index }}</td>
                            <td>
                                <strong>{{ $kritik->user->name ?? 'User Terhapus' }}</strong>
                                <p class="text-muted small" style="margin: 0;">{{ $kritik->user->email ?? '-' }}</p>
                            </td>
                            <td>{{ $kritik->film->title ?? 'Film Terhapus' }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($kritik->comment, 120) }}</td>
                            <td>
                                <span class="badge" style="background-color: #f0ad4e;">
                                    <i class="fa fa-star"></i> {{ $kritik->rating }} / 5
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('admin.kritiks.edit', $kritik) }}" class="btn btn-warning btn-xs btn-action">
                                    <i class="fa fa-pencil"></i> Edit
                                </a>
                                <form action="{{ route('admin.kritiks.destroy', $kritik) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus komentar ini?');">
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
                            <td colspan="6" class="text-center text-muted" style="padding: 30px;">Belum ada komentar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="text-center">
            {{ $kritiks->links('pagination::bootstrap-3') }}
        </div>
    </div>
</div>
@endsection
