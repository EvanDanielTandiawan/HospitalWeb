@extends('layouts.adminlte4')

@section('content')
<div class="container">

    <form method="POST" action="{{ route('services.store') }}">
        @csrf

        <div class="form-group">
            <label>Service Name</label>
            <input type="text"
                   name="service_name"
                   class="form-control">
        </div>

        <div class="form-group mt-3">
            <label>Description</label>
            <textarea name="description"
                      class="form-control"></textarea>
        </div>

        <div class="form-group mt-3">
            <label>Availability</label>
            <input type="text"
                   name="availability"
                   class="form-control"
                   placeholder="08:00 - 17:00">
        </div>

        <div class="form-group mt-3">
            <label>Price</label>
            <input type="number"
                   name="price"
                   class="form-control">
        </div>

        <div class="form-group mt-3">
            <label>Category</label>
            <select name="category_id"
                    class="form-control">
                @foreach($categories as $c)
                    <option value="{{ $c->id }}">
                        {{ $c->category_name }}
                    </option>
                @endforeach
            </select>
        </div>

        <button class="btn btn-primary mt-3">
            Submit
        </button>
    </form>

</div>
@endsection