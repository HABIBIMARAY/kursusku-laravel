{{--
    Dashboard analitik. Data diambil langsung dari database lewat App\Services\DashboardAnalytics.
    Bisa dipasang di view dashboard mana pun dengan:  @include('analytics.partial')
--}}
@inject('analytics', 'App\Services\DashboardAnalytics')
@php($d = $analytics->summary())

<section class="mb-2">
    <p class="text-xs font-semibold tracking-widest text-sky-700 uppercase">Advanced Analytics</p>
    <h2 class="text-2xl font-bold">Ringkasan Analitik</h2>
    <p class="text-sm text-slate-500 mb-5">Data dihitung langsung dari database dan ikut berubah saat data berubah.</p>
</section>

{{-- KPI utama --}}
<div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-3 text-sm">
    @foreach ([['Total Course', $d['totals']['courses']], ['Course Open', $d['totals']['open_courses']], ['Participant', $d['totals']['participants']], ['Enrollment', $d['totals']['enrollments']]] as [$l, $v])
        <div class="rounded-xl bg-white border border-slate-200 px-4 py-3"><span class="text-slate-500">{{ $l }}</span> <strong class="ml-1">{{ $v }}</strong></div>
    @endforeach
</div>

{{-- 4 KPI tambahan (syarat minimal 3) --}}
<div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-6">
    <div class="rounded-xl bg-white border border-slate-200 p-4">
        <p class="text-xs text-slate-500">Enrollment Bulan Ini</p>
        <p class="text-2xl font-bold mt-1">{{ $d['kpi']['enroll_this_month'] }}</p>
    </div>
    <div class="rounded-xl bg-white border border-slate-200 p-4">
        <p class="text-xs text-slate-500">Course Paling Diminati</p>
        <p class="text-xl font-bold mt-1">{{ $d['kpi']['top_course'] }}</p>
    </div>
    <div class="rounded-xl bg-white border border-slate-200 p-4">
        <p class="text-xs text-slate-500">Rata-rata Enrollment / Course</p>
        <p class="text-2xl font-bold mt-1">{{ number_format($d['kpi']['avg_per_course'], 1, ',', '.') }}</p>
    </div>
    <div class="rounded-xl bg-white border border-slate-200 p-4">
        <p class="text-xs text-slate-500">Pemakaian Total Kuota</p>
        <p class="text-2xl font-bold mt-1">{{ number_format($d['kpi']['quota_usage'], 1, ',', '.') }}%</p>
    </div>
</div>

<div class="grid md:grid-cols-2 gap-4 mb-4">
    {{-- Grafik 1: perbandingan popularitas course --}}
    <div class="rounded-xl bg-white border border-slate-200 p-4">
        <h3 class="font-semibold">Enrollment per Course</h3>
        <p class="text-xs text-slate-500 mb-3">Membandingkan jumlah enrollment pada tiap Course.</p>
        <div style="height: {{ max(220, count($d['perCourse']['labels']) * 34) }}px"><canvas id="chartPerCourse"></canvas></div>
    </div>

    {{-- Grafik 2: perubahan dari waktu ke waktu --}}
    <div class="rounded-xl bg-white border border-slate-200 p-4">
        <h3 class="font-semibold">Trend Enrollment 6 Bulan</h3>
        <p class="text-xs text-slate-500 mb-3">Perkembangan jumlah pendaftaran berdasarkan waktu.</p>
        <div style="height: 260px"><canvas id="chartTrend"></canvas></div>
    </div>
</div>

<div class="grid md:grid-cols-2 gap-4">
    {{-- Grafik 3: komposisi status --}}
    <div class="rounded-xl bg-white border border-slate-200 p-4">
        <h3 class="font-semibold">Komposisi Status Enrollment</h3>
        <p class="text-xs text-slate-500 mb-3">Proporsi enrollment berdasarkan status.</p>
        <div style="height: 240px"><canvas id="chartStatus"></canvas></div>
    </div>

    <div class="rounded-xl bg-white border border-slate-200 p-4">
        <h3 class="font-semibold">Course Hampir Penuh</h3>
        <p class="text-xs text-slate-500 mb-3">Course dengan kuota terisi 80% atau lebih.</p>
        @forelse ($d['almostFull'] as $c)
            <div class="mb-3">
                <div class="flex justify-between text-sm"><span>{{ $c['name'] }}</span><span>{{ $c['terisi'] }}/{{ $c['quota'] }} ({{ $c['persen'] }}%)</span></div>
                <div class="h-2 rounded bg-slate-100 mt-1"><div class="h-2 rounded bg-amber-500" style="width: {{ min(100, $c['persen']) }}%"></div></div>
            </div>
        @empty
            <p class="text-sm text-slate-500">Belum ada course yang hampir penuh.</p>
        @endforelse
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
    (function () {
        const green = '#047857', palette = ['#047857', '#2563eb', '#f59e0b', '#dc2626', '#7c3aed', '#0891b2'];

        new Chart(document.getElementById('chartPerCourse'), {
            type: 'bar',
            data: { labels: @json($d['perCourse']['labels']),
                    datasets: [{ label: 'Enrollment', data: @json($d['perCourse']['values']), backgroundColor: '#2563eb', borderRadius: 4 }] },
            options: { indexAxis: 'y', maintainAspectRatio: false, plugins: { legend: { display: false } },
                       scales: { x: { beginAtZero: true, ticks: { precision: 0 } } } }
        });

        new Chart(document.getElementById('chartTrend'), {
            type: 'line',
            data: { labels: @json($d['trend']['labels']),
                    datasets: [{ label: 'Enrollment', data: @json($d['trend']['values']), borderColor: green, backgroundColor: 'rgba(4,120,87,.12)', fill: true, tension: .3, pointRadius: 4 }] },
            options: { maintainAspectRatio: false, plugins: { legend: { display: false } },
                       scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
        });

        new Chart(document.getElementById('chartStatus'), {
            type: 'doughnut',
            data: { labels: @json($d['status']['labels']),
                    datasets: [{ data: @json($d['status']['values']), backgroundColor: palette }] },
            options: { maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
        });
    })();
</script>
