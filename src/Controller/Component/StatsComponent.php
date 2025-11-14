<?php

declare(strict_types=1);

namespace App\Controller\Component;

use Cake\Controller\Component;
use Cake\ORM\Table;

class StatsComponent extends Component
{
    /**
     * Default configuration.
     *
     * @var array<string, mixed>
     */
    protected array $_defaultConfig = [];

    /**
     * Generate Earnings Overview
     *
     * @param string $month The month for which to generate earnings data.
     * @return void
     */
    public function generateEarningsOverview($month)
    {
        // Get the controller instance
        $controller = $this->getController();

        // Fetch the ProductsOrders table
        $productsOrdersTable = $controller->fetchTable('ProductsOrders');
        $monthsListBasedOnCurrentMonth = $this->generateMonthsListBasedOnCurrentMonth($month);
        $turnoverBasedOnThisMonth = $this->generateTurnoverBasedOnThisMonth($monthsListBasedOnCurrentMonth, $productsOrdersTable);
        $totalSalesBasedOnThisMonth = $this->generateTotalSalesBasedOnThisMonth($monthsListBasedOnCurrentMonth, $productsOrdersTable);
        return [
            'salesArray' => $totalSalesBasedOnThisMonth,
            'turnoverArray' => $turnoverBasedOnThisMonth,
        ];
    }

    function generateRevenueSources(): array
    {
        $controller = $this->getController();
        // Fetch the ProductsOrders table
        $productsOrdersTable = $controller->fetchTable('ProductsOrders');
        $revenueSources = $this->getRevenueSourcesOrderedByCategories($productsOrdersTable);

        return $revenueSources;
    }

    function generateBestSellingProducts($count): array
    {
        $controller = $this->getController();
        // Fetch the ProductsOrders table
        $productsOrdersTable = $controller->fetchTable('ProductsOrders');
        $bestSellingItems = [];

        $bestSellingItems = $productsOrdersTable->find()
            ->select([
                'product_id',
                'name' => 'Products.name',
                'quantity_sold' => 'SUM(ProductsOrders.quantity)'
            ])
            ->contain(['Products'])  // Assuming a relation exists between ProductsOrders and Products
            ->groupBy(['product_id'])
            ->orderBy(['quantity_sold' => 'DESC']) // Sort by highest quantity sold
            ->limit($count) // Get only the top 5 products
            ->toArray();

        return $bestSellingItems;
    }

    private function generateMonthsListBasedOnCurrentMonth($month): array
    {
        $firstMonthsArray = [];
        $secondMonthsArray = [];
        for ($i = 6; $i >= 1; $i--) {
            // Get the month for "this month - $i months"
            $firstMonthsArray[date('M', strtotime("-$i months"))] = '';
        }
        for ($i = 0; $i < 6; $i++) {
            // Get the month for "this month - $i months"
            $secondMonthsArray[date('M', strtotime("+$i months"))] = '';
        }
        $monthsArray = array_merge($firstMonthsArray, $secondMonthsArray);

        return $monthsArray;
    }

    private function generateTurnoverBasedOnThisMonth($monthsList, $productsOrdersTable): array
    {
        $turnoverArray = [];
        foreach ($monthsList as $month => $value) {
            $turnoverArray[$month] = $productsOrdersTable->getTotalSalesAndTurnover($month)['totalTurnOver'];
        }
        return $turnoverArray;
    }

    private function generateTotalSalesBasedOnThisMonth($monthsList, $productsOrdersTable): array
    {
        $totalSalesArray = [];
        foreach ($monthsList as $month => $value) {
            $totalSalesArray[$month] = $productsOrdersTable->getTotalSalesAndTurnover($month)['totalSales'];
        }
        return $totalSalesArray;
    }

