@extends('common.adminmaster')

@section('main')
 <style>
        .table-img {
            width: 60px;
            height: 60px;
            object-fit: cover;
        }
        .modal-img {
            width: 100%;
        }
    </style>

<main class="main-content" >
    <div class="container pt-3 rounded" style="height: 80vh;overflow:auto;">
    <h2 class="mb-4">Product Details</h2>
    <table class="table table-bordered table-hover col-12 shadow shadow-lg rounded" id="myTable" >
        <thead class="table-dark">
            <tr>
                <th>SKU ID</th>
                <th>Name</th>
                <th>Category</th>
                <th>Subcategory</th>
                <th>Endcategory</th>
                <th>Occasion</th>
                <th>Stock</th>
                <th>Color</th>
                <th>Measurement</th>
                <th>Blouse Piece</th>
                <th>Material</th>
                <th>Delivery Time</th>
                <th>Old Cost</th>
                <th>New Cost</th>
                <th>Main Image</th>
                <th>Sub Images</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="productTableBody">
            <!-- Dynamic rows go here -->
            @forelse ($pdetails as $pd)
            <tr>
            <td>{{$pd->sku_id}}</td>
            <td>{{$pd->pro_name}}</td>
            <td>{{$pd->cat}}</td>
            <td>{{$pd->sub_cat}}</td>
            <td>{{$pd->end_cat}}</td>
            <td>{{$pd->occasion}}</td>
            <td>{{$pd->pre_order_stock}}</td>
            <td>{{$pd->color}}</td>
            <td>{{$pd->measurement}}</td>
            <td>{{$pd->blouse_piece}}</td>
            <td>{{$pd->material}}</td>
            <td>{{$pd->delivery_time}}</td>
            <td>{{$pd->old_cost}}</td>
            <td>{{$pd->new_cost}}</td>
            <td><img src="{{ asset('assets/images/product/thumb/'.$pd->thumbnail) }}" alt="thumbnail" width="225"></td>
            <td class="d-flex align-items-center gap-3 h-100">
              
              @forelse (json_decode($pd->images) as $image)
                <img src="{{ asset('assets/images/product/images/'.$image) }}" alt="images" width="225" class="h-100">
              @empty
                <small>Nothing to display</small>
              @endforelse
              
            
            </td>
            <td></td>
            </tr>
            @empty
              
            @endforelse
        </tbody>
    </table>
</div>

<!-- Edit Product Modal -->
<div class="modal fade" id="editProductModal" tabindex="-1" aria-labelledby="editProductModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="editProductModalLabel">Edit Product</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="editProductForm">
          <input type="hidden" id="editSkuId">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Product Name</label>
              <input type="text" class="form-control" id="editProductName" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Category</label>
              <input type="text" class="form-control" id="editCategory" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Subcategory</label>
              <input type="text" class="form-control" id="editSubcategory" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Endcategory</label>
              <input type="text" class="form-control" id="editEndcategory" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Occasion</label>
              <input type="text" class="form-control" id="editOccasion">
            </div>
            <div class="col-md-6">
              <label class="form-label">Pre-Order Stock</label>
              <input type="number" class="form-control" id="editStock">
            </div>
            <div class="col-md-6">
              <label class="form-label">Color</label>
              <input type="text" class="form-control" id="editColor">
            </div>
            <div class="col-md-6">
              <label class="form-label">Measurement (mtr)</label>
              <input type="text" class="form-control" id="editMeasurement">
            </div>
            <div class="col-md-6">
              <label class="form-label">Blouse Piece</label>
              <input type="text" class="form-control" id="editBlouse">
            </div>
            <div class="col-md-6">
              <label class="form-label">Material</label>
              <input type="text" class="form-control" id="editMaterial">
            </div>
            <div class="col-md-6">
              <label class="form-label">Delivery Time</label>
              <input type="text" class="form-control" id="editDeliveryTime">
            </div>
            <div class="col-md-6">
              <label class="form-label">Cost</label>
              <input type="number" class="form-control" id="editCost">
            </div>
            <div class="col-md-6">
              <label class="form-label">Main Image URL</label>
              <input type="text" class="form-control" id="editMainImage">
            </div>
            <div class="col-md-6">
              <label class="form-label">Sub Images URLs (comma separated)</label>
              <input type="text" class="form-control" id="editSubImages">
            </div>
          </div>
          <div class="mt-3 text-end">
            <button type="submit" class="btn btn-success">Save Changes</button>
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
</main>

