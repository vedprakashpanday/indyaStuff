@extends('common.adminmaster')

@section('main')
<style>
       
        .card {
            border-radius: 1rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        .btn-primary {
            background-color: #d72638;
            border: none;
        }
    </style>

    <div class="container pt-5">
    <div class="row justify-content-center pt-5">
        <div class="col-lg-6 col-md-8">
            <div class="card p-4">
                <h3 class="card-title text-center mb-4">Add Subcategory</h3>
                <form  action="/addsub" method="post">
                    @csrf
                    <!-- Parent Category -->
                    <div class="mb-3">
                        <label for="categorySelect" class="form-label">Select Category <span class="text-danger">*</span></label>
                        <select class="form-select" id="categorySelect" name="category">
                            <option value="">-- Select Category --</option>
                            @forelse ($category as $key => $cat)
                           
                                 <option value="{{$cat->cat_id }}">{{$cat->cat_name}}</option>
                            @empty
                                <option value="">No Category Found</option>
                            @endforelse
                            {{-- <option value="1">Electronics</option>
                            <option value="2">Clothing</option>
                            <option value="3">Home & Kitchen</option> --}}
                        </select>
                        <div class="text-danger mt-1 d-none" id="categoryError">Please select a category</div>
                    </div>

                    <!-- Subcategory Name -->
                    <div class="mb-3">
                        <label for="subCategoryName" class="form-label">Subcategory Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="subCategoryName" placeholder="Enter subcategory name" name="subcat">
                        <div class="text-danger mt-1 d-none" id="subNameError">Subcategory name is required</div>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="d-flex justify-content-between">
                        <button type="reset" class="btn btn-secondary">Reset</button>
                        <button type="submit" class="btn btn-primary">Add Subcategory</button>
                    </div>
                </form>

                @if(session('success'))
                <div id="successMsg" class="alert alert-success mt-3 ">
                    {{ session('success') }}
                </div>

                <script>
                setTimeout(function(){
                    $('#successMsg').fadeOut('slow');
                }, 4000); // 4 seconds
            </script>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#subCategoryForm').on('submit', function(e) {
        e.preventDefault();

        // Clear previous errors
        $('#categoryError').addClass('d-none');
        $('#subNameError').addClass('d-none');
        $('#successMsg').addClass('d-none');

        let category = $('#categorySelect').val();
        let subName = $('#subCategoryName').val().trim();
        let hasError = false;

        // Validation
        if(category === '') {
            $('#categoryError').removeClass('d-none');
            hasError = true;
        }
        if(subName === '') {
            $('#subNameError').removeClass('d-none');
            hasError = true;
        }

        if(!hasError) {
            // Simulate submission
            console.log("Parent Category ID:", category);
            console.log("Subcategory Name:", subName);

            // Show success message
            $('#successMsg').removeClass('d-none');

            // Reset form
            $('#subCategoryForm')[0].reset();
        }
    });
});
</script>

    @endsection