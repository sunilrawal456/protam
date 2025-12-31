
@extends('layouts.master')
@section('content')
<style>
    .total-price-section {
    border: 1px solid #dee2e6;
    display: inline-block;
}
</style>
<main>
    <div class="content-wrapper">
        <!-- Page Header -->
        <div class="content-header">
            <div class="container-fluid d-flex justify-content-between align-items-center">
                <h1 class="m-0 text-primary">Quotation Details</h1>
                <ol class="breadcrumb float-sm-right mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('admin.dashboard') }}">
                             Home
                        </a>
                    </li>
                    
                    <li class="breadcrumb-item active">
                      Edit Quotation
                    </li>
                </ol>
            </div>
        </div>

        <!-- Content Section -->
        <section class="content">
            <div class="container-fluid">
                <div class="card card-primary card-outline">
                    <!-- Card Header -->
                    <div class="card-header d-flex justify-content-end">
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>

                    <!-- Card Body -->
                    <div class="card-body">
                        <div class="row">
                             <!-- ==================== Basic Information (Show Once) ==================== -->
                            <div class="col-12 mb-3">
                                   @include('alertmessage')
                                <h5 class="section-title bg-light p-2 rounded">
                                    <i class="fas fa-info-circle mr-2"></i> Basic Information
                                </h5>
                            </div>
                            
                            <div class="card-body  class="table-wrapper"">      
                                <form action ="{{route('quotation.update')}}" method="POST">
                                    @csrf
                                <div class="form-group row">
                                        <div class="col-md-4 mb-3">
                                            <label class="text-muted">Customer Name</label>
                                            <input type="text" name="name" value="{{ $quote->name ?? '-' }}" class="form-control">
                                        </div>
                                    
                                        <div class="col-md-4 mb-3">
                                            <label class="text-muted">Company Name</label>
                                            <input type="text" name="company" value="{{ $quote->company ?? '-' }}" class="form-control">
                                        </div>
                                        
                                        <div class="col-md-4 mb-3">
                                            <label class="text-muted">Supervisor</label>
                                            <input type="text" name="supervisor" value="{{ $quote->supervisor ?? '-'}}" class="form-control">
                                        </div>
                                        
                                        <div class="col-md-4 mb-3">
                                            <label class="text-muted">Construction Site</label>
                                            <input type="text" name="construction_site" value="{{ $quote->construction_site ?? '-'}}" class="form-control">
                                        </div>
                                        
                                        <div class="col-md-4 mb-3">
                                            <label class="text-muted">Address</label>
                                            <input type="text" name="address" value="{{ $quote->address ?? '-' }}" class="form-control">
                                        </div>
                                        
                                        <div class="col-md-4 mb-3">
                                            <label class="text-muted">Budget</label>
                                            <input type="text"  name="budget" value="{{ $quote->budget ?? '-' }}" class="form-control">
                                        </div>
                                        
                                        <div class="col-md-4 mb-3">
                                            <label class="text-muted">Version</label>
                                            <input type="text"  name="version" value="{{ $quote->version ?? '-' }}" class="form-control">
                                        </div>
                                        
                                        <div class="col-md-4 mb-3">
                                            <label class="text-muted">Quotation Date</label>
                                            <input type="text" name="quote_date" value="{{ date('Y-m-d', strtotime($quote->quote_date)) ?? '-'}}" class="form-control">
                                        </div>
                                        
                                        <div class="col-md-4 mb-3">
                                            <label class="text-muted">Folio</label>
                                            <input type="text" name="folio" value="{{ $quote->folio ?? '-'}}" class="form-control">
                                        </div>
                                        
                                    </div>  
                                <div class="col-12 mt-4">
                                        <h5 class="section-title bg-light p-2 rounded">
                                            <i class="fas fa-list mr-2"></i> Quotations Detail
                                        </h5>
                                    </div>
                                <div class="col-12">
                                    <div class="table-responsive">
                                     <table id="table" class="table table-responsive table-bordered" style="width:100%">
                                    <thead>
                                        <tr>
                                            
                                            <th>Amount</th>
                                            <th>Type</th>
                                            <th>Height(mm)</th>
                                            <th>Width(mm)</th>
                                            <th>Glass A</th>
                                            <th>Thickness A</th>
                                            <th>Glass B</th>
                                            <th>Thickness B</th>
                                            <th>Separator</th>
                                            <th>Thickness Separator</th>
                                            <th>Color Separator</th>
                                            <th>Termination	</th>
                                            <th>Thickness</th>
                                            <th>ShapeCut </th>
                                            <th>ShapeCut Thickness </th>
                                            <th>CircularCut</th>
                                            <th>CircularCut Thickness</th>
                                            <th>M²</th>
                                            <th>mL</th>
                                            <th>Price *(Price Factor)</th>
                                            <th>Delivery</th>
                                           
                                        </tr>
                                    </thead>
                                    
                                        <tbody>
                                            @foreach($quotes as $index=> $quote)
                                            
                                            
                                            <tr  id="row-template">
                                            <td class="amt_box"><input type="text" name="amount[]" value="{{$quote->amount}}" class="form-control" placeholder="Enter Amount">
                                              <input type="hidden" name="quoteId[]" value="{{$quote->id}}">
                                            </td>
                                            <td>
                                                <select name="element[]" 
                                                        class="form-control category-dropdown" 
                                                        data-quotation-id="{{ $quote->id }}">
                                                    @foreach($categories as $categorie)
                                                        <option value="{{ $categorie->id }}"   data-name="{{ $categorie->name }}" {{ $categorie->id == $quote->element ? 'selected' : '' }}>
                                                            {{ $categorie->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </td>
      
                                            <td><input type="text" name="height[]" value="{{ $quote->height}}" class="form-control dimension-input width-input"></td>
                                            <td><input type="text" name="width[]" value="{{ $quote->width}}" class="form-control dimension-input height-input"></td>
                                            <td>
                                                <select name="glass_A[]" 
                                                        class="form-control product-dropdown"
                                                        data-quote-id="{{ $quote->id }}">
                                                    <option value="">Select</option>
                                                </select>
                                            </td>
    
                                            <td>
                                                <select name="glass_A_thickness[]" class="form-control thickness-dropdown">
                                                    <option value="">Select</option>
                                                     <input type="hidden" name="glass_type_id[]" class="glass-type-id">
                                                </select>
                                            </td>
                                            
                                            <td>
                                                <select name="glass_B[]" 
                                                        class="form-control product-dropdown_B conditional-td"
                                                        data-quote-id="{{ $quote->id }}">
                                                    <option value="">Select</option>
                                                </select>
                                            </td>
    
                                            <td >
                                                 <select name="glass_B_thickness[]" class="form-control thickness-dropdown_B conditional-td">
                                                    <option value="">Select</option>
                                                </select>
                                            </td>
                                            <td >
                                                <select name="separator[]" class="form-control spacerseparator conditional-td" data-quotation-id="{{ $quote->id }}">
                                                   <option value="" selected>Select</option>
                                                    @foreach($spacercategories as $spacercategorie)
                                                      <option value="{{ $spacercategorie->id }}"  data-name="{{ $spacercategorie->name }}" {{ $spacercategorie->id == $quote->separator ? 'selected' : '' }}   >{{ $spacercategorie->name }}</option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td>
                                                <select name="thickness_separator[]" class=" form-control thickness-separator-dropdown  thicknesssperatorprice conditional-td">
                                                    <option value="">Select</option>
                                                    <input type="hidden" name="spacer_type_id[]" class="spacer-type-id">
                                                </select>
                                            </td>
                                            <td >
                                                 <select name="color_separator[]" class="form-control conditional-td">
                                                    @foreach($colors as $color)
                                                        <option value="{{ $color->name }}" {{($color->name==$quote->color_separator)?'selected':''}}>{{ $color->name }}</option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td>
                                                <select name="termination[]" class="form-control termination" data-quote-id="{{ $quote->id }}" >
                                                        <option value="">None</option>
                                                </select>
                                            </td>
                                            
                                            <td>
                                                <select name="termination_thickness[]" class="form-control  termination_thickness_dropdown" >
                                                    <option value="">Select</option>
                                                    <input type="hidden" name="termination_type_id[]" class="termination-type-id">
                                                </select>
                                            </td>
                                     
                                            <td>
                                                <select name="pieced[]" class="form-control pieced" data-quotation-id="{{ $quote->id }}">
                                                    <option value="">None</option>
                                                </select>
                                            </td>
                                            
                                            
                                            <td>
                                                <select name="piecedthickness[]" class="form-control piecedthickness" >
                                                       <option value="">None</option>
                                                </select>
                                            </td>
                                            <td>
                                                <select name="circularcut[]" class="form-control cirularcut" data-quotation-id="{{ $quote->id }}" >
                                                       <option value="">None</option>
                                                </select>
                                            </td>
                                            <td>
                                                <select name="circularthickness[]" class="form-control circularthickness" >
                                                       <option value="">None</option>
                                                </select>
                                            </td>
                                             <td><span class="area-display"><input type="hidden" name="m2" value="1"></span></td>
                                             <td><span class="perimeter-display"><input type="hidden" name="mL" value="4"></span></td>
                                             <td>
                                                 <span class="protam-price-display"><p style="color: red;">UPON REQUEST</p></span>
                                                 <input type="hidden" name="price[]" class="hidden-protam-price" value="">
                                             </td>
                                             <td>
                                                <select name="delivery[]" class="form-control">
                                                    <option value="Factory">Factory</option>
                                                    <option value="Construction Site">Construction Site</option>
                                                </select>
                                            </td>
                                        </tr>
                                     
                                           @endforeach
                                        </tbody>
                                </table>
                                 <input type="submit"  name="submit" class="btn btn-primary ">
                                </form>
    
                                </div>
                            </div>
                            </div>
                        </div>
                    <div class="col-12 mt-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                               
                            </div>
                            <!-- Total Price Section -->
                        </div>
                    </div>
                    <!-- Card Footer -->
                    <div class="card-footer text-right">
                        <a href="{{ route('customer.quotation.view') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left mr-1"></i> Back to List
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </div>
</main>
@endsection
@section('script')
<script>
    $(document).ready(function () {
       
    // Category Dropdown 
    // $(document).on('click', '.category-dropdown', function () {
    // var categoryId = $(this).val();
    // var quotationId = $(this).data('quotation-id'); // yaha se milega
    // var productDropdown = $(this).closest('tr').find('.product-dropdown');
    // var productDropdown_B = $(this).closest('tr').find('.product-dropdown_B');

    // if (categoryId != '') {
    //     $.ajax({
    //         url: '{{ route('admin.get-edit-products') }}',
    //         type: 'GET',
    //         data: { 
    //             category_id: categoryId,
    //             quotation_id: quotationId
    //         },
    //         success: function (response) {
    //             productDropdown.html(response.options);
    //                 var selectedVal = productDropdown.data('selected');
    //                 if(selectedVal){
    //                     productDropdown.val(selectedVal); 
    //                 }
                    
    //             productDropdown_B.html(response.options);
    //                 var selectedVal = productDropdown_B.data('selected');
    //                 if(selectedVal){
    //                     productDropdown_B.val(selectedVal); 
    //                 }
                
                
                
                
                
    //         }
    //     });
    //     } else {
    //         productDropdown.html('<option value="">Select</option>');
    //     }
    // });
    
    
    $(document).on('click', '.category-dropdown', function () {
    var categoryId = $(this).val();
    var quotationId = $(this).data('quotation-id'); 
    var productDropdown = $(this).closest('tr').find('.product-dropdown');
    var productDropdown_B = $(this).closest('tr').find('.product-dropdown_B');

    if (categoryId != '') {
        $.ajax({
            url: '{{ route('admin.get-edit-products') }}',
            type: 'GET',
            data: { 
                category_id: categoryId,
                quotation_id: quotationId
            },
            success: function (response) {
                // Pehle dropdown fill karo
                productDropdown.html(response.options);
                var selectedVal = productDropdown.data('selected');
                if(selectedVal){
                    productDropdown.val(selectedVal); 
                }

                // Sirf tabhi fill karo jab categoryId != 1
                if(categoryId != 1){
                    productDropdown_B.html(response.options);
                    var selectedValB = productDropdown_B.data('selected');
                    if(selectedValB){
                        productDropdown_B.val(selectedValB); 
                    }
                } else {
                    productDropdown_B.html('<option value="">Select</option>');
                }
            }
        });
    } else {
        productDropdown.html('<option value="">Select</option>');
        productDropdown_B.html('<option value="">Select</option>');
    }
});


        
        
           // spacer thickness Dropdown 
       
            $(document).on('click', '.spacerseparator', function () {
            var spacerId = $(this).val();
            var quotationId = $(this).data('quotation-id');
            var thicknessDropdown = $(this).closest('tr').find('.thickness-separator-dropdown');
            if (spacerId != '') {
                $.ajax({
                    url: '{{route('admin.get-edit-thickness-separator')}}',
                    type: 'GET',
                    data: { 
                          spacerId: spacerId,
                          quotation_id: quotationId
                        
                    },
                    success: function (response) {
                        thicknessDropdown.html(response.options);
                        var selectedVal = thicknessDropdown.data('selected');
                        if(selectedVal){
                            thicknessDropdown.val(selectedVal); 
                        }
                    }
                });
            } else {
                thicknessDropdown.html('<option value="">Select</option>');
            }
        });
        
        
        
        
        
    
    
    
  // Step 1: On product change, load all thickness options
$(document).on('click', '.product-dropdown', function () {
    var productId = $(this).val();
    var row = $(this).closest('tr');
    var thicknessDropdown = row.find('.thickness-dropdown');
    var piecedSelect = row.find('.piecedthickness');  
    var circularSelect = row.find('.circularthickness');
    var quoteId = $(this).data('quote-id'); 

    // Reset dropdowns
    thicknessDropdown.html('<option value="">Select Thickness</option>');
    piecedSelect.html('<option value="">None</option>');
    circularSelect.html('<option value="">None</option>');

    if (productId !== '') {
        $.ajax({
            url: '{{ route('admin.get-edit-thicknesses') }}',
            type: 'GET',
            data: { 
                product_id: productId,
                quote_id: quoteId   
            },
            success: function (response) {
               thicknessDropdown.html(response.options);
                var selectedVal = thicknessDropdown.data('selected');
                if(selectedVal){
                    thicknessDropdown.val(selectedVal); 
                }
                
                
                piecedSelect.html('<option value="">None</option>');
                circularSelect.html('<option value="">None</option>');
            }
        });
    }
});


// Step 2: On thickness selection, set same value in piecedSelect
$(document).on('click', '.thickness-dropdown', function () {
    var selectedThickness = $(this).val();
    var row = $(this).closest('tr');
    var piecedSelect = row.find('.piecedthickness');

    // Set the pieced dropdown with only the selected value
    if (selectedThickness !== '') {
        piecedSelect.html('<option value="' + selectedThickness + '">' + selectedThickness + '</option>');
    } else {
        piecedSelect.html('<option value="">None</option>');
    }
});





$(document).on('click', '.thickness-dropdown', function () {
    var selectedThickness = $(this).val();
    var row = $(this).closest('tr');
    var circularSelect = row.find('.circularthickness');

    // Set the pieced dropdown with only the selected value
    if (selectedThickness !== '') {
        circularSelect.html('<option value="' + selectedThickness + '">' + selectedThickness + '</option>');
    } else {
        circularSelect.html('<option value="">None</option>');
    }
});


       
       
    //Product-dropdown_B
    $(document).on('click', '.product-dropdown_B', function () {
    var productId = $(this).val();
    var row = $(this).closest('tr');
    var thicknessDropdown = row.find('.thickness-dropdown_B');
    var quoteId = $(this).data('quote-id'); 

    thicknessDropdown.html('<option value="">Select Thickness</option>');

    if (productId !== '') {
            $.ajax({
                url: '{{ route('admin.get-edit-thicknesses_B') }}',
                type: 'GET',
                data: { 
                    product_id: productId,
                    quote_id: quoteId   
                },
                success: function (response) {
                    console.log(response);
                    // thicknessDropdown.html('<option value="">Select Thickness</option>' + response.options);
                    thicknessDropdown.html(response.options);
                    var selectedVal = thicknessDropdown.data('selected');
                    if(selectedVal){
                        thicknessDropdown.val(selectedVal); 
                    }
                }
            });
        }
    });

       
     //termination thickness
        $(document).on('click', '.termination', function () {
            var productId = $(this).val();
            var row = $(this).closest('tr');
            var thicknessDropdown = row.find('.termination_thickness_dropdown');
        
            // yahan se quote id uthana h
            var quoteId = $(this).data('quote-id');
        
            thicknessDropdown.html('<option value="">Select Thickness</option>');
        
            if (productId !== '') {
                $.ajax({
                    url: '{{ route('quote.edit-terminationthickness') }}',
                    type: 'GET',
                    data: { 
                        product_id: productId,
                        quote_id: quoteId  
                    },
                    success: function (response) {
                        console.log(response);
                        thicknessDropdown.html(response.options);
                            var selectedVal = thicknessDropdown.data('selected');
                            if(selectedVal){
                                thicknessDropdown.val(selectedVal); 
                            }
                    }
                });
              }
        });

       
       
               
            //protam price display module
            $(document).on('click', '.thickness-dropdown', function () {
            var $this = $(this);
            var thickness = $this.val();
            var glassTypeId = $this.find('option:selected').data('glass-type-id');
            var row = $this.closest('tr');
        
            // Optional: Set hidden glass_type_id input if not already set
            row.find('.glass-type-id').val(glassTypeId);
        
            if (thickness && glassTypeId) {
                $.ajax({
                    url: '{{ route("getprotamprice") }}',
                    method: 'GET',
                    data: {
                        thickness: thickness,
                        glass_type_id: glassTypeId
                    },
                    
                    success: function (res) {
                            var primeFactor = @json(Auth::user()->prime_factor ?? 1);
                            if (res.protam_price) {
                                var basePrice = parseFloat(res.protam_price.toString().replace(/,/g, ''));
                                var finalPrice = (basePrice).toFixed(2)*primeFactor;
                        
                                row.find('.protam-price-display').html(' $ ' + finalPrice);
                                row.find('input[name="protam_price[]"]').val(finalPrice);
                            } 
                            
                            else {
                                row.find('.protam-price-display').html('<p style="color: red;">UPON REQUEST</p>');
                                row.find('input[name="protam_price[]"]').val('');
                            }
                        }

                });
            } else {
                row.find('.protam-price-display').html('<p style="color: red;">UPON REQUEST</p>');
                row.find('input[name="protam_price[]"]').val('');
            }
        });
        
        
        
        
        
        
        
        
 
            
            // protam price display module thickness dropdown B
            $(document).on('click', '.thickness-dropdown_B', function () {
                var $this = $(this);
                var thickness = $this.val();
                var glassTypeId = $this.find('option:selected').data('glass-type-id');
                var row = $this.closest('tr');
            
                // Optional: Set hidden glass_type_id input if not already set
                row.find('.glass-type-id').val(glassTypeId);
            
                if (thickness && glassTypeId) {
                    $.ajax({
                        url: '{{ route("getprotamprice_B") }}',
                        method: 'GET',
                        data: {
                            thickness: thickness,
                            glass_type_id: glassTypeId
                        },
                        
                        
                        
                    success: function (res) {
                    var primeFactor = @json(Auth::user()->prime_factor ?? 1); 
                    var displayElement = row.find('.protam-price-display');
                    var hiddenInput = row.find('.hidden-protam-price'); // Hidden input for form submission
                
                    if (res.protam_price) {
                            // Clean and parse existing visible price
                            var existingText = displayElement.text().replace(/[^0-9.]/g, '').trim();
                            var existingPrice = parseFloat(existingText) || 0;
                
                            // New price from response (remove commas if needed)
                            var newPrice = parseFloat(res.protam_price.toString().replace(/,/g, '')) || 0;
                
                            // Add and multiply by prime factor
                            var totalPrice = existingPrice + newPrice * primeFactor;
                
                            // Show on screen
                            displayElement.html('$ ' + totalPrice.toFixed(2));
                
                            // Set in hidden input
                            hiddenInput.val(totalPrice.toFixed(2));
                        } else {
                            displayElement.html('<p style="color: red;">UPON REQUEST</p>');
                            hiddenInput.val('');
                        }
                    }

                 });
                } else {
                    row.find('.protam-price-display').html('<p style="color: red;">UPON REQUEST</p>');
                    row.find('input[name="protam_price[]"]').val('');
                }
            });






// protam price display module thickness-separator-dropdown
$(document).on('click', '.thickness-separator-dropdown', function () {
    var $this = $(this);
    var thickness = $this.val();
    var spacercategoryId = $this.find('option:selected').data('spacer-type-id');
    var row = $this.closest('tr');

    // Set hidden spacer type ID
    row.find('.spacer-type-id').val(spacercategoryId);

    if (thickness) {
        $.ajax({
            url: '{{ route("admin.thickness_separator_dropdown_price") }}',
            method: 'GET',
            data: {
                thickness: thickness,
                spacercategoryId: spacercategoryId
            },
         
           success: function (res) {
                var primeFactor = @json(Auth::user()->prime_factor ?? 1);
                var displayElement = row.find('.protam-price-display');
                var hiddenInput = row.find('.hidden-protam-price'); // Hidden input for form submission
            
                if (res.protam_price) {
                    // Get existing price from visible span
                    var existingText = displayElement.text().replace(/[^0-9.]/g, '').trim();
                    var existingPrice = parseFloat(existingText) || 0;
            
                    // New price from response (remove commas if needed)
                    var newPrice = parseFloat(res.protam_price.toString().replace(/,/g, '')) || 0;
                    
                    // Add both prices
                    var totalPrice = existingPrice + newPrice * primeFactor;
            
                    // Multiply by prime factor
                    var finalPrice = totalPrice ;
            
                    // Show on screen
                    displayElement.html('$ ' + finalPrice.toFixed(2));
            
                    // Set in hidden input
                    hiddenInput.val(finalPrice.toFixed(2));
                }
                // else {
                //     displayElement.html('<p style="color: red;">UPON REQUEST</p>');
                //     hiddenInput.val('');
                // }
            }
        });
    } else {
        row.find('.protam-price-display').html('<p style="color: red;">UPON REQUEST</p>');
        row.find('input[name="protam_price[]"]').val('');
    }
});





// protam price display module termination_thickness_dropdown
$(document).on('click', '.termination_thickness_dropdown', function () {
    var $this = $(this);
    var thickness = $this.val();
    var terminationId = $this.find('option:selected').data('termination-type-id');
    var row = $this.closest('tr');

    // Set hidden spacer type ID
    row.find('.termination-type-id').val(terminationId);

    if (thickness) {
        $.ajax({
            url: '{{ route("admin.termination_thickness_protamprice") }}',
            method: 'GET',
            data: {
                thickness: thickness,
                terminationId: terminationId
            },
          
           success: function (res) {
                var primeFactor = @json(Auth::user()->prime_factor ?? 1);
                var displayElement = row.find('.protam-price-display');
                var hiddenInput = row.find('.hidden-protam-price'); // Hidden input for form submission
            
                if (res.protam_price) {
                    // Get existing price from visible span
                    var existingText = displayElement.text().replace(/[^0-9.]/g, '').trim();
                    var existingPrice = parseFloat(existingText) || 0;
            
                    // New price from response (remove commas if needed)
                    var newPrice = parseFloat(res.protam_price.toString().replace(/,/g, '')) || 0;
            
                    // Add both prices
                    var totalPrice = existingPrice + newPrice * primeFactor;
            
                    // Multiply by prime factor
                    var finalPrice = totalPrice ;
            
                    // Show on screen
                    displayElement.html('$ ' + finalPrice.toFixed(2));
            
                    // Set in hidden input
                    hiddenInput.val(finalPrice.toFixed(2));
                } 
                
                // else {
                //     displayElement.html('<p style="color: red;">UPON REQUEST</p>');
                //     hiddenInput.val('');
                // }
            }
        });
    } else {
        row.find('.protam-price-display').html('<p style="color: red;">UPON REQUEST</p>');
        row.find('input[name="protam_price[]"]').val('');
    }
});


//get shapecut protam price
$(document).on('change', '.pieced, .piecedthickness', function () {
    var row = $(this).closest('tr');
    var piecedId = row.find('.pieced').val();
    var thickness = row.find('.piecedthickness').val();
  

    if (piecedId && thickness) {
        $.ajax({
            url: '{{ route("admin.get-shape-cut-protam-price") }}',
            type: 'GET',
            data: {
                pieced_id: piecedId,
                thickness: thickness
            },
           
            success: function (res) {
                var primeFactor = @json(Auth::user()->prime_factor ?? 1);
                var displayElement = row.find('.protam-price-display');
                var hiddenInput = row.find('.hidden-protam-price'); // Hidden input for form submission
                var piecedDropdown = row.find('.pieced'); // Target the current row's pieced dropdown
                if (res.protam_price) {
                    // Get existing price from visible span
                    var existingText = displayElement.text().replace(/[^0-9.]/g, '').trim();
                    var existingPrice = parseFloat(existingText) || 0;
                
                    // New price from response (remove comma if present)
                    var newPrice = parseFloat(res.protam_price.toString().replace(/,/g, '')) || 0;
                
                    // Add both prices
                    var totalPrice = existingPrice + newPrice * primeFactor;
                
                    // Final price
                    var finalPrice = totalPrice;
                
                    // Show on screen
                    displayElement.html('$ ' + finalPrice.toFixed(2));
                
                    // Set in hidden input
                    hiddenInput.val(finalPrice.toFixed(2));
                } else {
                    // If no price, disable only the selected option
                    var selectedValue = piecedDropdown.val();
                    piecedDropdown.find('option[value="' + selectedValue + '"]').prop('disabled', true);
                
                    // SweetAlert popup
                    Swal.fire({
                        icon: 'warning',
                        title: 'Thickness not available',
                        text: 'The selected thickness is not available for this piece.',
                        confirmButtonColor: '#3085d6',
                        confirmButtonText: 'OK'
                    });
                
                    // Optionally reset selection
                    piecedDropdown.val('');
                }

              }
              
            });
    } else {
        // Clear if any field is unselected
        row.find('.protam-price-display').html('');
        row.find('input[name="protam_price[]"]').val('');
    }
});


//get circularcut protam price
$(document).on('change', '.cirularcut, .circularthickness', function () {
    var row = $(this).closest('tr');
    var piecedId = row.find('.cirularcut').val();
    var thickness = row.find('.circularthickness').val();

    if (piecedId && thickness) {
        $.ajax({
            url: '{{ route("admin.get-circular-cut-protam-price") }}',
            type: 'GET',
            data: {
                pieced_id: piecedId,
                thickness: thickness
            },
            success: function (res) {
                var primeFactor = @json(Auth::user()->prime_factor ?? 1); 
                var displayElement = row.find('.protam-price-display');
                var hiddenInput = row.find('.hidden-protam-price');
                var circularCutDropdown = row.find('.cirularcut');

                if (res.protam_price) {
                    var existingText = displayElement.text().replace(/[^0-9.]/g, '').trim();
                    var existingPrice = parseFloat(existingText) || 0;

                    var newPrice = parseFloat(res.protam_price.toString().replace(/,/g, '')) || 0;

                    var totalPrice = existingPrice + newPrice * primeFactor;

                    var finalPrice = totalPrice;

                    displayElement.html('$ ' + finalPrice.toFixed(2));
                    hiddenInput.val(finalPrice.toFixed(2));
                } else {
                    var selectedValue = circularCutDropdown.val();
                    if (selectedValue) {
                        circularCutDropdown.find('option[value="' + selectedValue + '"]').prop('disabled', true);

                        // SweetAlert warning
                        Swal.fire({
                            icon: 'warning',
                            title: 'Thickness not available',
                            text: 'The selected thickness is not available for this circular cut.',
                            confirmButtonColor: '#3085d6',
                            confirmButtonText: 'OK'
                        });

                        circularCutDropdown.val(''); // Reset selection
                    }
                }
            }
        });
    } else {
        row.find('.protam-price-display').html('');
        row.find('input[name="protam_price[]"]').val('');
    }
});

       
       
        //Thickness Dropdown
   $('.thickness-dropdown').on('click', function () {
        let thicknessId = $(this).val();
        let $terminationDropdown = $('.termination');
        if (thicknessId) {
            $.ajax({
                url: '{{route("admin.getterminations")}}',
                type: 'GET',
                success: function (response) {
                   
                    $terminationDropdown.prop('disabled', false);
                    $terminationDropdown.empty().append('<option value="">None</option>');

                    $.each(response.terminations, function (key, termination) {
                        $terminationDropdown.append(
                            '<option value="' + termination.id + '">' + termination.name + '</option>'
                        );
                    });

                  
                    $terminationDropdown.val('');
                },
                error: function () {
                   
                    $terminationDropdown.prop('disabled', true)
                        .html('<option value="">None</option>');
                }
            });
        } else {
           
            $terminationDropdown.prop('disabled', true)
                .html('<option value="">None</option>');
        }
    });
    
    
    // get drilling
    $('.thickness-dropdown').on('click', function () {
        let thicknessId = $(this).val();
        let $drillingDropdown = $('.drilling');

        if (thicknessId) {
            $.ajax({
                url: '{{route("admin.getdrillings")}}',
                type: 'GET',
                success: function (response) {
                    $drillingDropdown.prop('disabled', false);
                    $drillingDropdown.empty().append('<option value="">None</option>');

                    $.each(response.drillings, function (key, item) {
                        $drillingDropdown.append(
                            '<option value="' + item.id + '">' + item.name + '</option>'
                        );
                    });

                   
                    $drillingDropdown.val('');
                },
                error: function () {
                    $drillingDropdown.prop('disabled', true)
                        .html('<option value="">None</option>');
                }
            });
        } else {
           
            $drillingDropdown.prop('disabled', true)
                .html('<option value="">None</option>');
        }
    });
    
    
    
    
    //get pieced
    
    $(document).on('click', '.thickness-dropdown', function () {
    let thicknessId = $(this).val();
    let $row = $(this).closest('tr'); 
    let $piecedDropdown = $row.find('.pieced'); 
    let quotationId = $piecedDropdown.data('quotation-id'); 
    if (thicknessId) {
        $.ajax({
            url: '{{ route("quotation.get-edit-pieces") }}',
            type: 'GET',
            data: {
                thickness_id: thicknessId,
                quotation_id: quotationId
            },
            success: function (response) {
                $piecedDropdown.prop('disabled', false);
                $piecedDropdown.empty().append('<option value="">None</option>');
                
                $.each(response.pieces, function (key, item) {
                    let selected = (item.id == response.quotepiece) ? 'selected' : '';
                    $piecedDropdown.append(
                        '<option value="' + item.id + '" ' + selected + '>' + item.name + '</option>'
                    );
                });


                $piecedDropdown.val('');
            },
            error: function () {
                $piecedDropdown.prop('disabled', true)
                    .html('<option value="">None</option>');
            }
        });
    } else {
        $piecedDropdown.prop('disabled', true).html('<option value="">None</option>');
    }
});

    
    
    
    //get cicular cut
    
     $('.thickness-dropdown').on('click', function () {
        let thicknessId = $(this).val();
        let $piecedDropdown1 = $('.cirularcut');

        if (thicknessId) {
            $.ajax({
                url: '{{route("getcircularcut")}}',
                type: 'GET',
                success: function (response) {
                    $piecedDropdown1.prop('disabled', false);
                    $piecedDropdown1.empty().append('<option value="">None</option>');

                    $.each(response.cuts, function (key, item) {
                        $piecedDropdown1.append(
                            '<option value="' + item.id + '">' + item.name + '</option>'
                        );
                    });

                   
                    $piecedDropdown1.val('');
                },
                error: function () {
                    $piecedDropdown1.prop('disabled', true)
                        .html('<option value="">None</option>');
                }
            });
        } else {
           
            $piecedDropdown.prop('disabled', true)
                .html('<option value="">None</option>');
        }
    });
    
    
    
    //area calculations
        function triggerCalculation(row) {
        var width = parseFloat(row.find('.width-input').val()) || 0;
        var height = parseFloat(row.find('.height-input').val()) || 0;

            if (width > 0 && height > 0) {
                $.ajax({
                    url: '{{route('admin.calculatedimensions')}}',
                    type: 'GET',
                    data: { width: width, height: height },
                    success: function (res) {
                         row.find('.area-display').text(res.area);
                         row.find('.perimeter-display').text(res.perimeter);
                    }
                });
            } else {
                row.find('.area-display').text('0.00 m²');
                row.find('.perimeter-display').text('0.00 m');
            }
        }

    
        $(document).on('input', '.dimension-input', function () {
            var row = $(this).closest('tr');
            triggerCalculation(row);
        });
    
        
        $('tr').each(function () {
            triggerCalculation($(this));
        });
        
       
       
        $('.drilling').on('change', function() {
            const drillingValue = $(this).val();
            const $drillingCell = $(this).closest('td');
            $drillingCell.find('.text-input').remove();
            if (drillingValue !== '') {
                $drillingCell.append('<input type="text" class="text-input form-control" placeholder="Enter cut">');
            }
        });

       
        $('.pieced').on('change', function() {
            const piecedValue = $(this).val();
            const $piecedCell = $(this).closest('td');
            $piecedCell.find('.text-input').remove();
            if (piecedValue !== '') {
                $piecedCell.append('<input type="text" class="text-input form-control" placeholder="Enter cut">');
            }
        });
        
        
        
          $('.cirularcut').on('change', function() {
            const piecedValue = $(this).val();
            const $piecedCell = $(this).closest('td');
            $piecedCell.find('.text-input').remove();
            if (piecedValue !== '') {
                $piecedCell.append('<input type="text" class="text-input form-control" placeholder="Enter cut">');
            }
        });
        
        
        
        
        
    
    //glass B show
   // Modified toggleConditionalFields to work per row
function toggleConditionalFields(row) {
    var selectedCategory = row.find('.category-dropdown option:selected').data('name');
    if (selectedCategory === 'Termopanel') {
        row.find('.conditional-td').show();
    } else {
        row.find('.conditional-td').hide();
    }
}

// Initialize for existing rows on page load
$('table tbody tr').each(function() {
    toggleConditionalFields($(this));
});

// Update event handler for category dropdown changes
$(document).on('change', '.category-dropdown', function () {
    toggleConditionalFields($(this).closest('tr'));
});

// remove

$(document).on('click', '.removeRow', function(e) {
    e.preventDefault();
    
    var $row = $(this).closest('tr');
    var $allDataRows = $('table tbody tr').not('#row-template');
    
    console.log("Rows count:", $allDataRows.length, "Rows:", $allDataRows);
    
    if ($allDataRows.length <= 0) {
        alert("You must keep at least one row!");
        return;
    }
    
    if (confirm("Are you sure you want to remove this row?")) {
        $row.fadeOut(300, function() {
            $(this).remove();
            // Recalculate any totals after removal if needed
        });
    }
});



// Modified addRow function
$('#addRow').click(function () {
    var $templateRow = $('#row-template');
    var newRow = $templateRow.clone().removeAttr('id').show();
    
    // Clear all inputs in the new row
    newRow.find('input').val('');
    newRow.find('select').val('');
    newRow.find('.protam-price-display').html('<p style="color: red;">UPON REQUEST</p>');
    newRow.find('.area-display').text('');
    newRow.find('.perimeter-display').text('');
    
    $('table tbody').append(newRow);
    
    // Initialize conditional fields for the new row
    toggleConditionalFields(newRow);
    
    // Reset dimension inputs to default values
    newRow.find('.width-input').val('1000');
    newRow.find('.height-input').val('1000');
});




    

        
        
        
        
    });
</script>
@endsection
@push('styles')
<style>
    .section-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: #495057;
    }
    .sub-section-title {
        font-size: 1rem;
        font-weight: 500;
        border-bottom: 1px dashed #dee2e6;
        padding-bottom: 5px;
        margin-bottom: 15px;
    }
    .detail-ttl {
        padding: 5px 0;
        border-bottom: 1px solid #f1f1f1;
    }
    .card-primary.card-outline {
        border-top: 3px solid #007bff;
    }
    .table thead th {
        background: #f8f9fa;
        font-weight: 600;
        text-align: center;
    }
    .table td {
        text-align: center;
        vertical-align: middle;
    }
</style>
@endpush
