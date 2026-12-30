<div>
    <div>
        <!DOCTYPE html>
        <html lang="en">
        @include('theme.head')
        
        @include('theme.header')
        @include('theme.sidebar')
        
        
        <main id="main" class="main">
        
        <div class="pagetitle">
         <h1 style="font-family: 'Roboto', sans-serif; margin-left: 35px;">Suppliers</h1> 
        </div>
        <!-- End Page Title -->
          @include('theme.success')
        
        
          <section class="section">
            <div class="container-fluid">
              <div class="row">
                <div class="col-lg-12">
        
                  <div class="card">
                    <div class="card-body">
                      <h5 class="card-title">Suppliers List</h5>
                      <a href="{{ route('supplier.create') }}" class="btn btn-primary mb-3"> <i class="fas fa-plus"></i> New supplier</a>
                      <div class="table-responsive">
                        <table id="suppliers-table" class="datatable">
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
                            @foreach($supplier as $supplier)
                            <tr>
                              <td>{{ $supplier->first_name }} {{ $supplier->last_name }}</td>
                              <td>{{ $supplier->email }}</td>
                              <td>{{ $supplier->phone }}</td>
                              <td>{{ $supplier->address }}</td>
                              <td>
                                <div class="btn-group" role="group">
                                  <a href="{{ route('supplier.show', $supplier) }}" class="btn btn-primary">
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
    
</div>
