@extends('common.adminmaster')

<style>
        
       
        .btn-primary {
            background-color: #d72638;
            border: none;
        }
    </style>
  
@section('main')
  <div class="container pt-5">
    <div class="row justify-content-center pt-5">
        <div class="col-lg-6 col-md-8">
            <div class="card p-4">
                <h3 class="card-title text-center mb-4">Add Category</h3>
                <form id="categoryForm" method="post" action="/addcat">
                    @csrf
                    <!-- Category Name -->
                    <div class="mb-3">
                        <label for="categoryName" class="form-label">Category Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="categoryName" placeholder="Enter category name" name="cat_name">
                        <div class="text-danger mt-1 d-none" id="nameError">Category name is required</div>
                    </div>
                   

                    <!-- Submit -->
                    <div class="d-flex justify-content-between">
                        <button type="reset" class="btn btn-secondary">Reset</button>
                        <button type="submit" class="btn btn-primary">Add Category</button>
                    </div>
                </form>
                @if(session('success'))
                <div id="successMsg" class="alert alert-success mt-3">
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

{{-- <script>
$(document).ready(function() {
    $('#categoryForm').on('submit', function(e) {
        e.preventDefault();

        // Clear previous errors
        $('#nameError').addClass('d-none');
        $('#successMsg').addClass('d-none');

        let name = $('#categoryName').val().trim();
        let desc = $('#categoryDesc').val().trim();
        let parent = $('#parentCategory').val();

        let hasError = false;

        // Validation
        if(name === '') {
            $('#nameError').removeClass('d-none');
            hasError = true;
        }

        if(!hasError) {
            // Simulate form submission
            console.log("Category Name:", name);
            console.log("Description:", desc);
            console.log("Parent Category ID:", parent);

            // Show success message
            $('#successMsg').removeClass('d-none');

            // Reset form
            $('#categoryForm')[0].reset();
        }
    });
});
</script> --}}
@endsection
