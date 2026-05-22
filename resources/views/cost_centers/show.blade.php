@extends('layout.layout')

@section('content')

<div class="page-title">Cost Center Details</div>

<div class="card p-4">

    <h5 class="mb-3">{{ $costCenter->name }}</h5>

    <p><strong>Code:</strong> {{ $costCenter->code }}</p>
    <p><strong>Description:</strong> {{ $costCenter->description }}</p>

    <a href="{{ route('cost_centers.index') }}" class="btn btn-secondary mt-3">Back</a>

</div>

@endsection
