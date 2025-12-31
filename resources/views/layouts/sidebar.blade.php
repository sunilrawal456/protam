<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
<aside class="main-sidebar sidebar-dark-primary elevation-4"> 
    <a href="{{ route('customer.dashboard') }}" class="brand-link"> 
        <span class="brand-text"><img src="{{ asset('admin_assets/images/image.png')}}"/></span> 
    </a>
    <div class="sidebar">
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <li class="nav-item"> 
                    <a href="{{ route('customer.dashboard') }}" class="nav-link"> 
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{route('customer.profile')}}" class="nav-link">
                        <i class="nav-icon fas fa-user"></i>
                        <p>My Profile</p>
                    </a>
                </li>
                
                 <li class="nav-item">
                    <a href="{{route('customer.quotation.view')}}" class="nav-link">
                        <i class="nav-icon fas fa-box"></i>
                        <p>View Quotation</p>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a href="{{route('customer.quotation')}}" class="nav-link">
                      <i class="nav-icon fas fa-money-bill-wave"></i>
                        <p>Add Quotation</p>
                    </a>
                </li>
               
               <li class="nav-item">
                <form action="{{ route('customer.logout') }}" method="POST" class="nav-link">
                    @csrf
                    <button type="submit" style="background: none; border: none; cursor: pointer; padding: 0; color: inherit;">
                        <i class="nav-icon fas fa-sign-out-alt"></i>
                        <p>Logout</p>
                    </button>
                </form>
               </li>
           
            </ul>
        </nav>
    </div>
</aside>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
<script>
    $(function () {
        $('[data-widget="treeview"]').Treeview('init');
    });
</script>