<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Expense Report</title>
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
    <h1>Expense Report</h1>
    <div class="meta">Generated: {{ $generatedAt->format('Y-m-d H:i') }}</div>

    <h3>Summary</h3>
    <table>
        <tbody>
            <tr><th>Total Expenses</th><td class="num">{{ number_format($stats['total'], 2) }}</td></tr>
            <tr><th>Billable</th><td class="num">{{ number_format($stats['billable'], 2) }}</td></tr>
            <tr><th>Invoiced</th><td class="num">{{ number_format($stats['invoiced'], 2) }}</td></tr>
            <tr><th>Unbilled (recoverable)</th><td class="num">{{ number_format($stats['unbilled'], 2) }}</td></tr>
        </tbody>
    </table>

    <h3>By Category</h3>
    <table>
        <thead><tr><th>Category</th><th>Count</th><th>Total</th></tr></thead>
        <tbody>
            @forelse($byCategory as $r)
                <tr><td>{{ $r['name'] }}</td><td class="num">{{ $r['count'] }}</td><td class="num">{{ number_format($r['total'], 2) }}</td></tr>
            @empty
                <tr><td colspan="3">No expenses.</td></tr>
            @endforelse
        </tbody>
    </table>

    <h3>By Project</h3>
    <table>
        <thead><tr><th>Project</th><th>Count</th><th>Total</th></tr></thead>
        <tbody>
            @forelse($byProject as $r)
                <tr><td>{{ $r['name'] }}</td><td class="num">{{ $r['count'] }}</td><td class="num">{{ number_format($r['total'], 2) }}</td></tr>
            @empty
                <tr><td colspan="3">No project-tagged expenses.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
