<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales Statistics</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
   <h1 style="font-family: 'Roboto', sans-serif; margin-left: 35px;">Sales Statistics</h1>
    <canvas id="salesChart" width="100" height="35"></canvas>

    <script type="text/javascript">
        // Getting data from the Laravel controller
        var salesData = @json($salesData);
        var customersData = @json($customersData);
        var revenuData = @json($revenuData);

        // Create gradient for the lines
        var ctx = document.getElementById('salesChart').getContext('3d');
        var gradientSales = ctx.createLinearGradient(0, 0, 0, 400);
        gradientSales.addColorStop(0, 'rgba(75, 192, 192, 0.2)');
        gradientSales.addColorStop(1, 'rgba(75, 192, 192, 0)');

        var gradientRevenue = ctx.createLinearGradient(0, 0, 0, 400);
        gradientRevenue.addColorStop(0, 'rgba(153, 102, 255, 0.2)');
        gradientRevenue.addColorStop(1, 'rgba(153, 102, 255, 0)');

        var gradientCustomers = ctx.createLinearGradient(0, 0, 0, 400);
        gradientCustomers.addColorStop(0, 'rgba(255, 159, 64, 0.2)');
        gradientCustomers.addColorStop(1, 'rgba(255, 159, 64, 0)');

        var salesChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: salesData.labels,
                datasets: [
                    {
                        label: 'Sales',
                        data: salesData.data,
                        borderColor: 'rgba(75, 192, 192, 1)',
                        backgroundColor: gradientSales,
                        fill: true,
                        tension: 0.4, // Adds smooth curves to the lines
                        pointBackgroundColor: 'rgba(75, 192, 192, 1)',
                        pointBorderColor: '#fff',
                        pointHoverBackgroundColor: '#fff',
                        pointHoverBorderColor: 'rgba(75, 192, 192, 1)'
                    },
                    {
                        label: 'Revenue',
                        data: revenuData.data,
                        borderColor: 'rgba(153, 102, 255, 1)',
                        backgroundColor: gradientRevenue,
                        fill: true,
                        tension: 0.4, // Adds smooth curves to the lines
                        pointBackgroundColor: 'rgba(153, 102, 255, 1)',
                        pointBorderColor: '#fff',
                        pointHoverBackgroundColor: '#fff',
                        pointHoverBorderColor: 'rgba(153, 102, 255, 1)'
                    },
                    {
                        label: 'Customers',
                        data: customersData.data,
                        borderColor: 'rgba(255, 159, 64, 1)',
                        backgroundColor: gradientCustomers,
                        fill: true,
                        tension: 0.4, // Adds smooth curves to the lines
                        pointBackgroundColor: 'rgba(255, 159, 64, 1)',
                        pointBorderColor: '#fff',
                        pointHoverBackgroundColor: '#fff',
                        pointHoverBorderColor: 'rgba(255, 159, 64, 1)'
                    }
                ]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(200, 200, 200, 0.2)'
                        },
                        title: {
                            display: true,
                            text: 'Values',
                            font: {
                                size: 14
                            }
                        }
                    },
                    x: {
                        grid: {
                            color: 'rgba(200, 200, 200, 0.2)'
                        },
                        title: {
                            display: true,
                            text: 'Months',
                            font: {
                                size: 14
                            }
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                        labels: {
                            font: {
                                size: 14
                            }
                        }
                    },
                    tooltip: {
                        enabled: true,
                        backgroundColor: 'rgba(0, 0, 0, 0.7)',
                        titleFont: {
                            size: 14
                        },
                        bodyFont: {
                            size: 12
                        },
                        callbacks: {
                            label: function(context) {
                                return context.dataset.label + ': ' + context.raw;
                            }
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>
