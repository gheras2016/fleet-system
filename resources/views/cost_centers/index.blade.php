@extends('layout.layout')

@section('content')

<div class="page-title">Cost Centers</div>

<div class="card p-4">

    <div class="d-flex justify-content-between mb-3">
        <h5 class="mb-0">Cost Centers List</h5>
        <a href="{{ route('cost_centers.create') }}" class="btn btn-main">
            <i class="bi bi-plus-circle"></i> Add Cost Center
        </a>
    </div>

    <table class="table table-hover align-middle">
        <thead class="table-dark">
            <tr>
                <th>Name</th>
                <th>Code</th>
                <th>Description</th>
                <th width="180">Actions</th>
            </tr>
        </thead>

        <tbody>
            @foreach($costCenters as $cc)
            <tr>
                <td>{{ $cc->name }}</td>
                <td>{{ $cc->code }}</td>
                <td>{{ $cc->description }}</td>

                <td>
                    <a href="{{ route('cost_centers.show', $cc) }}" class="btn btn-sm btn-secondary">
                        <i class="bi bi-eye"></i>
                    </a>

                    <a href="{{ route('cost_centers.edit', $cc) }}" class="btn btn-sm btn-warning">
                        <i class="bi bi-pencil"></i>
                    </a>

                    <form action="{{ route('cost_centers.destroy', $cc) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </td>

            </tr>
            @endforeach
        </tbody>

    </table>

</div>

@endsection
