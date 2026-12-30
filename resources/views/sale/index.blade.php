@include('theme.head')
<meta name="viewport" content="width=device-width, initial-scale=1.0">

@include('theme.header')
@include('theme.sidebar')

<main id="main" class="main">

  <div class="pagetitle">
    <h1 style="font-family: 'Roboto', sans-serif; margin-left: 35px;">Sales</h1>
  </div>
  <!-- End Page Title -->
  @include('theme.success')

  <section class="section">
    <div class="row">
      <div class="col-lg-12">

        <div class="card">
          <div class="card-body">
            @if (!empty($period))
                @php
                    $startDate = new \DateTime($period->start_date);
                    $endDate = new \DateTime($period->end_date);
                @endphp
                <div class="card-title">
                    From: {{ $startDate->format('d/m/Y H:i') }} <br> 
                    To: &nbsp &nbsp &nbsp{{ $endDate->format('d/m/Y H:i') }}
                </div>
            @endif

            <div style="margin-top: 50px">
                <a href="{{ route('sale.create') }}" class="btn btn-outline-primary mb-3">
                    <i class="fas fa-plus"></i> New Sale
                </a>
                
                <!-- User Filter Dropdown -->
                <div style="float:right">
                    <i class="fas fa-user" style="color: blue;"></i> Filter By User:
                    <select id="user-filter" name="user_id">
                        <option value="">All Users</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <h5 class="card-title">Sales List</h5>
            <!-- Date Filter Form -->
            <div class="d-flex flex-wrap align-items-center mb-3">
                <form id="filter-form" action="{{ route('sales_by_date') }}" method="POST" class="d-flex flex-wrap align-items-center w-100 mb-3">
                    @csrf
                    <input type="datetime-local" name="start_date" value="{{ $period->start_date ?? old('start_date') }}" class="form-control mb-2 mb-sm-0 mr-sm-2" style="width: 600px;">
                    <input type="datetime-local" name="end_date" value="{{ $period->end_date ?? old('end_date') }}" class="form-control mb-2 mb-sm-0 mr-sm-2" style="width: 600px;">
                    <button type="submit" id="filter-button" class="btn btn-outline-success mb-2 mb-sm-0" style="height: 40px; width: 150px;">
                        Filter
                    </button>
                </form>
            </div>

            <div class="table-responsive">
                <table id="sales-table" class="DataTable table table-striped">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Items</th>
                            <th>Amount</th>
                            <th>Customer</th>
                            <th>Created By</th> <!-- New column for the user -->
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sale as $sale)
                            @php $total = 0; @endphp
                            <tr data-user-id="{{ $sale->user_id }}">
                                <td>{{ $sale->date }}</td>
                                <td>
                                    @if($sale->status === 'canceled')
                                        Returned
                                    @elseif($sale->status === 'done')
                                        Confirmed
                                    @else
                                        {{ $sale->status }}
                                    @endif
                                </td>
                                <td>{{ $sale->sale_products->count() }}</td>
                                <td>
                                    @foreach($sale->sale_products as $sale_product)
                                        @php $total += ($sale_product->quantity * $sale_product->unit_price); @endphp
                                    @endforeach
                                    {{ number_format($total, 2) . ' Rwf' }}
                                </td>
                                <td>
                                    @if($sale->customer)
                                        {{ $sale->customer->first_name . ' ' . $sale->customer->last_name }}
                                    @endif
                                </td>
                                <td>
                                    @if($sale->user) <!-- Assuming the relationship is named 'user' -->
                                        {{ $sale->user->name }} <!-- Displaying the user's name -->
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('sale.show', $sale) }}" class="btn btn-outline-primary">
                                            <i class="fas fa-eye"></i> Details
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

</main><!-- End #main -->

@include('theme.footer')

<script>
document.addEventListener('DOMContentLoaded', function () {
    const userFilter = document.getElementById('user-filter');

    userFilter.addEventListener('change', function () {
        const selectedUserId = this.value;
        const rows = document.querySelectorAll('#sales-table tbody tr');

        rows.forEach(row => {
            const userId = row.getAttribute('data-user-id');
            if (selectedUserId === '' || userId === selectedUserId) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
});
</script>

<style>
  /* Responsive adjustments */
  @media (max-width: 768px) {
    .table-responsive {
      overflow-x: auto;
    }
    
    .form-control {
      max-width: 100% !important;
    }
    
    .btn {
      width: 100% !important;
      margin-bottom: 10px;
    }
    
    .d-flex {
      flex-direction: column;
      align-items: flex-start;
    }
    
    .d-flex .form-control, .d-flex .btn {
      width: 100% !important;
    }
    
    .mr-3 {
      margin-right: 0 !important;
    }
    
    .card-title {
      font-size: 14px;
    }
  }
</style>
