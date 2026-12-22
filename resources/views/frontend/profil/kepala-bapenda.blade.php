@extends('layouts.frontend')

@section('title', 'Kepala Bapenda')

@section('content')
    <div class="container bpd-subpage-container">
        <div class="row g-4">
            <div class="col-lg-3">
                @include('frontend.profil._sidebar')
            </div>

            <div class="col-lg-9">
                <div class="card border rounded-3 p-4 mb-4">
                    <div class="row g-4 align-items-center">
                        <div class="col-md-4 text-center">
                            <img src="{{ $leader['photo'] }}"
                                 alt="{{ $leader['name'] }}"
                                 class="bpd-leader-photo rounded-3 border"
                                 width="320"
                                 height="400"
                                 fetchpriority="high">
                        </div>
                        <div class="col-md-8">
                            <span class="badge bpd-cat-badge mb-2">Masa Jabatan: {{ $leader['tenure'] }}</span>
                            <h2 class="h4 fw-bold mb-1">{{ $leader['name'] }}</h2>
                            <p class="text-muted fw-semibold mb-3">{{ $leader['title'] }}</p>

                            <h3 class="h6 fw-bold mb-2">Riwayat Pendidikan</h3>
                            <ul class="small text-muted ps-3 mb-0">
                                @foreach($leader['education'] as $edu)
                                    <li class="mb-1">{{ $edu }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="card border rounded-3 p-4 mb-4">
                    <h2 class="h5 fw-bold mb-3">Perjalanan Karir</h2>
                    <div class="bpd-career-list">
                        @foreach($leader['career'] as $step)
                            <div class="bpd-career-item">
                                <span class="bpd-career-year">{{ $step['year'] }}</span>
                                <span class="text-dark small">{{ $step['role'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="row g-4">
                    <div class="col-md-7">
                        <div class="bpd-bento-card h-100">
                            <div class="bpd-bento-accent indigo"></div>
                            <h2 class="h5 fw-bold mb-2">Tugas Pokok &amp; Uraian Tugas</h2>
                            <p class="small text-muted mb-3">{{ $leader['tugas_pokok'] }}</p>
                            <ol class="bpd-numbered-list mb-0">
                                @foreach($leader['uraian_tugas'] as $item)
                                    <li>{{ $item }}</li>
                                @endforeach
                            </ol>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="bpd-bento-card h-100">
                            <div class="bpd-bento-accent orange"></div>
                            <h2 class="h5 fw-bold mb-3">Fungsi</h2>
                            <ol class="bpd-numbered-list mb-0">
                                @foreach($leader['fungsi'] as $item)
                                    <li>{{ $item }}</li>
                                @endforeach
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
