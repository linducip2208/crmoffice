<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Tickets Report</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #111; }
        h1 { font-size: 18px; margin-bottom: 2px; }
        .meta { color: #555; font-size: 10px; margin-bottom: 12px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
        th, td { border: 1px solid #ccc; padding: 5px 6px; }
        th { background: #f0f0f0; text-align: left; font-size: 10px; text-transform: uppercase; }
        td.num { text-align: right; font-family: DejaVu Sans Mono, monospace; }
    </style>
</head>
<body>
    <h1>Tickets Report</h1>
    <div class="meta">Generated: {{ $generatedAt->format('Y-m-d H:i') }}</div>

    <h3>Summary</h3>
    <table>
        <tbody>
            <tr><th>Total Tickets</th><td class="num">{{ $stats['total'] }}</td></tr>
            <tr><th>Open</th><td class="num">{{ $stats['open'] }}</td></tr>
            <tr><th>Resolved</th><td class="num">{{ $stats['resolved'] }}</td></tr>
            <tr><th>SLA Breached</th><td class="num">{{ $stats['breached'] }}</td></tr>
            <tr><th>Avg First Response (min)</th><td class="num">{{ $stats['avgFirstResponseMinutes'] }}</td></tr>
            <tr><th>Avg Resolve Time (h)</th><td class="num">{{ $stats['avgResolveHours'] }}</td></tr>
        </tbody>
    </table>

    <h3>By Agent</h3>
    <table>
        <thead><tr><th>Agent</th><th>Total</th><th>Resolved</th><th>Rate</th></tr></thead>
        <tbody>
            @forelse($byAgent as $row)
                <tr><td>{{ $row['name'] }}</td><td class="num">{{ $row['total'] }}</td><td class="num">{{ $row['resolved'] }}</td><td class="num">{{ $row['pct'] }}%</td></tr>
            @empty
                <tr><td colspan="4">No tickets.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
