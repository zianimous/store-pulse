<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800"><?= __('Dashboard') ?></h1>
    <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
        <i class="fas fa-download fa-sm text-white-50"></i> <?= __('Generate Report') ?>
    </a>
</div>


<!-- Content Row -->
<div class="row">

    <!-- Total Inventory Value Card -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center d-flex justify-content-between">
                    <div class="col flex-grow-1">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            <?= __('Total Inventory Value') ?>
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800 text-nowrap">
                            <?= $this->Number->currency($stockValue['totalPrices'], 'DZD', ['locale' => 'fr_FR']) ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Products in Stock Card -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center d-flex justify-content-between">
                    <div class="col flex-grow-1">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            <?= __('Total Products in Stock') ?>
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800 text-nowrap">
                            <?= $this->Number->format($stockValue['totalQuantities'], ['locale' => 'fr_FR']) ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-boxes fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Sales Card -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center d-flex justify-content-between">
                    <div class="col flex-grow-1">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                            <?= __('Total Sales') ?>
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800 text-nowrap">
                            <?= $this->Number->currency($totalSales['totalSales'], 'DZD', ['locale' => 'fr_FR']) ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Profit Margins Card -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center d-flex justify-content-between">
                    <div class="col flex-grow-1">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            <?= __('Profit Margins') ?>
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800 text-nowrap">
                            <?= $this->Number->currency($totalSales['totalTurnOver'], 'DZD', ['locale' => 'fr_FR']) ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-chart-line fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>


<!-- Content Row -->

<div class="row">

    <!-- Area Chart -->
    <div class="col-xl-8 col-lg-7">
        <div class="card shadow mb-4">
            <!-- Card Header - Dropdown -->
            <div
                class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary"><?= __('Earnings Overview') ?></h6>
                <div class="dropdown no-arrow">
                    <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink"
                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in"
                        aria-labelledby="dropdownMenuLink">
                        <div class="dropdown-header">Dropdown Header:</div>
                        <a class="dropdown-item" href="#">Action</a>
                        <a class="dropdown-item" href="#">Another action</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="#">Something else here</a>
                    </div>
                </div>
            </div>
            <!-- Card Body -->
            <div class="card-body">
                <div class="chart-area">
                    <canvas id="earningsChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Pie Chart -->
    <div class="col-xl-4 col-lg-5">
        <div class="card shadow mb-4">
            <!-- Card Header - Dropdown -->
            <div
                class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary"><?= __('Revenue Sources') ?></h6>
                <div class="dropdown no-arrow">
                    <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink"
                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in"
                        aria-labelledby="dropdownMenuLink">
                        <div class="dropdown-header">Dropdown Header:</div>
                        <a class="dropdown-item" href="#">Action</a>
                        <a class="dropdown-item" href="#">Another action</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="#">Something else here</a>
                    </div>
                </div>
            </div>
            <!-- Card Body -->
            <div class="card-body">
                <div class="chart-pie pt-4 pb-2">
                    <canvas id="circleChart"></canvas>
                </div>
                <br>
            </div>
        </div>
    </div>
</div>

<!-- Content Row -->
<div class="row">

    <!-- Content Column -->
    <div class="col-lg-6 mb-4">

        <!-- Project Card Example -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary"><?= __('Best Selling Items') ?></h6>
            </div>
            <div class="card-body">
                <?php foreach ($bestSellingItems as $item) : ?>
                    <?php
                    $percentage = ($item['quantity_sold'] / $totalSold) * 100;
                    $progressClass = $percentage >= 80 ? 'bg-success'
                        : ($percentage >= 60 ? 'bg-info'
                            : ($percentage >= 40 ? 'bg-warning' : 'bg-danger'));
                    ?>
                    <h4 class="small font-weight-bold"><?= h($item['name']) ?>
                        <span class="float-right"><?= $item['quantity_sold'] ?> <?= __('Sold') ?></span>
                    </h4>
                    <div class="progress mb-4">
                        <div class="progress-bar <?= $progressClass ?>" role="progressbar"
                            style="width: <?= $percentage ?>%"
                            aria-valuenow="<?= $percentage ?>" aria-valuemin="0" aria-valuemax="100">
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>


    </div>
    <div class="col-lg-6 mb-4">

        <!-- Recent Orders Card Example -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary"><?= __('Recent Orders') ?></h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th><?= __('Order Reference') ?></th>
                                <th><?= __('Total') ?></th>
                                <th><?= __('Date') ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($lastOrders as $order) { ?>
                                <tr>
                                    <td><a href="<?= $this->Url->build(['controller' => 'Orders', 'action' => 'View', $order->id]) ?>"><?= __('Order') ?> #<?= $order->id ?></a></td>
                                    <td><?= $this->Number->currency($order->total_ttc, 'DZD', ['locale' => 'fr_FR']) ?></td>
                                    <td><?= $order->order_date ?></td>
                                </tr>
                            <?php } ?>
                            <!-- Add more rows as needed -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

