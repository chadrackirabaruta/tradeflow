

@include('theme.head');


@include('theme.header')


  <!-- ======= Sidebar ======= -->
  @include('theme.sidebar');
 <!-- End Sidebar-->
<!-- Assuming isAdmin() is a method to check admin status -->

      <main id="main" class="main">
    
        <div class="pagetitle">
          <!-- <h1>Dashboard</h1> -->
          <nav>
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="{{ route('pages.index') }}">Dashboard</a></li>
            </ol>
          </nav>
        </div><!-- End Page Title -->
        @include('theme.success')
    
        <section class="section dashboard">
          <div class="row">
       
    
            <!-- Left side columns -->
         
            <div class="col-lg-8">
              <div class="row">    
                
                <!--Total customer card-->
               
                @if(  auth()->user()->role == 'admin'  
            OR auth()->user()->customersdashboard == 'yes' )
    

    <div class="col-xxl-2 col-xl-6">
      <div class="card info-card customers-card">
          <div class="card-body">
              <h5 class="card-title">Total Customers <span>| {{ $report_title }}</span></h5>
  
              <div class="d-flex align-items-center">
                  <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-success text-white">
                      <i class="fas fa-user"></i>
                  </div>
                  <div class="ps-3">
                      <h6>{{ \App\Models\customer::count() }}</h6> Customers
                      <!-- <span class="text-danger small pt-1 fw-bold">12%</span> 
                      <span class="text-muted small pt-2 ps-1">decrease</span> -->
                  </div>
              </div>
          </div>
      </div>
  </div>
  
                    @endif
              
                <!--End Total Customer card-->

                  <!--Total Suppliers-->
                  @if(  auth()->user()->role == 'admin'  
            OR auth()->user()->suppliersdashboard == 'yes' )
              <div class="col-xxl-2 col-xl-6">
                <div class="card info-card customers-card">
                    <div class="card-body">
                        <h5 class="card-title">Total Suppliers <span>| {{ $report_title }}</span></h5>
            
                        <div class="d-flex align-items-center">
                            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-primary text-white">
                                <i class="fas fa-briefcase"></i>
                            </div>
                            <div class="ps-3">
                                <h6>{{ \App\Models\supplier::count() }}</h6> Suppliers
                                <!-- <span class="text-danger small pt-1 fw-bold">12%</span> 
                                <span class="text-muted small pt-2 ps-1">decrease</span> -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
                @endif
                  <!-- End Total suppliers -->

                  <!-- Customers Card -->


                  @if(  auth()->user()->role == 'admin'  
            OR auth()->user()->suppliersdashboard == 'yes' )
                  <div class="col-xxl-4 col-xl-12">
      
                    <div class="card info-card customers-card">
      
                      <div class="filter">
                        <a class="icon" href="#" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></a>
                        <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                          <li class="dropdown-header text-start">
                            <h6>Filter</h6>
                          </li>
      
                          <li><a class="dropdown-item" href="{{ route('dayReport') }}">Today</a></li>
                          <li><a class="dropdown-item" href="{{ route('monthReport') }}">This Month</a></li>
                          <li><a class="dropdown-item" href="{{ route('yearReport') }}">This Year</a></li>
                        </ul>
                      </div>
      
                      <div class="card-body">
                        <h5 class="card-title">Customers Served <span>| {{ $report_title }}</span></h5>
      
                        <div class="d-flex align-items-center">
                          <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                            <i class="bi bi-people"></i>
                          </div>
                          <div class="ps-3">
                            <h6>{{ $total_customer }} Customers </h6>
                            <!-- <span class="text-danger small pt-1 fw-bold">12%</span> 
                            <span class="text-muted small pt-2 ps-1">decrease</span> -->
      
                          </div>
                        </div>
      
                      </div>
                    </div>
      
                  </div>
                  <!-- End Customers Card -->
          @endif
                <!-- Reports -->

                @if(  auth()->user()->role == 'admin'  
            OR auth()->user()->salesdashboard == 'yes' )
                <div class="col-12">
                  <div class="card">
    
                    <div class="filter">
                      <a class="icon" href="#" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></a>
                      <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                        <li class="dropdown-header text-start">
                          <h6>Filter</h6>
                        </li>
    
                        <li><a class="dropdown-item" href="{{ route('dayReport') }}">Today</a></li>
                        <li><a class="dropdown-item" href="{{ route('monthReport') }}">This Month</a></li>
                        <li><a class="dropdown-item" href="{{ route('yearReport') }}">This Year</a></li>
                      </ul>
                    </div>
    
                    <div class="card-body">
                      <h5 class="card-title">Reports <span>/{{ $report_title }}</span></h5>
    
                      <!-- Line Chart -->
                       <!-- end Gder Graph -->
                      <h6>Sales Statistics</h6>
                      <canvas id="salesChart" width="100" height="50"></canvas>

                      <script type="text/javascript">
                          // Getting data from the Laravel controller
                          var salesData = @json($graph['salesData']);
                          var customersData = @json($graph['customersData']);
                          var revenuData = @json($graph['revenuData']);
                          var report_title = @json($report_title);

                          var axes='Months';
                          if(report_title=='This Month')
                          {
                            var axes='Days';
                          }
                          else if(report_title=='Today')
                          {
                            var axes='Hours';
                          }


                          
                          // Create gradient for the lines
                          var ctx = document.getElementById('salesChart').getContext('2d');
                          var gradientSales = ctx.createLinearGradient(0, 0, 0, 400);
                          gradientSales.addColorStop(0, 'rgba(75, 192, 192, 0.2)');
                          gradientSales.addColorStop(1, 'rgba(75, 192, 192, 0)');

                          var gradientRevenue = ctx.createLinearGradient(0, 0, 0, 400);
                          gradientRevenue.addColorStop(0, 'rgba(153, 102, 255, 0.2)');
                          gradientRevenue.addColorStop(1, 'rgba(153, 102, 255, 0)');

                          var gradientCustomers = ctx.createLinearGradient(0, 0, 0, 400);
                          gradientCustomers.addColorStop(0, 'rgba(255, 159, 64, 0.2)');
                          gradientCustomers.addColorStop(1, 'rgba(255, 159, 64, 0)');

                          var salesChart = new Chart(ctx, {
                              type: 'line', // You can change this to 'line', 'bar', 'pie', etc.
                              data: {
                                  labels: salesData.labels,
                                  datasets: [
                                      {
                                          label: 'Sales',
                                          data: salesData.data,
                                          borderColor: 'rgba(75, 192, 192, 1)',
                                          backgroundColor: gradientSales,
                                          fill: true,
                                          tension: 0.4, // Adds smooth curves to the lines
                                          pointBackgroundColor: 'rgba(75, 192, 192, 1)',
                                          pointBorderColor: '#fff',
                                          pointHoverBackgroundColor: '#fff',
                                          pointHoverBorderColor: 'rgba(75, 192, 192, 1)'
                                      },
                                      {
                                          label: 'Revenue',
                                          data: revenuData.data,
                                          borderColor: 'rgba(153, 102, 255, 1)',
                                          backgroundColor: gradientRevenue,
                                          fill: true,
                                          tension: 0.4, // Adds smooth curves to the lines
                                          pointBackgroundColor: 'rgba(153, 102, 255, 1)',
                                          pointBorderColor: '#fff',
                                          pointHoverBackgroundColor: '#fff',
                                          pointHoverBorderColor: 'rgba(153, 102, 255, 1)'
                                      },
                                      {
                                          label: 'Customers',
                                          data: customersData.data,
                                          borderColor: 'rgba(255, 159, 64, 1)',
                                          backgroundColor: gradientCustomers,
                                          fill: true,
                                          tension: 0.4, // Adds smooth curves to the lines
                                          pointBackgroundColor: 'rgba(255, 159, 64, 1)',
                                          pointBorderColor: '#fff',
                                          pointHoverBackgroundColor: '#fff',
                                          pointHoverBorderColor: 'rgba(255, 159, 64, 1)'
                                      }
                                  ]
                              },
                              options: {
                                  scales: {
                                      y: {
                                          beginAtZero: true,
                                          grid: {
                                              // display: false // Disable grid lines on y-axis
                                              color: 'rgba(200, 200, 200, 0.2)' // Enable horizontal grid lines
                                          },
                                          title: {
                                              display: true,
                                              text: 'Amount',
                                              font: {
                                                  size: 15
                                              }
                                          }
                                      },
                                      x: {
                                          grid: {
                                              display: false // Disable grid lines on x-axis
                                          },
                                          title: {
                                              display: true,
                                              text: axes,
                                              font: {
                                                  size: 15
                                              }
                                          }
                                      }
                                  },
                                  plugins: {
                                      legend: {
                                          display: true,
                                          position: 'top',
                                          labels: {
                                              font: {
                                                  size: 14
                                              }
                                          }
                                      },
                                      tooltip: {
                                          enabled: true,
                                          backgroundColor: 'rgba(0, 0, 0, 0.7)',
                                          titleFont: {
                                              size: 14
                                          },
                                          bodyFont: {
                                              size: 12
                                          },
                                          callbacks: {
                                              label: function(context) {
                                                  return context.dataset.label + ': ' + context.raw;
                                              }
                                          }
                                      }
                                  }
                              }
                          });
                      </script>
                      <!-- end Gder Graph -->
                    </div>
    
                  </div>
                </div>
                @endif
                <!-- End Reports -->

                    @if(  auth()->user()->role == 'admin'  
            OR auth()->user()->salesdashboard == 'yes' )
    
             
                <!-- Top Selling -->
             @if(isset($top_salling) AND !empty($top_salling))
                <div class="col-12">
                  <div class="card top-selling overflow-auto">
    
                    <div class="filter">
                      <a class="icon" href="#" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></a>
                      <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                        <li class="dropdown-header text-start">
                          <h6>Filter</h6>
                        </li>
    
                        <li><a class="dropdown-item" href="{{ route('dayReport') }}">Today</a></li>
                        <li><a class="dropdown-item" href="{{ route('monthReport') }}">This Month</a></li>
                        <li><a class="dropdown-item" href="{{ route('yearReport') }}">This Year</a></li>
                      </ul>
                    </div>
    
                    <div class="card-body pb-0">
                      <h5 class="card-title">Top Selling <span>| {{ $report_title }}</span></h5>
    
                      <table class="table table-borderless">
                        <thead>
                          <tr>
                            <th scope="col">Preview</th>
                            <th scope="col">Product</th>
                            <th scope="col">Frequency</th>
                            <th scope="col">Sold</th>
                            <th scope="col">Revenue</th>
                          </tr>
                        </thead>
                        <tbody>
                          
                        @php 
                            $limited_top_salling = $top_salling->take(10); 
                        @endphp
                        @foreach($limited_top_salling as $top_product)
                          @php 
                              $product_total = 0; 
                          @endphp
                         <tr>
                          @if (!empty($top_product->product->image))
                              <th scope="row">
                                  <a href="{{ route('product.show', $top_product->product->id) }}">
                                      <img src="{{ asset('product_images/'.$top_product->product->image) }}" style="height: 50px;">
                                  </a>
                              </th>
                          @else
                              <!-- Default image if no product image is available -->
                              <th scope="row">
                                  <a href="{{ route('product.show', $top_product->product->id) }}">
                                      <img src="{{ asset('gder_img/default_icon.png') }}" style="height: 50px;">
                                  </a>
                              </th>
                          @endif
                          <td>
                              <a href="{{ route('product.show', $top_product->product->id) }}" class="text-primary fw-bold">
                                  {{ $top_product->product->name }}
                              </a>
                          </td>
                          <td>{{ $top_product->frequency }}</td>
                          <td class="fw-bold">{{ $top_product->quantity.' '}} {{ $top_product->product->weight != 'single' ? $top_product->product->weight : '' }}</td>
                          <td>{{ number_format($top_product->amount, 1) }} RWF</td>
                      </tr>
                      
                        @endforeach
                        </tbody>
                      </table>
    
                    </div>
    
                  </div>
                </div>
                @endif
                <!-- End Top Selling -->
              @endif
          @if(  auth()->user()->role == 'admin'  
            OR auth()->user()->salesdashboard == 'yes' )
             
                  <!-- Recent Sales -->
         @if(isset($recent_sales) AND !empty($recent_sales))
                  <div class="col-12">
                    <div class="card recent-sales overflow-auto">
      
                      <div class="filter">
                        <a class="icon" href="#" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></a>
                        <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                          <li class="dropdown-header text-start">
                            <h6>Filter</h6>
                          </li>
      
                          <li><a class="dropdown-item" href="{{ route('dayReport') }}">Today</a></li>
                          <li><a class="dropdown-item" href="{{ route('monthReport') }}">This Month</a></li>
                          <li><a class="dropdown-item" href="{{ route('yearReport') }}">This Year</a></li>
                        </ul>
                      </div>
      
                      <div class="card-body">
                        <h5 class="card-title">Recent Sales <span>| {{ $report_title }}</span></h5>
      
                        <table class="table table-borderless datatable">
                          <thead>
                            <tr>
                              <th scope="col">Time</th>
                              <th scope="col">Customer</th>
                              <th scope="col">Product</th>
                              <th scope="col">Amount</th>
                              <th scope="col">Status</th>
                            </tr>
                          </thead>
                          <tbody>
                            @foreach($recent_sales as $recent_sale)
                            @php 
                                $total = 0; 
                            @endphp
                            <tr>
                              <th scope="row">
                                <a href="{{ route('sale.show', $recent_sale->id) }}">{{ $recent_sale->date }}</a>
                            </th>
                            <td>{{ $recent_sale->customer->first_name.' '.$recent_sale->customer->last_name }}</td>
                            <td>{{ $recent_sale->sale_products->count() }}</td>
                            
                               <td>    @foreach($recent_sale->sale_products as $sale_product)
                                        @php  
                                            $total += 
                                            ($sale_product->quantity * $sale_product->unit_price); 
                                        @endphp
                                    @endforeach
                                    {{ number_format($total,1)}} rwf
                                </td>
                                <td>
                                    @php
                                        $statusText = '';
                                        if ($recent_sale->status == 'canceled') {
                                            $statusText = 'Returned';
                                        } elseif ($recent_sale->status == 'done') {
                                            $statusText = 'Confirmed';
                                        } else {
                                            $statusText = $recent_sale->status;
                                        }
                                    @endphp
                                    @if($recent_sale->status=='empty')
                                        <b class="badge bg-info">
                                    @elseif($recent_sale->status=='pending')
                                        <b class="badge bg-warning">
                                    @elseif($recent_sale->status=='canceled')
                                        <b class="badge bg-danger">
                                    @elseif($recent_sale->status=='done')
                                        <b class="badge bg-success">
                                    @endif
                                        {{ $statusText }}</b>
                                </td>
                            </tr>
                        @endforeach
                        
                            
                          </tbody>
                        </table>
      
                      </div>
      
                    </div>
                  </div>

                  @endif
                  <!-- End Recent Sales -->
                @endif
    
              </div>
            </div><!-- End Left side columns -->
    
            <!-- Right side columns -->
            <div class="col-lg-4">
                            <!-- Product Card -->
                            @if(  auth()->user()->role == 'admin'  
            OR auth()->user()->productdashboard == 'yes' )
                            <div class="card info-card sales-card">
                            
                              <div class="card-body">
                                <h5 class="card-title">Total Products <span>| {{ $report_title }}</span></h5>
              
                                <div class="d-flex align-items-center">
                                  <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                    <i class="fas fa-box"></i>  `
                                  </div>
                                  <div class="ps-3">
                                    <h6>{{ \App\Models\product::count() }} Products</h6>
                                    <!-- <span class="text-success small pt-1 fw-bold">12%</span> <span class="text-muted small pt-2 ps-1">increase</span> -->
              
                                  </div>
                                </div>
                              </div>
                            </div>

                            @endif
                            <!-- End Product Card --> 
                            
                            @if(  auth()->user()->role == 'admin'  
            OR auth()->user()->salesdashboard == 'yes' )
    
          
                <!-- Sales Card -->
                     @if(isset($sales_done) AND !empty($sales_done))
          
                <div class="card info-card sales-card">
                  <div class="filter">
                    <a class="icon" href="#" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></a>
                    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                      <li class="dropdown-header text-start">
                        <h6>Filter</h6>
                      </li>
                      <li><a class="dropdown-item" href="{{ route('dayReport') }}">Today</a></li>
                      <li><a class="dropdown-item" href="{{ route('monthReport') }}">This Month</a></li>
                      <li><a class="dropdown-item" href="{{ route('yearReport') }}">This Year</a></li>
                    </ul>
                  </div>
                
                  <div class="card-body">
                    <h5 class="card-title">Sales  Done<span>| {{ $report_title }}</span></h5>
  
                    <div class="d-flex align-items-center">
                      <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                        <i class="bi bi-cart"></i>
                      </div>
                      <div class="ps-3">
                        <h6>{{ $sales_done }} Sales</h6>
                        <!-- <span class="text-success small pt-1 fw-bold">12%</span> <span class="text-muted small pt-2 ps-1">increase</span> -->
  
                      </div>
                    </div>
                  </div>
                </div>
             @endif
            @endif

            @if(  auth()->user()->role == 'admin'  
            OR auth()->user()->purchasedashboard == 'yes' )
                <!-- End Sales Card -->
                @if(isset($sales_done) AND !empty($sales_done))
                        <!-- Purchase-->
          
                        
                <div class="card info-card sales-card">
                  <div class="filter">
                    <a class="icon" href="#" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></a>
                    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                      <li class="dropdown-header text-start">
                        <h6>Filter</h6>
                      </li>
                      <li><a class="dropdown-item" href="{{ route('dayReport') }}">Today</a></li>
                      <li><a class="dropdown-item" href="{{ route('monthReport') }}">This Month</a></li>
                      <li><a class="dropdown-item" href="{{ route('yearReport') }}">This Year</a></li>
                    </ul>
                  </div>
                
                  <div class="card-body">
                    <h5 class="card-title">Purchase Done<span>| {{ $report_title }}</span></h5>
  
                    <div class="d-flex align-items-center">
                      <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                        <i class="bi bi-cart"></i>
                      </div>
                      <div class="ps-3">
                        <h6>{{ $sales_done }} Purchases</h6>
                        <!-- <span class="text-success small pt-1 fw-bold">12%</span> <span class="text-muted small pt-2 ps-1">increase</span> -->
  
                      </div>
                    </div>
                  </div>
                </div>
                @endif
              @endif
                <!-- End Purchase-->




              
                @if(  auth()->user()->role == 'admin'  
                OR auth()->user()->revenuedashboard == 'yes' )
            
              @if(isset($revenue) AND !empty($revenue))
                <!-- Revenue Card -->
                  <div class="card info-card revenue-card">
    
                    <div class="filter">
                      <a class="icon" href="#" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></a>
                      <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                        <li class="dropdown-header text-start">
                          <h6>Filter</h6>
                        </li>
    
                        <li><a class="dropdown-item" href="{{ route('dayReport') }}">Today</a></li>
                        <li><a class="dropdown-item" href="{{ route('monthReport') }}">This Month</a></li>
                        <li><a class="dropdown-item" href="{{ route('yearReport') }}">This Year</a></li>
                      </ul>
                    </div>
    
                    <div class="card-body">
                      <h5 class="card-title">Revenue <span>| {{ $report_title }}</span></h5>
    
                      <div class="d-flex align-items-center">
                        <div class="ps-3">
                          <h6>{{ number_format( $revenue,1 ) }}</h6>
                          <!-- <span class="text-success small pt-1 fw-bold">8%</span> <span class="text-muted small pt-2 ps-1">increase</span> -->
                        </div> 
                            &#160;&#160;&#160;  <!-- empty space -->
                        <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                            
                            <small class="text-primary">Rwf</small>
                        </div>
                        
                      </div>
                    </div>
    
                  </div>
                <!-- End Revenue Card -->
              @endif
              @endif

            @if(isset($recent_sales) AND !empty($recent_sales))
              <!-- Recent Activity -->
              @if(  auth()->user()->role == 'admin'  
            OR auth()->user()->salesdashboard == 'yes' )
              <div class="card">
                <div class="filter">
                  <a class="icon" href="#" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></a>
                  <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                    <li class="dropdown-header text-start">
                      <h6>Filter</h6>
                    </li>
    
                    <li><a class="dropdown-item" href="{{ route('dayReport') }}">Today</a></li>
                    <li><a class="dropdown-item" href="{{ route('monthReport') }}">This Month</a></li>
                    <li><a class="dropdown-item" href="{{ route('yearReport') }}">This Year</a></li>
                  </ul>
                </div>
    
                <div class="card-body">
                  <h5 class="card-title">Recent Activity <span>| {{ $report_title }}</span></h5>
              
                  <div class="activity"> 
              
                      @php 
                          $limited_sales = $recent_sales->take(10); 
                      @endphp
                      @foreach($limited_sales as $recent_sale)
                          @php 
                              $recent_total = 0; 
                          @endphp
                          <div class="activity-item d-flex">
                              <div class="activite-label">
                                  @php
                                      $statusText = '';
                                      if ($recent_sale->status == 'done' || $recent_sale->status == 'done') {
                                          $statusText = 'Confirmed';
                                      } 
                                      elseif ($recent_sale->status == 'canceled' || $recent_sale->status == 'canceled') {
                                          $statusText = 'Rerurned';
                                      }
                                      
                                      else {
                                          $statusText = $recent_sale->status;
                                      }
                                  @endphp
                                  {{$statusText}}
                              </div>
                              @if($recent_sale->status=='empty')
                                  <i class='bi bi-circle-fill activity-badge text-info align-self-start'></i>
                              @elseif($recent_sale->status=='pending')
                                  <i class='bi bi-circle-fill activity-badge text-warning align-self-start'></i>
                              @elseif($recent_sale->status=='canceled')
                                  <i class='bi bi-circle-fill activity-badge text-danger align-self-start'></i>
                              @elseif($recent_sale->status=='done')
                                  <i class='bi bi-circle-fill activity-badge text-success align-self-start'></i>
                              @endif
                              
                              <div class="activity-content">
                                  <a class="fw-bold text-dark">
                                      {{ $recent_sale->customer->first_name.' '.$recent_sale->customer->last_name }}
                                  </a><br>{{$recent_sale->date}}
                              </div>
                              <div class="activity-content">
                                  @foreach($recent_sale->sale_products as $sale_product)
                                      @php  
                                          $recent_total += 
                                          ($sale_product->quantity * $sale_product->unit_price); 
                                      @endphp
                                  @endforeach
                                  {{ number_format($recent_total,1)}} Rwf
                              </div>
                          </div>
                      @endforeach 
                  </div>
              </div>
              
              </div>
              @endif
              <!-- End Recent Activity -->
            @endif

          </div><!-- End Right side columns -->
    
          </div>
        </section>




        






    
  
  </main><!-- End #main -->

  <!-- ======= Footer ======= -->

@include('theme.footer');
