<div>
  <!DOCTYPE html>
  <html lang="en">

  @include('theme.head')

  <body>
      @include('theme.header')
      <!-- ======= Sidebar ======= -->
      @include('theme.sidebar')
      <!-- End Sidebar-->
        <main id="main" class="main">
            <div class="pagetitle">
               <h1 style="font-family: 'Roboto', sans-serif; margin-left: 35px;">PURCHASE TRENDING REPORT</h1>
                @if( !empty($period) AND !empty($period->start_date) AND !empty($period->end_date))
                @php
                    $startDate = new \DateTime($period->start_date);
                    $endDate = new \DateTime($period->end_date);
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
                        <h5 class="card-title">Products</h5>
                            
                        <table id="products-table" class="DataTable">
                            @if( isset($report_type) )
                                @php
                                    $start_date = isset($period->start_date)?$period->start_date:'empty';
                                    $end_date = isset($period->end_date)?$period->end_date:'empty';
                                @endphp
                                <div style="display:flex">
                                    <form action="{{  route('trending_products_report_purchase') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="report_type" value="{{ $report_type }}">
                                        <input type="datetime-local" name="start_date" value="{{ old('start_date', $start_date) }}" style="height:40px; margin-right:20px;">
                                        <input type="datetime-local"  name="end_date"   value="{{ old('end_date', $end_date) }}" style="height:40px;">
                                        <button type="submit" class="btn btn-outline-success" style="width:100px;height:40px; margin-left:20px;">
                                            Filter
                                        </button>
                                    </form>
                                </div>
                            @endif
                            <thead>
                                <tr>  
                                    <th>Image</th>
                                    <th>Name</th>
                                    <th>Category</th>
                                    <th>Frequency</th>
                                    <th>Quantity</th>
                                    <th>Amount</th>
                                </tr>
                            </thead>

                            <tbody>
                              @if($purchase)
                                @php $all_total = 0; @endphp
                                @foreach($purchase as $purchase_product)
                                    <tr> 
                                        @if (!empty($purchase_product->product->image))
                                            <td><img src="{{ asset('product_images/'.$purchase_product->product->image) }}" style="height: 50px;"></td>
                                        @else
                                            <!-- You can add a default image or some placeholder here if no icon is available -->
                                            <td><img src="{{ asset('gder_img/default_icon.png') }}" style="height: 50px;"></td>
                                        @endif
                                        
                                        <td>{{ $purchase_product->product?$purchase_product->product->name:'' }}</td>
                                        <td>{{ $purchase_product->product->category?$purchase_product->product->category->name:'' }} </td>
                                        <td style="text-align: right;">{{ $purchase_product->frequency }}</td>
                                        <td style="text-align: right;">{{ $purchase_product->quantity.' '}} {{ $purchase_product->product->weight!='single'?$purchase_product->product->weight:'' }}</td>
                                        <td style="text-align: right;">{{  number_format($purchase_product->amount,1) }} </td>
                                    </tr>
                                    @php  $all_total += $purchase_product->amount; @endphp

                                @endforeach
                              @endif
                                <tr> 
                                    <td></td> <td></td>  <td></td><td></td>
                                    <td>TOTAL</td> <td style="text-align: right;">{{ number_format($all_total,1)}}<br>rwf</td> 
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </main><!-- End #main -->

        <!-- ======= Footer ======= -->
        @include('theme.footer')

  </body>

  </html>
</div>
