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
             <h1 style="font-family: 'Roboto', sans-serif; margin-left: 35px;">Users</h1>
              <nav>
                  <ol class="breadcrumb">
                      <li class="breadcrumb-item"><a href="{{ route('dashboard.index') }}">Home</a></li>
                      <li class="breadcrumb-item">User</li>
                      <li class="breadcrumb-item active">Show</li>
                  </ol>
              </nav>
          </div><!-- End Page Title -->
          @include('theme.success')

          <div class="container">
          
              <h1 class="text-3xl py-8">User Details</h1>
              <div class="card">
                <div class="card-body"> 
                    <p class="card-text">
                        <form action="{{ route('user.destroy', $user) }}" method="POST">
                            <a href="{{ route('user.edit', $user) }}" class="btn btn-warning ml-1">Edit</a>
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger ml-1">Delete</button>
                        </form>
                    </p>
                  
                    <h2 class="text-3xl border-b-2 py-8">{{ $user->name }}</h2>
                    <p class="card-text"><strong>Email:</strong>{{ $user->email }}</p>
                  </div>
              </div>
              <a href="{{ route('user.index') }}" class="btn btn-primary mt-3">Back to User List</a>
          </div>

      </main><!-- End #main -->

      <!-- ======= Footer ======= -->

      @include('theme.footer')

  </body>

  </html>

</div>
