@include('theme.head');

<!-- Include Bootstrap CSS -->
<link href="https://stackpath.bootstrapcdn.com/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
<!-- Include Font Awesome for icons -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">

@include('theme.header');
@include('theme.sidebar')

<main id="main" class="main">
  <div class="pagetitle">
    <h1 class="title"style="font-family: 'Roboto', sans-serif; margin-left: 35px;">Stock Management</h1>
  </div>
  <!-- End Page Title -->
  @include('theme.success')
  
  <section class="section">
    <div class="row">
      <div class="col-lg-12">
        <div class="card shadow-lg rounded">
          <div class="card-body">
            <h5 class="card-title mb-4">Product List</h5>
            
            <!-- DataTable Controls -->
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
              <div class="dataTables_length mb-2 mb-md-0">
                <label class="form-label">
                  Show Entries
                  <select name="products-table_length" aria-controls="products-table" class="form-select form-select-sm" style="width:200px;">
                    <option value="5">5</option>
                    <option value="10">10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                    <option value="-1">All</option>
                  </select>
                </label>
              </div>

              <!-- Category Filter with Icon -->
              <div class="category-filter-container d-flex flex-wrap align-items-center mb-2 mb-md-0">
                <label for="category-filter" class="form-label mb-0 me-2">
                  <i class="fas fa-filter text-primary"></i> Filter by Category
                </label>
                <select id="category-filter" class="form-select form-select-sm">
                  <option value="">All Categories</option>
                  @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                  @endforeach
                </select>
              </div>

              <div id="products-table_filter" class="dataTables_filter mb-2 mb-md-0">
                <label class="form-label mb-0">Search:
                  <input type="search" id="search-input" class="form-control form-control-sm" placeholder="" aria-controls="products-table">
                </label>
              </div>
            </div>

            <!-- Table -->
            <div class="table-responsive">
              <table id="products-table" class="table table-bordered table-striped table-hover" style="width: 100%;">
                <thead class="table-dark">
                  <tr>  
                    <th>Image</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Category</th>
                    <th>Supplier</th>
                    <th>Value</th>
                  </tr>
                </thead>
                <tbody>
                  @php
                    $totalValue = 0;
                  @endphp

                  @foreach($product as $product)
                    @php
                      if (!$product || !is_object($product)) {
                        continue;
                      }
                      $productValue = $product->price * $product->quantity_available;
                      $totalValue += $productValue;
                    @endphp
                    <tr data-category-id="{{ $product->category ? $product->category->id : '' }}" data-value="{{ $productValue }}"> 
                      <td>
                        @if (!empty($product->image))
                          <img src="{{ asset('product_images/'.$product->image) }}" class="img-thumbnail" style="max-height: 80px;">
                        @else
                          <img src="{{ asset('gder_img/default_icon.png') }}" class="img-thumbnail" style="max-height: 80px;">
                        @endif
                      </td>
                      <td>{{ $product->name }}</td>
                      <td>{{ $product->price }} RWF</td>
                      <td style="color: #ff6f61; font-weight: bold; font-size: 1.5rem; padding: 12px 20px; background-color: #ffe6e1; border-radius: 8px; text-align: center;">
                        {{ $product->quantity_available }} {{ $product->weight != 'single' ? $product->weight : '' }}
                    </td>
                    
                      <td>{{ $product->category ? $product->category->name : '' }}</td> 
                      <td>{{ $product->supplier ? $product->supplier->first_name : '' }}</td>
                      <td>{{ $productValue }} RWF</td>
                    </tr>
                  @endforeach
                </tbody>
                <tfoot>
                  <tr>
                    <td colspan="6" class="text-end fw-bold">Total Value:</td>
                    <td id="total-value" class="fw-bold text-success">{{ number_format($totalValue, 0, ',', '.') }} RWF</td>
                  </tr>
                </tfoot>
              </table>
            </div>

            <!-- Pagination -->
            <div class="dataTables_paginate mt-3">
              <ul class="pagination justify-content-center">
                <!-- Example pagination links; replace with dynamic links as needed -->
                <li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>
                <li class="page-item"><a class="page-link" href="#">1</a></li>
                <li class="page-item"><a class="page-link" href="#">2</a></li>
                <li class="page-item"><a class="page-link" href="#">3</a></li>
                <li class="page-item"><a class="page-link" href="#">Next</a></li>
              </ul>
            </div>

          </div>
        </div>
      </div>
    </div>
  </section>

