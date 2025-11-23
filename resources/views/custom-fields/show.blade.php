@extends('layouts.app')

@section('title', 'View Custom Field')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4><i class="bi bi-gear"></i> Custom Field Details</h4>
                <div>
                    <a href="{{ route('custom-fields.edit', $customField->id) }}" class="btn btn-sm btn-warning">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                    <a href="{{ route('custom-fields.index') }}" class="btn btn-sm btn-secondary">
                        <i class="bi bi-arrow-left"></i> Back
                    </a>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="30%">Field Name:</th>
                        <td><code>{{ $customField->field_name }}</code></td>
                    </tr>
                    <tr>
                        <th>Field Label:</th>
                        <td>{{ $customField->field_label }}</td>
                    </tr>
                    <tr>
                        <th>Field Type:</th>
                        <td>
                            <span class="badge bg-info">{{ ucfirst($customField->field_type) }}</span>
                        </td>
                    </tr>
                    <tr>
                        <th>Required:</th>
                        <td>
                            @if($customField->is_required)
                                <span class="badge bg-danger">Yes</span>
                            @else
                                <span class="badge bg-secondary">No</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Created:</th>
                        <td>{{ $customField->created_at->format('M d, Y h:i A') }}</td>
                    </tr>
                    <tr>
                        <th>Updated:</th>
                        <td>{{ $customField->updated_at->format('M d, Y h:i A') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

