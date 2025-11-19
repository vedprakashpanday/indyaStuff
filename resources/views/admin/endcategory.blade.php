@extends('common.adminmaster')

@section('main')
<div class="container pt-5">
    <div class="row justify-content-center pt-5">
        <div class="col-lg-6 col-md-8">
            <div class="card p-4">
    <h2 class="mb-4">Add End Category</h2>
    
    <form action="/add-endcategory" method="POST">
        @csrf

        <!-- Category Select -->
        <div class="mb-3">
            <label for="categorySelect" class="form-label">Category</label>
            <select class="form-select" id="categorySelect" name="category">
                <option value="">-- Select Category --</option>
                @foreach($category as $categories)
                  <option value="{{ $categories->cat_id }}">{{ $categories->cat_name }}</option>
                @endforeach
            </select>
            <script>

            </script>
        </div>

        <!-- Subcategory Select -->
        <div class="mb-3">
            <label for="subcategorySelect" class="form-label">Subcategory</label>
            <select class="form-select" id="subcategorySelect" name="subcategory">
                <option value="">-- Select Subcategory --</option>
            </select>
        </div>

        <!-- End Category Name -->
        <div class="mb-3">
            <label for="endCategoryName" class="form-label">End Category Name</label>
            <input type="text" class="form-control" id="endCategoryName" name="endcategory" placeholder="Enter end category name">
        </div>

        <button type="submit" class="btn btn-success">Add End Category</button>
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

<script>
    $(document).ready(function(){
        $("#categorySelect").change(function(){
            var cat_id= $("#categorySelect").val();

            if(cat_id)
        {
            $.ajax({
                url: "/getsub/"+ cat_id,
                type:'get',
                success:function(data)
                {
                    // console.log(data);
                    
                    var options= '<option value="">-- Select Subcategory --</option>';
                    $.each(data, function(index, subcat){
                        options += '<option value="'+subcat.sub_id+'">'+subcat.sub_name+'</option>';
                    });
                    $('#subcategorySelect').html(options);
                }
            });
        }
        })
    })
</script>

@endsection