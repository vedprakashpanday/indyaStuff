@extends('common.adminmaster')

@section('main')
<div class="container pt-5 ">
    <h3 class="mb-4 mt-5">SubCategory Details</h3>

    {{-- Flash message --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Category Table --}}
    <div class="card">
        <div class="card-body">
            <table class="table table-bordered table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>SubCategory Id</th>
                        <th>Category Name</th>
                        <th>SubCategory Name</th>
                        <th>Updated At</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($subcat as $key => $cat)
                        <tr>
                            <td>{{ $cat->sub_id }}</td>
                            <td> 
                              {{ collect($cats)->firstWhere('cat_id', $cat->cat_id)->cat_name ?? '-' }}
                            </td>
                            <td>{{ $cat->sub_name }}</td> {{-- Use exact column name from your DB --}}
                            <td>{{ $cat->updated_at ?? '-' }}</td>
                            <td>{{ $cat->created_at ?? '-' }}</td>
                            <td>
                                <a href="{{ url('admin/category/edit/'.$cat->id) }}" class="btn btn-sm btn-primary">Edit</a>
                                <a href="{{ url('admin/category/delete/'.$cat->id) }}" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">No categories found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection



