@include('theme.head')
<meta name="viewport" content="width=device-width, initial-scale=1.0">

@include('theme.header')
@include('theme.sidebar')

<main id="main" class="main">

  <div class="pagetitle">
    <h1 style="font-family: 'Roboto', sans-serif; margin-left: 35px;">Products</h1>
  </div>
  <!-- End Page Title -->
  @include('theme.success')
  
  <section class="section">
    <div class="row">
      <div class="col-lg-12">

        <div class="card">
          <div class="card-body">
            <h5 class="card-title">Product List</h5>
            <a href="{{ route('product.create') }}" class="btn btn-primary mb-3"> <i class="fas fa-plus"></i> New Product</a>
            <div class="table-responsive">
              <table id="products-table" class="DataTable">

                <thead>
                  <tr>  
                    <th>Image</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Category</th>
                    <th>Supplier</th>
                    <th scope="col">Actions</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($product as $product)
                  <tr> 
                    @if (!empty($product->image))
                      <td><img src="{{ asset('product_images/'.$product->image) }}" style="height: 80px;" class="img-fluid"></td>
                    @else
                      <td><img src="{{ asset('gder_img/default_icon.png') }}" style="height: 80px;" class="img-fluid"></td>
                    @endif
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->price }}</td>
                    <td>{{ $product->quantity_available }} {{ $product->weight != 'single' ? $product->weight : '' }}</td>
                    <td>{{ $product->category ? $product->category->name : '' }}</td> 
                    <td>{{ $product->supplier ? $product->supplier->first_name : '' }}</td>
                    <td>
                      <div class="btn-group" role="group">
                        <a href="{{ route('product.show', $product) }}" class="btn btn-primary">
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
  </section>

</main><!-- End #main -->

@include('theme.footer')
