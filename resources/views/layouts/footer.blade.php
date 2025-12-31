
<!--<footer class="main-footer">-->
<!--    <div class="row">-->
<!--        <div class="col-md-6"> -->
<!--            <strong>Copyright &copy; 2024</strong> All rights reserved.-->
<!--        </div>  -->
<!--        <div class="col-md-6">-->
<!--            <ul class="pull-right">-->
<!--                <li> <a href="javascript:;"> Terms & Conditions </a> </li>-->
<!--                <li> | </li>-->
<!--                <li> <a href="javascript:;"> Privacy Policy </a> </li>-->
<!--            </ul>-->
<!--        </div>-->
<!--    </div>-->
<!--</footer>-->



<footer class="main-footer bg-light py-3">
    <div class="container">
        <div class="footer-content d-flex flex-column flex-md-row justify-content-between align-items-center">
            <div class="footer-left text-center text-md-start mb-2 mb-md-0">
                <strong>Copyright &copy; 2024</strong> All rights reserved.
            </div>
            <div class="footer-right">
                <ul class="list-inline mb-0 text-center text-md-end">
                    <li class="list-inline-item">
                        <a href="javascript:;">Terms & Conditions</a>
                    </li>
                    <li class="list-inline-item">|</li>
                    <li class="list-inline-item">
                        <a href="javascript:;">Privacy Policy</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</footer>

 
<script src="{{asset('admin_assets/js/jquery.min.js')}}"></script>
<script src="{{asset('admin_assets/js/demo.js')}}"></script>
<script src="{{asset('admin_assets/js/bootstrap.bundle.min.js')}}"></script>
<script src="{{asset('admin_assets/js/twitter-bootstrap.js')}}"></script>
<script src="{{asset('admin_assets/js/js_dataTables.js')}}"></script>
<script src="{{asset('admin_assets/js/dataTables.bootstrap5.js')}}"></script>
<script src="{{asset('admin_assets/js/bootstrap-tagsinput.min.js')}}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
	new DataTable('.table');
</script>

<script>
jQuery(function($) {
  var path = window.location.href; 
  var activeMenuKey = "activeMenu"; // Key for storing the active menu in localStorage
  var isActiveSet = false; // Flag to track if an active menu is set based on the current path

  // Find and set active menu based on current URL
  $('.sidebar li a').each(function() {
    if (this.href === path) {
      $(this).parent().addClass('active');
      localStorage.setItem(activeMenuKey, this.href); // Save the active menu in localStorage
      isActiveSet = true; // Mark active menu as set
    }
  });

  // If no match for the current page, restore the active menu from localStorage
  if (!isActiveSet) {
    var previousActiveMenu = localStorage.getItem(activeMenuKey);
    if (previousActiveMenu) {
      $('.sidebar li a').each(function() {
        if (this.href === previousActiveMenu) {
          $(this).parent().addClass('active');
        }
      });
    }
  }
});
</script>

</body>
</html>