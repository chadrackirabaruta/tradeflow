<!DOCTYPE html>
<html lang="en">
@include('theme.head')

@include('theme.header')
@include('theme.sidebar')


<main id="main" class="main">

  <div class="pagetitle">
     <h1 style="font-family: 'Roboto', sans-serif; margin-left: 35px;">Purchases</h1>
  </div>
  <!-- End Page Title --> 
  @include('theme.success')

  <section class="section">
    <div class="row">
      <div class="col-lg-8">

        <div class="card">
          <div class="card-body">
            <h5 class="card-title">Edit Purchase</h5>

            <!-- Purchase Registration Form -->
            <form method="POST" action="{{ route('purchase.update', $purchase->id) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
          
                <input type="hidden" name="purchase_id" value="{{ $purchase->id }}" required>
                <div class="row mb-3">
                    <label for="inputDate" class="col-sm-2 col-form-label">Date</label>
                    <div class="col-sm-10">
                        <input type="datetime-local" class="form-control" id="inputDateTime" name="date" value="{{ old('date', $purchase->date ? $purchase->date->format('Y-m-d\TH:i') : '') }}">

                        <!-- <input type="date" step="0.01" class="form-control" id="inputDate" name="date" value="{{ old('date', $purchase->date) }}" > -->
                    </div>
                </div>
                
                <div class="row mb-3">
                    <label for="inputSupplier" class="col-sm-2 col-form-label">Supplier</label>
                    <div class="col-sm-10">
                        <select class="form-select" id="inputSupplier" name="supplier_id" required>
                            @if($purchase->supplier_id == NULL)
                                <option value="none">none</option>
                            @endif
                            @foreach($suppliers as $supplier)
                                <option value="{{ $supplier->id }}" {{ old('supplier_id', $purchase->supplier_id) == $supplier->id ? 'selected' : '' }}>{{ $supplier->first_name }} {{ $supplier->last_name }}</option>
                            @endforeach
                            @if($purchase->supplier_id != NULL)
                                <option value="none">none</option>
                            @endif
                        </select>
                    </div>
                </div>
                <p class="card-text"><strong>Status:</strong> {{ $purchase->status }}</p>

                <div class="row mb-3">
                    <div class="col-sm-10 offset-sm-2">
                        <button type="submit" class="btn btn-primary">Update Purchase</button>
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
