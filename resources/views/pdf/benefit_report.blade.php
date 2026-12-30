<!DOCTYPE html>
<html>
<head>
    <style>
        /* Add your CSS styling here */
        body {
            font-family: Arial, sans-serif;
            color: #333;
        }
        header {
            text-align: center;
            margin-bottom: 20px;
        }
           .header img {
            max-height: 100px;
        }
        header img {
            width: 100px;
           
            margin-bottom: 10px;
        }
        
        h1 {
            font-size: 24px;
            margin-bottom: 10px;
        }
        p {
            font-size: 16px;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f8f8f8;
            font-weight: bold;
        }
        .total-row {
            font-weight: bold;
            background-color: #f8f8f8;
        }
    </style>
</head>
<body>
    <header>
        <img src="{{ public_path('assets/img/logo.png') }}" alt="Company Logo">
        <h1>Benefit Report</h1>
        <p>Period: {{ $period->start_date }} to {{ $period->end_date }}</p>
    </header>
    
    <h2>Sales Report</h2>
    <table>
        <thead>
            <tr>
                
                <th>Product Name</th>
                <th>Category</th>
                <th>Quantity</th>
                <th>Purchase Amount</th>
                <th>Sales Amount</th>
               
                <th>Benefit</th>
            </tr>
        </thead>
        <tbody>
            @php
                $totalSalesAmount = 0;
                $totalPurchaseAmount = 0;
                $totalBenefit = 0;
            @endphp
            @foreach ($sale as $item)
                @php
                    $totalSalesAmount += $item->amount;
                    $totalPurchaseAmount += $item->purchase_amount ?? 0;
                    $totalBenefit += $item->benefit ?? 0;
                @endphp
                <tr>
                    <td>{{ $item->product_name }}</td>
                    <td>{{ $item->category }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>{{ number_format($item->purchase_amount ?? 0, 2) }}</td>
                    <td>{{ number_format($item->amount, 2) }}</td>
                 
                    <td>{{ number_format($item->benefit ?? 0, 2) }}</td>
                </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="3" style="text-align: right;">Total</td>
                <td>{{ number_format($totalPurchaseAmount, 2) }}</td>
                <td>{{ number_format($totalSalesAmount, 2) }}</td>
                
                <td>{{ number_format($totalBenefit, 2) }}</td>
            </tr>
        </tbody>
    </table>
</body>
</html>
