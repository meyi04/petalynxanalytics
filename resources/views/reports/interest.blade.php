<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seller Interest Earnings</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Add Firebase SDK -->
    <script src="https://www.gstatic.com/firebasejs/9.22.0/firebase-app-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/9.22.0/firebase-firestore-compat.js"></script>

    <style>
        /* Your existing CSS styles remain exactly the same */
        :root {
            --primary: #e91e63;
            --primary-dark: #c2185b;
            --primary-light: #f8bbd9;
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

        .sidebar a {
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 18px;
            border-radius: var(--radius);
            margin-bottom: 8px;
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

        /* 🌼 MAIN CONTENT */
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

        /* 📦 Card-like containers */
        .section-box {
            background: var(--surface);
            padding: 32px;
            margin-top: 30px;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow);
            border: 1px solid rgba(0, 0, 0, 0.03);
            position: relative;
            overflow: hidden;
        }

        .section-box::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, var(--primary), var(--accent));
        }

        .section-box h3 {
            color: var(--text-primary);
            font-weight: 700;
            margin-bottom: 20px;
            font-size: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            border-radius: var(--radius);
            overflow: hidden;
            box-shadow: var(--shadow);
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

        tr:nth-child(even) {
            background: rgba(233, 30, 99, 0.02);
        }

        tr:last-child td {
            border-bottom: none;
        }

        select,
        button,
        input[type="text"] {
            padding: 12px 18px;
            border-radius: var(--radius);
            font-size: 14px;
            transition: var(--transition);
            font-weight: 500;
            font-family: 'Poppins', sans-serif;
        }

        select,
        input[type="text"] {
            background: var(--background);
            border: 1px solid var(--border);
            color: var(--text-primary);
            min-width: 160px;
        }

        select:focus,
        input[type="text"]:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(233, 30, 99, 0.1);
        }

        button {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            border: none;
            color: white;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            height: 44px;
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(233, 30, 99, 0.3);
        }

        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            display: inline-block;
        }

        .status-paid {
            background: #e8f5e8;
            color: #2e7d32;
        }

        .status-archived {
            background: #fff3e0;
            color: #ef6c00;
        }

        .status-pending {
            background: #e3f2fd;
            color: #1565c0;
        }

        .search-result {
            margin-top: 16px;
            padding: 16px;
            background: rgba(76, 175, 80, 0.1);
            border-radius: var(--radius);
            border-left: 4px solid #4caf50;
            font-weight: 500;
        }

        .search-result[style*="color:red"] {
            background: rgba(244, 67, 54, 0.1);
            border-left: 4px solid #f44336;
            color: #d32f2f !important;
        }

        /* Notification */
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 16px 24px;
            border-radius: var(--radius);
            background: var(--surface);
            box-shadow: var(--shadow-lg);
            border-left: 4px solid var(--primary);
            transform: translateX(400px);
            transition: transform 0.3s ease;
            z-index: 1000;
            max-width: 400px;
        }

        .notification.show {
            transform: translateX(0);
        }

        .notification.success {
            border-left-color: #4caf50;
        }

        .notification.error {
            border-left-color: #f44336;
        }

        /* Loading spinner */
        .loading {
            display: inline-block;
            width: 16px;
            height: 16px;
            border: 2px solid #f3f3f3;
            border-top: 2px solid var(--primary);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        /* Form Styles */
        form {
            display: flex;
            align-items: end;
            gap: 16px;
            flex-wrap: wrap;
            margin-top: 15px;
        }

        form>div {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        form label {
            font-weight: 600;
            color: var(--text-secondary);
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

            form {
                flex-direction: column;
                align-items: stretch;
            }

            select,
            input[type="text"] {
                min-width: 100%;
            }
        }
    </style>
</head>

<body>

    <!-- 🌸 SIDEBAR -->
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

            <a href="{{ route('reports.interest') }}"
                class="{{ request()->routeIs('reports.interest') ? 'active-link' : '' }}">
                🌺 Interest
            </a>
        </div>
    </div>

    <!-- 🌼 MAIN CONTENT -->
    <div class="main">

        <div class="header">
            <h1>Seller Interest Earnings</h1>
        </div>

        <!-- 📅 FILTER CONTAINER -->
        <div class="section-box">
            <h3>📅 Filter Earnings by Date</h3>

            <form action="{{ route('reports.interest') }}" method="GET">
                <div>
                    <label>Month:</label>
                    <select name="month">
                        @for ($m = 1; $m <= 12; $m++)
                            <option value="{{ $m }}" {{ request('month') == $m ? 'selected' : '' }}>
                            {{ DateTime::createFromFormat('!m', $m)->format('F') }}
                            </option>
                            @endfor
                    </select>
                </div>

                <div>
                    <label>Year:</label>
                    <select name="year">
                        @for ($y = date('Y') - 2; $y <= date('Y'); $y++)
                            <option value="{{ $y }}" {{ request('year') == $y ? 'selected' : '' }}>
                            {{ $y }}
                            </option>
                            @endfor
                    </select>
                </div>

                <div>
                    <button type="submit">🔍 Filter</button>
                </div>
            </form>
        </div>

        <!-- 💰 SELLER EARNINGS TABLE -->
        <div class="section-box">
            <h3>💰 Seller Earnings Summary</h3>

            <table>
                <thead>
                    <tr>
                        <th>Seller ID</th>
                        <th>Total Sales</th>
                        <th>Seller Income</th>
                        <th>Platform Share ({{ $interestRate * 100 }}%)</th>

                    </tr>
                </thead>

                <tbody id="earnings-table">
                    @if(count($sellers) > 0)
                    @foreach ($sellers as $seller => $data)
                    <tr data-seller-id="{{ $seller }}">
                        <td>{{ $seller }}</td>
                        <td>₱{{ number_format($data['total_sales'], 2) }}</td>
                        <td>₱{{ number_format($data['seller_income'], 2) }}</td>
                        <td>₱{{ number_format($data['platform_income'], 2) }}</td>

                    </tr>
                    @endforeach
                    @else
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 40px; color: var(--text-muted); font-style: italic;">
                            No unpaid earnings found for the selected period.
                        </td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>

        <!-- 🔍 SELLER SEARCH -->
        <div class="section-box">
            <h3>🔍 Search Seller by ID</h3>

            <form action="{{ route('reports.interest') }}" method="GET">
                <div style="flex:1;">
                    <input type="text"
                        name="search_id"
                        placeholder="Enter Seller ID"
                        value="{{ request('search_id') }}">
                </div>

                <div>
                    <button type="submit">Search</button>
                </div>
            </form>

            @if ($searchedSeller)
            <p class="search-result"><strong>Seller Found:</strong> {{ $searchedSeller['name'] }}</p>
            @elseif (request('search_id'))
            <p class="search-result" style="color:red;">Seller not found.</p>
            @endif
        </div>

        <!-- 📋 SELLER LIST -->
        <div class="section-box">
            <h3>📋 List of All Sellers</h3>

            <table>
                <thead>
                    <tr>
                        <th>Seller ID</th>
                        <th>Seller Name</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($sellerList as $seller)
                    <tr>
                        <td>{{ $seller['id'] }}</td>
                        <td>{{ $seller['name'] }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>

    <!-- Notification -->
    <div class="notification" id="notification"></div>

    <script>
        // Firebase configuration
        const firebaseConfig = {
            apiKey: "AIzaSyCh6lGEvLE8YQ8YRwD4Tg30U8B3-Hzi3wI",
            authDomain: "petalynx-earnings.firebaseapp.com",
            projectId: "petalynx-earnings",
            storageBucket: "petalynx-earnings.firebasestorage.app",
            messagingSenderId: "752778319212",
            appId: "1:752778319212:web:0eab866d91c544d2338f49",
            measurementId: "G-HRV8F2SLG0"
        };

        // Initialize Firebase
        firebase.initializeApp(firebaseConfig);
        const db = firebase.firestore();

        // Collections
        const sellerEarningsRef = db.collection('sellerEarnings');

        // Initialize page
        document.addEventListener('DOMContentLoaded', function() {
            console.log('DOM loaded, initializing earnings...');
            initializeSellerEarnings();
        });

        // Initialize seller earnings records in Firebase
        async function initializeSellerEarnings() {
            try {
                console.log('Initializing seller earnings...');

                const sellers = document.querySelectorAll('#earnings-table tr[data-seller-id]');
                console.log('Found sellers in table:', sellers.length);

                for (const row of sellers) {
                    const sellerId = row.getAttribute('data-seller-id');

                    const totalSales = parseFloat(row.cells[1].textContent.replace('₱', '').replace(/,/g, ''));
                    const sellerIncome = parseFloat(row.cells[2].textContent.replace('₱', '').replace(/,/g, ''));
                    const platformIncome = parseFloat(row.cells[3].textContent.replace('₱', '').replace(/,/g, ''));

                    // Check if this seller already has an earnings record
                    const existingDoc = await sellerEarningsRef.doc(sellerId).get();

                    if (existingDoc.exists) {
                        // Update existing record with current values
                        await sellerEarningsRef.doc(sellerId).update({
                            totalSales: totalSales,
                            sellerIncome: sellerIncome,
                            platformIncome: platformIncome,
                            updatedAt: firebase.firestore.FieldValue.serverTimestamp()
                        });

                        console.log('Updated earnings record for seller:', sellerId);
                    } else {
                        // Create new earnings record
                        await sellerEarningsRef.doc(sellerId).set({
                            sellerId: sellerId,
                            totalSales: totalSales,
                            sellerIncome: sellerIncome,
                            platformIncome: platformIncome,
                            status: 'pending',
                            createdAt: firebase.firestore.FieldValue.serverTimestamp(),
                            updatedAt: firebase.firestore.FieldValue.serverTimestamp()
                        });

                        console.log('Created earnings record for seller:', sellerId);
                    }
                }
            } catch (error) {
                console.error('Error initializing seller earnings:', error);
            }
        }

        // Show notification
        function showNotification(message, type = 'success') {
            const notification = document.getElementById('notification');
            if (notification) {
                notification.textContent = message;
                notification.className = `notification ${type} show`;

                setTimeout(() => {
                    notification.classList.remove('show');
                }, 3000);
            }
        }
    </script>
</body>

</html>