<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
<aside class="main-sidebar sidebar-dark-primary elevation-4"> 
    <a href="{{ route('admin.dashboard') }}" class="brand-link"> 
        <span class="brand-text"><img src="{{ asset('admin_assets/images/image.png')}}"/></span> 
    </a>
    <div class="sidebar">
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                 @auth
                @if(Auth::user()->user_type == 1) <!-- Admin Menu -->
                <li class="nav-item"> 
                    <a href="{{ route('admin.dashboard') }}" class="nav-link"> 
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{route('admin.quotation.index')}}" class="nav-link">
                        <i class="nav-icon fas fa-book"></i>
                        <p>Quotation</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('customer') }}" class="nav-link">
                        <i class="nav-icon fas fa-user"></i>
                        <p>Customers</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{route('admin.category.index')}}" class="nav-link">
                        <i class="nav-icon fas fa-box"></i>
                       
                        <p>Category</p>
                    </a>
                </li>
                
                
                <li class="nav-item">
                        <a href="{{ route('admin.product.index') }}" class="nav-link ">
                             <i class="nav-icon fas fa-box"></i>
                            <p>Subcategory</p>
                        </a>
                </li>
                
                <li class="nav-item">
                        <a href="{{ route('admin.color.index') }}" class="nav-link">
                            <i class="fas fas fa-table nav-icon  "></i>  
                            <p>Color</p>
                        </a>
                </li>
                
                <li class="nav-item"> 
                    <a href="{{route('uploadbulkdata.index')}}"  class="nav-link"> 
                        <i class="nav-icon fa fa-database"></i>
                        <p>Upload Bulk Data</p>
                    </a>
                </li>
             @else  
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
                <a href="{{route('customer.quotation')}}" class="nav-link">
                    <i class="nav-icon fas fa-book"></i>
                    <p>Quote</p>
                </a>
            </li>
           
           
            @endif 
            <li class="nav-item">
                <form action="{{ route('admin.logout') }}" method="POST" class="nav-link">
                    @csrf
                    <button type="submit" style="background: none; border: none; cursor: pointer; padding: 0; color: inherit;">
                        <i class="nav-icon fas fa-sign-out-alt"></i>
                        <p>Logout</p>
                    </button>
                </form>
            </li>
            @endauth        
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