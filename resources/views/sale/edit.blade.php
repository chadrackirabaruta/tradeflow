<!DOCTYPE html>
<html lang="en">
@include('theme.head')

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
            <h5 class="card-title">Edit Sale</h5>

            <!-- sale Registration Form -->
            <form method="POST" action="{{ route('sale.update', $sale->id) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
          
                <input type="hidden" name="sale_id" value="{{ $sale->id }}" required>
                <div class="row mb-3">
                    <label for="inputDate" class="col-sm-2 col-form-label">Date</label>
                    <div class="col-sm-10">
                        <input type="datetime-local" class="form-control" id="inputDateTime" name="date" value="{{ old('date', $sale->date ? $sale->date->format('Y-m-d\TH:i') : '') }}">

                        <!-- <input type="date" step="0.01" class="form-control" id="inputDate" name="date" value="{{ old('date', $sale->date) }}" > -->
                    </div>
                </div>
                
                <div class="row mb-3">
                    <label for="inputcustomer" class="col-sm-2 col-form-label">Customer</label>
                    <div class="col-sm-10">
                        <select class="form-select" id="inputcustomer" name="customer_id" required>
                            @if($sale->customer_id == NULL)
                                <option value="none">none</option>
                            @endif
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}" {{ old('customer_id', $sale->customer_id) == $customer->id ? 'selected' : '' }}>{{ $customer->first_name }} {{ $customer->last_name }}</option>
                            @endforeach
                            @if($sale->customer_id != NULL)
                                <option value="none">none</option>
                            @endif
                        </select>
                    </div>
                </div>
                <p class="card-text"><strong>Status:</strong> {{ $sale->status }}</p>

                <div class="row mb-3">
                    <div class="col-sm-10 offset-sm-2">
                        <button type="submit" class="btn btn-primary">Update Sale</button>
                    </div>
                </div>
            </form>
            

          </div>
        </div>

      </div>


    </div>
  </section>

</main><!-- End #main -->


@include('theme.footer')
