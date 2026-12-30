<div>
    <!DOCTYPE html>
    <html lang="en">
    @include('theme.head')
    
    @include('theme.header')
    @include('theme.sidebar')
    
    
    <main id="main" class="main">
    
      <div class="pagetitle">
       <h1 style="font-family: 'Roboto', sans-serif; margin-left: 35px;">Customers</h1>
      </div>
      <!-- End Page Title -->
      @include('theme.success')
    
      <section class="section">
        <div class="container-fluid">
          <div class="row">
            <div class="col-lg-12">
    
              <div class="card">
                <div class="card-body">
                  <h5 class="card-title">Customer List</h5>
                  <a href="{{ route('customer.create') }}" class="btn btn-primary mb-3"> <i class="fas fa-plus"></i> New Customer</a>
                  <div class="table-responsive">
                    <table id="customers-table" class="datatable">
                      <thead>
                        <tr>
                          <th>Name</th>
                          <th>Email</th>
                          <th>Phone</th>
                          <th>Address</th>
                          <th>Actions</th>
                        </tr>
                      </thead>
                      <tbody>
                        @foreach($customer as $customer)
                        <tr>
                          <td>{{ $customer->first_name }} {{ $customer->last_name }}</td>
                          <td>{{ $customer->email }}</td>
                          <td>{{ $customer->phone }}</td>
                          <td>{{ $customer->address }}</td>
                          <td>
                            <div class="btn-group" role="group">
                              <a href="{{ route('customer.show', $customer) }}" class="btn btn-primary">
                                <i class="fas fa-eye"></i> View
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
        </div>
      </section>
    
    </main><!-- End #main -->
    
    @include('theme.footer')
    
    <!-- JavaScript for DataTable, Search Filter, and Pagination -->
    
</div>
