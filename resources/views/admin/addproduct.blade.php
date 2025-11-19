@extends('common.adminmaster')

@section('main')
@push('link')
  <style>
   
    .card {
      background: #fffdf5;
      border: none;
      border-radius: 20px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
      padding: 25px;
    }
    .card h4 {
      color: #6b4f02;
      font-weight: 700;
      border-bottom: 2px solid #f1c40f;
      display: inline-block;
      padding-bottom: 5px;
      margin-bottom: 20px;
    }
    label {
      font-weight: 500;
      color: #5a4102;
    }
    .form-control, .form-select {
      border-radius: 12px;
      border: 1px solid #e6c34c;
      background-color: #fffef9;
    }
    .btn-gold {
      background: linear-gradient(90deg, #f1c40f, #f9e79f);
      color: #4a3701;
      font-weight: 600;
      border: none;
      border-radius: 12px;
      transition: all 0.3s ease;
    }
    .btn-gold:hover {
      background: linear-gradient(90deg, #f9e79f, #f1c40f);
      transform: translateY(-2px);
    }
    .image-preview {
      display: flex;
      gap: 10px;
      flex-wrap: wrap;
    }
    .image-preview img {
      width: 80px;
      height: 80px;
      object-fit: cover;
      border-radius: 10px;
      border: 1px solid #f1c40f;
    }
  </style>

@endpush

   <div class="container py-5 mb-5 main-content col-10 col-sm-12 col-lg-12 col-xl-12 col-md-12" style="height: 100vh">
    <div class="card mx-auto my-5" style="max-width: 900px;">
      <h4><i class="bi bi-box2-heart"></i> Add Product</h4>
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
      <form id="productForm" class="py-4" method="POST" action="/add_pro" enctype="multipart/form-data">

@csrf
        {{-- @php
          $sku= "SKU_".rand(100000,999999);
        @endphp --}}
        <div class="row g-3">
          <div class="col-md-4">
            <label>SKU ID</label>
            <input type="text" class="form-control" name="sku_id" value="{{ old('sku_id') }}">
          </div>
          @error('sku_id')
            <div class="text-danger">{{ $message }}</div>
          @enderror

          <div class="col-md-8">
            <label>Product Name</label>
            <input type="text" class="form-control" name="product_name" required value="{{ old('product_name') }}">
          </div>
          @error('product_name')
            <div class="text-danger">{{ $message }}</div>
          @enderror

          <div class="col-12">
            <label>Description</label>
            <textarea class="form-control" rows="3" name="description" required value="{{ old('description') }}"></textarea>
          </div>
          @error('description')
            <div class="text-danger">{{ $message }}</div>
          @enderror

          <div class="col-md-4">
            <label>Category</label>
            <select class="form-select" id="category" required name="category" value="{{ old('category') }}">
              <option value="">-- Select Category --</option>             
            </select>
          </div>
          @error('category')
            <div class="text-danger">{{ $message }}</div>
          @enderror

          <div class="col-md-4">
            <label>Subcategory</label>
            <select class="form-select" id="subcategory" required name="subcategory" value="{{ old('subcategory') }}">
              <option value="">-- Select SubCategory --</option>
            </select>
          </div>
          @error('subcategory')
            <div class="text-danger">{{ $message }}</div>
          @enderror

          <div class="col-md-4">
            <label>End Category</label>
            <select class="form-select" id="endcategory" required name="endcategory" value="{{ old('endcategory') }}">
              <option value="">-- Select EndCategory --</option>
            </select>
          </div>
          @error('endcategory')
            <div class="text-danger">{{ $message }}</div>
          @enderror

          <div class="col-md-4">
            <label>Occasion</label>
            <input type="text" class="form-control" name="occasion" value="{{ old('occasion') }}">
          </div>
          @error('occasion')
            <div class="text-danger">{{ $message }}</div>
          @enderror

          <div class="col-md-4">
            <label>Pre-order Stock</label>
            <input type="number" class="form-control" name="pre_order_stock" min="0" value="{{ old('pre_order_stock') }}">
          </div>
          @error('pre_order_stock')
            <div class="text-danger">{{ $message }}</div>
          @enderror

          <div class="col-md-4">
            <label>Color</label>
            <input type="text" class="form-control" name="color" value="{{ old('color') }}">
          </div>
          @error('color')
            <div class="text-danger">{{ $message }}</div>
          @enderror

          <div class="col-md-4">
            <label>Measurement (in Mtr)</label>
            <input type="number" class="form-control" name="measurement" step="0.1" value="{{ old('measurement') }}">
          </div>
          @error('measurement')
            <div class="text-danger">{{ $message }}</div>
          @enderror

          <div class="col-md-4">
            <label>Blouse Piece</label>
            <select class="form-select" name="blouse_piece" value="{{ old('blouse_piece') }}">
              <option value="Yes">Yes</option>
              <option value="No">No</option>
            </select>
          </div>
          @error('blouse_piece')
            <div class="text-danger">{{ $message }}</div>
          @enderror

          <div class="col-md-4">
            <label>Material</label>
            <input type="text" class="form-control" name="material" value="{{ old('material') }}">
          </div>
          @error('material')
            <div class="text-danger">{{ $message }}</div>
          @enderror

          <div class="col-md-4">
            <label>Delivery Time (in days)</label>
            <input type="number" class="form-control" name="delivery_time" min="1" value="{{ old('delivery_time') }}">
          </div>
          @error('delivery_time')
            <div class="text-danger">{{ $message }}</div>
          @enderror

          <div class="col-md-4">
            <label>Old Cost ($)</label>
            <input type="number" class="form-control" name="ocost" min="0" step="0.01" value="{{ old('old_cost') }}">
          </div>
          @error('cost')
            <div class="text-danger">{{ $message }}</div>
          @enderror

          <div class="col-md-4">
            <label>New Cost ($)</label>
            <input type="number" class="form-control" name="ncost" min="0" step="0.01" value="{{ old('new_cost') }}">
          </div>
          @error('cost')
            <div class="text-danger">{{ $message }}</div>
          @enderror


          <div class="col-md-6">
            <label>Main Image</label>
            <input type="file" class="form-control" id="mainImage" accept="image/*" required name="thumb" >
            <div id="mainImagePreview" class="image-preview mt-2"></div>
          </div>
          @error('thumb')
            <div class="text-danger">{{ $message }}</div>
          @enderror

          <div class="col-md-6">
            <label>Sub Images</label>
            <input type="file" class="form-control" id="subImages" accept="image/*" multiple name="images[]">
            <div id="subImagePreview" class="image-preview mt-2"></div>
          </div>
          @error('images')
            <div class="text-danger">{{ $message }}</div>
          @enderror

          <div class="col-12 text-center mt-4">
            <button type="submit" class="btn btn-gold px-4 py-2">
              <i class="bi bi-upload"></i> Submit Product
            </button>
          </div>
        </div>
      </form>
    </div>
  </div>


  @push('script')
   <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
   <link rel="stylesheet" href="https://cdn.datatables.net/2.3.4/css/dataTables.dataTables.css" />
  <script src="https://cdn.datatables.net/2.3.4/js/dataTables.js"></script>
      <script>

$(document).ready(function(){ 
  
    $.ajax({
                url: "/subcat/product",
                type:'get',
                success:function(data)
                {
                    console.log(data);
                    
                    var options= '<option value="">-- Select Category --</option>';
                    $.each(data, function(index, subcat){
                        options += '<option value="'+subcat.cat_id+'">'+subcat.cat_name+'</option>';
                    });
                    $('#category').html(options);
                    // Now change the ID
                    //  $('#category').attr('id', 'loadedCategory');
                }
            });
});
    $(document).on("change","#category",function(){
      // console.log("clicked");
      
      var category = $("#category").val();
      if(category)
    {
       $.ajax({
                url: "/getsub/"+ category,
                type:'get',
                success:function(data)
                {
                    // console.log(data);
                    
                    var options= '<option value="">-- Select SubCategory --</option>';
                    $.each(data, function(index, subcat){
                        options += '<option value="'+subcat.sub_id+'">'+subcat.sub_name+'</option>';
                    });
                    $('#subcategory').html(options);
                    // Now change the ID
                    //  $('#subcategory').attr('id', 'loadedSubCategory');
                }
            });
      
    }

    });

      $(document).on("change","#subcategory",function(){
      // console.log("clicked");
      var cat = $("#category").val();
      var sub = $("#subcategory").val();

      // console.log(cat);
      // console.log(sub);
      
      
      if(cat)
    {
       $.ajax({
                url: "/getsub/"+ cat + "/"+ sub,
                type:'get',
                success:function(data)
                {
                    // console.log(data);
                    
                    var options= '<option value="">-- Select EndCategory --</option>';
                    $.each(data, function(index, subcat){
                        options += '<option value="'+subcat.end_id +'">'+subcat.end_name+'</option>';
                    });
                    $('#endcategory').html(options);
                    // Now change the ID
                    //  $('#endcategory').attr('id', 'loadedendCategory');
                }
            });
      
    }

    });

    
  </script>

  <script>
$(document).ready(function(){

    // ----- Single Thumbnail -----
    function createThumbnailPreview(file){
        let reader = new FileReader();
        reader.onload = function(e){
            let html = `
                <div class="thumb-wrapper" style="position:relative; display:inline-block;">
                    <img src="${e.target.result}" style="max-width:200px; max-height:200px;">
                    <span class="delete-thumb btn btn-danger text-white" style="position:absolute; top:83px; right:47px; cursor:pointer; padding:2px 5px;">
                        <i class="fa-solid fa-minus"></i>
                    </span>
                    <span class="update-thumb btn btn-dark text-white" style="position:absolute; bottom:-33px; right:2px; cursor:pointer; padding:2px 5px;">
                        <i class="fa-solid fa-pen-to-square"></i>
                    </span>
                </div>
            `;
            $('#mainImagePreview').html(html);
        }
        reader.readAsDataURL(file);
    }

    $('#mainImage').on('change', function(){
        if(this.files[0]){
            createThumbnailPreview(this.files[0]);
        }
    });

    $('#mainImagePreview').on('click', '.delete-thumb', function(){
        $('#mainImagePreview').html('');
        $('#mainImage').val('');
    });

    $('#mainImagePreview').on('click', '.update-thumb', function(){
        $('#mainImage').click();
    });


    // ----- Multiple Images -----
    let subImagesArray = [];
    let updateIndex = null;

    function refreshSubImagesPreview(){
        $('#subImagePreview').html('');
        subImagesArray.forEach((file, index)=>{
            let reader = new FileReader();
            reader.onload = function(e){
                let html = `
                    <div class="sub-thumb-wrapper mb-5" style="position:relative; display:inline-block; margin:5px;">
                        <img src="${e.target.result}" style="max-width:100px; max-height:100px;">
                        <span class="delete-sub btn btn-danger text-white" data-index="${index}" style="position:absolute; top:83px; right:47px; cursor:pointer; padding:2px 5px;">
                            <i class="fa-solid fa-minus"></i>
                        </span>
                        <span class="update-sub btn btn-dark text-white" data-index="${index}" style="position:absolute; bottom:-33px; right:2px; cursor:pointer; padding:2px 5px;">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </span>
                    </div>
                `;
                $('#subImagePreview').append(html);
            }
            reader.readAsDataURL(file);
        });
    }

    // ✅ Single unified change handler
    $('#subImages').on('change', function(){
        if(updateIndex !== null && this.files[0]) {
            subImagesArray[updateIndex] = this.files[0];
            updateIndex = null;
        } else {
            Array.from(this.files).forEach(file=>{
                subImagesArray.push(file);
            });
        }
        refreshSubImagesPreview();
        // $(this).val('');
    });

    $('#subImagePreview').on('click', '.delete-sub', function(){
        let index = $(this).data('index');
        subImagesArray.splice(index,1);
        refreshSubImagesPreview();
    });

    $('#subImagePreview').on('click', '.update-sub', function(){
        updateIndex = $(this).data('index');
        $('#subImages').click();
    });

});

</script>

  @endpush

@endsection
