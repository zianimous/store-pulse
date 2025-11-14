<?php
declare(strict_types=1);

namespace App\Controller;

use App\Controller\Component\StatsComponent;

/**
 * Dashboard Controller
 *
 */
class DashboardController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $productsTable = $this->fetchTable('Products');
        $productsOrdersTable = $this->fetchTable('ProductsOrders');
        $ordersTable = $this->fetchTable('Orders');
        $stockValue = $this->Stats->getStockValue($productsTable);
        $totalSales = $this->Stats->getTotalSalesAndTurnover($productsOrdersTable);
        $earningsData = $this->Stats->generateEarningsOverview(date('M'));
        $revenueSources = $this->Stats->generateRevenueSources();
        $lastOrders = $this->Stats->getLastOrders($ordersTable, 5);
        $revenueSourcesColors = $this->generateRandomColors(count($revenueSources));
        $bestSellingItems = $this->Stats->generateBestSellingProducts(5);
        
        $totalSold = array_sum(array_column($bestSellingItems, 'quantity_sold'));
        $this->set(compact('bestSellingItems', 'totalSold'));
        $this->set(compact('stockValue', 'totalSales', 'earningsData', 'revenueSources', 'revenueSourcesColors', 'lastOrders'));
    }

    function generateRandomColors($count) {
        $colors = [];
        for ($i = 0; $i < $count; $i++) {
            $colors[] = sprintf('#%06X', mt_rand(0, 0xFFFFFF)); // Random hex color
        }
        return $colors;
    }
    

}
