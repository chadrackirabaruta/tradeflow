@include('theme.head');

@include('theme.header');
@include('theme.sidebar');



<main id="main" class="main">
    <div class="pagetitle">
       <h1 style="font-family: 'Roboto', sans-serif; margin-left: 35px;">Categories</h1>
    </div>
    <!-- End Page Title -->
@include('theme.success')


<div class="container">
    <div class="card">
        <form action="{{ route('category.destroy', $category) }}" method="POST">
            <a href="{{ route('category.edit', $category) }}" class="btn btn-warning mb-2">Edit</a>
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger mb-2">Delete</button>
        </form>
        <div class="card-body">
          

            <h2 class="text-3xl border-b-2 py-8">{{ $category->name }}</h2>
            <p><strong>Description:</strong> {{ $category->description }}</p>

            <div class="row">
                <div class="col-md-6">
                    @if ($category->created_at)
                    <p><strong>Created At:</strong> {{ $category->created_at->format('M d, Y h:i A') }}</p>
                    @endif
                </div>
                <div class="col-md-6">
                    @if ($category->updated_at)
                    <p><strong>Updated At:</strong> {{ $category->updated_at->format('M d, Y h:i A') }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <a href="{{ route('category.index') }}" class="btn btn-primary mt-3">Back to Categories</a>
</div>

@include('theme.footer');
</main>