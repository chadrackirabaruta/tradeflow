<div>
    <!DOCTYPE html>
    <html lang="en">

    @include('theme.head')

    <body>
        @include('theme.header')
        <!-- ======= Sidebar ======= -->
        @include('theme.sidebar')
        <!-- End Sidebar -->
        
        <main id="main" class="main">
            <div class="pagetitle">
                <h1>Purchases</h1>
            </div>
            <!-- End Page Title -->
            @include('theme.success')
            <div class="container">
                <p>
                    <form action="{{ route('purchase.destroy', $purchase) }}" method="POST">
                        <a href="{{ route('purchase.index') }}" class="btn btn-primary ml-1">Back to Purchase List</a>
                        <a href="{{ route('purchase.edit', $purchase) }}" class="btn btn-warning ml-1">Edit</a>
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger ml-1">Delete</button>
                    </form>
                </p>
                <div class="card" style="width: 100%;">
                    <div class="card-body"><br>
                        <h2 class="text-3xl"><strong>Supplier:</strong> 
                          @if($purchase->supplier) 
                            {{ $purchase->supplier->first_name.' '.$purchase->supplier->last_name }}
                          @endif
                        </h2>
                        <p class="card-text"><strong>Date:</strong> {{ $purchase->date->format('M d, Y h:i A') }}</p>
                        <p class="card-text"><strong>Status:</strong> {{ $purchase->status }}</p>
                        <p class="card-text"><strong>Created By: </strong>{{ $purchase->user->name }}</p>
                        <p class="card-text border-b-2"><strong>Items:</strong> {{ $purchase->purchase_products->count() }} </p>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Products</h5>
                        
                        <div class="table-responsive">
                            <table id="purchase-products-table" class="table table-striped DataTable">
                                <thead>
                                    <tr>  
                                        <th>Image</th>
                                        <th>Name</th>
                                        <th>Stock</th>
                                        <th>Category</th>
                                        <th>Quantity</th>
                                        <th>Price</th>
                                        <th>Amount</th>
                                        @if($purchase->status != 'done')
                                            <th scope="col">Actions</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody>
                                    @if($purchase->purchase_products)
                                        @php 
                                            $total = 0; 
                                        @endphp
                                        @foreach($purchase->purchase_products as $purchase_product)
                                            @php 
                                                $total += ($purchase_product->quantity * $purchase_product->unit_price); 
                                            @endphp
                                            <tr> 
                                                @if (!empty($purchase_product->product->image))
                                                    <td><img src="{{ asset('product_images/'.$purchase_product->product->image) }}" style="height: 50px;"></td>
                                                @else
                                                    <td><img src="{{ asset('gder_img/default_icon.png') }}" style="height: 50px;"></td>
                                                @endif
                                                
                                                <td>{{ $purchase_product->product ? $purchase_product->product->name : '' }}</td>
                                                <td>{{ $purchase_product->product ? $purchase_product->product->quantity_available : '' }}</td>
                                                <td>{{ $purchase_product->product->category ? $purchase_product->product->category->name : '' }}</td> 
                                                <td>{{ $purchase_product->quantity.' '}} {{ $purchase_product->product->weight != 'single' ? $purchase_product->product->weight : '' }}</td>
                                                <td>{{ $purchase_product->unit_price }}</td>
                                                <td>{{ $purchase_product->quantity * $purchase_product->unit_price }} Rwf</td>
                                                
                                                @if($purchase->status != 'done')
                                                    <td>
                                                        <div class="btn-group" role="group">
                                                            <form action="{{ route('purchase_product.destroy', $purchase_product) }}" method="POST">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-outline-info">
                                                                    <i class="bi bi-cart4"></i> 
                                                                    Remove
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </td>
                                                @endif
                                            </tr>
                                        
                                        @endforeach
                                    
                                        <tr>
                                            @if($purchase->status == 'done')
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        <form action="{{ route('cancel_purchase', $purchase) }}" method="POST" onsubmit="return confirm('Are you sure you want to return this purchase?');">
                                                            <input type="hidden" name="purchase_id" value="{{ $purchase->id }}">
                                                            <input type="hidden" name="status" value="returned">
                                                            @csrf
                                                            <button type="submit" class="btn btn-danger ml-1">Return Purchase</button>
                                                        </form>
                                                    </div>
                                                </td>
                                            @else
                                                <td></td>
                                            @endif
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td><b>TOTAL</b></td>
                                            <td><b>{{ $total }}</b></td>
                                            @if($purchase->status != 'done')
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        <form action="{{ route('save_purchase', $purchase) }}" method="POST">
                                                            <input type="hidden" name="purchase_id" value="{{ $purchase->id }}">
                                                            <input type="hidden" name="status" value="done">
                                                            @csrf
                                                            <button type="submit" class="btn btn-primary ml-1">Save Purchase</button>
                                                        </form>
                                                    </div>
                                                </td>
                                            @endif
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            @if($purchase->status != 'done')
                <section class="section">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card" style="width: 100%;">
                                <div class="card-body">
                                    <h5 class="card-title">Product List</h5>
                                    <div class="table-responsive">
                                        <table id="product-list-table" class="table table-striped DataTable">
                                            <thead>
                                                <tr>  
                                                    <th>Image</th>
                                                    <th>Name</th>
                                                    <th>Stock</th>
                                                    <th>Category</th>
                                                    <th>Weight</th>
                                                    <th></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($products as $product)
                                                <tr> 
                                                    @if (!empty($product->image))
                                                        <td><img src="{{ asset('product_images/'.$product->image) }}" style="height: 80px;"></td>
                                                    @else
                                                        <td><img src="{{ asset('gder_img/default_icon.png') }}" style="height: 80px;"></td>
                                                    @endif
                                                    <td>{{ $product->name }}</td>
                                                    <td>{{ $product->quantity_available.' '}} {{ $product->weight != 'single' ? $product->weight : '' }}</td>
                                                    <td>{{ $product->category ? $product->category->name : '' }}</td> 
                                                    <td>{{ $product->weight }}</td>
                                                    <td colspan="3">
                                                        <form action="{{ route('purchase_product.store') }}" method="POST">
                                                            @csrf
                                                            <input type="hidden" name="purchase_id" value="{{ $purchase->id }}">
                                                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                                                            <div style="display: flex; ">
                                                                <input type="number" name="quantity" placeholder="Quantity" step="0.01" required style="margin-right: 10px;">
                                                                <input type="number" name="unit_price" value="{{ $product->price }}" step="0.01" required style="margin-right: 10px;">
                                                                <button type="submit" class="btn btn-outline-success" style="width:150px;height:30px;">
                                                                    <i class="bi bi-cart4"></i> 
                                                                    Add
                                                                </button>
                                                            </div>
                                                        </form>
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
            @endif
        </main><!-- End #main -->

        <!-- ======= Footer ======= -->
        @include('theme.footer')

        <!-- DataTable Initialization -->
        <script>
            $(document).ready(function() {
                $('#purchase-products-table').DataTable({
                    responsive: true,
                    dom: 'Bfrtip',
                    buttons: [
                        'copy', 'csv', 'excel', 'pdf', 'print'
                    ]
                });
                $('#product-list-table').DataTable({
                    responsive: true,
                    dom: 'Bfrtip',
                    buttons: [
                        'copy', 'csv', 'excel', 'pdf', 'print'
                    ]
                });
            });
        </script>

    </body>

    </html>
</div>
