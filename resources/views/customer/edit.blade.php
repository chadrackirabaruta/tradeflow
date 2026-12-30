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

        <!-- Adjusted column width to take up full width -->
        <div class="col-lg-12">

          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Edit Customer</h5>

              <!-- Customer Edit Form -->
              <form method="POST" action="{{ route('customer.update', $customer->id) }}">
                @csrf
                @method('PUT')
                <input type="hidden" name="customer_id" value="{{$customer->id}}">
                <div class="mb-3">
                  <label for="inputFirstName" class="form-label">First Name</label>
                  <input type="text" class="form-control" id="inputFirstName" name="first_name" value="{{ $customer->first_name }}" required>
                </div>

                <div class="mb-3">
                  <label for="inputLastName" class="form-label">Last Name</label>
                  <input type="text" class="form-control" id="inputLastName" name="last_name" value="{{ $customer->last_name }}" >
                </div>

                <div class="mb-3">
                  <label for="inputEmail" class="form-label">Email</label>
                  <input type="email" class="form-control" id="inputEmail" name="email" value="{{ $customer->email }}" >
                </div>

                <div class="mb-3">
                  <label for="inputPhone" class="form-label">Phone</label>
                  <input type="text" class="form-control" id="inputPhone" name="phone" value="{{ $customer->phone }}">
                </div>

                <div class="mb-3">
                    <label for="inputAddress" class="form-label">Address</label>
                    <textarea class="form-control" id="inputAddress" name="address" >{{ $customer->address }}</textarea>
                </div>
                

                <div class="mb-3">
                  <button type="submit" class="btn btn-primary">Update Customer</button>
                </div>
              </form><!-- End Customer Edit Form -->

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
