@extends('layouts.frontend')

@section('title', $unit['breadcrumb'])

@section('content')
    <div class="container bpd-subpage-container">
        <div class="row g-4">
            <div class="col-lg-3">
                @include('frontend.profil._sidebar')
            </div>

            <div class="col-lg-9">
                <div class="card border rounded-3 p-4 mb-4">
                    <div class="row g-4 align-items-center mb-4 pb-3 border-bottom">
                        <div class="col-sm-4 col-md-3 text-center">
                            <img src="{{ $unit['head']['photo'] }}"
                                 alt="{{ $unit['head']['name'] }}"
                                 class="bpd-unit-photo rounded-3 border"
                                 width="220"
                                 height="260"
                                 fetchpriority="high">
                        </div>
                        <div class="col-sm-8 col-md-9">
                            <h2 class="h4 fw-bold mb-1">{{ $unit['head']['name'] }}</h2>
                            <p class="text-muted fw-semibold mb-3">{{ $unit['head']['role'] }}</p>
                            <div class="bpd-tupoksi-lead p-3 rounded-2">
                                <div class="small fw-bold text-uppercase mb-1" style="color: var(--bpd-indigo); letter-spacing: 0.04em;">Tugas Pokok</div>
                                <p class="small text-dark mb-0">{{ $unit['head']['tugas_pokok'] }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="row g-4">
                        <div class="col-md-7">
                            <div class="bpd-bento-card h-100">
                                <div class="bpd-bento-accent indigo"></div>
                                <h3 class="h6 fw-bold mb-3">Uraian Tugas</h3>
                                <ol class="bpd-numbered-list mb-0">
                                    @foreach($unit['head']['uraian_tugas'] as $item)
                                        <li>{{ $item }}</li>
                                    @endforeach
                                </ol>
                            </div>
                        </div>
                        <div class="col-md-5">
                            <div class="bpd-bento-card h-100">
                                <div class="bpd-bento-accent orange"></div>
                                <h3 class="h6 fw-bold mb-3">Fungsi</h3>
                                <ol class="bpd-numbered-list mb-0">
                                    @foreach($unit['head']['fungsi'] as $item)
                                        <li>{{ $item }}</li>
                                    @endforeach
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>

                @if(!empty($unit['sub_units']))
                    <h2 class="h5 fw-bold mb-3">Sub Bagian / Sub Bidang</h2>
                    <div class="d-flex flex-column gap-4">
                        @foreach($unit['sub_units'] as $idx => $sub)
                            <section class="card border rounded-3 p-4">
                                <div class="row g-4 align-items-start">
                                    <div class="col-sm-4 col-md-3 text-center">
                                        <img src="{{ $sub['photo'] }}"
                                             alt="{{ $sub['name'] }}"
                                             class="bpd-unit-photo rounded-3 border"
                                             width="200"
                                             height="240"
                                             loading="lazy">
                                    </div>
                                    <div class="col-sm-8 col-md-9">
                                        <span class="badge bpd-cat-badge mb-2">Unit {{ sprintf('%02d', $idx + 1) }}</span>
                                        <h3 class="h5 fw-bold mb-1">{{ $sub['name'] }}</h3>
                                        <p class="small text-muted fw-semibold mb-3">{{ $sub['role'] }}</p>

                                        <p class="small text-dark mb-3">
                                            <strong>Tugas Pokok:</strong> {{ $sub['tugas_pokok'] }}
                                        </p>

                                        <h4 class="h6 fw-bold mb-2">Uraian Tugas</h4>
                                        <ol class="bpd-numbered-list mb-0">
                                            @foreach($sub['uraian_tugas'] as $task)
                                                <li>{{ $task }}</li>
                                            @endforeach
                                        </ol>
                                    </div>
                                </div>
                            </section>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
