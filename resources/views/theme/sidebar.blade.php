<?php

use App\Livewire\Actions\Logout;
use Livewire\Volt\Component;

new class extends Component
{
    /**
     * Log the current user out of the application.
     */
    public function logout(Logout $logout): void
    {
        $logout();

        $this->redirect('/', navigate: true);
    }
}; ?>
  
  
  <!-- ======= Sidebar ======= -->
  <aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

      <li class="nav-item">
        <a class="nav-link " href="{{ route('dashboard.index') }}">
          <i class="bi bi-grid"></i>
          <span>Dashboard</span>
        </a>
      </li><!-- End Dashboard Nav -->

    @if(  auth()->user()->role == 'admin' 
          OR auth()->user()->create_suppliers == 'yes'
          OR auth()->user()->read_suppliers == 'yes'
          OR auth()->user()->update_suppliers == 'yes'
          OR auth()->user()->delete_suppliers == 'yes' )

        <li class="nav-item">     
          <a class="nav-link collapsed" data-bs-target="#supplier-nav" data-bs-toggle="collapse" href="#">
            <i class="bi bi-person"></i><span>Supplier</span><i class="bi bi-chevron-down ms-auto"></i>
          </a>
          <ul id="supplier-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
            @if(  auth()->user()->role == 'admin' 
            OR auth()->user()->create_suppliers == 'yes' )
              <li>
                <a href="{{ route('supplier.create') }}" class="">
                  <i class="bi bi-circle"></i><span>New supplier</span>
                </a>
              </li>
            @endif
          
            @if(  auth()->user()->role == 'admin'  
            OR auth()->user()->read_suppliers == 'yes' )
              <li>
                <a href="{{ route('supplier.index') }}">
                  <i class="bi bi-circle"></i><span>List supplier</span>
                </a>
              </li>
            @endif
          </ul>
        </li>

    @endif

    @if(  auth()->user()->role == 'admin' 
        OR auth()->user()->create_customers == 'yes'
        OR auth()->user()->read_customers == 'yes'
        OR auth()->user()->update_customers == 'yes'
        OR auth()->user()->delete_customers == 'yes' )
      <li class="nav-item">     
        <a class="nav-link collapsed" data-bs-target="#tables-nav" data-bs-toggle="collapse" href="#">
          <i class="bi bi-people"></i><span>Customer</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="tables-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">

          @if(  auth()->user()->role == 'admin' 
                OR auth()->user()->create_customers == 'yes' )
            <li>
              <a href="{{ route('customer.create') }}" class="">
                <i class="bi bi-circle"></i><span>New Customer</span>
              </a>
            </li>
          @endif

          @if(  auth()->user()->role == 'admin'  
                OR auth()->user()->read_customers == 'yes' )
            <li>
              <a href="{{ route('customer.index') }}">
                <i class="bi bi-circle"></i><span>List Customer</span>
              </a>
            </li>
          @endif
        </ul>
      </li>
    @endif


    @if(  auth()->user()->role == 'admin' 
    OR auth()->user()->create_categories == 'yes'
    OR auth()->user()->read_categories == 'yes'
    OR auth()->user()->update_categories == 'yes'
    OR auth()->user()->delete_categories == 'yes' )
<li class="nav-item">
  <a class="nav-link collapsed" data-bs-target="#forms-nav" data-bs-toggle="collapse" href="#" class="">
    <i class="bi bi-journal-text"></i><span>Category</span><i class="bi bi-chevron-down ms-auto"></i>
  </a>
  <ul id="forms-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
    
    @if(  auth()->user()->role == 'admin' 
          OR auth()->user()->create_categories == 'yes' )
      <li>
        <a href="{{ route('category.create') }}">
          <i class="bi bi-circle"></i><span>New Category</span>
        </a>
      </li>
    @endif
  
    @if(  auth()->user()->role == 'admin'  
          OR auth()->user()->read_categories == 'yes' )
      <li>
        <a href="{{ route('category.index') }}">
          <i class="bi bi-circle"></i><span>List Category</span>
        </a>
      </li> 
    @endif
  </ul>
</li><!-- End Forms Nav -->

@endif 




@if(  auth()->user()->role == 'admin' 
OR auth()->user()->create_products == 'yes'
OR auth()->user()->read_products == 'yes'
OR auth()->user()->update_products == 'yes'
OR auth()->user()->delete_products == 'yes' )
<li class="nav-item">
<a class="nav-link collapsed" data-bs-target="#components-nav" data-bs-toggle="collapse" href="#">
  <i class="bi bi-menu-button-wide"></i><span>Products</span><i class="bi bi-chevron-down ms-auto"></i>
