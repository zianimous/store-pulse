
    // Example revenueSources data from CakePHP
    var revenueSources = <?= json_encode($revenueSources); ?>;

    // Get the total sales data from revenueSources
    var labels = Object.keys(revenueSources);  // Extract the category names
    var data = Object.values(revenueSources).map(function(category) {
        return category.totalTurnOver;  // Extract the turnover (profit) for each category
    });

    var colors = ['#4e73df', '#1cc88a', '#36b9cc'];  // You can adjust the colors as needed
    var hoverColors = ['#2e59d9', '#17a673', '#2c9faf'];  // Adjust hover colors

    // Pie Chart Example
    var ctx = document.getElementById("myPieChart");
    var myPieChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: labels,  // Use the category names as labels
            datasets: [{
                data: data,  // Use the turnover data for the chart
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