{{-- <script>
$(document).ready(function() {
    // Sample products array
    let products = [
        {
            sku_id: 'SKU001',
            product_name: 'Silk Saree',
            description: 'Premium silk saree',
            category: 'Saree',
            subcategory: 'Silk',
            endcategory: 'Banarasi',
            occasion: 'Wedding',
            pre_order_stock: 10,
            color: 'Red',
            measurement: '5.5',
            blouse_piece: '0.8',
            material: 'Silk',
            delivery_time: '5 days',
            cost: 2500,
            main_image: 'https://via.placeholder.com/60',
            sub_images: ['https://via.placeholder.com/60', 'https://via.placeholder.com/60']
        },
        {
            sku_id: 'SKU002',
            product_name: 'Cotton Kurti',
            description: 'Comfortable cotton kurti',
            category: 'Kurti',
            subcategory: 'Cotton',
            endcategory: 'Casual',
            occasion: 'Daily Wear',
            pre_order_stock: 20,
            color: 'Blue',
            measurement: '1.2',
            blouse_piece: 'N/A',
            material: 'Cotton',
            delivery_time: '3 days',
            cost: 1200,
            main_image: 'https://via.placeholder.com/60',
            sub_images: ['https://via.placeholder.com/60']
        }
    ];

    function renderTable() {
        let tbody = '';
        products.forEach((p, index) => {
            tbody += `<tr>
                <td>${p.sku_id}</td>
                <td>${p.product_name}</td>
                <td>${p.category}</td>
                <td>${p.subcategory}</td>
                <td>${p.endcategory}</td>
                <td>${p.occasion}</td>
                <td>${p.pre_order_stock}</td>
                <td>${p.color}</td>
                <td>${p.measurement}</td>
                <td>${p.blouse_piece}</td>
                <td>${p.material}</td>
                <td>${p.delivery_time}</td>
                <td>${p.cost}</td>
                <td><img src="${p.main_image}" class="table-img"></td>
                <td>${p.sub_images.map(img => `<img src="${img}" class="table-img me-1">`).join('')}</td>
                <td>
                    <button class="btn btn-sm btn-primary edit-btn" data-index="${index}">Edit</button>
                    <button class="btn btn-sm btn-danger delete-btn" data-index="${index}">Delete</button>
                </td>
            </tr>`;
        });
        $('#productTableBody').html(tbody);
    }

    renderTable();

    // Delete product
    $(document).on('click', '.delete-btn', function() {
        let index = $(this).data('index');
        if(confirm('Are you sure you want to delete this product?')) {
            products.splice(index, 1);
            renderTable();
        }
    });

    // Edit product
    $(document).on('click', '.edit-btn', function() {
        let index = $(this).data('index');
        let p = products[index];
        $('#editSkuId').val(index);
        $('#editProductName').val(p.product_name);
        $('#editCategory').val(p.category);
        $('#editSubcategory').val(p.subcategory);
        $('#editEndcategory').val(p.endcategory);
        $('#editOccasion').val(p.occasion);
        $('#editStock').val(p.pre_order_stock);
        $('#editColor').val(p.color);
        $('#editMeasurement').val(p.measurement);
        $('#editBlouse').val(p.blouse_piece);
        $('#editMaterial').val(p.material);
        $('#editDeliveryTime').val(p.delivery_time);
        $('#editCost').val(p.cost);
        $('#editMainImage').val(p.main_image);
        $('#editSubImages').val(p.sub_images.join(','));
        $('#editProductModal').modal('show');
    });

    // Save edited product
    $('#editProductForm').submit(function(e) {
        e.preventDefault();
        let index = $('#editSkuId').val();
        products[index] = {
            ...products[index],
            product_name: $('#editProductName').val(),
            category: $('#editCategory').val(),
            subcategory: $('#editSubcategory').val(),
            endcategory: $('#editEndcategory').val(),
            occasion: $('#editOccasion').val(),
            pre_order_stock: $('#editStock').val(),
            color: $('#editColor').val(),
            measurement: $('#editMeasurement').val(),
            blouse_piece: $('#editBlouse').val(),
            material: $('#editMaterial').val(),
            delivery_time: $('#editDeliveryTime').val(),
            cost: $('#editCost').val(),
            main_image: $('#editMainImage').val(),
            sub_images: $('#editSubImages').val().split(',')
        };
        renderTable();
        $('#editProductModal').modal('hide');
    });
});
</script> --}}
@endsection