    function getRevenueSourcesOrderedByCategories($productsOrdersTable): array
    {
        // Fetch the data with necessary joins
        $revenue = $productsOrdersTable->find('all')
            ->contain(['Products', 'Products.ProductCategories'])
            ->orderBy(['ProductCategories.category_name' => 'ASC'])
            ->toArray();

        // Initialize an array to store the results grouped by category
        $categoryProfits = [];

        // Loop through the orders and calculate profits by category
        foreach ($revenue as $order) {
            // Get the category name from the related ProductCategories table
            $categoryName = ($order->product->product_category) ? $order->product->product_category->category_name : 'Standard';

            // Calculate the profit for this order
            $totalPmp = $order->pmp * $order->quantity;  // Cost price (PMP)
            $opTurnOver = $order->ttc - $totalPmp;  // Profit (Turnover - cost)

            // Add the profit to the appropriate category
            if (!isset($categoryProfits[$categoryName])) {
                $categoryProfits[$categoryName] = [
                    'totalSales' => 0,
                    'totalTurnOver' => 0,
                ];
            }

            // Update the category totals
            $categoryProfits[$categoryName]['totalSales'] += $order->ttc;
            $categoryProfits[$categoryName]['totalTurnOver'] += $opTurnOver;
        }

        // Return the results sorted by category
        ksort($categoryProfits);

        return $categoryProfits;
    }

    public function getTotalSalesAndTurnover($productsOrdersTable, $month = null): array
    {
        $query = $productsOrdersTable->find();
        if (!empty($this->getController()->SelectedStoreId)) {
            $query->where(['store_id' => $this->getController()->SelectedStoreId]);
        }

        if ($month) {
            $monthNumber = date('m', strtotime($month));
            $query->where(['MONTH(ProductsOrders.created_at)' => $monthNumber]);
        }

        $ordersproducts = $query->toArray();

        $totalSales = 0;
        $totalTurnOver = 0;

        foreach ($ordersproducts as $ordersproduct) {
            $totalPmp = $ordersproduct->pmp * $ordersproduct->quantity;
            $opTurnOver = $ordersproduct->ttc - $totalPmp;
            $totalSales += $ordersproduct->ttc;
            $totalTurnOver += $opTurnOver;
        }

        return [
            'totalSales' => $totalSales,
            'totalTurnOver' => $totalTurnOver,
        ];
    }


    function getStockValue($productsTable)
    {
        $stockValue = [
            'totalPrices' => 0,
            'totalQuantities' => 0,
        ];

        // Prevent processing if no store selected or no user
        if (empty($this->getController()->SelectedStoreId) && !empty($this->getController()->AuthenticatedUserid)) {
            return $stockValue;
        }

        // Fetch only needed columns
        $productsQuery = $productsTable
            ->find('all')
            ->select(['quantity', 'last_buy_price', 'pmp', 'price']);

        // Filter by selected store if exists
        if (!empty($this->getController()->SelectedStoreId)) {
            $productsQuery->where(['store_id' => $this->getController()->SelectedStoreId]);
        }

        $products = $productsQuery->toArray();

        foreach ($products as $product) {
            $quantity = floatval($product->quantity);

            // Choose the correct price:
            // 1️⃣ pmp if available
            // 2️⃣ last_buy_price if available
            // 3️⃣ price if both are null
            $unitPrice = null;

            if (!empty($product->pmp)) {
                $unitPrice = floatval($product->pmp);
            } elseif (!empty($product->last_buy_price)) {
                $unitPrice = floatval($product->last_buy_price);
            } elseif (!empty($product->price)) {
                $unitPrice = floatval($product->price);
            } else {
                $unitPrice = 0;
            }

            // Add to totals
            $stockValue['totalPrices'] += $quantity * $unitPrice;
            $stockValue['totalQuantities'] += $quantity;
        }

        return $stockValue;
    }


    function getLastOrders($productsTable, $count = 5): array
    {
        $lastOrdersQuery = $productsTable->find('all')->limit($count)->orderBy(['order_date' => 'DESC']);
        if (!empty($this->getController()->SelectedStoreId)) {
            $lastOrdersQuery->where(['store_id' => $this->getController()->SelectedStoreId]);
        }
        return $lastOrdersQuery->toArray();
    }
}
