@include('theme.head');

@include('theme.header');
@include('theme.sidebar');

<main id="main" class="main">
  <div class="pagetitle">
    <h1 style="font-family: 'Roboto', sans-serif; margin-left: 35px;">Users</h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('pages.index') }}">Home</a></li>
        <li class="breadcrumb-item">User</li>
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
            <h5 class="card-title">User List</h5>
            <a href="{{ route('user.create') }}" class="btn btn-primary mb-3"> <i class="fas fa-plus"></i> New User</a>
            
            <div class="table-responsive">
              <table id="users-table" class="DataTable table table-bordered table-striped">
                <thead>
                  <tr>  
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th scope="col">Actions</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($user as $user)
                  <tr> 
                    <td>{{ $user->name }}</td> 
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->role }}</td>  
                    <td>
                      <div class="btn-group" role="group">
                        <a href="{{ route('user.show', $user) }}" class="btn btn-primary">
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

@include('theme.footer');

<!-- JavaScript for DataTable, Search Filter, and Pagination -->
<script>
  document.addEventListener('DOMContentLoaded', function () {
    $('#users-table').DataTable({
      responsive: true, // Make the table responsive
      paging: true,     // Enable pagination
      searching: true,  // Enable searching
      ordering: true,   // Enable column ordering
      lengthChange: true, // Enable changing page length
      autoWidth: false   // Disable automatic width calculation
    });
  });
</script>
