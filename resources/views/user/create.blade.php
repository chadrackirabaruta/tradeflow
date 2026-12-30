<!DOCTYPE html>
<html lang="en">
@include('theme.head')

@include('theme.header')
@include('theme.sidebar')


<main id="main" class="main">

  <div class="pagetitle">
   <h1 style="font-family: 'Roboto', sans-serif; margin-left: 35px;">Users</h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('pages.index') }}">Dashboard</a></li>
        <li class="breadcrumb-item">User</li>
        <li class="breadcrumb-item active">Create</li>
      </ol>
    </nav>
  </div><!-- End Page Title -->
  @include('theme.success')

  <section class="section">
    <div class="row">
      <div class="col-lg-12">

        <div class="card">
          <div class="card-body">
            <h5 class="card-title">Create New User</h5>

            <!-- User Registration Form -->
            <form method="POST" action="{{ route('user.store', $user->id) }}" enctype="multipart/form-data">
              @csrf
         
             
              <div class="row mb-3">
                <label for="inputName" class="col-sm-2 col-form-label">Name</label>
                <div class="col-sm-10">
                  <input type="text" class="form-control" id="inputName" name="name" required>
                </div>
              </div>
              <div class="row mb-3">
                <label for="email" class="col-sm-2 col-form-label">email</label>
                <div class="col-sm-10">
                  <input type="email" step="0.01" class="form-control" id="email" name="email" required>
                </div>
              </div>

              <div class="row mb-3">
                <label for="password" class="col-sm-2 col-form-label">Password</label>
                <div class="col-sm-10">
                  <input type="password" step="0.01" class="form-control" id="password" name="password" required>
                </div>
              </div>
              
              <div class="row mb-3">
                <label for="assignRoles" class="col-sm-2 col-form-label">Role</label>
                <div class="col-sm-10">
                    <div class="checkbox-container">
                      <div class="row">
                        <label for="admin">
                            <input type="checkbox" id="admin" name="role" value="admin">
                            Admin
                        </label>
                      </div>
                    </div>
              </div>
            </div>





              
              </div>

              <div class="row mb-3">
                <div class="col-sm-10 offset-sm-2">
                  <button type="submit" class="btn btn-primary">Create User</button>
                </div>
              </div>

            </form><!-- End User Registration Form -->

          </div>
        </div>

      </div>


    </div>
  </section>

</main><!-- End #main -->


@include('theme.footer')
