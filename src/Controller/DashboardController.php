<?php
declare(strict_types=1);

namespace App\Controller;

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
        $stockValue = $productsTable->getStockValue();
        $totalSales = $productsOrdersTable->getTotalSalesAndTurnover();
        $this->set(compact('stockValue', 'totalSales'));
    }

}
