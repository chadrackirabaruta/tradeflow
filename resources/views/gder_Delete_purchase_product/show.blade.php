<div>
  <!DOCTYPE html>
  <html lang="en">

  @include('theme.head')

  <body>

      @include('theme.header')

      <!-- ======= Sidebar ======= -->
      @include('theme.sidebar')
      <!-- End Sidebar-->

      <main id="main" class="main">

          <div class="pagetitle">
              <h1>Dashboard</h1>
              <nav>
                  <ol class="breadcrumb">
                      <li class="breadcrumb-item"><a href="{{ route('dashboard.index') }}">Home</a></li>
                      <li class="breadcrumb-item">Product</li>
                      <li class="breadcrumb-item active">Show</li>
                  </ol>
              </nav>
          </div><!-- End Page Title -->
          @include('theme.success')

          <div class="container">
          
              <h1 class="text-3xl py-8">Product Details</h1>
              <div class="card">
                <form action="{{ route('product.destroy', $product) }}" method="POST">
                  <a href="{{ route('product.edit', $product) }}" class="btn btn-warning ml-1">Edit</a>
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-danger ml-1">Delete</button>
              </form>
                  <div class="card-body">
                      <h2 class="text-3xl border-b-2 py-8">{{ $product->name }}</h2>
                      @if (!empty($product->image))
                          <!-- <td><img src="{{ asset('product_images/'.$product->image) }}" style="height: 80px;"></td> -->
                          <img src="{{ asset('product_images/'.$product->image) }}" alt="Product Image" class="mb-4" style="height: 300px;">
                        @else
                            <!-- You can add a default image or some placeholder here if no icon is available -->
                            <img src="{{ asset('gder_img/default_icon.png') }}" alt="Product Image" class="mb-4" style="height: 80px;">
                      @endif
                      
                      <p class="card-text"><strong>Description:</strong> {{ $product->description }}</p>
                      <p class="card-text"><strong>Price:</strong> {{ $product->price }}</p>
                      <p class="card-text"><strong>Quantity Available:</strong> {{ $product->quantity_available }}</p>
                      <p class="card-text"><strong>Weight:</strong> {{ $product->weight }}</p>
                      <p class="card-text"><strong>Category:</strong> {{ $product->category?$product->category->name:'' }}</p>
                      <p class="card-text"><strong>Supplier:</strong> {{ $product->supplier?$product->supplier->first_name:'' }}</p>
                      <!-- @if ($product->created_at)
                          <p class="card-text"><strong>Created At:</strong>
                              {{ $product->created_at->format('M d, Y h:i A') }}</p>
                      @endif
                      @if ($product->updated_at)
                          <p class="card-text"><strong>Updated At:</strong>
                              {{ $product->updated_at->format('M d, Y h:i A') }}</p>
                      @endif -->
                  </div>
              </div>
              <a href="{{ route('product.index') }}" class="btn btn-primary mt-3">Back to Product List</a>
          </div>

      </main><!-- End #main -->

      <!-- ======= Footer ======= -->

      @include('theme.footer')

  </body>

  </html>

</div>
