

@include('theme.head');

@include('theme.header');
@include('theme.sidebar');


<main id="main" class="main">

  <div class="pagetitle">
    <h1>Products</h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('pages.index') }}">Home</a></li>
        <li class="breadcrumb-item">Product</li>
        <li class="breadcrumb-item active">List</li>
      </ol>
      <div class="card">
          <div class="card-body">
            <h5 class="card-title">Product List</h5>
            
            <table id="products-table" class="DataTable">

              <thead>
                  <tr>  
                     <th>Image</th>
                      <th>Name</th>
                      <th>Stock</th>
                      <th>Category</th>
                      <th>Supplier</th>
                      <th>Quantity</th>
                      <th>Price</th>
                      <th scope="col">Actions</th>
                  </tr>
              </thead>
              <tbody>
                  @foreach($products as $product)
                  <tr> 
                      @if (!empty($product->image))
                          <td><img src="{{ asset('product_images/'.$product->image) }}" style="height: 80px;"></td>
                        @else
                            <!-- You can add a default image or some placeholder here if no icon is available -->
                            <td><img src="{{ asset('gder_img/default_icon.png') }}" style="height: 80px;"></td>
                      @endif
                      
                      <td>{{ $product->name }}</td>
                    
                       {{-- <td>{{ $product->description }}</td> --}}
                      <td>{{ $product->quantity_available.' '.$product->weight }}</td>
                      <td>{{ $product->category?$product->category->name:'' }}</td> 
                      <td>{{ $product->supplier?$product->supplier->first_name:'' }}</td>
                      <td><input type="number" name="quantity"></td> 
                      <td><input type="number" name="price"></td>
                      <td>
                        
                        <div class="btn-group" role="group">
                            <form action="{{ route('product.show', $product) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-outline-success">
                                    <i class="bi bi-cart4"></i> 
                                    Add
                                </button>
                            </form>
                        </div>
                    </td>
                  </tr>
                  @endforeach
              </tbody>
            </table>
           
          </div>
        </div>
    </nav>
  </div><!-- End Page Title -->
  @include('theme.success')
  
  <section class="section">
    <div class="row">
      <div class="col-lg-12">

        <div class="card">
          <div class="card-body">
            <h5 class="card-title">Product List</h5>
            
            <table id="products-table" class="DataTable">

              <thead>
                  <tr>  
                     <th>Image</th>
                      <th>Name</th>
                   
                      {{-- <th>Description</th> --}}
                      <th>Stock</th>
                      <th>Category</th>
                      <th>Supplier</th>
                      <th>Quantity</th>
                      <th>Price</th>
                      <th scope="col">Actions</th>
                  </tr>
              </thead>
              <tbody>
                  @foreach($products as $product)
                  <tr> 
                      @if (!empty($product->image))
                          <td><img src="{{ asset('product_images/'.$product->image) }}" style="height: 80px;"></td>
                        @else
                            <!-- You can add a default image or some placeholder here if no icon is available -->
                            <td><img src="{{ asset('gder_img/default_icon.png') }}" style="height: 80px;"></td>
                      @endif
                      
                      <td>{{ $product->name }}</td>
                    
                       {{-- <td>{{ $product->description }}</td> --}}
                      <td>{{ $product->quantity_available.' '.$product->weight }}</td>
                      <td>{{ $product->category?$product->category->name:'' }}</td> 
                      <td>{{ $product->supplier?$product->supplier->first_name:'' }}</td>
                      <td><input type="number" name="quantity"></td> 
                      <td><input type="number" name="price"></td>
                      <td>
                        
                        <div class="btn-group" role="group">
                            <form action="{{ route('product.show', $product) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-outline-success">
                                    <i class="bi bi-cart4"></i> 
                                    Add
                                </button>
                            </form>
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
  </section>

  

</main><!-- End #main -->


@include('theme.footer');

<!-- JavaScript for DataTable, Search Filter, and Pagination -->

