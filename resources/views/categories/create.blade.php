@extends('layouts.adminlte4')

@section('content')
<div class="container">
    <form method="POST" action="{{ route('categories.store') }}">
        @csrf

        <div class="form-group">
            <label for="name">Name</label>
            <input type="text"
                   class="form-control"
                   id="name"
                   name="category_name"
                   placeholder="Enter Category Name">

            <small class="form-text text-muted">
                Please write down Category Name here.
            </small>
        </div>

        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
</div>
@endsection