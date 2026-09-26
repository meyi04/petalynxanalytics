<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Log; // Add this line

class ReportsController extends Controller
{
    /* -------------------------------------------
     * 🔹 DASHBOARD (FILTERED BY MONTH)
     * ------------------------------------------- */
    public function index(Request $request)
    {
        $projectId = env('FIREBASE_PROJECT_ID');
        $collection = 'orders';

        $url = "    ";
        $response = Http::get($url);
        $data = $response->json();

        $month = $request->get('month', now()->format('m'));
        $year  = $request->get('year', now()->format('Y'));

        $orders = [];
        $totalSales = 0;
        $totalOrders = 0;
        $cancelledOrders = 0;
        $pendingOrders = 0;
        $deliveredOrders = 0;

        if (isset($data['documents'])) {
            foreach ($data['documents'] as $doc) {

                $fields = $doc['fields'] ?? [];
                $createdAt = $fields['createdAt']['stringValue'] ?? null;
                if (!$createdAt) continue;

                // FIXED TIMESTAMP CLEANING (keep Z)
                $cleanDate = preg_replace('/\.\d+Z$/', 'Z', $createdAt);

                $orderDate = date('Y-m', strtotime($cleanDate));
                $filterDate = "$year-" . str_pad($month, 2, '0', STR_PAD_LEFT);

                if ($orderDate !== $filterDate) continue;

                $status = $fields['status']['stringValue'] ?? 'Unknown';
                $total  = $fields['total']['doubleValue']
                    ?? ($fields['total']['integerValue'] ?? 0);

                $orders[] = [
                    'id'        => basename($doc['name']),
                    'status'    => $status,
                    'total'     => (float) $total,
                    'createdAt' => $createdAt,
                ];

                $totalOrders++;

                if ($status === 'Cancelled') $cancelledOrders++;
                if ($status === 'Pending')   $pendingOrders++;

                // FIXED: Count delivered once
                if ($status === 'Delivered') {
                    $deliveredOrders++;
                    $totalSales += $total;
                }
            }
        }

        return view('reports.dashboard', compact(
            'orders',
            'totalSales',
            'totalOrders',
            'cancelledOrders',
            'pendingOrders',
            'deliveredOrders',
            'month',
            'year'
        ));
    }


    /* -------------------------------------------
     * 🔹 PDF DOWNLOAD
     * ------------------------------------------- */
    public function downloadPDF(Request $request)
    {
        $projectId = env('FIREBASE_PROJECT_ID');
        $collection = 'orders';
        $url = "https://firestore.googleapis.com/v1/projects/$projectId/databases/(default)/documents/$collection";

        $response = Http::get($url);
        $data = $response->json();

        $month = $request->get('month', now()->format('m'));
        $year  = $request->get('year', now()->format('Y'));

        $orders = [];
        $totalSales = 0;

        if (isset($data['documents'])) {
            foreach ($data['documents'] as $doc) {

                $fields = $doc['fields'] ?? [];
                $createdAt = $fields['createdAt']['stringValue'] ?? null;

                if (!$createdAt) continue;

                $orderDate = date('Y-m', strtotime($createdAt));
                $filterDate = "$year-" . str_pad($month, 2, '0', STR_PAD_LEFT);

                if ($orderDate !== $filterDate) continue;

                $status = $fields['status']['stringValue'] ?? 'Unknown';
                $total  = $fields['total']['doubleValue']
                    ?? ($fields['total']['integerValue'] ?? 0);

                $orders[] = [
                    'id'        => basename($doc['name']),
                    'status'    => $status,
                    'total'     => (float) $total,
                    'createdAt' => $createdAt
                ];

                if ($status === 'Delivered') {
                    $totalSales += $total;
                }
            }
        }

        $monthName   = date('F', mktime(0, 0, 0, $month, 1));
        $generatedAt = now()->format('F d, Y h:i A');

        $pdf = Pdf::loadView(
            'reports.pdf',
            compact('orders', 'totalSales', 'generatedAt', 'monthName', 'year')
        )->setPaper('a4', 'portrait');

        return $pdf->download("Petalynx_Report_{$monthName}_{$year}.pdf");
    }

