@extends('admin.layouts.app')

@section('content')
@php
    $userCount = \App\Models\User::count();
    $categoryCount = \App\Models\Category::count();
    $articleCount = \App\Models\Article::count();
@endphp

<div class="row">

    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                    Total Pengguna
                </div>
                <div class="h5 mb-0 font-weight-bold text-gray-800">
                    {{ $userCount }}
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                    Total Kategori
                </div>
                <div class="h5 mb-0 font-weight-bold text-gray-800">
                    {{ $categoryCount }}
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                    Total Berita
                </div>
                <div class="h5 mb-0 font-weight-bold text-gray-800">
                    {{ $articleCount }}
                </div>
            </div>
        </div>
    </div>

</div>
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Dashboard Admin</h1>
    </div>

    <!-- Content Row -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Selamat Datang!</h6>
                </div>
                <div class="card-body">
                    <p>Integrasi template SB Admin 2 telah berhasil dilakukan pada Laravel 12. 
                    Ini adalah konten dinamis yang dipanggil via Blade Template engine.</p>
                </div>
            </div>
        </div>
    </div>
@endsection