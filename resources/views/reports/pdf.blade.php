<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Petalynx Report - {{ $monthName }} {{ $year }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            background-color: #fff;
            color: #333;
            margin: 0;
            padding: 30px;
        }

        h1, h2, h3 {
            color: #e91e63;
            text-align: center;
        }

        .summary {
            margin-top: 30px;
            background: #fff5f9;
            border: 2px solid #e91e63;
            border-radius: 10px;
            padding: 20px;
        }

        .summary-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .summary-table th, .summary-table td {
            border: 1px solid #e91e63;
            padding: 10px;
            text-align: left;
        }

        .summary-table th {
            background: #e91e63;
            color: white;
        }

        .orders {
            margin-top: 40px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        th, td {
            padding: 8px;
            border: 1px solid #ddd;
        }

        th {
            background-color: #f06292;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #fce4ec;
        }

        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 12px;
            color: #666;
        }

        .status {
            font-weight: bold;
        }
        .Delivered { color: #388e3c; }
        .Pending { color: #f57c00; }
        .Cancelled { color: #d32f2f; }
    </style>
</head>
<body>

    <h1>🌸 Petalynx Monthly Sales Report</h1>
    <h3>{{ $monthName }} {{ $year }}</h3>

    <div class="summary">
        <h2>📊 Summary</h2>
        <table class="summary-table">
            <tr>
                <th>Total Delivered Sales</th>
                <td>₱{{ number_format($totalSales, 2) }}</td>
            </tr>
            <tr>
                <th>Total Orders (All Status)</th>
                <td>{{ count($orders) }}</td>
            </tr>
        </table>
    </div>

    <div class="orders">
        <h2>📦 Orders Overview</h2>
        <table>
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Status</th>
                    <th>Total</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                    <tr>
                        <td>{{ $order['id'] }}</td>
                        <td class="status {{ $order['status'] }}">{{ $order['status'] }}</td>
                        <td>₱{{ number_format($order['total'], 2) }}</td>
                        <td>{{ date('F d, Y', strtotime($order['createdAt'])) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align:center;">No orders found for this month.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="footer">
        Generated on {{ $generatedAt }} <br>
        &copy; {{ date('Y') }} Petalynx Flower Shop. All rights reserved.
    </div>

</body>
</html>
