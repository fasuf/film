@extends('admin.layout')

@section('title', 'Dashboard')

@section('content')
<div class="row">
    <div class="col-md-12">
        <h3 style="margin-top: 0; margin-bottom: 25px; font-weight: 600;">
            <i class="fa fa-dashboard text-muted"></i> Dashboard Administrator
        </h3>
    </div>
</div>

<div class="row">
    <div class="col-md-4 col-sm-6">
        <div class="stat-card">
            <i class="fa fa-film stat-icon"></i>
            <div class="stat-label">Total Film</div>
            <div class="stat-number">{{ number_format($counts['films']) }}</div>
            <div style="margin-top: 10px;">
                <a href="{{ route('admin.films.index') }}" class="small text-muted">Kelola Film <i class="fa fa-arrow-circle-right"></i></a>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-sm-6">
        <div class="stat-card" style="border-left-color: #337ab7;">
            <i class="fa fa-users stat-icon" style="color: #337ab7;"></i>
            <div class="stat-label">Total Cast / Aktor</div>
            <div class="stat-number">{{ number_format($counts['casts']) }}</div>
            <div style="margin-top: 10px;">
                <a href="{{ route('admin.casts.index') }}" class="small text-muted">Kelola Cast <i class="fa fa-arrow-circle-right"></i></a>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-sm-6">
        <div class="stat-card" style="border-left-color: #5cb85c;">
            <i class="fa fa-tags stat-icon" style="color: #5cb85c;"></i>
            <div class="stat-label">Total Genre</div>
            <div class="stat-number">{{ number_format($counts['genres']) }}</div>
            <div style="margin-top: 10px;">
                <a href="{{ route('admin.genres.index') }}" class="small text-muted">Kelola Genre <i class="fa fa-arrow-circle-right"></i></a>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-sm-6">
        <div class="stat-card" style="border-left-color: #f0ad4e;">
            <i class="fa fa-user-secret stat-icon" style="color: #f0ad4e;"></i>
            <div class="stat-label">Total Peran</div>
            <div class="stat-number">{{ number_format($counts['perans']) }}</div>
            <div style="margin-top: 10px;">
                <a href="{{ route('admin.perans.index') }}" class="small text-muted">Kelola Peran <i class="fa fa-arrow-circle-right"></i></a>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-sm-6">
        <div class="stat-card" style="border-left-color: #d9534f;">
            <i class="fa fa-comments stat-icon" style="color: #d9534f;"></i>
            <div class="stat-label">Total Komentar</div>
            <div class="stat-number">{{ number_format($counts['kritiks']) }}</div>
            <div style="margin-top: 10px;">
                <a href="{{ route('admin.kritiks.index') }}" class="small text-muted">Kelola Komentar <i class="fa fa-arrow-circle-right"></i></a>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-sm-6">
        <div class="stat-card" style="border-left-color: #5bc0de;">
            <i class="fa fa-user stat-icon" style="color: #5bc0de;"></i>
            <div class="stat-label">Total User</div>
            <div class="stat-number">{{ number_format($counts['users']) }}</div>
            <div style="margin-top: 10px;">
                <a href="{{ route('admin.users.index') }}" class="small text-muted">Kelola User <i class="fa fa-arrow-circle-right"></i></a>
            </div>
        </div>
    </div>
</div>
@endsection
