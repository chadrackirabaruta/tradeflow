<!DOCTYPE html>
<html lang="en">
@include('theme.head')

@include('theme.header')
@include('theme.sidebar')


<main id="main" class="main">

  <div class="pagetitle">
   <h1 style="font-family: 'Roboto', sans-serif; margin-left: 35px;">Categories</h1>
  </div>
  <!-- End Page Title -->
  @include('theme.success')

  <section class="section">
    <div class="row">
      <div class="col-lg-12">

        <div class="card">
          <div class="card-body">
            <h5 class="card-title">Edit Category</h5>

            <!-- Category Registration Form -->
            <form method="POST" action="{{ route('category.update', $category->id) }}" enctype="multipart/form-data">
              @csrf
              @method('PUT')
              <div class="row mb-3">
                <label for="inputName" class="col-sm-2 col-form-label">Name</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="inputName" name="name" value="{{ old('name', $category->name) }}" required>
                </div>
              </div>
              <div class="row mb-3">
                <label for="inputDescription" class="col-sm-2 col-form-label">Description</label>
                <div class="col-sm-10">
                    <textarea class="form-control" id="inputDescription" name="description" required>{{ old('description', $category->description) }}</textarea>
                </div>
              </div>

              <div class="row mb-3">
                <div class="col-sm-10 offset-sm-2">
                  <button type="submit" class="btn btn-primary">Update Category</button>
                </div>
              </div>

            </form><!-- End Category Registration Form -->

          </div>
        </div>

      </div>
    </div>
  </section>

</main><!-- End #main -->


@include('theme.footer')