</div>
<?php foreach ($earningsData['salesArray'] as $month => $value) {
    $earningsData['newSalesArray'][__($month)] = $value;
} ?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Pass the PHP arrays into JavaScript
    var earningsData = <?php echo json_encode($earningsData); ?>;

    // Extract sales and turnover arrays from earningsData
    var salesArray = earningsData.newSalesArray;
    var turnoverArray = earningsData.turnoverArray;

    var ctx = document.getElementById('earningsChart').getContext('2d');
    var earningsChart = new Chart(ctx, {
        type: 'line', // Line chart
        data: {
            labels: Object.keys(salesArray), // Get the month labels (keys from salesArray)
            datasets: [{
                    label: '<?= __('Sales') ?>', // Sales data label
                    data: Object.values(salesArray), // Sales data (values from salesArray)
                    borderColor: 'rgba(28, 200, 138, 1)', // Line color for sales
                    backgroundColor: 'rgba(28, 200, 138, 0.2)', // Background color for the sales line
                    fill: true, // Fill the area below the line
                    tension: 0.1
                },
                {
                    label: '<?= __('Profit') ?>', // Turnover data label
                    data: Object.values(turnoverArray), // Turnover data (values from turnoverArray)
                    borderColor: 'rgb(235, 54, 235)', // Line color for turnover
                    backgroundColor: 'rgba(54, 162, 235, 0.2)', // Background color for the turnover line
                    fill: true, // Fill the area below the line
                    tension: 0.1
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return value.toLocaleString(); // Format the numbers with commas
                        }
                    }
                }
            },
            plugins: {
                tooltip: {
                    callbacks: {
                        label: function(tooltipItem) {
                            return tooltipItem.dataset.label + ': ' + tooltipItem.raw.toLocaleString(); // Format tooltip
                        }
                    }
                }
            }
        }
    });
</script>

<script>
    // Example revenueSources data from CakePHP
    var revenueSources = <?= json_encode($revenueSources); ?>;

    // Get the total sales data from revenueSources
    var labels = Object.keys(revenueSources); // Extract the category names
    var data = Object.values(revenueSources).map(function(category) {
        return category.totalTurnOver; // Extract the turnover (profit) for each category
    });

    var colors = ['#4e73df', '#1cc88a', '#36b9cc']; // You can adjust the colors as needed
    var hoverColors = ['#2e59d9', '#17a673', '#2c9faf']; // Adjust hover colors

    // Pie Chart Example
    var ctx = document.getElementById("circleChart");
    var circleChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: labels, // Use the category names as labels
            datasets: [{
                data: data, // Use the turnover data for the chart
                backgroundColor: colors,
                hoverBackgroundColor: hoverColors,
                hoverBorderColor: "rgba(234, 236, 244, 1)",
            }],
        },
        options: {
            maintainAspectRatio: false,
            tooltips: {
                backgroundColor: "rgb(255,255,255)",
                bodyFontColor: "#858796",
                borderColor: '#dddfeb',
                borderWidth: 1,
                xPadding: 15,
                yPadding: 15,
                displayColors: false,
                caretPadding: 10,
            },
            legend: {
                display: false
            },
            cutoutPercentage: 80,
        },
    });
</script>