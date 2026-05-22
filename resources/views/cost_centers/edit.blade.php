@extends('layout.layout')

@section('content')

<div class="page-title">Edit Cost Center</div>

<div class="card p-4">

    <form action="{{ route('cost_centers.update', $costCenter) }}" method="POST">
        @csrf @method('PUT')

        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" value="{{ $costCenter->name }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>Code</label>
            <input type="text" name="code" value="{{ $costCenter->code }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control">{{ $costCenter->description }}</textarea>
        </div>

        <button class="btn btn-main">Update</button>
        <a href="{{ route('cost_centers.index') }}" class="btn btn-secondary">Cancel</a>

    </form>

</div>

@endsection
