<div>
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
               <h1 style="font-family: 'Roboto', sans-serif; margin-left: 35px;">Suppliers</h1> 
            </div>
            <!-- End Page Title -->
                @include('theme.success')
        
                <div class="container">
                    <div class="card">
                        <form action="{{ route('supplier.destroy', $supplier) }}" method="POST">
                            <a href="{{ route('supplier.edit', $supplier) }}" class="btn btn-warning mb-2">Edit</a>
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger mb-2">Delete</button>
                        </form>
                        <div class="card-body">
                            <h2 class="text-3xl border-b-2 py-8">{{ $supplier->first_name }} {{ $supplier->last_name }}</h2>
                            <p class="card-text"><strong>Email:</strong> {{ $supplier->email }}</p>
                            <p class="card-text"><strong>Phone:</strong> {{ $supplier->phone }}</p>
                            <p class="card-text"><strong>Address:</strong> {{ $supplier->address }}</p>
                            @if ($supplier->created_at)
                                <p class="card-text"><strong>Created At:</strong>
                                    {{ $supplier->created_at->format('M d, Y h:i A') }}</p>
                            @endif
                            @if ($supplier->updated_at)
                                <p class="card-text"><strong>Updated At:</strong>
                                    {{ $supplier->updated_at->format('M d, Y h:i A') }}</p>
                            @endif
                        </div>
                    </div>
                    <a href="{{ route('supplier.index') }}" class="btn btn-primary mt-3">Back to supplier List</a>
                </div>
        
            </main><!-- End #main -->
        
            <!-- ======= Footer ======= -->
        
            @include('theme.footer')
        
        </body>
        
        </html>
        
    </div>
    
</div>
