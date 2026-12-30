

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
    </nav>
  </div><!-- End Page Title -->
  @include('theme.success')
  
  <section class="section">
    <div class="row">
      <div class="col-lg-12">

        <div class="card">
          <div class="card-body">
            <h5 class="card-title">Product List</h5>
            <a href="{{ route('product.create') }}" class="btn btn-primary mb-3">New Product</a>
            <table id="products-table" class="DataTable">

              <thead>
                  <tr>  
                     <th>Image</th>
                      <th>Name</th>
                   
                      {{-- <th>Description</th> --}}
                      <th>Price</th>
                      <th>Quantity</th>
                      <th>Weight</th>
                      <th>Category</th>
                       <th>Supplier</th>
                      <th scope="col">Actions</th>
                  </tr>
              </thead>
              <tbody>
                  @foreach($product as $product)
                  <tr> 
                      @if (!empty($product->image))
                          <td><img src="{{ asset('product_images/'.$product->image) }}" style="height: 80px;"></td>
                        @else
                            <!-- You can add a default image or some placeholder here if no icon is available -->
                            <td><img src="{{ asset('gder_img/default_icon.png') }}" style="height: 80px;"></td>
                      @endif
                      
                      <td>{{ $product->name }}</td>
                    
                       {{-- <td>{{ $product->description }}</td> --}}
                      <td>{{ $product->price }}</td>
                      <td>{{ $product->quantity_available }}</td>
                      <td>{{ $product->weight }}</td>
                      <td>{{ $product->category?$product->category->name:'' }}</td> 
                       <td>{{ $product->supplier?$product->supplier->first_name:'' }}</td>
                      <td>
                        
                        <div class="btn-group" role="group">
                            <a href="{{ route('product.show', $product) }}" class="btn btn-primary">
                                <i class="fas fa-eye"></i> View
                            </a>
                            
                            <a href="{{ route('product.edit', $product) }}" class="btn btn-warning ml-1">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            
                            <form action="{{ route('product.destroy', $product) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger ml-1">
                                    <i class="fas fa-trash"></i> 
                                    Delete
                                </button>
                                
                            </form>
                        </div>
                    </td>
                  </tr>
                  @endforeach
              </tbody>
          </table>
           


    </div>
  </section>

</main><!-- End #main -->


@include('theme.footer');

<!-- JavaScript for DataTable, Search Filter, and Pagination -->

