<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Petalynx Analytics Dashboard</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --primary: #e91e63;
            --primary-dark: #c2185b;
            --primary-light: #f8bbd9;
            --secondary: #2196f3;
            --accent: #ff4081;
            --background: #f8f9fa;
            --surface: #ffffff;
            --text-primary: #2d3748;
            --text-secondary: #718096;
            --text-muted: #a0aec0;
            --border: #e2e8f0;
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            --radius: 12px;
            --radius-lg: 16px;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f8f9fa 0%, #fff5f9 100%);
            color: var(--text-primary);
            margin: 0;
            display: flex;
            min-height: 100vh;
            line-height: 1.6;
        }

        /* 🌸 Modern Sidebar */
        .sidebar {
            width: 280px;
            background: linear-gradient(180deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
            padding: 30px 20px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: var(--shadow-lg);
            position: relative;
            overflow: hidden;
            z-index: 1;
        }

        .sidebar::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--accent), var(--primary-light));
            z-index: 2;
        }

        .sidebar::after {
            content: '';
            position: absolute;
            width: 200px;
            height: 200px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.05);
            top: -100px;
            right: -100px;
            z-index: -1;
        }

        .sidebar h2 {
            text-align: center;
            font-weight: 700;
            letter-spacing: 1px;
            margin-bottom: 40px;
            font-size: 24px;
            position: relative;
            padding-bottom: 15px;
        }

        .sidebar h2::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 25%;
            width: 50%;
            height: 2px;
            background: rgba(255, 255, 255, 0.3);
            border-radius: 2px;
        }

        .sidebar-nav {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .sidebar a {
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 18px;
            border-radius: var(--radius);
            margin-bottom: 4px;
            font-weight: 500;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            z-index: 1;
        }

        .sidebar a::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            transition: left 0.5s;
            z-index: -1;
        }

        .sidebar a:hover::before {
            left: 100%;
        }

        .sidebar a:hover,
        .sidebar a.active-link {
            background: rgba(255, 255, 255, 0.15);
            transform: translateX(8px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .sidebar a.active-link {
            background: rgba(255, 255, 255, 0.2);
            font-weight: 600;
        }

        .sidebar-icon {
            font-size: 18px;
            width: 24px;
            text-align: center;
        }

        .logout {
            background: rgba(255, 255, 255, 0.15);
            padding: 14px;
            border-radius: var(--radius);
            text-align: center;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            margin-top: 20px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .logout:hover {
            background: rgba(255, 255, 255, 0.25);
            transform: translateY(-2px);
        }

        /* 🌼 Main Dashboard Area */
        .main {
            flex: 1;
            padding: 40px;
            overflow-y: auto;
            background: var(--background);
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
            padding-bottom: 20px;
            border-bottom: 1px solid var(--border);
        }

        .header h1 {
            color: var(--text-primary);
            font-size: 32px;
            font-weight: 700;
            position: relative;
            display: inline-block;
        }

        .header h1::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 60px;
            height: 4px;
            background: linear-gradient(90deg, var(--primary), var(--accent));
            border-radius: 2px;
        }

        .header span {
            font-size: 16px;
            color: var(--text-secondary);
            background: var(--surface);
            padding: 8px 16px;
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            font-weight: 500;
        }

        /* 📊 Stats cards */
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 24px;
            margin-top: 20px;
        }

        .card {
            background: var(--surface);
            padding: 28px 24px;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow);
            text-align: center;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(0, 0, 0, 0.03);
        }

        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, var(--primary), var(--accent));
        }

        .card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-lg);
        }

        .card h2 {
            color: var(--text-primary);
            margin: 0;
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .card p {
            margin-top: 0;
            font-weight: 500;
            color: var(--text-secondary);
            font-size: 15px;
        }

        /* 📈 Chart Section */
        .chart-container {
            margin-top: 60px;
            background: var(--surface);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow);
            padding: 32px;
            text-align: center;
            border: 1px solid rgba(0, 0, 0, 0.03);
        }

        .chart-container h3 {
            color: var(--text-primary);
            font-weight: 700;
            margin-bottom: 24px;
            font-size: 22px;
            text-align: left;
            position: relative;
            padding-left: 16px;
        }

        .chart-container h3::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 4px;
            height: 24px;
            background: linear-gradient(180deg, var(--primary), var(--accent));
            border-radius: 2px;
        }

        canvas {
            max-width: 500px;
            margin: 0 auto;
        }

        /* 📅 Report Filter */
        .filter-section {
            margin-top: 40px;
            background: var(--surface);
            padding: 28px;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow);
            border: 1px solid rgba(0, 0, 0, 0.03);
        }

        .filter-section h3 {
            color: var(--text-primary);
            font-weight: 700;
            margin-bottom: 20px;
            font-size: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .filter-section form {
            display: flex;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
        }

        .filter-section label {
            font-weight: 500;
            color: var(--text-secondary);
            font-size: 14px;
        }

        select,
        button,
        a.download-btn {
            padding: 12px 18px;
            border: none;
            border-radius: var(--radius);
            font-size: 14px;
            cursor: pointer;
            transition: var(--transition);
            font-weight: 500;
        }

        select {
            background: var(--background);
            border: 1px solid var(--border);
            color: var(--text-primary);
            min-width: 140px;
        }

        select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(233, 30, 99, 0.1);
        }

        button {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(233, 30, 99, 0.3);
        }

        a.download-btn {
            background: linear-gradient(135deg, #4caf50 0%, #388e3c 100%);
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        a.download-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(76, 175, 80, 0.3);
        }

        /* Responsive adjustments */
        @media (max-width: 1024px) {
            .sidebar {
                width: 240px;
            }

            .stats {
                grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            }
        }

        @media (max-width: 768px) {
            body {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                padding: 20px;
            }

            .sidebar-nav {
                flex-direction: row;
                flex-wrap: wrap;
                justify-content: center;
                gap: 10px;
            }

            .sidebar a {
                margin-bottom: 0;
            }

            .main {
                padding: 24px;
            }

            .header {
                flex-direction: column;
                align-items: flex-start;
                gap: 16px;
            }

            .filter-section form {
                flex-direction: column;
                align-items: flex-start;
            }

            select,
            button,
            a.download-btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <!-- 🌸 Sidebar -->
    <div class="sidebar">
        <div>
            <h2>🌸 Petalynx</h2>

            <a href="{{ route('reports.dashboard') }}"
                class="{{ request()->routeIs('reports.dashboard') ? 'active-link' : '' }}">
                📊 Dashboard
            </a>

            <a href="{{ route('reports.orders') }}"
                class="{{ request()->routeIs('reports.orders') ? 'active-link' : '' }}">
                📦 Orders
            </a>

            <a href="{{ route('reports.interest') }}" class="{{ request()->routeIs('reports.interest') ? 'active-link' : '' }}">📑 Interest</a>

        </div>

    </div>

    <!-- 📊 Main Dashboard -->
    <div class="main">
        <div class="header">
            <h1>Reports & Analytics</h1>
            <span>{{ now()->format('F d, Y') }}</span>
        </div>

        <div class="stats">
            <div class="card">
                <h2>{{ $totalOrders }}</h2>
                <p>Total Orders</p>
            </div>
            <div class="card">
                <h2>₱{{ number_format($totalSales, 2) }}</h2>
                <p>Total Sales</p>
            </div>
            <div class="card">
                <h2>{{ $pendingOrders }}</h2>
                <p>Pending Orders</p>
            </div>
            <div class="card">
                <h2>{{ $deliveredOrders }}</h2>
                <p>Delivered Orders</p>
            </div>
            <div class="card">
                <h2>{{ $cancelledOrders }}</h2>
                <p>Cancelled Orders</p>
            </div>
        </div>

        <!-- 📅 Report Filter and PDF Download -->
        <div class="filter-section">
            <h3>📑 Generate Monthly Report</h3>
            @php
            $month = request('month', date('n'));
            $year = request('year', date('Y'));
            @endphp

            <form action="{{ route('reports.dashboard') }}" method="GET">
                <label>Month:</label>
                <select name="month">
                    @for ($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>
                        {{ DateTime::createFromFormat('!m', $m)->format('F') }}
                        </option>
                        @endfor
                </select>

                <label>Year:</label>
                <select name="year">
                    @for ($y = date('Y') - 2; $y <= date('Y'); $y++)
                        <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endfor
                </select>

                <button type="submit">🔍 Generate</button>

                <a href="{{ route('reports.pdf', ['month' => $month, 'year' => $year]) }}" class="download-btn">
                    📥 Download PDF
                </a>
            </form>
        </div>

        <!-- 📈 Chart Section -->
        <div class="chart-container">
            <h3>Order Status Overview</h3>
            <canvas id="ordersChart"></canvas>
        </div>
    </div>

    <script>
        const ctx = document.getElementById('ordersChart').getContext('2d');

        const pending = @json($pendingOrders);
        const delivered = @json($deliveredOrders);
        const cancelled = @json($cancelledOrders);

        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Pending', 'Delivered', 'Cancelled'],
                datasets: [{
                    data: [pending, delivered, cancelled],
                    backgroundColor: ['#ffb74d', '#81c784', '#e57373'],
                    hoverBackgroundColor: ['#ffa726', '#66bb6a', '#ef5350'],
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            font: {
                                size: 14,
                                weight: '600'
                            },
                            color: '#444'
                        }
                    },
                    title: {
                        display: false
                    }
                }
            }
        });
    </script>

</body>

</html>