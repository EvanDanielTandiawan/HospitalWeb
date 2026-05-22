@extends('layouts.adminlte4')
@section("content")
@section('title', 'categories')
@section('sidebar-categories', 'active')

    <!--begin::App Content Header-->
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h3 class="mb-0">Categories</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Categories</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!--end::App Content Header-->

    <div class="container">
        <!--begin::App Content-->
        <div class="app-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card mb-4">
                            <div class="card-header">
                                <h3 class="card-title">Category List</h3>
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body">
                                @if(session('success'))
                                <div class="alert alert-success">
                                    {{ session('success') }}
                                </div>
                                @endif
                                <a href="{{ route('categories.create')}}" class="btn btn-primary"> + New category</a>
    <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Show Image</th>
                                            <th>Category Name</th>
                                            <th>Number of Services</th>
                                            <th>List of Services</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @forelse ($categories as $c)
                                            <tr>
                                                <td>{{ $c->id }}</td>
                                                <td>
    <button class="btn btn-primary btn-sm show-image" data-id="{{ $c->id }}">
        Show
    </button>
</td>

                                                <td>{{ $c->category_name }}</td>

                                                <td>{{ $c->services->count() }}</td>
                                                <td>
                                                    @if($c->services->isEmpty())
                                                        <span class="text-muted">No services</span>
                                                    @else
                                                        <ul style="margin-bottom:0;">
                                                            @foreach ($c->services as $s)
                                                                <li>{{ $s->service_name }}</li>
                                                            @endforeach
                                                        </ul>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="text-center">No data available</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                                <div class="modal fade" id="imageModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Gambar Category</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body text-center">
        <img id="categoryImage" class="img-fluid" style="max-height:250px;">
      </div>

    </div>
  </div>
</div>
                            </div>
                            <!-- /.card-body -->
                        </div>
                        <!-- /.card -->
                    </div>
                    <!-- /.col -->
                </div>
                <!--end::Row-->
            </div>
            <!--end::Container-->
        </div>
        <!--end::App Content-->
    </div>
@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function(){

    $('.show-image').click(function(){

        let id = $(this).data('id');

        $.ajax({
            url: '/categories/' + id + '/image',
            type: 'GET',
            success: function(data){

                console.log(data); // DEBUG

                $('#categoryImage').attr('src', '/' + data.image);

                var modal = new bootstrap.Modal(document.getElementById('imageModal'));
                modal.show();
            }
        });

    });

});
</script>
@endsection