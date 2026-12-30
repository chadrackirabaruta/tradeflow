<div>
    <!DOCTYPE html>
    <html lang="en">

    @include('theme.head')

    <body>
        @include('theme.header')
        @include('theme.sidebar')

        <main id="main" class="main">
            <div class="pagetitle">
                <h1 style="font-family: 'Roboto', sans-serif; margin-left: 80px;">Sales</h1>
            </div>
            @include('theme.success')
            <div class="container">
                <p>
                    <form action="{{ route('sale.destroy', $sale) }}" method="POST">
                        <a href="{{ route('sale.index') }}" class="btn btn-primary ml-1">Back to sale List</a>
                        <a href="{{ route('sale.edit', $sale) }}" class="btn btn-warning ml-1">Edit</a>
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger ml-1">Delete</button>
                    </form>
                </p>
                <div class="card" style="width: 100%;">
                    <div class="card-body"><br>
                        <h2 class="text-3xl"><strong>Customer:</strong> 
                          @if($sale->customer) 
                            {{ $sale->customer->first_name.' '.$sale->customer->last_name }}
                          @endif
                        </h2>
                        <p class="card-text"><strong>Date:</strong> {{ $sale->date->format('M d, Y h:i A') }}</p>
                        <p class="card-text"><strong>Status:</strong> {{ $sale->status }}</p>
                        <p class="card-text"><strong>Created By: </strong>{{ $sale->user->name }}</p>
                        <p class="card-text border-b-2"><strong>Items:</strong> {{ $sale->sale_products->count() }} </p>
                    </div>
                    <div class="card-body"> 
                        <h5 class="card-title">Products</h5>
                        
                        <div class="table-responsive">
                            <table id="bill-products-table" class="DataTable">
                                <thead>
                                    <tr>  
                                        <th>Image</th>
                                        <th>Name</th>
                                        
                                        <th>Category</th>
                                        <th>Quantity</th>
                                        <th>Price</th>
                                        <th>Discount</th>
                                        <th>Tax</th>
                                        <th>Amount</th>
                                        @if($sale->status != 'done')
                                            <th scope="col">Actions</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody>
                                    @if($sale->sale_products)
                                        @php 
                                            $subtotal = 0; 
                                            $totalDiscount = 0;
                                            $totalTax = 0;
                                        @endphp
                                        @foreach($sale->sale_products as $sale_product)
                                            @php 
                                                $amount = $sale_product->quantity * $sale_product->unit_price;
                                                $subtotal += $amount;
                                                $totalDiscount += $sale_product->discount;
                                                $totalTax += $sale_product->tax;

                                                $discountAmount = $sale_product->discount;
                                                $taxAmount = $sale_product->tax;
                                            @endphp
                                            <tr> 
                                                @if (!empty($sale_product->product->image))
                                                    <td><img src="{{ asset('product_images/'.$sale_product->product->image) }}" class="img-fluid" style="max-height: 50px;"></td>
                                                @else
                                                    <td><img src="{{ asset('gder_img/default_icon.png') }}" class="img-fluid" style="max-height: 50px;"></td>
                                                @endif
                                                
                                                <td>{{ $sale_product->product ? $sale_product->product->name : '' }}</td>
                                                
                                                <td>{{ $sale_product->product->category ? $sale_product->product->category->name : '' }}</td> 
                                                <td>{{ $sale_product->quantity.' '}} {{ $sale_product->product->weight != 'single' ? $sale_product->product->weight : '' }}</td>
                                                <td>{{ $sale_product->unit_price }}</td>
                                                 <td>{{ $discountAmount }} Rwf</td>
                                                <td>{{ $taxAmount }} Rwf</td>
                                                <td>{{ $amount }} Rwf</td>
                                                
                                                @if($sale->status != 'done')
                                                    <td >
                                                        <div class="btn-group" role="group">
                                                            <form action="{{ route('sale_product.destroy', $sale_product) }}" method="POST">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-outline-info" style="width: 100px">
                                                                    <i class="bi bi-trash"></i> 
                                                                    Remove
                                                                </button>
                                                                
                                                            </form>
                                                        </div>
                                                    </td>
                                                @endif
                                            </tr>
                                        
                                        @endforeach
                                        
                                        
                                        <!-- Summary Section in the Same Table -->
                                        <tr>
                                            <td colspan="7"></td>
                                            <td style="font-size: 16;font-family:Georgia, 'Times New Roman', Times, serif;width:16px"><b>SUB TOTAL</b></td>
                                            <td style="font-size: 20;font-family:Georgia, 'Times New Roman', Times, serif"><b id="subtotal">{{ $subtotal }}</b> Rwf</td>
                                            <td></td>
                                        </tr>
                                        <tr>
                                            <td colspan="7"></td>
                                            <td><b>Total Discount</b></td>
                                            <td style="font-size: 20;color:coral">
                                                <b id="total-discount">{{ $totalDiscount }}</b> RWF
                                            </td>
                                            <td></td>
                                        </tr>
                                        <tr>
                                            <td colspan="7"></td>
                                            <td><b>Total Tax</b></td>
                                            <td style="font-size: 20;color:coral">
                                                <b id="total-tax">{{ $totalTax }}</b> RWF
                                            </td>
                                            <td></td>
                                        </tr>
                                        <tr>
                                            <td colspan="7"></td>
                                            <td style="font-size: 32;font-family:Georgia, 'Times New Roman', Times, serif"><b>TOTAL</b></td>
                                            <td style="font-size: 30;color:coral;width:24%;"><b id="total-amount">{{ $subtotal + $totalTax - $totalDiscount }}</b> RWF</td>
                                            <td></td>
                                        </tr>
                                        @if($sale->status != 'done')
                                        
                                            <tr>
                                                <td colspan="7"></td>
                                                <td></td>
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        <form action="{{ route('save_sale', $sale) }}" method="POST">
                                                            <input type="hidden" name="sale_id" value="{{$sale->id}}">
                                                            <input type="hidden" name="status" value="done">
                                                            @csrf
                                                            <button type="submit" class="btn btn-primary ml-1">
                                                                <i class="fas fa-save"></i> Save Sale
                                                            </button>
                                                            
                                                        </form>
                                                        <form action="{{ route('sale.generateBill', $sale->id) }}" method="POST">
                                                            @csrf
                                                            <a href="{{ route('sale.generateBill', $sale->id) }}" class="btn btn-green ml-1" >
                                                                <i class="fas fa-print"></i> Print Bill
                                                            </a>
                                                        </form>
                                                    </div>
                                                </td>
                                                <td></td>

                                                
                                            </tr>

                                        @endif
                                         <tr>
                                            @if($sale->status == 'done')
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        <form action="{{ route('cancel_sale', $sale) }}" method="POST">
                                                            <input type="hidden" name="sale_id" value="{{$sale->id}}">
                                                            <input type="hidden" name="status" value="canceled">
                                                            @csrf
                                                            <button type="submit" class="btn btn-danger ml-1">Return Sale</button>
                                                        </form>
                                                    </div>
                                                </td>
                                            @else
                                                <td></td>
                                            @endif

                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            @if($sale->status != 'done')
                <section class="section">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card" style="width: 100%;">
                                <div class="card-body">
                                    <h5 class="card-title">Product List</h5>
                                    <div class="table-responsive">
                                        <input type="text" id="search-box" placeholder="Search for products..." class="form-control mb-3" style="width: 300px;">

                                        <table id="products-table" class="table table-striped DataTable">
                                            <thead>
                                                <tr>
                                                    <th>Image</th>
                                                    <th>Name</th>
                                                    <th>Stock</th>
                                                    <th>Category</th>
                                                    <th>Weight</th>
                                                    <th>Quantity</th>
                                                    <th>Price</th>
                                                    <th>Discount</th>
                                                    <th>Tax</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($products as $product)
                                                <tr>
                                                    <!-- Product Image -->
                                                    <td>
                                                        @if (!empty($product->image))
                                                            <img src="{{ asset('product_images/'.$product->image) }}" class="img-fluid" style="max-height: 80px;">
                                                        @else
                                                            <img src="{{ asset('gder_img/default_icon.png') }}" class="img-fluid" style="max-height: 80px;">
                                                        @endif
                                                    </td>
                                                    <!-- Product Name -->
                                                    <td>{{ $product->name }}</td>
                                                    <!-- Product Stock -->
                                                    <td>{{ $product->quantity_available . ' ' . ($product->weight != 'single' ? $product->weight : '') }}</td>
                                                    <!-- Product Category -->
                                                    <td>{{ $product->category ? $product->category->name : '' }}</td>
                                                    <!-- Product Weight -->
                                                    <td>{{ $product->weight }}</td>
                                                    <td colspan="6">
                                                        <!-- Form for Adding Product to Sale -->
                                                        <form action="{{ route('sale_product.store') }}" method="POST">
                                                            @csrf
                                                            <input type="hidden" name="sale_id" value="{{ $sale->id }}">
                                                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        
                                                            <!-- Quantity Input -->
                                                            <div style="display: flex;">
                                                                <input type="number" name="quantity" placeholder="Quantity" step="0.01" required class="form-control" style="width: 100px;">
                                                                <input type="number" name="unit_price" placeholder="Price" step="0.01" required class="form-control" value="{{ $product->price }}" style="width: 100px;margin-left:6%">
                                                                <input type="number" name="discount" placeholder="Discount" step="1" min="0" class="form-control" value="0" style="width: 100px; margin-left: 6%;">
                                                                <input type="number" name="tax" placeholder="Tax" step="1" min="0" class="form-control" value="0" style="width: 100px; margin-left: 6%;">
                                                                <button type="submit" class="btn btn-outline-success d-flex align-items-center" style="width: 100px;height:20px;margin-left:5%">
                                                                    <i class="bi bi-cart4 me-2"></i> Add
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

        @include('theme.footer')

        <style>
            .btn-green {
                background-color: #28a745;
                border-color: #28a745;
                color: white;
            }

            .btn-green:hover {
                background-color: #218838;
                border-color: #1e7e34;
            }

            .btn-green i {
                margin-right: 5px;
            }
        </style>
          <script>
            document.getElementById('search-box').addEventListener('keyup', function() {
                var searchTerm = this.value.toLowerCase();
                var rows = document.querySelectorAll('#products-table tbody tr');
            
                rows.forEach(function(row) {
                    var text = row.innerText.toLowerCase();
                    row.style.display = text.includes(searchTerm) ? '' : 'none';
                });
            });
            </script>
    </body>
    </html>
</div>