    /* -------------------------------------------
     * 🔹 ORDERS PAGE
     * ------------------------------------------- */
    public function orders(Request $request)
    {
        $projectId = env('FIREBASE_PROJECT_ID');
        $collection = 'orders';

        $statusFilter = $request->input('status', 'All');

        $url = "https://firestore.googleapis.com/v1/projects/$projectId/databases/(default)/documents/$collection";
        $response = Http::get($url);
        $data = $response->json();

        $orders = [];
        $productCounts = [];

        if (isset($data['documents'])) {
            foreach ($data['documents'] as $doc) {

                $fields = $doc['fields'] ?? [];
                $status = $fields['status']['stringValue'] ?? "Unknown";

                if ($statusFilter !== "All" && $status !== $statusFilter) continue;

                $total = $fields['total']['doubleValue']
                    ?? ($fields['total']['integerValue'] ?? 0);

                $createdAt = $fields['createdAt']['stringValue'] ?? 'N/A';

                // Extract items
                $items = [];
                if (isset($fields['items']['arrayValue']['values'])) {
                    foreach ($fields['items']['arrayValue']['values'] as $item) {
                        $itemData = $item['mapValue']['fields'];

                        $name  = $itemData['name']['stringValue'] ?? 'Unknown';

                        $items[] = [
                            'name' => $name,
                        ];

                        if (!isset($productCounts[$name])) {
                            $productCounts[$name] = 0;
                        }
                        $productCounts[$name]++;
                    }
                }

                $orders[] = [
                    'id'        => basename($doc['name']),
                    'status'    => $status,
                    'total'     => $total,
                    'createdAt' => $createdAt,
                    'items'     => $items
                ];
            }
        }

        arsort($productCounts);
        $topProducts = array_slice($productCounts, 0, 5, true);

        $statusCounts = [
            'Shipped'   => collect($orders)->where('status', 'Shipped')->count(),
            'Pending'   => collect($orders)->where('status', 'Pending')->count(),
            'Delivered' => collect($orders)->where('status', 'Delivered')->count(),
            'Cancelled' => collect($orders)->where('status', 'Cancelled')->count(),
        ];

        return view('reports.orders', compact('orders', 'topProducts', 'statusCounts', 'statusFilter'));
    }

