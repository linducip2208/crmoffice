<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Sales Report</title>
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
    <h1>Sales Report</h1>
    <div class="meta">Generated: {{ $generatedAt->format('Y-m-d H:i') }}</div>

    <h3>Summary</h3>
    <table>
        <tbody>
            <tr><th>Total Invoiced ({{ $stats['invoice_count'] }} invoices)</th><td class="num">{{ number_format($stats['total_invoiced'], 2) }}</td></tr>
            <tr><th>Total Paid ({{ $stats['paid_count'] }} fully paid)</th><td class="num">{{ number_format($stats['total_paid'], 2) }}</td></tr>
            <tr><th>Outstanding ({{ $stats['overdue_count'] }} overdue)</th><td class="num">{{ number_format($stats['total_outstanding'], 2) }}</td></tr>
        </tbody>
    </table>

    <h3>Monthly Revenue (last 12 months)</h3>
    <table>
        <thead><tr><th>Month</th><th>Invoiced</th><th>Paid</th></tr></thead>
        <tbody>
            @foreach($monthly as $m)
                <tr><td>{{ $m['label'] }}</td><td class="num">{{ number_format($m['invoiced'], 2) }}</td><td class="num">{{ number_format($m['paid'], 2) }}</td></tr>
            @endforeach
        </tbody>
    </table>

    <h3>Top Clients (last 12 months)</h3>
    <table>
        <thead><tr><th>Client</th><th>Invoices</th><th>Total</th></tr></thead>
        <tbody>
            @forelse($topClients as $c)
                <tr><td>{{ $c['name'] }}</td><td class="num">{{ $c['count'] }}</td><td class="num">{{ number_format($c['total'], 2) }}</td></tr>
            @empty
                <tr><td colspan="3">No data.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
