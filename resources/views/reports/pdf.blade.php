<!DOCTYPE html>
<html lang="id">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>{{ $title }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #1e293b; }
        h1 { font-size: 16px; margin: 0 0 2px; color: #065f46; }
        .muted { color: #64748b; margin: 0 0 3px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background: #ecfdf5; text-align: left; padding: 6px; border: 1px solid #a7f3d0; font-size: 9px; }
        td { padding: 5px 6px; border: 1px solid #e2e8f0; vertical-align: middle; }
        img.ph { width: 22px; height: 22px; border-radius: 11px; }
        .ini { display: inline-block; width: 22px; height: 22px; line-height: 22px; text-align: center; background: #d1fae5; color: #047857; border-radius: 11px; font-weight: bold; }
    </style>
</head>
<body>
    <h1>KursusKu - {{ $title }}</h1>
    <p class="muted">Dicetak: {{ now()->format('d/m/Y H:i') }}{{ ! empty($printedBy) ? ' oleh '.$printedBy : '' }}</p>
    <p class="muted">Filter: {{ $summary }} &middot; Total {{ count($rows) }} data</p>

    <table>
        <thead><tr>@foreach ($headers as $h)<th>{{ $h }}</th>@endforeach</tr></thead>
        <tbody>
        @forelse ($rows as $i => $row)
            <tr>
                @foreach ($row as $c => $cell)
                    <td>
                        @if (in_array($type, ['participants', 'enrollments']) && $c === 1)
                            @php
                                $p = $meta[$i]['photo_path'] ?? null;
                                $src = ($p && is_file($p) && function_exists('mime_content_type'))
                                    ? 'data:'.mime_content_type($p).';base64,'.base64_encode(file_get_contents($p))
                                    : null;
                            @endphp
                            @if ($src)
                                <img class="ph" src="{{ $src }}">
                            @else
                                <span class="ini">{{ $meta[$i]['initial'] ?? '?' }}</span>
                            @endif
                            &nbsp;{{ $cell }}
                        @else
                            {{ $cell }}
                        @endif
                    </td>
                @endforeach
            </tr>
        @empty
            <tr><td colspan="{{ count($headers) }}" style="text-align:center">Tidak ada data sesuai filter.</td></tr>
        @endforelse
        </tbody>
    </table>

    @if (! empty($autoPrint))
        <script>window.onload = function () { window.print(); };</script>
    @endif
</body>
</html>
