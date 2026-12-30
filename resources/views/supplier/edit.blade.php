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
    
            <!-- Adjusted column width to take up full width -->
            <div class="col-lg-12">
    
              <div class="card">
                <div class="card-body">
                  <h5 class="card-title">Edit supplier</h5>
    
                  <!-- supplier Edit Form -->
                  <form method="POST" action="{{ route('supplier.update', $supplier->id) }}">
                    @csrf
                    @method('PUT')
    
                    <div class="mb-3">
                      <label for="inputFirstName" class="form-label">First Name</label>
                      <input type="text" class="form-control" id="inputFirstName" name="first_name" value="{{ $supplier->first_name }}" required>
                    </div>
    
                    <div class="mb-3">
                      <label for="inputLastName" class="form-label">Last Name</label>
                      <input type="text" class="form-control" id="inputLastName" name="last_name" value="{{ $supplier->last_name }}" required>
                    </div>
    
                    <div class="mb-3">
                      <label for="inputEmail" class="form-label">Email</label>
                      <input type="email" class="form-control" id="inputEmail" name="email" value="{{ $supplier->email }}">
                    </div>
    
                    <div class="mb-3">
                      <label for="inputPhone" class="form-label">Phone</label>
                      <input type="text" class="form-control" id="inputPhone" name="phone" value="{{ $supplier->phone }}">
                    </div>
    
                    <div class="mb-3">
                        <label for="inputAddress" class="form-label">Address</label>
                        <textarea class="form-control" id="inputAddress" name="address">{{ $supplier->address }}</textarea>
                    </div>
                    
    
                    <div class="mb-3">
                      <button type="submit" class="btn btn-primary">Update supplier</button>
                    </div>
                  </form><!-- End supplier Edit Form -->
    
                </div>
              </div>
    
            </div>
          </div>
        </div>
      </section>
    
    </main><!-- End #main -->
    
    
    @include('theme.footer')
    
    </div>
    </html>
    
</div>
