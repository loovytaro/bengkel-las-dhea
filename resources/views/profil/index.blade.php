
@extends('layouts.app')

@section('content')

    {{-- HEADER HALAMAN --}}
    <div class="page-header">
        <div>
            <h1>Profil Perusahaan</h1>
            <p>Kelola informasi utama Bengkel Las Dhea.</p>
        </div>

        <a href="{{ route('profil.edit') }}" class="btn-add">
            Edit Profil
        </a>
    </div>


    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif


    {{-- KONTEN PROFIL --}}
    <div class="content-card profile-card">

        <div class="card-header">
            <h2>Informasi Perusahaan</h2>
            <span class="profile-status">Profil Perusahaan</span>
        </div>


        <div class="profile-detail">

            {{-- IDENTITAS PERUSAHAAN --}}
            <div class="profile-identity">

                <div class="profile-logo">
                    @if($profil->logo)
                        <img
                            src="{{ asset('storage/' . $profil->logo) }}"
                            alt="Logo {{ $profil->nama_perusahaan }}"
                        >
                    @else
                        <div class="profile-logo-placeholder">
                            {{ strtoupper(substr($profil->nama_perusahaan, 0, 1)) }}
                        </div>
                    @endif
                </div>

                <div class="profile-identity-info">
                    <span class="profile-label">IDENTITAS PERUSAHAAN</span>
                    <h3>{{ $profil->nama_perusahaan }}</h3>
                    <p>Informasi resmi perusahaan Bengkel Las Dhea.</p>
                </div>

            </div>


            {{-- TENTANG PERUSAHAAN --}}
            <div class="profile-about">

                <div class="profile-section-heading">
                    <span class="profile-section-icon">01</span>
                    <h3>Tentang Perusahaan</h3>
                </div>

                <p>{{ $profil->tentang_perusahaan }}</p>

            </div>


            {{-- DETAIL INFORMASI --}}
            <div class="profile-section-heading">
                <span class="profile-section-icon">02</span>
                <h3>Detail Informasi</h3>
            </div>

            <div class="profile-info-grid">

                <div class="profile-info-item">
                    <span class="profile-info-icon">⌖</span>
                    <div>
                        <label>Alamat Perusahaan</label>
                        <p>{{ $profil->alamat }}</p>
                    </div>
                </div>


                <div class="profile-info-item">
                    <span class="profile-info-icon">☎</span>
                    <div>
                        <label>Nomor Telepon</label>
                        <p>{{ $profil->telepon }}</p>
                    </div>
                </div>


                <div class="profile-info-item">
                    <span class="profile-info-icon">◷</span>
                    <div>
                        <label>Jam Operasional</label>
                        <p>{{ $profil->jam_operasional }}</p>
                    </div>
                </div>

            </div>


            {{-- GOOGLE MAPS --}}
            <div class="profile-maps-section">

                <div class="profile-section-heading">
                    <span class="profile-section-icon">03</span>
                    <h3>Lokasi Perusahaan</h3>
                </div>

                @if($profil->maps_embed)

                    <div class="profile-maps">
                        {!! $profil->maps_embed !!}
                    </div>

                @else

                    <div class="profile-maps-empty">
                        <span>⌖</span>
                        <h4>Lokasi Belum Tersedia</h4>
                        <p>
                            Belum ada informasi Google Maps
                            yang ditambahkan.
                        </p>
                    </div>

                @endif

            </div>

        </div>

    </div>

@endsection
