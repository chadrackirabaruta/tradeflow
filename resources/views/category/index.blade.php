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
    <div class="container-fluid">
      <div class="row">
        <div class="col-lg-12">

          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Category List</h5>
              <a href="{{ route('category.create') }}" class="btn btn-primary mb-3"> <i class="fas fa-plus"></i> New Category</a>
              <div class="table-responsive">
                <table id="categorys-table" class="datatable">
                  <thead>
                    <tr>
                      <th>Name</th>
                      <th>Description</th>
                      <th>Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($category as $category)
                    <tr>
                      <td>{{ $category->name }}</td>
                      <td>{{ $category->description }}</td>
                      <td>
                        <div class="btn-group" role="group">
                          <a href="{{ route('category.show', $category) }}" class="btn btn-primary">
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
    </div>
  </section>

</main><!-- End #main -->

@include('theme.footer')

<!-- JavaScript for DataTable, Search Filter, and Pagination -->
