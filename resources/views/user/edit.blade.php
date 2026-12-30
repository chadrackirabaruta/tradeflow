<!DOCTYPE html>
<html lang="en">
@include('theme.head')

@include('theme.header')
@include('theme.sidebar')

<main id="main" class="main">
  <div class="pagetitle">
   <h1 style="font-family: 'Roboto', sans-serif; margin-left: 35px;">Users</h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('pages.index') }}">Dashboard</a></li>
        <li class="breadcrumb-item">User</li>
        <li class="breadcrumb-item active">Edit</li>
      </ol>
    </nav>
  </div><!-- End Page Title -->
  @include('theme.success')

  <section class="section">
    <div class="row">
      <div class="col-lg-12">
        <div class="card">
          <div class="card-body">
            <h5 class="card-title">Edit User</h5>
            <!-- User Registration Form -->
            <form method="POST" action="{{ route('user.update', $user->id) }}" enctype="multipart/form-data">
              @csrf
              @method('PUT')

              <div class="row mb-3">
                <label for="inputName" class="col-sm-2 col-form-label">Name</label>
                <div class="col-sm-10">
                  <input type="text" class="form-control" id="inputName" name="name" value="{{ old('name', $user->name) }}" required>
                </div>
              </div>
              <div class="row mb-3">
                <label for="email" class="col-sm-2 col-form-label">Email</label>
                <div class="col-sm-10">
                  <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                </div>
              </div>

              <div class="row mb-3">
                <label for="password" class="col-sm-2 col-form-label">Password</label>
                <div class="col-sm-10">
                  <input type="password" class="form-control" id="password" name="password">
                </div>
              </div>

              <div class="row mb-3">
                <label for="assignRoles" class="col-sm-2 col-form-label">Role</label>
                <div class="col-sm-10">
                  <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="admin" name="role" value="admin" {{ $user->role == 'admin' ? 'checked' : '' }}>
                    <label class="form-check-label" for="admin">Admin</label>
                  </div>
                </div>
              </div>



              
   

              <div class="row mb-3">
                <div class="col-sm-10 offset-sm-2">
                  <button type="submit" class="btn btn-primary">Update User</button>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>

    @if($user->role != 'admin')
    <div class="row">
      <div class="col-lg-12">
        <div class="card">
          <div class="card-body">
   
            <form method="POST" action="{{ route('role.update', $user->id) }}" enctype="multipart/form-data">
              @csrf
              @method('PUT')

            
              <input type="hidden" name="user_id" value="{{ $user->id }}" >

     <!-- Dashboard Permissions -->

              <h5 class="card-title">Dashboard Permissions</h5>
            <div class="row mb-3">
              <label for="customers" class="col-sm-2 col-form-label"><b>Dashbord</b></label>
              <div class="col-sm-10">
                <div class="row">
                  <div class="col-md-3">
                    <div class="form-check">
                      <input type="checkbox" class="form-check-input" id="customersdashboard" name="customersdashboard" {{ $user->customersdashboard == 'yes' ? 'checked' : '' }}>
                      <label class="form-check-label" for="customersdashboard">Customer</label>
                    </div>
                  </div>
                  
                  <div class="col-md-3">
                    <div class="form-check">
                      <input type="checkbox" class="form-check-input" id="suppliersdashboard" name="suppliersdashboard" {{ $user->suppliersdashboard == 'yes' ? 'checked' : '' }}>
                      <label class="form-check-label" for="suppliersdashboard">Suppliers</label>
                    </div>
                  </div>

                  <div class="col-md-3">
                    <div class="form-check">
                      <input type="checkbox" class="form-check-input" id="purchasedashboard" name="purchasedashboard" {{ $user->purchasedashboard == 'yes' ? 'checked' : '' }}>
                      <label class="form-check-label" for="purchasedashboard">Purchase</label>
                    </div>
                  </div>
                  <div class="col-md-3">
                    <div class="form-check">
                      <input type="checkbox" class="form-check-input" id="update_customers" name="salesdashboard" {{ $user->salesdashboard == 'yes' ? 'checked' : '' }}>
                      <label class="form-check-label" for="salesdashboard">Sales</label>
                    </div>
                  </div>
                  <div class="col-md-3">
                    <div class="form-check">
                      <input type="checkbox" class="form-check-input" id="revenuedashboard" name="revenuedashboard" {{ $user->revenuedashboard == 'yes' ? 'checked' : '' }}>
                      <label class="form-check-label" for="revenuedashboard">Revenue</label>
                    </div>
                  </div>
                  <div class="col-md-3">
                    <div class="form-check">
                      <input type="checkbox" class="form-check-input" id="productdashboard" name="productdashboard" {{ $user->productdashboard == 'yes' ? 'checked' : '' }}>
                      <label class="form-check-label" for="productdashboard">Product</label>
                    </div>
                  </div>
              
                </div>
              </div>
            </div>


         <!-- User Roles Form -->


            <h5 class="card-title">Specific Roles</h5>

              <div class="row mb-3">
                <label for="customers" class="col-sm-2 col-form-label"><b>Customers</b></label>
                <div class="col-sm-10">
                  <div class="row">
                    <div class="col-md-3">
                      <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="create_customers" name="create_customers" {{ $user->create_customers == 'yes' ? 'checked' : '' }}>
                        <label class="form-check-label" for="create_customers">Create</label>
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="read_customers" name="read_customers" {{ $user->read_customers == 'yes' ? 'checked' : '' }}>
                        <label class="form-check-label" for="read_customers">Read</label>
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="update_customers" name="update_customers" {{ $user->update_customers == 'yes' ? 'checked' : '' }}>
                        <label class="form-check-label" for="update_customers">Update</label>
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="delete_customers" name="delete_customers" {{ $user->delete_customers == 'yes' ? 'checked' : '' }}>
                        <label class="form-check-label" for="delete_customers">Delete</label>
                      </div>
                    </div>
                  </div>
                </div>
              </div>


              <div class="row mb-3">
                <label for="sales" class="col-sm-2 col-form-label"><b>Sales</b></label>
                <div class="col-sm-10">
                  <div class="row">
                    <div class="col-md-3">
                      <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="create_sales" name="create_sales" {{ $user->create_sales == 'yes' ? 'checked' : '' }}>
                        <label class="form-check-label" for="create_sales">Create</label>
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="read_sales" name="read_sales" {{ $user->read_sales == 'yes' ? 'checked' : '' }}>
                        <label class="form-check-label" for="read_sales">Read</label>
                      </div>
                    </div>

                  
                    <div class="col-md-3">
                      <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="update_sales" name="update_sales" {{ $user->update_sales == 'yes' ? 'checked' : '' }}>
                        <label class="form-check-label" for="update_sales">Update</label>
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="delete_sales" name="delete_sales" {{ $user->delete_sales == 'yes' ? 'checked' : '' }}>
                        <label class="form-check-label" for="delete_sales">Delete</label>
                      </div>
                    </div>
                  </div>
                </div>
              </div>


              <div class="row mb-3">
                <label for="purchases" class="col-sm-2 col-form-label"><b>Purchase</b></label>
                <div class="col-sm-10">
                  <div class="row">
                    <div class="col-md-3">
                      <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="create_purchases" name="create_purchases" {{ $user->create_purchases == 'yes' ? 'checked' : '' }}>
                        <label class="form-check-label" for="create_purchases">Create</label>
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="read_purchases" name="read_purchases" {{ $user->read_purchases == 'yes' ? 'checked' : '' }}>
                        <label class="form-check-label" for="read_purchases">Read</label>
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="update_purchases" name="update_purchases" {{ $user->update_purchases == 'yes' ? 'checked' : '' }}>
                        <label class="form-check-label" for="update_purchases">Update</label>
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="delete_purchases" name="delete_purchases" {{ $user->delete_purchases == 'yes' ? 'checked' : '' }}>
                        <label class="form-check-label" for="delete_purchases">Delete</label>
                      </div>
                    </div>
                  </div>
                </div>
              </div>


              <div class="row mb-3">
                <label for="products" class="col-sm-2 col-form-label"><b>Product</b></label>
                <div class="col-sm-10">
                  <div class="row">
                    <div class="col-md-3">
                      <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="create_products" name="create_products" {{ $user->create_products == 'yes' ? 'checked' : '' }}>
                        <label class="form-check-label" for="create_products">Create</label>
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="read_products" name="read_products" {{ $user->read_products == 'yes' ? 'checked' : '' }}>
                        <label class="form-check-label" for="read_products">Read</label>
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="update_products" name="update_products" {{ $user->update_products == 'yes' ? 'checked' : '' }}>
                        <label class="form-check-label" for="update_products">Update</label>
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="delete_products" name="delete_products" {{ $user->delete_products == 'yes' ? 'checked' : '' }}>
                        <label class="form-check-label" for="delete_products">Delete</label>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <div class="row mb-3">
                <label for="products" class="col-sm-2 col-form-label"><b>Category</b></label>
                <div class="col-sm-10">
                  <div class="row">
                    <div class="col-md-3">
                      <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="create_categories" name="create_categories" {{ $user->create_categories == 'yes' ? 'checked' : '' }}>
                        <label class="form-check-label" for="create_categories">Create</label>
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="read_categories" name="read_categories" {{ $user->read_categories == 'yes' ? 'checked' : '' }}>
                        <label class="form-check-label" for="read_categories">Read</label>
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="update_categories" name="update_categories" {{ $user->update_categories == 'yes' ? 'checked' : '' }}>
                        <label class="form-check-label" for="update_categories">Update</label>
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="delete_categories" name="delete_categories" {{ $user->delete_categories == 'yes' ? 'checked' : '' }}>
                        <label class="form-check-label" for="delete_categories">Delete</label>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <div class="row mb-3">
                <label for="sales" class="col-sm-2 col-form-label"><b>Suppliers</b></label>
                <div class="col-sm-10">
                  <div class="row">
                    <div class="col-md-3">
                      <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="create_suppliers" name="create_suppliers" {{ $user->create_suppliers == 'yes' ? 'checked' : '' }}>
                        <label class="form-check-label" for="create_suppliers">Create</label>
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="read_suppliers" name="read_suppliers" {{ $user->read_suppliers == 'yes' ? 'checked' : '' }}>
                        <label class="form-check-label" for="read_suppliers">Read</label>
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="update_suppliers" name="update_suppliers" {{ $user->update_suppliers == 'yes' ? 'checked' : '' }}>
                        <label class="form-check-label" for="update_suppliers">Update</label>
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="delete_suppliers" name="delete_suppliers" {{ $user->delete_suppliers == 'yes' ? 'checked' : '' }}>
                        <label class="form-check-label" for="delete_suppliers">Delete</label>
                      </div>
                    </div>
                  </div>
                </div>
              </div>




              <div class="row mb-3">
                <label for="purchases" class="col-sm-2 col-form-label"><b>Stock Report</b></label>
                <div class="col-sm-10">
                  <div class="row">
                    <div class="col-md-3">
                      <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="stock_report" name="stock_report" {{ $user->stock_report == 'yes' ? 'checked' : '' }}>
                        <label class="form-check-label" for="stock_report">Stock Report</label>
                      </div>
                    </div>
                    <!-- <div class="col-md-3">
                      <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="pending_purchases" name="pending_purchases" {{ $user->pending_purchases == 'yes' ? 'checked' : '' }}>
                        <label class="form-check-label" for="pending_purchases">Pending purchases</label>
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="canceled_purchases" name="canceled_purchases" {{ $user->canceled_purchases == 'yes' ? 'checked' : '' }}>
                        <label class="form-check-label" for="canceled_purchases">Cancele purchases</label>
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="done_purchases" name="done_purchases" {{ $user->done_purchases == 'yes' ? 'checked' : '' }}>
                        <label class="form-check-label" for="done_purchases">Purchases report</label>
                      </div>
                    </div> -->
                  </div>
                </div>
              </div>


              <div class="row mb-3">
                <label for="sales" class="col-sm-2 col-form-label"><b>Sales Report</b></label>
                <div class="col-sm-10">
                  <div class="row">
                    <div class="col-md-3">
                      <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="empty_sales" name="empty_sales" {{ $user->empty_sales == 'yes' ? 'checked' : '' }}>
                        <label class="form-check-label" for="empty_sales">Empty sales</label>
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="pending_sales" name="pending_sales" {{ $user->pending_sales == 'yes' ? 'checked' : '' }}>
                        <label class="form-check-label" for="pending_sales">Pending sales</label>
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="canceled_sales" name="canceled_sales" {{ $user->canceled_sales == 'yes' ? 'checked' : '' }}>
                        <label class="form-check-label" for="canceled_sales">Returned sales</label>
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="done_sales" name="done_sales" {{ $user->done_sales == 'yes' ? 'checked' : '' }}>
                        <label class="form-check-label" for="done_sales">Sales report</label>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <div class="row mb-3">
                <label for="purchases" class="col-sm-2 col-form-label"><b>Purchases Report</b></label>
                <div class="col-sm-10">
                  <div class="row">
                    <div class="col-md-3">
                      <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="empty_purchases" name="empty_purchases" {{ $user->empty_purchases == 'yes' ? 'checked' : '' }}>
                        <label class="form-check-label" for="empty_purchases">Empty purchases</label>
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="pending_purchases" name="pending_purchases" {{ $user->pending_purchases == 'yes' ? 'checked' : '' }}>
                        <label class="form-check-label" for="pending_purchases">Pending purchases</label>
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="canceled_purchases" name="canceled_purchases" {{ $user->canceled_purchases == 'yes' ? 'checked' : '' }}>
                        <label class="form-check-label" for="canceled_purchases">Returned purchases</label>
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="done_purchases" name="done_purchases" {{ $user->done_purchases == 'yes' ? 'checked' : '' }}>
                        <label class="form-check-label" for="done_purchases">Purchases report</label>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <div class="row mb-3">
                <div class="col-sm-10 offset-sm-2">
                  <button type="submit" class="btn btn-success">Update Role </button>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
    @endif
  </section>
</main><!-- End #main -->

@include('theme.footer')
</html>
