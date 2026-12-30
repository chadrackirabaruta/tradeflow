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
                  <h5 class="card-title">Create New supplier</h5>
    
                  <!-- supplier Registration Form -->
                  <form method="POST" action="{{ route('supplier.store') }}">
                    @csrf
    
                    <div class="mb-3">
                      <label for="inputFirstName" class="form-label">First Name</label>
                      <input type="text" class="form-control @error('first_name') is-invalid @enderror" id="inputFirstName" name="first_name" >
                      @error('first_name')
                          <div class="invalid-feedback">{{ $message }}</div>
                      @enderror
                    </div>
    
                    <div class="mb-3">
                      <label for="inputLastName" class="form-label">Last Name</label>
                      <input type="text" class="form-control @error('last_name') is-invalid @enderror" id="inputLastName" name="last_name" >
                      @error('last_name')
                          <div class="invalid-feedback">{{ $message }}</div>
                      @enderror
                    </div>
    
                    <div class="mb-3">
                      <label for="inputEmail" class="form-label">Email</label>
                      <input type="email" class="form-control @error('email') is-invalid @enderror" id="inputEmail" name="email">
                      @error('email')
                          <div class="invalid-feedback">{{ $message }}</div>
                      @enderror
                    </div>
    
                    <div class="mb-3">
                      <label for="inputPhone" class="form-label">Phone</label>
                      <input type="text" class="form-control @error('phone') is-invalid @enderror" id="inputPhone" name="phone">
                      @error('phone')
                          <div class="invalid-feedback">{{ $message }}</div>
                      @enderror
                    </div>
    
                    <div class="mb-3">
                        <label for="inputAddress" class="form-label">Address</label>
                        <textarea class="form-control @error('address') is-invalid @enderror" id="inputAddress" name="address" ></textarea>
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
    
                    <button type="submit" class="btn btn-primary">Create supplier</button>
                    <button type="reset" class="btn btn-danger">Clear</button>
                  </form><!-- End supplier Registration Form -->
    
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
