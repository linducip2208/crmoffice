<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Project Profitability Report</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #111; }
        h1 { font-size: 18px; margin-bottom: 2px; }
        .meta { color: #555; font-size: 10px; margin-bottom: 12px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
        th, td { border: 1px solid #ccc; padding: 5px 6px; }
        th { background: #f0f0f0; text-align: left; font-size: 10px; text-transform: uppercase; }
        td.num { text-align: right; font-family: DejaVu Sans Mono, monospace; }
        .totals td { font-weight: bold; background: #fafafa; }
    </style>
</head>
<body>
    <h1>Project Profitability Report</h1>
    <div class="meta">Generated: {{ $generatedAt->format('Y-m-d H:i') }}</div>

    <h3>Summary</h3>
    <table>
        <tbody>
            <tr><th>Total Revenue</th><td class="num">{{ number_format($totals['revenue'], 2) }}</td></tr>
            <tr><th>Total Expenses</th><td class="num">{{ number_format($totals['expenses'], 2) }}</td></tr>
            <tr><th>Total Time Cost</th><td class="num">{{ number_format($totals['time_cost'], 2) }}</td></tr>
            <tr><th>Net Profit</th><td class="num">{{ number_format($totals['profit'], 2) }}</td></tr>
        </tbody>
    </table>

    <h3>By Project</h3>
    <table>
        <thead><tr><th>Project</th><th>Client</th><th>Revenue</th><th>Expense</th><th>Time Cost</th><th>Profit</th><th>Margin</th></tr></thead>
        <tbody>
            @forelse($rows as $r)
                <tr>
                    <td>{{ $r['name'] }}</td><td>{{ $r['client'] ?? '—' }}</td>
                    <td class="num">{{ number_format($r['revenue'], 2) }}</td>
                    <td class="num">{{ number_format($r['expenses'], 2) }}</td>
                    <td class="num">{{ number_format($r['time_cost'], 2) }}</td>
                    <td class="num">{{ number_format($r['profit'], 2) }}</td>
                    <td class="num">{{ $r['margin'] !== null ? $r['margin'].'%' : '—' }}</td>
                </tr>
            @empty
                <tr><td colspan="7">No projects.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
