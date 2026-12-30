<!DOCTYPE html>
<html>
<head>
    <title>Sale Bill</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            color: #333;
        }
        .container {
            width: 80%;
            margin: auto;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .header img {
            max-height: 100px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
        }
        .header p {
            margin: 5px 0;
            font-size: 14px;
            color: #555;
        }
        .company-info, .customer-info {
            margin-bottom: 20px;
        }
        .company-info h2, .customer-info h2 {
            margin-bottom: 10px;
            font-size: 18px;
            border-bottom: 2px solid #333;
            padding-bottom: 5px;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .table th, .table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        .table th {
            background-color: #f4f4f4;
            font-weight: bold;
        }
        .total {
            text-align: right;
            font-size: 18px;
            font-weight: bold;
        }
        .total p {
            margin: 0;
        }
        header {
            text-align: center;
            margin-bottom: 20px;
        }
        header img {
            width: 150px;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

    <header>
        <div class="header">
            <img src="{{ public_path('assets/img/logo.png') }}" alt="Company Logo">
            <h1 style="margin-top: 40px;font-size:30px">Sales Invoice</h1>
            <p>Date: {{ $sale->date->format('M d, Y h:i A') }}</p>
        </div>
    </header>
    <div class="container">
        <div class="company-info">
            <h2>Company Information</h2>
            <p><strong>Company Name:</strong> TradeFlow </p>



            <p><strong>Created By:</strong> @if($sale->user) {{ $sale->user->name }} @endif</p>
        </div>

        <div class="customer-info">
            <h2>Customer Information</h2>
            <p><strong>Name:</strong> {{ $sale->customer ? $sale->customer->first_name . ' ' . $sale->customer->last_name : 'N/A' }}</p>

        </div>

        <div class="sale-details">
            <h2>Sale Details</h2>
            <table class="table">
                <thead>
                    <tr>
                        <th>Product Name</th>
                        <th>Quantity</th>
                        <th>Unit Price</th>
                        <th>Discount</th>
                        <th>Tax</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $subtotal = 0;
                        $totalDiscount = 0;
                        $totalTax = 0;
                    @endphp
                    @foreach($sale->sale_products as $sale_product)
                        @php
                            $amount = $sale_product->quantity * $sale_product->unit_price;
                            $discount = $sale_product->discount;
                            $tax = $sale_product->tax;
                            $totalAmount = ($amount - $discount) + $tax;
                            $subtotal += $amount;
                            $totalDiscount += $discount;
                            $totalTax += $tax;
                        @endphp
                        <tr>
                            <td>{{ $sale_product->product ? $sale_product->product->name : 'N/A' }}</td>
                            <td>{{ $sale_product->quantity }}</td>
                            <td>{{ number_format($sale_product->unit_price, 2) }} Rwf</td>
                            <td>{{ number_format($discount, 2) }} Rwf</td>
                            <td>{{ number_format($tax, 2) }} Rwf</td>
                            <td>{{ number_format($totalAmount, 2) }} Rwf</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="total">
            <p><strong>Subtotal:</strong> {{ number_format($subtotal, 2) }} Rwf</p>
            <p><strong>Total Discount:</strong> {{ number_format($totalDiscount, 2) }} Rwf</p>
            <p><strong>Total Tax:</strong> {{ number_format($totalTax, 2) }} Rwf</p>
            <p><strong>Total Amount:</strong> {{ number_format($subtotal + $totalTax - $totalDiscount, 2) }} Rwf</p>
        </div>
    </div>
</body>
</html>
