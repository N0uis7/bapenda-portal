@extends('layouts.frontend')

@section('title', 'Tupoksi Bapenda')

@section('content')
    <div class="container bpd-subpage-container">
        <div class="row g-4">
            <div class="col-lg-3">
                @include('frontend.profil._sidebar')
            </div>

            <div class="col-lg-9">
                <div class="card border rounded-3 p-4 mb-4">
                    <h2 class="h5 fw-bold mb-2">Tugas Pokok</h2>
                    <p class="text-dark mb-0">{{ $tugasPokok }}</p>
                </div>

                <div class="row g-4">
                    <div class="col-md-7">
                        <div class="bpd-bento-card h-100">
                            <div class="bpd-bento-accent indigo"></div>
                            <h2 class="h5 fw-bold mb-3">Uraian Tugas</h2>
                            <ol class="bpd-numbered-list mb-0">
                                @foreach($uraianTugas as $item)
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
                                @foreach($fungsi as $item)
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
