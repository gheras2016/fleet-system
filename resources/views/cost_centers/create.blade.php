@extends('layout.layout')

@section('content')

<div class="page-title">Add Cost Center</div>

<div class="card p-4">

    <form action="{{ route('cost_centers.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control">
        </div>

        <div class="mb-3">
            <label>Code</label>
            <input type="text" name="code" class="form-control">
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control"></textarea>
        </div>

        <button class="btn btn-main">Save</button>
        <a href="{{ route('cost_centers.index') }}" class="btn btn-secondary">Cancel</a>

    </form>

</div>

@endsection