    /* -------------------------------------------
     * 🔹 GET ALL SELLERS FROM USER COLLECTION
     * ------------------------------------------- */
    private function getAllSellers()
    {
        $projectId = env('FIREBASE_PROJECT_ID');
        $collection = 'users';

        $url = "https://firestore.googleapis.com/v1/projects/$projectId/databases/(default)/documents/$collection";
        $response = Http::get($url);
        $data = $response->json();

        $sellers = [];

        if (isset($data['documents'])) {
            foreach ($data['documents'] as $doc) {

                $fields = $doc['fields'] ?? [];
                $role   = $fields['role']['stringValue'] ?? null;

                if ($role !== 'seller') continue;

                $sellers[] = [
                    'id'   => basename($doc['name']),
                    'name' => $fields['name']['stringValue'] ?? 'Unknown Seller'
                ];
            }
        }

        return $sellers;
    }
    /* -------------------------------------------
 * 🔹 SELLER INTEREST PAGE (All unpaid earnings)
 * ------------------------------------------- */
    public function sellerInterest(Request $request)
    {
        $projectId = env('FIREBASE_PROJECT_ID');

        /* -------------------------------------
     * 🔹 Fetch Sellers from Users Collection
     * ------------------------------------- */
        $usersUrl = "https://firestore.googleapis.com/v1/projects/$projectId/databases/(default)/documents/users";
        $usersResponse = Http::get($usersUrl);
        $usersData = $usersResponse->json();

        $sellerList = [];
        $searchedSeller = null;
        $searchId = $request->get('search_id');

        if (isset($usersData['documents'])) {
            foreach ($usersData['documents'] as $doc) {
                $fields = $doc['fields'] ?? [];
                $role = $fields['role']['stringValue'] ?? '';

                if (strtolower($role) === 'seller') {
                    $sellerId = basename($doc['name']);
                    $sellerName = $fields['name']['stringValue'] ?? 'Unknown';

                    $sellerList[] = [
                        'id' => $sellerId,
                        'name' => $sellerName
                    ];

                    if ($searchId && $searchId === $sellerId) {
                        $searchedSeller = [
                            'id' => $sellerId,
                            'name' => $sellerName
                        ];
                    }
                }
            }
        }

        /* -------------------------------------
     * 🔹 Fetch ALL Archived Sellers
     * ------------------------------------- */
        $archivedSellers = [];
        try {
            $archivedUrl = "https://firestore.googleapis.com/v1/projects/$projectId/databases/(default)/documents/archivedEarnings";
            $archivedResponse = Http::get($archivedUrl);
            $archivedData = $archivedResponse->json();

            if (isset($archivedData['documents'])) {
                foreach ($archivedData['documents'] as $doc) {
                    $fields = $doc['fields'] ?? [];
                    $sellerId = $fields['sellerId']['stringValue'] ?? null;
                    if ($sellerId) {
                        $archivedSellers[$sellerId] = true;
                    }
                }
            }
        } catch (\Exception $e) {
            // If archivedEarnings collection doesn't exist yet, that's fine
            Log::info('archivedEarnings collection not found or empty');
        }

        /* -------------------------------------
     * 🔹 Fetch ALL Delivered Orders
     * ------------------------------------- */
        $ordersUrl = "https://firestore.googleapis.com/v1/projects/$projectId/databases/(default)/documents/orders";
        $ordersResponse = Http::get($ordersUrl);
        $ordersData = $ordersResponse->json();

        $sellers = [];
        $interestRate = 0.10; // 10%

        if (isset($ordersData['documents'])) {
            foreach ($ordersData['documents'] as $doc) {
                $fields = $doc['fields'] ?? [];

                $status = $fields['status']['stringValue'] ?? 'Pending';
                if ($status !== 'Delivered') continue;

                $total = $fields['total']['doubleValue']
                    ?? ($fields['total']['integerValue'] ?? 0);

                // Get seller ID from the order
                $sellerId = $fields['sellerId']['stringValue'] ?? null;

                // If sellerId is not at order level, get from first item
                if (!$sellerId && isset($fields['items']['arrayValue']['values'][0])) {
                    $firstItem = $fields['items']['arrayValue']['values'][0]['mapValue']['fields'] ?? [];
                    $sellerId = $firstItem['sellerId']['stringValue'] ?? null;
                }

                if (!$sellerId) continue;

                // 🔥 CRITICAL FIX: Skip if seller is archived
                if (isset($archivedSellers[$sellerId])) {
                    continue; // This seller is archived, skip them
                }

                if (!isset($sellers[$sellerId])) {
                    $sellers[$sellerId] = [
                        'total_sales' => 0,
                        'seller_income' => 0,
                        'platform_income' => 0,
                        'name' => 'Unknown Seller'
                    ];
                }

                $sellers[$sellerId]['total_sales'] += $total;
                $sellers[$sellerId]['seller_income'] += ($total * (1 - $interestRate));
                $sellers[$sellerId]['platform_income'] += ($total * $interestRate);
            }
        }

        // Add seller names to the results
        foreach ($sellers as $sellerId => &$sellerData) {
            foreach ($sellerList as $seller) {
                if ($seller['id'] === $sellerId) {
                    $sellerData['name'] = $seller['name'];
                    break;
                }
            }
        }

        return view('reports.interest', compact(
            'sellers',
            'interestRate',
            'sellerList',
            'searchedSeller'
        ));
    }
}