</a>
<ul id="components-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
  @if(  auth()->user()->role == 'admin' 
        OR auth()->user()->create_products == 'yes' )
        <li>
          <a href="{{ route('product.create') }}">
            <i class="bi bi-circle"></i><span>New Product</span>
          </a>
        </li>
  @endif
  @if(  auth()->user()->role == 'admin'  
        OR auth()->user()->read_products == 'yes' )
        <li>
          <a href="{{ route('product.index') }}">
            <i class="bi bi-circle"></i><span>List Product</span>
          </a>
        </li>
  @endif

</ul>
</li><!-- End Components Nav -->
@endif


    @if(  auth()->user()->role == 'admin' 
          OR auth()->user()->create_sales == 'yes'
          OR auth()->user()->read_sales == 'yes'
          OR auth()->user()->update_sales == 'yes'
          OR auth()->user()->delete_sales == 'yes' )
          <li class="nav-item">     
              <a class="nav-link collapsed" data-bs-target="#sales-nav" data-bs-toggle="collapse" href="#">
                  <i class="bi bi-currency-dollar"></i><span>Sales</span><i class="bi bi-chevron-down ms-auto"></i>
              </a>
              <ul id="sales-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
                  @if(  auth()->user()->role == 'admin' 
                      OR auth()->user()->create_sales == 'yes' )
                    <li>
                        <a href="{{ route('sale.create') }}" class="">
                            <i class="bi bi-shop"></i><span>New Sales|POS</span>
                        </a>
                    </li>
                  @endif

                  @if(  auth()->user()->role == 'admin'  
                        OR auth()->user()->read_sales == 'yes' )
                      <li>
                          <a href="{{ route('sale.index') }}">
                              <i class="bi bi-circle"></i><span>List All Sales</span>
                          </a>
                      </li>
                  @endif
              </ul>
            </li>
    @endif

    @if(  auth()->user()->role == 'admin' 
          OR auth()->user()->create_purchases == 'yes'
          OR auth()->user()->read_purchases == 'yes'
          OR auth()->user()->update_purchases == 'yes'
          OR auth()->user()->delete_purchases == 'yes' )
          <li class="nav-item">     
            <a class="nav-link collapsed" data-bs-target="#purchase-nav" data-bs-toggle="collapse" href="#">
                <i class="bi bi-cart4"></i><span>Purchase</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="purchase-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
                
                @if(  auth()->user()->role == 'admin' 
                      OR auth()->user()->create_purchases == 'yes' )
                  <li>
                      <a href="{{ route('purchase.create') }}" class="">
                          <i class="bi bi-shop"></i><span>New Purchase</span>
                      </a>
                  </li>
                @endif


                @if(  auth()->user()->role == 'admin'  
                        OR auth()->user()->read_purchases == 'yes' )
                  <li>
                      <a href="{{ route('purchase.index') }}">
                          <i class="bi bi-circle"></i><span>List All Purchases</span>
                      </a>
                  </li>
                @endif

            </ul>
          </li>
    @endif

  
    
    <li class="nav-heading">Reports</li>
    @if(  auth()->user()->role == 'admin' 
          OR auth()->user()->empty_sales == 'yes'
          OR auth()->user()->pending_sales == 'yes'
          OR auth()->user()->canceled_sales == 'yes'
          OR auth()->user()->done_sales == 'yes' )
          <li class="nav-item">     
            <a class="nav-link collapsed" data-bs-target="#report-nav" data-bs-toggle="collapse" href="#">
                <i class="bi bi-file-earmark-bar-graph"></i><span>Sales Reports</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="report-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
                @if(  auth()->user()->role == 'admin'  
                    OR auth()->user()->empty_sales == 'yes' )

               <li>
            <a href="{{ route('done_sales') }}">
           <i class="bi bi-circle"></i><span>Confirmed Sales</span>
           </a>
           </li>
                    <li>
                        <a href="{{ route('empty_sales') }}">
                            <i class="bi bi-circle"></i><span>Empty Sales</span>
                        </a>
                    </li>
                @endif

                @if(  auth()->user()->role == 'admin'  
                    OR auth()->user()->pending_sales == 'yes' )
                    <li>
                        <a href="{{ route('pending_sales') }}">
                            <i class="bi bi-circle"></i><span>Pending Sales</span>
                        </a>
                    </li>
                @endif

                @if(  auth()->user()->role == 'admin'  
                    OR auth()->user()->canceled_sales == 'yes' )
                    <li>
                        <a href="{{ route('canceled_sales') }}">
                            <i class="bi bi-circle"></i><span>Returned Sales</span>
                        </a>
                    </li>
                @endif
          
                @if(  auth()->user()->role == 'admin'  
                    OR auth()->user()->done_sales == 'yes' )
                 
               
                    <li>
                        <a href="{{ route('benefit_report') }}">
                            <i class="bi bi-circle"></i><span>Benefit Report</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('trending_products_report') }}">
                            <i class="bi bi-circle"></i><span>Trending Products Report</span>
                        </a>
                    </li>
                @endif
            </ul>
          </li>
    @endif

    @if(  auth()->user()->role == 'admin' 
          OR auth()->user()->empty_purchases == 'yes'
          OR auth()->user()->pending_purchases == 'yes'
          OR auth()->user()->canceled_purchases == 'yes'
          OR auth()->user()->done_purchases == 'yes' )
          <li class="nav-item">     
            <a class="nav-link collapsed" data-bs-target="#sales-report-nav" data-bs-toggle="collapse" href="#">
                <i class="bi bi-file-earmark-bar-graph"></i><span>Purchases Reports</span><i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="sales-report-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">

              @if(  auth()->user()->role == 'admin'  
              OR auth()->user()->done_purchases == 'yes' )
          <li>
              <a href="{{ route('done_purchases') }}">
                  <i class="bi bi-circle"></i><span>Confirmed Purchases</span>
              </a>
          </li>

          <li>
              <a href="{{ route('trending_products_report_purchase') }}">
                  <i class="bi bi-circle"></i><span>Trending Products Report</span>
              </a>
          </li>
        @endif
            @if(  auth()->user()->role == 'admin'  
                    OR auth()->user()->empty_purchases == 'yes' )
                <li>
                    <a href="{{ route('empty_purchases') }}">
                        <i class="bi bi-circle"></i><span>Empty Purchases</span>
                    </a>
                </li>
              @endif

              @if(  auth()->user()->role == 'admin'  
                    OR auth()->user()->pending_purchases == 'yes' )
                <li>
                    <a href="{{ route('pending_purchases') }}">
                        <i class="bi bi-circle"></i><span>Pending Purchases</span>
                    </a>
                </li>
              @endif

              @if(  auth()->user()->role == 'admin'  
                    OR auth()->user()->canceled_purchases == 'yes' )
                <li>
                    <a href="{{ route('canceled_purchases') }}">
                        <i class="bi bi-circle"></i><span>Returned Purchases</span>
                    </a>
                </li>
              @endif

           
            </ul>
          </li>
    @endif

    @if(  auth()->user()->role == 'admin'  
        OR auth()->user()->stock_report == 'yes' )
        <li class="nav-item">     
          <a class="nav-link collapsed" data-bs-target="#stock-nav" data-bs-toggle="collapse" href="#">
              <i class="bi bi-archive"></i><span>Stock</span><i class="bi bi-chevron-down ms-auto"></i>
          </a>
          <ul id="stock-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav"> 
              <li>
                  <a href="{{ route('stock_report') }}">
                      <i class="bi bi-file-earmark-bar-graph"></i><span>Stock Report</span>
                  </a>
              </li>
          </ul>
        </li>
    @endif
    
    @if(auth()->user()->role == 'admin') 
      <li class="nav-heading">Settings</li>

      <!-- Settings  -->

        <li class="nav-item">     
          <a class="nav-link collapsed" data-bs-target="#setting-nav" data-bs-toggle="collapse" href="#">
              <i class="bi bi-gear"></i><span>Settings</span><i class="bi bi-chevron-down ms-auto"></i>
          </a>
          <ul id="setting-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
              <li>
                  <a href="{{ route('user.index') }}">
                      <i class="bi bi-arrow-down-circle"></i><span>List Users</span>
                  </a>
              </li>
              <li>
                <a href="{{ route('logs.index') }}">
                    <i class="bi bi-arrow-down-circle"></i><span>System Logs</span>
                </a>
            </li>
          </ul>
        </li>
    @endif
    
                    
    
    
    
    <!-- End settings  -->

                                      <!-- <li class="nav-item">
                                        <a class="nav-link collapsed" href="{{route('profile')}}">
                                          <i class="bi bi-person"></i>
                                          <span>Profile</span>
                                        </a>
                                      </li> -->
                                      
                                      <!-- End Profile Page Nav -->

                                      <!-- 
                                        <li class="nav-item">
                                          <a class="nav-link collapsed" href="{{route('logout')}}">
                                              <i class="bi bi-envelope"></i>
                                              <span>Logout</span>
                                          </a>
                                      </li>
                                      -->
                    
                    <!-- End Contact Page Nav -->

      </li><!-- End Blank Page Nav -->

    </ul>

  </aside><!-- End Sidebar-->





