@extends('layouts.app')

@section('content')
<div class="card shadow">
    <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Detail Proyek #{{ $project->id }}</h5>
        <a href="{{ url()->previous() }}" class="btn btn-light btn-sm">Kembali</a>
    </div>

    <div class="card-body" style="overflow-x: auto;">
        <table class="table table-bordered table-striped table-sm align-middle">
            <tbody>
                @foreach($project->getAttributes() as $key => $value)
                    <tr>
                        <th class="text-nowrap" style="width: 250px;">{{ ucfirst(str_replace('_', ' ', $key)) }}</th>
                        <td>{{ $value ?? '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
