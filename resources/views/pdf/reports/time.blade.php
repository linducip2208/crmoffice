<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Time Report</title>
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
    <h1>Time Report</h1>
    <div class="meta">Generated: {{ $generatedAt->format('Y-m-d H:i') }}</div>

    <h3>Summary</h3>
    <table>
        <tbody>
            <tr><th>Total Hours</th><td class="num">{{ $stats['total_hours'] }}</td></tr>
            <tr><th>Billable Hours</th><td class="num">{{ $stats['billable_hours'] }}</td></tr>
            <tr><th>Invoiced Hours</th><td class="num">{{ $stats['invoiced_hours'] }}</td></tr>
            <tr><th>Unbilled Hours</th><td class="num">{{ $stats['unbilled_hours'] }}</td></tr>
        </tbody>
    </table>

    <h3>By User</h3>
    <table>
        <thead><tr><th>User</th><th>Total Hours</th><th>Billable Hours</th></tr></thead>
        <tbody>
            @forelse($byUser as $row)
                <tr><td>{{ $row['name'] }}</td><td class="num">{{ $row['total_hours'] }}</td><td class="num">{{ $row['billable_hours'] }}</td></tr>
            @empty
                <tr><td colspan="3">No time entries.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
