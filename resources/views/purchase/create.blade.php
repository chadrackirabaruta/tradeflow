

@include('theme.head');

@include('theme.header');
@include('theme.sidebar');


<main id="main" class="main">

  <div class="pagetitle">
    <div class="pagetitle">
       <h1 style="font-family: 'Roboto', sans-serif; margin-left: 35px;">Purchases</h1>
    </div>
    <!-- End Page Title -->
  @include('theme.success')
  
  <section class="section">
    <div class="row">
      <div class="col-lg-12">

        <div class="card">
          <div class="card-body">
            <h5 class="card-title">New Supplier</h5>
            <table id="products-table" class="">

              <thead>
                  <tr>  
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Action</th>
                  </tr>
              </thead>
              <tbody>
                <form action="{{ route('store_supplier') }}" method="POST">
                  @csrf  
                  <tr>     
                      <td> <input type="text" name="first_name">  </td>
                      <td> <input type="text" name="last_name">   </td>
                      <td> <input type="email" name="email">      </td>
                      <td> <input type="number" name="phone">     </td>
                      <td>
                        <div class="btn-group" role="group">
                            
                                <button type="submit" class="btn btn-outline-success" style="width:80px;">
                                    <i class="bi bi-cart4"></i> 
                                    Add
                                </button>
                            
                        </div>
                      </td>
                    
                  </tr>
                  <div class="mb-3">
                    <label for="inputAddress" class="form-label">Address</label>
                    <textarea class="form-control" id="inputAddress" name="address"></textarea>
                  </div>
                </form>
              </tbody>
          </table>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="section">
    <div class="row">
      <div class="col-lg-12">

        <div class="card">
          <div class="card-body">
            <h5 class="card-title">Suppliers List</h5>
            <table id="products-table" class="DataTable">
              
              <thead>
                  <tr>  
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>email</th>
                    <th>phone</th>
                    <th scope="col">Actions</th>
                  </tr>
              </thead>
              <tbody>
                  @foreach($suppliers as $supplier)
                  <tr>               
                      <td>{{ $supplier->first_name}}</td>
                    
                      <td>{{ $supplier->last_name }}</td>
                      <td>{{ $supplier->email }}</td>
                      <td>{{ $supplier->phone }}</td>
                      <td>
                        
                      <div class="btn-group" role="group">
                          <form action="{{ route('purchase.store') }}" method="POST">
                              <input type="hidden" name="supplier_id" value="{{ $supplier->id }}">
                              @csrf
                              <button type="submit" class="btn btn-outline-success" style="width:50px;">
                                  <i class="bi bi-cart4"></i> 
                                  Add
                              </button>
                          </form>
                      </div>
                      </td>
                  </tr>
                  @endforeach
              </tbody>
          </table>
           


    </div>
  </section>
</main><!-- End #main -->


@include('theme.footer');

<!-- JavaScript for DataTable, Search Filter, and Pagination -->

