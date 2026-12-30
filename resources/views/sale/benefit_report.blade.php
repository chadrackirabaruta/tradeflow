<!DOCTYPE html>
<html lang="en">

@include('theme.head')

<body>
    @include('theme.header')
    <!-- ======= Sidebar ======= -->
    @include('theme.sidebar')
    <!-- End Sidebar-->
    <head>
        <!-- Other head content -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    </head>
    
    <main id="main" class="main">
        <div class="pagetitle">
            <h1 style="font-family: 'Roboto', sans-serif; margin-left: 80px;">SALES BENEFIT REPORT</h1>
            @php
                $start_date = isset($period->start_date) ? $period->start_date : null;
                $end_date = isset($period->end_date) ? $period->end_date : null;
            @endphp
            @if(!empty($start_date) && !empty($end_date))
            @php
                $startDate = new \DateTime($start_date);
                $endDate = new \DateTime($end_date);
            @endphp
            <nav>
                <ol class="breadcrumb">
                <li class="breadcrumb-item">From</li>
                <li class="breadcrumb-item active">{{ $startDate->format('d/m/Y H:i') }}</li>
                <li class="breadcrumb-item">To</li>
                <li class="breadcrumb-item active">{{ $endDate->format('d/m/Y H:i') }}</li>
                </ol>
            </nav>
            @endif
                
        </div>
 
    <!-- End Page Title -->

      @include('theme.success')
        <div class="container">
            <div class="card">
                
                <div class="card-body"> 
                    <div class="card-title">
                    </div>
                
                    <div style="overflow-x: auto;">
                        <table id="products-table" class="DataTable" style="width: 100%;">
                            <div style="display: flex; align-items: center; gap: 20px;">
                                <form action="{{ route('benefit_report_by_date') }}" method="POST">
                                    @csrf
                                    <input type="datetime-local" name="start_date" value="{{ old('start_date', $start_date) }}" style="height:40px; margin-right:20px;width:500px;">
                                    <input type="datetime-local" name="end_date" value="{{ old('end_date', $end_date) }}" style="height:40px;width:500px">
                                    <button type="submit" class="btn btn-outline-success" style="width:150px;height:40px; margin-left:30px;">
                                        Filter
                                    </button>
                                </form>

                                @if(!empty($start_date) && !empty($end_date))
                                <form action="{{ route('sales.generate_report') }}" method="POST" target="_blank">
                                    @csrf
                                    <input type="hidden" name="start_date" value="{{ $start_date }}">
                                    <input type="hidden" name="end_date" value="{{ $end_date }}">
                                    <button type="submit" class="btn btn-primary" style="width: 150px;height:40px">
                                        <i class="fas fa-print fa-2x" style="margin-right: 8px;"></i></button>
                                </form>
                                @endif
                            </div>
                          
                            <thead>
                                <tr>  
                                    <th>Image</th>
                                    <th>Name</th>
                                    <th>Category</th>
                                    <th>Frequency</th>
                                    <th>Quantity</th>
                                    <th style="text-align: right;">Purchase Amount</th>
                                    <th style="text-align: right;">Sales Amount</th>
                                    <th style="text-align: right;">Benefit</th>
                                    <td></td>
                                </tr>
                            </thead>
                            <tbody>
                              @php 
                                    $all_total = 0; 
                                    $purchase_total = 0;
                                    $benefit_total = 0;
                              @endphp
                              @if($sale)
                                @foreach($sale as $sale_product)
                                    <tr> 
                                        @if (!empty($sale_product->product->image))
                                            <td><img src="{{ asset('product_images/'.$sale_product->product->image) }}" style="height: 50px;"></td>
                                        @else
                                            <td><img src="{{ asset('gder_img/default_icon.png') }}" style="height: 50px;"></td>
                                        @endif
                                        
                                        <td>{{ $sale_product->product?$sale_product->product->name:'' }}</td>
                                        <td>{{ $sale_product->product->category?$sale_product->product->category->name:'' }} </td>
                                        <td style="text-align: right;">{{ $sale_product->frequency }}</td>
                                        <td style="text-align: right;">{{ $sale_product->quantity.' '}} {{ $sale_product->product->weight!='single'?$sale_product->product->weight:'' }}</td>
                                        <td style="text-align: right;">{{ number_format($sale_product->purchase_amount, 1) }}</td>
                                        <td style="text-align: right;">{{ number_format($sale_product->amount, 1)  }}</td>
                                       
                                        <td style="text-align: right;">{{ number_format($sale_product->amount - $sale_product->purchase_amount, 1)}}</td>
                                    </tr>
                                    @php  
                                        $all_total += $sale_product->amount;
                                        $purchase_total += $sale_product->purchase_amount;
                                        $benefit_total += ($sale_product->amount - $sale_product->purchase_amount);
                                    @endphp
                                @endforeach
                              @endif
                                <tfoot> 
                                    <td></td> <td></td>  <td></td><td></td>
                                    <td>TOTAL</td>
                                    <td style="text-align: right;"> {{ number_format($all_total, 1) }}<br>Rwf</td>
                                    <td style="text-align: right;"> {{ number_format($purchase_total, 1)  }}<br>Rwf</td>
                                    <td style="text-align: right;"> {{ number_format($benefit_total, 1)  }}<br>Rwf</td>
                                    <td></td>
                                </tfoot>
                            </tbody>
                        </table>
               
                    </div>
                </div>
            </div>
        </div>

    </main><!-- End #main -->

    <!-- ======= Footer ======= -->
    @include('theme.footer')

</body>

</html>
