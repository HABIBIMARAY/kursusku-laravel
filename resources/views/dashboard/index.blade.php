@extends('layouts.kursusku-addon')

@section('title', 'Beranda - KursusKu')

@section('content')

<style>
    .home-welcome {
        margin-bottom: 24px;
    }

    .home-welcome h1 {
        font-size: 25px;
        font-weight: 800;
        color: #102b4c;
        margin: 7px 0;
        letter-spacing: -.7px;
    }

    .home-welcome p {
        color: #64748b;
        font-size: 13px;
        line-height: 1.7;
    }

    .home-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 25px;
    }

    .home-stat {
        background: linear-gradient(145deg, #fff, #f8fbff);
        border: 1px solid #d7e8f7;
        border-radius: 13px;
        padding: 20px;
        box-shadow: 0 5px 18px rgba(15, 50, 85, .045);
        border-left: 4px solid #0284c7;
        transition: .2s;
    }

    .home-stat:hover {
        transform: translateY(-3px);
    }

    .home-stat span {
        font-size: 12px;
        color: #64748b;
        font-weight: 600;
    }

    .home-stat h2 {
        color: #102b4c;
        font-size: 29px;
        font-weight: 800;
        margin-top: 9px;
    }

    .home-panel {
        background: linear-gradient(145deg, #fff, #f8fbff);
        border: 1px solid #d7e8f7;
        border-radius: 13px;
        padding: 21px;
        margin-bottom: 23px;
        box-shadow: 0 10px 28px rgba(15, 50, 85, .06);
    }

    .home-panel h2 {
        color: #123456;
        font-size: 17px;
        font-weight: 800;
    }

    .home-description {
        color: #64748b;
        font-size: 12px;
        margin-top: 5px;
        margin-bottom: 18px;
    }

    .home-menu-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 14px;
    }

    .home-menu-card {
        display: flex;
        align-items: flex-start;
        gap: 13px;
        padding: 17px;
        min-height: 112px;
        border-radius: 11px;
        background: #f4f9fe;
        border: 1px solid #dbeafe;
        transition: .2s;
    }

    .home-menu-card:hover {
        background: #eaf5ff;
        border-color: #7dd3fc;
        transform: translateY(-3px);
        box-shadow: 0 7px 18px rgba(2, 132, 199, .09);
    }

    .home-menu-icon {
        width: 42px;
        height: 42px;
        min-width: 42px;
        display: grid;
        place-items: center;
        background: linear-gradient(135deg, #e0f2fe, #bae6fd);
        border-radius: 10px;
        font-size: 21px;
    }

    .home-menu-card h3 {
        color: #123456;
        font-size: 13px;
        font-weight: 800;
        margin: 2px 0 6px;
    }

    .home-menu-card p {
        font-size: 11px;
        color: #64748b;
        line-height: 1.6;
    }

    .home-menu-card small {
        display: block;
        color: #0284c7;
        font-size: 10px;
        font-weight: 700;
        margin-top: 8px;
    }

    .home-role {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .home-admin {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .home-operator {
        background: #dcfce7;
        color: #15803d;
    }

    .home-table {
        overflow-x: auto;
    }

    .home-table table {
        width: 100%;
        border-collapse: collapse;
        min-width: 500px;
    }

    .home-table th {
        background: #123456;
        color: white;
        text-align: left;
        padding: 12px;
        font-size: 11px;
    }

    .home-table td {
        padding: 12px;
        font-size: 12px;
        color: #334155;
        border-bottom: 1px solid #e1ebf5;
    }

    .home-table tbody tr:nth-child(even) {
        background: #f5faff;
    }

    .home-status {
        display: inline-block;
        padding: 5px 9px;
        background: #e0f2fe;
        color: #0369a1;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
    }

    @media(max-width:850px) {
        .home-stats {
            grid-template-columns: repeat(2, 1fr);
        }

        .home-menu-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media(max-width:520px) {
        .home-menu-grid {
            grid-template-columns: 1fr;
        }

        .home-panel {
            padding: 15px;
        }

        .home-welcome h1 {
            font-size: 21px;
        }
    }
</style>


{{-- SAMBUTAN BERANDA --}}

<div class="home-welcome">

    <span class="kk-eyebrow">
        PUSAT PENGELOLAAN KURSUS
    </span>

    <h1>
        Selamat Datang, {{ auth()->user()->name }}
    </h1>

    <p>
        Kelola seluruh aktivitas KursusKu melalui
        navigasi dan ringkasan berikut.
        Hak akses:
        {{ ucfirst(auth()->user()->role) }}.
    </p>

</div>


{{-- STATISTIK UTAMA --}}

<div class="home-stats">

    <div class="home-stat">
        <span>Total Course</span>
        <h2>{{ $stats['courses'] }}</h2>
    </div>

    <div class="home-stat">
        <span>Course Open</span>
        <h2>{{ $stats['open_courses'] }}</h2>
    </div>

    <div class="home-stat">
        <span>Total Participant</span>
        <h2>{{ $stats['participants'] }}</h2>
    </div>

    <div class="home-stat">
        <span>Total Enrollment</span>
        <h2>{{ $stats['enrollments'] }}</h2>
    </div>

</div>


{{-- NAVIGASI SELURUH FITUR --}}

<div class="home-panel">

    <h2>Navigasi Fitur KursusKu</h2>

    <p class="home-description">
        Pilih menu untuk membuka halaman pengelolaan.
    </p>

    <div class="home-menu-grid">

        <a href="{{ route('courses.index') }}"
            class="home-menu-card">

            <div class="home-menu-icon">📚</div>

            <div>
                <h3>Kelola Course</h3>
                <p>Data dan program kursus.</p>
                <small>Buka halaman →</small>
            </div>

        </a>


        <a href="{{ route('participants.index') }}"
            class="home-menu-card">

            <div class="home-menu-icon">👥</div>

            <div>
                <h3>Participant</h3>
                <p>Data peserta dan foto.</p>
                <small>Buka halaman →</small>
            </div>

        </a>


        <a href="{{ route('enrollments.manage') }}"
            class="home-menu-card">

            <div class="home-menu-icon">📝</div>

            <div>
                <h3>Enrollment</h3>
                <p>Pengelolaan pendaftaran peserta.</p>
                <small>Buka halaman →</small>
            </div>

        </a>


        <a href="{{ route('reports.show', 'enrollments') }}"
            class="home-menu-card">

            <div class="home-menu-icon">📄</div>

            <div>
                <h3>Laporan</h3>
                <p>Course, Participant dan Enrollment.</p>
                <small>Buka halaman →</small>
            </div>

        </a>


        <a href="{{ route('analytics') }}"
            class="home-menu-card">

            <div class="home-menu-icon">📊</div>

            <div>
                <h3>Analitik</h3>
                <p>KPI dan grafik perkembangan kursus.</p>
                <small>Buka halaman →</small>
            </div>

        </a>


        <a href="{{ route('profile') }}"
            class="home-menu-card">

            <div class="home-menu-icon">👤</div>

            <div>
                <h3>Profil Saya</h3>
                <p>Informasi dan pengaturan akun.</p>
                <small>Buka halaman →</small>
            </div>

        </a>


        @if(auth()->user()->role === 'admin')

        <a href="{{ route('users.index') }}"
            class="home-menu-card">

            <div class="home-menu-icon">🛡️</div>

            <div>
                <h3>Kelola Akun</h3>
                <p>Pengelolaan akun Admin dan Operator.</p>
                <small>Buka halaman →</small>
            </div>

        </a>


        <a href="{{ route('audit-logs.index') }}"
            class="home-menu-card">

            <div class="home-menu-icon">🔎</div>

            <div>
                <h3>Audit Log</h3>
                <p>Riwayat aktivitas Admin dan Operator.</p>
                <small>Buka halaman →</small>
            </div>

        </a>

        @endif

    </div>

</div>


{{-- ANALITIK UAS 16 --}}

@include('analytics.partial')


{{-- INFORMASI HAK AKSES --}}

<div class="home-panel">

    <h2>Informasi Hak Akses</h2>

    <p class="home-description">
        Pembagian kewenangan pengguna dalam sistem KursusKu.
    </p>

    <div class="home-table">

        <table>
            <thead>
                <tr>
                    <th>Role</th>
                    <th>Hak Akses</th>
                </tr>
            </thead>

            <tbody>

                <tr>
                    <td>
                        <span class="home-role home-admin">
                            Admin
                        </span>
                    </td>

                    <td>
                        Mengelola Course, Participant,
                        Enrollment, laporan, akun, dan Audit Log.
                        Memiliki hak penghapusan data.
                    </td>
                </tr>

                <tr>
                    <td>
                        <span class="home-role home-operator">
                            Operator
                        </span>
                    </td>

                    <td>
                        Mengelola Course, Participant,
                        Enrollment dan laporan sesuai hak akses.
                        Tidak memiliki hak penghapusan data
                        dan tidak dapat mengakses Audit Log.
                    </td>
                </tr>

            </tbody>
        </table>

    </div>

</div>


{{-- ENROLLMENT TERBARU --}}

<div class="home-panel">

    <div class="flex flex-wrap justify-between items-center gap-3 mb-4">

        <div>
            <h2>5 Enrollment Terbaru</h2>

            <p class="home-description" style="margin-bottom:0">
                Ringkasan pendaftaran peserta terakhir.
            </p>
        </div>

        <a href="{{ route('enrollments.manage') }}"
            class="text-xs font-bold text-sky-700">
            Lihat semua →
        </a>

    </div>


    <div class="home-table">

        <table>

            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Peserta</th>
                    <th>Nama Course</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

                @forelse($recentEnrollments as $enrollment)

                <tr>
                    <td>{{ $loop->iteration }}</td>

                    <td>
                        {{ $enrollment->participant->name ?? '-' }}
                    </td>

                    <td>
                        {{ $enrollment->course->name ?? '-' }}
                    </td>

                    <td>
                        <span class="home-status">
                            {{ ucfirst($enrollment->status) }}
                        </span>
                    </td>
                </tr>

                @empty

                <tr>
                    <td colspan="4"
                        class="text-center py-6 text-slate-500">
                        Belum ada data enrollment.
                    </td>
                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection