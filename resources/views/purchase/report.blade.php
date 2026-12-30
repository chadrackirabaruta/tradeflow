@include('theme.head')
<meta name="viewport" content="width=device-width, initial-scale=1.0">

@include('theme.header')
@include('theme.sidebar')

<main id="main" class="main">

  <div class="pagetitle">
    <h1 style="font-family: 'Roboto', sans-serif; margin-left: 35px;">
      @if(isset($report_type) && !empty($report_type))
          @if($report_type == 'canceled')
              {{ strtoupper('Returned') }}
          @elseif($report_type == 'done')
              {{ strtoupper('Confirmed') }}
          @else
              {{ strtoupper($report_type) }}
          @endif
      @endif PURCHASES
    </h1>
  
    @if(!empty($period) && !empty($period->start_date) && !empty($period->end_date))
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
  
  <section class="section">
    <div class="row">
      <div class="col-lg-12">

        <div class="card">
          <div class="card-body">
            <h5 class="card-title">Purchase List</h5>
            <a href="{{ route('purchase.create') }}" class="btn btn-outline-primary mb-3">New Purchase</a>

            <!-- Responsive Form -->
            @if(isset($report_type))
                @php
                  $start_date = isset($period->start_date) ? $period->start_date : 'empty';
                  $end_date = isset($period->end_date) ? $period->end_date : 'empty';
                @endphp
                <div class="mb-3">
                    @if($report_type=='empty')
                      <form action="{{ route('empty_purchases') }}" method="POST" class="d-flex flex-wrap align-items-center w-100">
                    @elseif($report_type=='pending')
                      <form action="{{ route('pending_purchases') }}" method="POST" class="d-flex flex-wrap align-items-center w-100">
                    @elseif($report_type=='canceled')
                      <form action="{{ route('canceled_purchases') }}" method="POST" class="d-flex flex-wrap align-items-center w-100">
                    @elseif($report_type=='done')
                      <form action="{{ route('done_purchases') }}" method="POST" class="d-flex flex-wrap align-items-center w-100">
                    @endif 
                        @csrf
                        <input type="hidden" name="report_type" value="{{ $report_type }}">
                        <input type="datetime-local" name="start_date" value="{{ old('start_date', $start_date) }}" class="form-control mb-2 mb-sm-0 mr-sm-2" style="max-width: 600px;">
                        <input type="datetime-local" name="end_date" value="{{ old('end_date', $end_date) }}" class="form-control mb-2 mb-sm-0 mr-sm-2" style="max-width: 600px;">
                        <button type="submit" class="btn btn-outline-success mb-2 mb-sm-0" style="height: 40px; width: 150px;">
                            Filter
                        </button>
                    </form>
                </div>
            @endif

            <!-- Responsive Table -->
            <div class="table-responsive">
              <table id="purchases-table" class="DataTable">
                <thead>
                  <tr> 
                      <th>Date</th>
                      <th>Status</th>
                      <th>Items</th>
                      <th>Supplier</th>
                      <th>Created By</th>
                      <th>Amount</th>
                      <th scope="col">Actions</th>
                  </tr>
                </thead>
                <tbody>
                  @php $all_total = 0; @endphp
                  
                  @foreach($purchase as $purchase)
                    @php 
                        $total = 0; 
                    @endphp
                    <tr>   
                        <td>{{ $purchase->date }}</td> 
                        <td>
                          @if($purchase->status === 'canceled')
                              Returned
                          @elseif($purchase->status === 'done')
                              Confirmed
                          @else
                              {{ $purchase->status }}
                          @endif
                        </td>
                        <td>{{ $purchase->purchase_products->count() }}</td>      
                        <td>@if($purchase->supplier){{ $purchase->supplier->first_name.' '.$purchase->supplier->last_name }}@endif</td>
                        <td>
                          @if($purchase->user) <!-- Assuming the relationship is named 'user' -->
                            {{ $purchase->user->name }} <!-- Displaying the user's name -->
                          @endif
                        </td>
                        <td>
                          @foreach($purchase->purchase_products as $purchase_product)
                              @php  
                                  $total += ($purchase_product->quantity * $purchase_product->unit_price); 
                              @endphp
                          @endforeach
                          {{ number_format($total, 1) }} rwf
                        </td>
                        <td>
                          <div class="btn-group" role="group">
                              <a href="{{ route('purchase.show', $purchase) }}" class="btn btn-outline-primary">
                                  <i class="fas fa-eye"></i> Details
                              </a>
                          </div>
                        </td>
                    </tr>
                    @php $all_total += $total; @endphp
                  @endforeach
                </tbody>
                <tfoot>
                  <tr> 
                    <td></td> <td></td> <td></td>  <td></td>  
                    <td>TOTAL</td> <td>{{ number_format($all_total, 1) }} Rwf</td> <td></td>
                  </tr>
                </tfoot>
              </table>
            </div>

          </div>
        </div>
      </div>
    </div>
  </section>

</main><!-- End #main -->

@include('theme.footer')

<!-- JavaScript for DataTable, Search Filter, and Pagination -->
