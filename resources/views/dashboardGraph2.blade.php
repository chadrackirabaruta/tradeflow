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
    <canvas id="salesChart" width="100" height="30"></canvas>

    <script type="text/javascript">
        // Getting data from the Laravel controller
        var salesData = @json($salesData);
        var customersData = @json($customersData);
        var revenuData = @json($revenuData);

        // Setting up Chart.js
        var ctx = document.getElementById('salesChart').getContext('2d');
        var salesChart = new Chart(ctx, {
            type: 'bar', // You can change this to 'line', 'bar', 'pie', etc.
            data: {
                labels: salesData.labels,
                datasets: [
                    {
                        label: 'Sales',
                        data: salesData.data,
                        backgroundColor: 'rgba(75, 192, 192, 0.2)',
                        borderColor: 'rgba(75, 192, 192, 1)',
                        borderWidth: 1
                    },
                    {
                        label: 'Revenue',
                        data: revenuData.data,
                        backgroundColor: 'rgba(153, 102, 255, 0.2)',
                        borderColor: 'rgba(153, 102, 255, 1)',
                        borderWidth: 1
                    },
                    {
                        label: 'Customers',
                        data: customersData.data,
                        backgroundColor: 'rgba(255, 159, 64, 0.2)',
                        borderColor: 'rgba(255, 159, 64, 1)',
                        borderWidth: 1
                    }
                ]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
</body>
</html>
