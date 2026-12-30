

@include('theme.head');

@include('theme.header');
@include('theme.sidebar');


<main id="main" class="main">

  <div class="pagetitle">
   <h1 style="font-family: 'Roboto', sans-serif; margin-left: 35px;">Help Page</h1>
  </div>
  <!-- End Page Title -->
  @include('theme.success')
  
  <section class="section">
    <div class="row">
      <div class="col-lg-12">

        <div class="container">
           <h1 style="font-family: 'Roboto', sans-serif; margin-left: 35px;">Help </h1>
            <p>Here you can find help regarding the usage of the system.</p>
            <!-- Add your help content here -->
        </div>
      </div>
    </div>
  </section>

  <section class="section">
   
  </section>
</main><!-- End #main -->


@include('theme.footer');

<!-- JavaScript for DataTable, Search Filter, and Pagination -->

