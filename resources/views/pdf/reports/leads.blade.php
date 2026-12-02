<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Leads Report</title>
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
    <h1>Leads Report</h1>
    <div class="meta">Generated: {{ $generatedAt->format('Y-m-d H:i') }}</div>

    <h3>Summary</h3>
    <table>
        <tbody>
            <tr><th>Total Leads</th><td class="num">{{ $stats['total'] }}</td></tr>
            <tr><th>This Month</th><td class="num">{{ $stats['thisMonth'] }}</td></tr>
            <tr><th>Converted ({{ $stats['conversionRate'] }}%)</th><td class="num">{{ $stats['converted'] }}</td></tr>
            <tr><th>Pipeline Value</th><td class="num">{{ number_format($stats['totalPipelineValue'], 2) }}</td></tr>
        </tbody>
    </table>

    <h3>By Status</h3>
    <table>
        <thead><tr><th>Status</th><th>Count</th><th>Value</th></tr></thead>
        <tbody>
            @foreach($byStatus as $row)
                <tr><td>{{ $row['name'] }}</td><td class="num">{{ $row['count'] }}</td><td class="num">{{ number_format($row['value'], 2) }}</td></tr>
            @endforeach
        </tbody>
    </table>

    <h3>By Source</h3>
    <table>
        <thead><tr><th>Source</th><th>Leads</th><th>Value</th></tr></thead>
        <tbody>
            @foreach($bySource as $row)
                <tr><td>{{ $row['name'] }}</td><td class="num">{{ $row['count'] }}</td><td class="num">{{ number_format($row['value'], 2) }}</td></tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
