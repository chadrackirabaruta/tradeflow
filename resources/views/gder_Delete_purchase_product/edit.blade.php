<!DOCTYPE html>
<html lang="en">
@include('theme.head')

@include('theme.header')
@include('theme.sidebar')


<main id="main" class="main">

  <div class="pagetitle">
    <h1>Products</h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('pages.index') }}">Dashboard</a></li>
        <li class="breadcrumb-item">Product</li>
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
            <h5 class="card-title">Edit Product</h5>

            @if (!empty($product->image))
                <!-- <td><img src="{{ asset('product_images/'.$product->image) }}" style="height: 80px;"></td> -->
                <img src="{{ asset('product_images/'.$product->image) }}" alt="Product Image" class="mb-4" style="height: 100px;">
            @else
                <!-- You can add a default image or some placeholder here if no icon is available -->
                <img src="{{ asset('gder_img/default_icon.png') }}" alt="Product Image" class="mb-4" style="height: 80px;">
            @endif
            <!-- Product Registration Form -->
            <form method="POST" action="{{ route('product.update', $product->id) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
          
                <input type="hidden" name="product_id" value="{{ $product->id }}" required>
                <div class="row mb-3">
                    <label for="inputName" class="col-sm-2 col-form-label">Name</label>
                    <div class="col-sm-10">
                        <input type="text" class="form-control" id="inputName" name="name" value="{{ old('name', $product->name) }}" required>
                    </div>
                </div>
                <div class="row mb-3">
                    <label for="inputImage" class="col-sm-2 col-form-label">Image</label>
                    <div class="col-sm-10">
                        <input type="file" class="form-control" id="inputImage" name="image" accept=".png, .jpeg, .jpg">
                    </div>
                </div>
                <div class="row mb-3">
                    <label for="inputDescription" class="col-sm-2 col-form-label">Description</label>
                    <div class="col-sm-10">
                        <textarea class="form-control" id="inputDescription" name="description" >{{ old('description', $product->description) }}</textarea>
                    </div>
                </div>
                <div class="row mb-3">
                    <label for="inputPrice" class="col-sm-2 col-form-label">Price</label>
                    <div class="col-sm-10">
                        <input type="number" step="0.01" class="form-control" id="inputPrice" name="price" value="{{ old('price', $product->price) }}" >
                    </div>
                </div>
                
                <div class="row mb-3">
                    <label for="inputCategory" class="col-sm-2 col-form-label">Category</label>
                    <div class="col-sm-10">
                        <select class="form-select" id="inputCategory" name="category_id" required>
                            @if($product->category_id == NULL)
                                <option value="none">none</option>
                            @endif
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                            @endforeach
                            @if($product->category_id != NULL)
                                <option value="none">none</option>
                            @endif
                        </select>
                    </div>
                </div>
                <div class="row mb-3">
                    <label for="inputSupplier" class="col-sm-2 col-form-label">Supplier</label>
                    <div class="col-sm-10">
                        <select class="form-select" id="inputSupplier" name="supplier_id" required>
                            @if($product->supplier_id == NULL)
                                <option value="none">none</option>
                            @endif
                            @foreach($suppliers as $supplier)
                                <option value="{{ $supplier->id }}" {{ old('supplier_id', $product->supplier_id) == $supplier->id ? 'selected' : '' }}>{{ $supplier->first_name }} {{ $supplier->last_name }}</option>
                            @endforeach
                            @if($product->supplier_id != NULL)
                                <option value="none">none</option>
                            @endif
                        </select>
                    </div>
                </div>

                <div class="row mb-3">
                    <label for="weight" class="col-sm-2 col-form-label"><b>Weight</b></label>
                    <div class="col-sm-10">
                    <div class="row">
                        <div class="col-md-3">
                        <div class="form-check">
                            <input type="radio" class="form-check-input" id="single" value="single" name="weight" {{ $product->weight == 'single' ? 'checked' : '' }}>
                            <label class="form-check-label" for="single">Single / No weight</label>
                        </div>
                        </div>
                        <div class="col-md-3">
                        <div class="form-check">
                            <input type="radio" class="form-check-input" id="kilograms" value="kg" name="weight" {{ $product->weight == 'kg' ? 'checked' : '' }}>
                            <label class="form-check-label" for="kilograms">Kilograms</label>
                        </div>
                        </div>
                        <div class="col-md-3">
                        <div class="form-check">
                            <input type="radio" class="form-check-input" id="liters" value="liters" name="weight" {{ $product->weight == 'liters' ? 'checked' : '' }}>
                            <label class="form-check-label" for="liters">Liters</label>
                        </div>
                        </div>
                    </div>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-sm-10 offset-sm-2">
                        <button type="submit" class="btn btn-primary">Update Product</button>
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
