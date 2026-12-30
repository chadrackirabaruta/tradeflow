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

  <!-- ======= Header ======= -->
  <header id="header" class="header fixed-top d-flex align-items-center">

    <div class="d-flex align-items-center justify-content-between">
      <a href="{{ route('pages.index') }}" class="logo d-flex align-items-center">
        <img src="/assets/img/logo.png" alt="">
        <span class="d-none d-lg-block">Claude B.Shopping</span>
      </a>
      <i class="bi bi-list toggle-sidebar-btn"></i>
    </div><!-- End Logo -->

  

    <nav class="header-nav ms-auto">
      <ul class="d-flex align-items-center">

        <li class="nav-item dropdown">
          <a class="nav-link nav-icon" href="#" data-bs-toggle="dropdown">
              <i class="bi bi-bell"></i>
              <span class="badge bg-primary badge-number">{{ $lowStockCount }}</span>
          </a><!-- End Notification Icon -->
      
          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow notifications">
              <li class="dropdown-header">
                  You have {{ $lowStockCount }} low stock Product
                  <a href="{{route('product.index')}}"><span class="badge rounded-pill bg-primary p-2 ms-2">View all</span></a>
              </li>
              
              <li>
                  <hr class="dropdown-divider">
              </li>
              
              @forelse ($lowStockProducts as $product)
                <a href="{{ route('product.show', $product) }}">  <li class="notification-item">
                      <i class="bi bi-exclamation-circle text-warning"></i>
                      <div>
                          <h4>{{ $product->name }}</h4>
                          <p>Category: {{ $product->category->name }}</p>
                          <p>Stock: {{ $product->quantity_available }}</p>
                     </a> </div>
                  </li>
      
                  <li>
                      <hr class="dropdown-divider">
                  </li>
              @empty
                  <li class="notification-item">
                      <i class="bi bi-info-circle text-primary"></i>
                      <div>
                          <h4>No low stock products</h4>
                      </div>
                  </li>
                  
                  <li>
                      <hr class="dropdown-divider">
                  </li>
              @endforelse
              
             
          </ul><!-- End Notification Dropdown Items -->
      </li>
      <!-- End Notification Dropdown Items -->
      </li>
      
       <!-- End Notification Nav -->

        <li class="nav-item dropdown">

          <a class="nav-link nav-icon" href="#" data-bs-toggle="dropdown">
            <i class="bi bi-chat-left-text"></i>
            <span class="badge bg-success badge-number">0</span>
          </a><!-- End Messages Icon -->

          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow messages">
    
       

          </ul><!-- End Messages Dropdown Items -->

        </li><!-- End Messages Nav -->

        <li class="nav-item dropdown pe-3">

          <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
            <i class="fas fa-user-circle fa-3x"></i>

            <span class="d-none d-md-block dropdown-toggle ps-2">{{auth()->user()->name }}</span>
          </a><!-- End Profile Iamge Icon -->

          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
            <li class="dropdown-header">
              <h6>{{auth()->user()->name }}</h6>
              <span>{{auth()->user()->role }}</span>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>

            <li>
              <a class="dropdown-item d-flex align-items-center"href="{{route('profile')}}">
                <i class="bi bi-person"></i>
                <span>My Profile</span>
              </a>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>

            <li>
              <a class="dropdown-item d-flex align-items-center" href="{{ route('user.index') }}">
                <i class="bi bi-gear"></i>
                <span>System Settings</span>
              </a>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>

            <li>
              <a class="dropdown-item d-flex align-items-center" href="{{ route('help.index') }}">
                <i class="bi bi-question-circle"></i>
                <span>Need Help?</span>
              </a>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>

        
              <li>
                <a class="dropdown-item d-flex align-items-center" href="{{route('logout')}}">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Sign Out</span>

                </a>
            </li>
      
          

          </ul><!-- End Profile Dropdown Items -->
        </li><!-- End Profile Nav -->

      </ul>
    </nav><!-- End Icons Navigation -->

  </header><!-- End Header -->
