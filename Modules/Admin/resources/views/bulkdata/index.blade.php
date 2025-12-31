@extends('admin::layouts.master')
@section('content')


<main>
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">Upload Bulk Data</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Home</a></li>
                            <li class="breadcrumb-item active">Upload Bulk Data</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        
        <section class="content">
            <div class="container-fluid">
                <div class="row justify-content-center">
                    <div class="col-md-10">
                        <div class="card card-primary card-outline">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="fas fa-file-excel mr-2"></i>
                                    Excel Data Import
                                </h3>
                            </div>
                            
                            <div class="card-body">
                                <div class="alert alert-info">
                                    <i class="icon fas fa-info-circle mr-2"></i>
                                    Please upload an Excel file with the correct format as shown below.
                                </div>
                                
                                <form action="{{route('price-import')}}" method="POST" enctype="multipart/form-data" class="mb-4">
                                    @csrf
                                    <div class="form-group">
                                        <label for="excelFile" class="font-weight-bold">Select Excel File</label>
                                        <div class="input-group">
                                            <div class="custom-file">
                                                <input type="file" class="custom-file-input" id="excelFile" name="excel_file" required>
                                                <label class="custom-file-label" for="excelFile">Choose file...</label>
                                            </div>
                                        </div>
                                        <small class="form-text text-muted">Only .xlsx, .xls,  are accepted</small>
                                    </div>
                                    
                                    <button type="submit" class="btn btn-success btn-lg">
                                        <i class="fas fa-upload mr-2"></i> Upload Data
                                    </button>
                                </form>
                                
                                <hr class="my-4">
                                
                                <div class="import-guide">
                                    <h5 class="mb-3">
                                        <i class="fas fa-table mr-2 text-primary"></i>
                                        Required Excel Format
                                    </h5>
                                    
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-hover">
                                            <thead class="bg-light-blue">
                                                <tr>
                                                    <th class="text-center">category</th>
                                                    <th class="text-center">product</th>
                                                    <th class="text-center">Thickness</th>
                                                    <th class="text-center">Protam Price</th>
                                                    <th class="text-center">Provider Price</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td class="text-center">glass</td>
                                                    <td class="text-center">thermopannel</td>
                                                    <td class="text-center">10.5</td>
                                                    <td class="text-center">25</td>
                                                    <td class="text-center">30</td>
                                                </tr>
                                                <tr>
                                                    <td class="text-center">type 1</td>
                                                    <td class="text-center">type 2</td>
                                                    <td class="text-center">12</td>
                                                    <td class="text-center">28</td>
                                                    <td class="text-center">35</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    
                                    <div class="alert alert-warning mt-3">
                                        <h6><i class="fas fa-exclamation-triangle mr-2"></i>Important Notes:</h6>
                                        <ul class="mb-0">
                                            <li>Column headers must match exactly (case-sensitive)</li>
                                            <li>First row should contain headers, data starts from second row</li>
                                            <li>Don't modify or merge header cells</li>
                                            <li>Ensure all required columns are present</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                    
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</main>
@endsection

@push('scripts')
<script>
    // Update file input label when file is selected
    document.querySelector('.custom-file-input').addEventListener('change', function(e) {
        var fileName = e.target.files[0].name;
        var nextSibling = e.target.nextElementSibling;
        nextSibling.innerText = fileName;
    });
</script>
@endpush