</main><!-- End #main -->

@include('theme.footer');

<!-- Include Bootstrap JS and dependencies -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/2.11.6/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/5.3.0/js/bootstrap.min.js"></script>
<!-- Include Font Awesome JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/js/all.min.js"></script>

<!-- JavaScript for DataTable, Search Filter, and Pagination -->
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const categoryFilter = document.getElementById('category-filter');
    const searchInput = document.getElementById('search-input');
    const productsTable = document.getElementById('products-table').getElementsByTagName('tbody')[0];
    const totalValueElement = document.getElementById('total-value');

    function updateTable() {
      const selectedCategory = categoryFilter.value;
      const searchTerm = searchInput.value.toLowerCase();
      let newTotalValue = 0;

      Array.from(productsTable.rows).forEach(row => {
        const categoryId = row.getAttribute('data-category-id');
        const productName = row.cells[1].textContent.toLowerCase();
        const productValue = parseFloat(row.getAttribute('data-value'));

        if (
          (selectedCategory === '' || categoryId === selectedCategory) &&
          productName.includes(searchTerm)
        ) {
          row.style.display = '';
          newTotalValue += productValue;
        } else {
          row.style.display = 'none';
        }
      });

      totalValueElement.textContent = newTotalValue.toLocaleString('en-US') + ' RWF';
    }

    categoryFilter.addEventListener('change', updateTable);
    searchInput.addEventListener('input', updateTable);
  });
</script>

<style>
  .title {
    font-family: 'Roboto', sans-serif;
    color: #343a40;
  }

  .card {
    border: none;
    border-radius: 0.375rem;
  }

  .card-body {
    padding: 1.5rem;
  }

  .category-filter-container {
    display: flex;
    align-items: center;
    gap: 15px;
  }

  .category-filter-container .form-label {
    display: flex;
    align-items: center;
    color: #007bff;
    font-weight: bold;
  }

  .category-filter-container .form-label i {
    margin-right: 8px;
  }

  .form-select {
    max-width: 200px;
  }

  .table-dark {
    background-color: #343a40;
    color: #ffffff;
  }

  .table-bordered th, .table-bordered td {
    border-color: #dee2e6;
  }

  .table-hover tbody tr:hover {
    background-color: #f1f1f1;
  }

  .img-thumbnail {
    border: 1px solid #dee2e6;
    border-radius: .375rem;
    padding: 2px;
  }

  #total-value {
    font-size: 1.2rem;
  }

  /* Set table header background to dark and text color to white */
  .table thead th {
    background-color: #343a40;
    color: #ffffff;
  }

  /* Ensure full-width for DataTable controls */
  .dataTables_wrapper {
    width: 100%;
    box-sizing: border-box;
  }

  .dataTables_wrapper .dataTables_paginate, 
  .dataTables_wrapper .dataTables_filter, 
  .dataTables_wrapper .dataTables_length {
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
    margin-top: 1rem;
    box-sizing: border-box;
  }

  .dataTables_wrapper .dataTables_paginate {
    flex: 1;
  }

  .dataTables_wrapper .dataTables_filter,
  .dataTables_wrapper .dataTables_length {
    flex: 1;
    margin: 0 0.5rem;
  }

  .dataTables_wrapper .dataTables_filter input,
  .dataTables_wrapper .dataTables_length select {
    padding: 0.5rem;
    font-size: 0.875rem;
    width: 100%;
    box-sizing: border-box;
  }

  .dataTables_wrapper .dataTables_filter input {
    max-width: 300px;
  }

  .dataTables_wrapper .dataTables_length select {
    max-width: 150px;
  }

  @media (max-width: 768px) {
    .dataTables_wrapper .dataTables_paginate,
    .dataTables_wrapper .dataTables_filter,
    .dataTables_wrapper .dataTables_length {
      flex-direction: column;
      align-items: stretch;
    }

    .dataTables_wrapper .dataTables_filter input,
    .dataTables_wrapper .dataTables_length select {
      width: 100%;
      max-width: none;
    }
  }

  @media (max-width: 576px) {
    .dataTables_wrapper .dataTables_paginate,
    .dataTables_wrapper .dataTables_filter,
    .dataTables_wrapper .dataTables_length {
      flex-direction: column;
    }
  }
</style>
