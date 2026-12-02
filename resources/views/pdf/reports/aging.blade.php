<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice Aging Report</title>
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
    <h1>Invoice Aging Report</h1>
    <div class="meta">Generated: {{ $generatedAt->format('Y-m-d H:i') }}</div>

    <h3>Aging Buckets</h3>
    <table>
        <thead><tr><th>Bucket</th><th>Invoices</th><th>Total Outstanding</th></tr></thead>
        <tbody>
            @foreach($buckets as $bucket)
                <tr><td>{{ $bucket['label'] }}</td><td class="num">{{ $bucket['count'] }}</td><td class="num">{{ number_format($bucket['total'], 2) }}</td></tr>
            @endforeach
            <tr class="totals"><td>Total Outstanding</td><td class="num">{{ $total['count'] }}</td><td class="num">{{ number_format($total['total'], 2) }}</td></tr>
        </tbody>
    </table>

    <h3>Top 10 Clients — Outstanding</h3>
    <table>
        <thead><tr><th>Client</th><th>Invoices</th><th>Total</th><th>Not Due</th><th>1-30</th><th>31-60</th><th>61-90</th><th>&gt;90</th></tr></thead>
        <tbody>
            @forelse($topClients as $c)
                <tr>
                    <td>{{ $c['name'] }}</td><td class="num">{{ $c['count'] }}</td><td class="num">{{ number_format($c['total'], 2) }}</td>
                    <td class="num">{{ number_format($c['not_due'], 2) }}</td><td class="num">{{ number_format($c['1_30'], 2) }}</td>
                    <td class="num">{{ number_format($c['31_60'], 2) }}</td><td class="num">{{ number_format($c['61_90'], 2) }}</td>
                    <td class="num">{{ number_format($c['90_plus'], 2) }}</td>
                </tr>
            @empty
                <tr><td colspan="8">No outstanding invoices.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
