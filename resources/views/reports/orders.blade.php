<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Petalynx Orders Overview</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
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

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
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

    /* 🌼 Main Content Area */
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

    /* 📊 Analytics Dashboard */
    .analytics-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 24px;
      margin-bottom: 40px;
    }

    .analytics-card {
      background: var(--surface);
      padding: 24px;
      border-radius: var(--radius-lg);
      box-shadow: var(--shadow);
      border: 1px solid rgba(0, 0, 0, 0.03);
      position: relative;
      overflow: hidden;
    }

    .analytics-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 4px;
      background: linear-gradient(90deg, var(--primary), var(--accent));
    }

    .analytics-card h3 {
      color: var(--text-primary);
      font-weight: 600;
      margin-bottom: 16px;
      font-size: 18px;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .chart-container {
      height: 200px;
      margin-top: 16px;
      position: relative;
    }

    .chart-loading {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      color: var(--text-muted);
      text-align: center;
    }

    /* 📊 Orders Table */
    .table-container {
      background: var(--surface);
      border-radius: var(--radius-lg);
      box-shadow: var(--shadow);
      overflow: hidden;
      margin-bottom: 40px;
      border: 1px solid rgba(0, 0, 0, 0.03);
    }

    table {
      width: 100%;
      border-collapse: collapse;
      background: var(--surface);
    }

    th,
    td {
      padding: 16px 20px;
      text-align: left;
      border-bottom: 1px solid var(--border);
    }

    th {
      background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
      color: white;
      font-weight: 600;
      font-size: 14px;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      position: relative;
    }

    th::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      width: 100%;
      height: 2px;
      background: rgba(255, 255, 255, 0.3);
    }

    tr {
      transition: var(--transition);
    }

    tr:hover {
      background: rgba(233, 30, 99, 0.04);
    }

    tr:last-child td {
      border-bottom: none;
    }

    /* Status Badges */
    .badge {
      padding: 8px 16px;
      border-radius: 20px;
      color: white;
      font-weight: 600;
      font-size: 12px;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      display: inline-block;
      min-width: 100px;
      text-align: center;
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
      transition: var(--transition);
    }

    .badge:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
    }

    .shipped {
      background: linear-gradient(135deg, #ffb74d 0%, #ff9800 100%);
    }

    .delivered {
      background: linear-gradient(135deg, #81c784 0%, #4caf50 100%);
    }

    .cancelled {
      background: linear-gradient(135deg, #e57373 0%, #f44336 100%);
    }

    .pending {
      background: linear-gradient(135deg, #3fa39eff 0%, #2d97acff 100%);
    }

    /* 🌺 Product Analytics Section */
    .product-analytics {
      background: var(--surface);
      padding: 32px;
      border-radius: var(--radius-lg);
      box-shadow: var(--shadow);
      border: 1px solid rgba(0, 0, 0, 0.03);
      position: relative;
      overflow: hidden;
      margin-bottom: 40px;
    }

    .product-analytics::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 4px;
      background: linear-gradient(90deg, var(--primary), var(--accent));
    }

    .product-analytics h2 {
      color: var(--text-primary);
      font-weight: 700;
      margin-bottom: 24px;
      font-size: 22px;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .analytics-content {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 32px;
      align-items: start;
    }

    @media (max-width: 968px) {
      .analytics-content {
        grid-template-columns: 1fr;
      }
    }

    .product-list {
      list-style: none;
      padding: 0;
    }

    .product-item {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 16px;
      margin-bottom: 12px;
      background: var(--background);
      border-radius: var(--radius);
      transition: var(--transition);
      border-left: 4px solid var(--primary);
    }

    .product-item:hover {
      transform: translateX(8px);
      background: rgba(233, 30, 99, 0.05);
    }

    .product-info {
      display: flex;
      flex-direction: column;
      gap: 4px;
    }

    .product-name {
      font-weight: 600;
      color: var(--text-primary);
    }

    .product-stats {
      display: flex;
      gap: 16px;
      font-size: 12px;
      color: var(--text-muted);
    }

    .product-count {
      background: var(--primary);
      color: white;
      padding: 6px 12px;
      border-radius: 20px;
      font-size: 12px;
      font-weight: 700;
      min-width: 60px;
      text-align: center;
    }

    .performance-badge {
      font-size: 10px;
      padding: 4px 8px;
      border-radius: 12px;
      background: #4caf50;
      color: white;
      font-weight: 600;
    }

    .performance-high {
      background: #4caf50;
    }

    .performance-medium {
      background: #ff9800;
    }

    .performance-low {
      background: #f44336;
    }

    /* Insights Section */
    .insights {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      padding: 24px;
      border-radius: var(--radius);
      margin-top: 20px;
    }

    .insights h4 {
      margin-bottom: 12px;
      font-weight: 600;
    }

    .insight-item {
      display: flex;
      align-items: center;
      gap: 8px;
      margin-bottom: 8px;
      font-size: 14px;
    }

    /* Responsive Design */
    @media (max-width: 1024px) {
      .sidebar {
        width: 240px;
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

      .table-container {
        overflow-x: auto;
      }

      table {
        min-width: 600px;
      }

      .analytics-grid {
        grid-template-columns: 1fr;
      }
    }

    /* Empty State */
    .empty-state {
      text-align: center;
      padding: 60px 20px;
      color: var(--text-muted);
    }

    .empty-state .icon {
      font-size: 48px;
      margin-bottom: 16px;
      opacity: 0.5;
    }
  </style>
</head>

<body>

  <!-- 🌸 Modern Sidebar -->
  <div class="sidebar">
    <div>
      <h2>🌸 Petalynx</h2>

      <div class="sidebar-nav">
        <a href="{{ route('reports.dashboard') }}">
          <span class="sidebar-icon">📊</span> Dashboard
        </a>
        <a href="{{ route('reports.orders') }}" class="active-link">
          <span class="sidebar-icon">📦</span> Orders
        </a>
        <a href="{{ route('reports.interest') }}">
          <span class="sidebar-icon">📑</span> Interest
        </a>
      </div>
    </div>
  </div>

  <!-- 📋 Orders Table -->
  <div class="main">
    <div class="header">
      <h1>All Orders</h1>
    </div>

    <!-- 📊 Analytics Overview -->
    <div class="analytics-grid">
      <div class="analytics-card">
        <h3>📈 Order Status Distribution</h3>
        <div class="chart-container">
          <div class="chart-loading" id="status-loading">Loading chart...</div>
          <canvas id="statusChart"></canvas>
        </div>
      </div>

      <div class="analytics-card">
        <h3>🏆 Top Products Performance</h3>
        <div class="chart-container">
          <div class="chart-loading" id="products-loading">Loading chart...</div>
          <canvas id="productsChart"></canvas>
        </div>
      </div>
    </div>

    @if(count($orders) > 0)
    <div class="table-container">
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Status</th>
            <th>Total</th>
            <th>Date</th>
            <th>Items</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($orders as $order)
          <tr>
            <td><strong>#{{ $order['id'] }}</strong></td>
            <td>
              <span class="badge {{ strtolower($order['status']) }}">
                {{ $order['status'] }}
              </span>
            </td>
            <td><strong>₱{{ number_format($order['total'], 2) }}</strong></td>
            <td>{{ $order['createdAt'] ?? 'N/A' }}</td>
            <td>
              @foreach ($order['items'] as $item)
              <div>{{ $item['name'] }}</div>
              @endforeach
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    @else
    <div class="empty-state">
      <div class="icon">📦</div>
      <h3>No Orders Found</h3>
      <p>There are no orders to display at the moment.</p>
    </div>
    @endif

    <!-- 🌺 Professional Product Analytics -->
    <div class="product-analytics">
      <h2>🌺 Product Performance Analytics</h2>

      <div class="analytics-content">
        <div>
          <h3>Top Selling Products</h3>
          @if(count($topProducts) > 0)
          <ul class="product-list">
            @php
            $maxCount = max($topProducts);
            $totalOrders = array_sum($topProducts);
            @endphp

            @foreach ($topProducts as $product => $count)
            @php
            $percentage = round(($count / $totalOrders) * 100, 1);
            $performance = $percentage > 20 ? 'high' : ($percentage > 10 ? 'medium' : 'low');
            @endphp
            <li class="product-item">
              <div class="product-info">
                <span class="product-name">{{ $product }}</span>
                <div class="product-stats">
                  <span>{{ $percentage }}% of total orders</span>
                  <span class="performance-badge performance-{{ $performance }}">
                    @if($performance === 'high') Best Seller
                    @elseif($performance === 'medium') Popular
                    @else Regular
                    @endif
                  </span>
                </div>
              </div>
              <span class="product-count">{{ $count }} sold</span>
            </li>
            @endforeach
          </ul>

          <!-- Insights -->
          <div class="insights">
            <h4>📊 Key Insights</h4>
            @php
            $topProduct = array_key_first($topProducts);
            $topCount = reset($topProducts);
            $topPercentage = round(($topCount / $totalOrders) * 100, 1);
            @endphp
            <div class="insight-item">🏆 <strong>{{ $topProduct }}</strong> leads with {{ $topPercentage }}% of sales</div>

          </div>
          @else
          <p style="color: var(--text-muted); text-align: center; padding: 40px;">
            No product data available for analysis
          </p>
          @endif
        </div>

        <div>
          <h3>Sales Distribution</h3>
          <div class="chart-container">
            <div class="chart-loading" id="sales-loading">Loading chart...</div>
            <canvas id="salesDistributionChart"></canvas>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script>
    // Wait for DOM to be fully loaded
    document.addEventListener('DOMContentLoaded', function() {
      // Check if Chart.js is loaded
      if (typeof Chart === 'undefined') {
        console.error('Chart.js not loaded');
        document.querySelectorAll('.chart-loading').forEach(el => {
          el.textContent = 'Chart library failed to load. Please refresh the page.';
        });
        return;
      }

      // Initialize charts
      initializeCharts();
    });

    function initializeCharts() {
      // Remove loading messages
      document.querySelectorAll('.chart-loading').forEach(el => {
        el.style.display = 'none';
      });

      // Order Status Chart - Fixed syntax
      const statusCtx = document.getElementById('statusChart');
      if (statusCtx) {
        try {
          new Chart(statusCtx, {
            type: 'doughnut',
            data: {
              labels: ['Shipped', 'Delivered', 'Pending', 'Cancelled'],
              datasets: [{
                data: [
                  {{ $statusCounts['Shipped'] ?? 0 }},
                  {{ $statusCounts['Delivered'] ?? 0 }},
                  {{ $statusCounts['Pending'] ?? 0 }},
                  {{ $statusCounts['Cancelled'] ?? 0 }}
                ],
                backgroundColor: [
                  '#ff9800',
                  '#4caf50',
                  '#2196f3',
                  '#f44336'
                ],
                borderWidth: 2,
                borderColor: '#ffffff'
              }]
            },
            options: {
              responsive: true,
              maintainAspectRatio: false,
              plugins: {
                legend: {
                  position: 'bottom',
                  labels: {
                    padding: 20,
                    usePointStyle: true
                  }
                }
              }
            }
          });
        } catch (error) {
          console.error('Error creating status chart:', error);
          document.getElementById('status-loading').textContent = 'Error loading chart';
          document.getElementById('status-loading').style.display = 'block';
        }
      }

      // Top Products Chart - Fixed syntax
      const productsCtx = document.getElementById('productsChart');
      if (productsCtx) {
        try {
          new Chart(productsCtx, {
            type: 'bar',
            data: {
              labels: {!! json_encode(array_keys($topProducts ?? [])) !!},
              datasets: [{
                label: 'Units Sold',
                data: {!! json_encode(array_values($topProducts ?? [])) !!},
                backgroundColor: '#e91e63',
                borderColor: '#c2185b',
                borderWidth: 1
              }]
            },
            options: {
              responsive: true,
              maintainAspectRatio: false,
              plugins: {
                legend: {
                  display: false
                }
              },
              scales: {
                y: {
                  beginAtZero: true,
                  ticks: {
                    stepSize: 1
                  }
                }
              }
            }
          });
        } catch (error) {
          console.error('Error creating products chart:', error);
          document.getElementById('products-loading').textContent = 'Error loading chart';
          document.getElementById('products-loading').style.display = 'block';
        }
      }

      // Sales Distribution Chart - Fixed syntax
      const salesCtx = document.getElementById('salesDistributionChart');
      if (salesCtx) {
        try {
          new Chart(salesCtx, {
            type: 'pie',
            data: {
              labels: {!! json_encode(array_keys($topProducts ?? [])) !!},
              datasets: [{
                data: {!! json_encode(array_values($topProducts ?? [])) !!},
                backgroundColor: [
                  '#e91e63', '#9c27b0', '#3f51b5', '#2196f3',
                  '#00bcd4', '#009688', '#4caf50', '#ffeb3b'
                ],
                borderWidth: 2,
                borderColor: '#ffffff'
              }]
            },
            options: {
              responsive: true,
              maintainAspectRatio: false,
              plugins: {
                legend: {
                  position: 'right',
                  labels: {
                    padding: 15,
                    usePointStyle: true,
                    boxWidth: 8
                  }
                }
              }
            }
          });
        } catch (error) {
          console.error('Error creating sales distribution chart:', error);
          document.getElementById('sales-loading').textContent = 'Error loading chart';
          document.getElementById('sales-loading').style.display = 'block';
        }
      }
    }
  </script>
</body>

</html>