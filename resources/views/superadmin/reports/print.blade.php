<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('reports.title') }}</title>
    <style>
        body { font-family: "Noto Sans Khmer", "Khmer OS", system-ui, sans-serif; color: #0f172a; margin: 24px; }
        h1 { font-size: 1.4rem; margin-bottom: 0.25rem; }
        .meta { color: #64748b; font-size: 0.9rem; margin-bottom: 1.5rem; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 1.5rem; }
        th, td { border: 1px solid #e2e8f0; padding: 8px 10px; text-align: left; font-size: 0.9rem; }
        th { background: #f8fafc; }
        .cards { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; margin-bottom: 1.5rem; }
        .card { border: 1px solid #e2e8f0; border-radius: 8px; padding: 12px; }
        .card .label { color: #64748b; font-size: 0.8rem; }
        .card .value { font-size: 1.4rem; font-weight: 600; }
        @media print {
            .no-print { display: none; }
            body { margin: 12px; }
        }
    </style>
</head>
<body>
    <div class="no-print" style="margin-bottom: 16px;">
        <button onclick="window.print()">{{ __('reports.print_pdf') }}</button>
        <a href="{{ route('superadmin.reports.index', request()->query()) }}">{{ __('reports.back') }}</a>
    </div>

    <h1>{{ __('reports.title') }}</h1>
    <p class="meta">
        {{ __('reports.period') }}: {{ $from->toDateString() }} — {{ $to->toDateString() }}
        · {{ now()->toDateTimeString() }}
    </p>

    <div class="cards">
        <div class="card"><div class="label">{{ __('reports.total_tickets') }}</div><div class="value">{{ $summary['total'] }}</div></div>
        <div class="card"><div class="label">{{ __('reports.resolved') }}</div><div class="value">{{ $summary['resolved'] }}</div></div>
        <div class="card"><div class="label">{{ __('reports.pending') }}</div><div class="value">{{ $summary['pending'] }}</div></div>
        <div class="card"><div class="label">{{ __('reports.avg_resolution_hours') }}</div><div class="value">{{ $summary['avg_resolution_hours'] ?? '—' }}</div></div>
    </div>

    <h2>{{ __('reports.by_status') }}</h2>
    <table>
        <thead><tr><th>{{ __('reports.metric') }}</th><th>{{ __('reports.value') }}</th></tr></thead>
        <tbody>
        @foreach($summary['by_status'] as $st => $cnt)
            <tr><td>{{ $st }}</td><td>{{ $cnt }}</td></tr>
        @endforeach
        </tbody>
    </table>

    @if(!empty($staffPerf))
    <h2>{{ __('reports.staff_performance') }}</h2>
    <table>
        <thead><tr><th>{{ __('reports.staff') }}</th><th>{{ __('reports.assigned') }}</th><th>{{ __('reports.resolved') }}</th></tr></thead>
        <tbody>
        @foreach($staffPerf as $row)
            <tr>
                <td>{{ $row['name'] ?? $row['staff_name'] ?? '—' }}</td>
                <td>{{ $row['assigned'] ?? $row['assigned_count'] ?? 0 }}</td>
                <td>{{ $row['resolved'] ?? $row['resolved_count'] ?? 0 }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
    @endif

    @if(!empty($trends))
    <h2>{{ __('reports.monthly_trends') }}</h2>
    <table>
        <thead><tr><th>{{ __('reports.month') }}</th><th>{{ __('reports.total_tickets') }}</th></tr></thead>
        <tbody>
        @foreach($trends as $row)
            <tr>
                <td>{{ $row['month'] ?? $row['label'] ?? '—' }}</td>
                <td>{{ $row['total'] ?? $row['count'] ?? 0 }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
    @endif
</body>
</html>
