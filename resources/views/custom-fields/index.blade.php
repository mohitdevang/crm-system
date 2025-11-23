@extends('layouts.app')

@section('title', 'Custom Fields')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-gear-fill"></i> Custom Fields</h2>
            <a href="{{ route('custom-fields.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Add New Custom Field
            </a>
        </div>

        <div class="card">
            <div class="card-body">
                @if($customFields->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Field Name</th>
                                    <th>Field Label</th>
                                    <th>Field Type</th>
                                    <th>Required</th>
                                    <th>Created</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($customFields as $customField)
                                    <tr>
                                        <td><code>{{ $customField->field_name }}</code></td>
                                        <td>{{ $customField->field_label }}</td>
                                        <td>
                                            <span class="badge bg-info">{{ ucfirst($customField->field_type) }}</span>
                                        </td>
                                        <td>
                                            @if($customField->is_required)
                                                <span class="badge bg-danger">Yes</span>
                                            @else
                                                <span class="badge bg-secondary">No</span>
                                            @endif
                                        </td>
                                        <td>{{ $customField->created_at->format('M d, Y') }}</td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('custom-fields.show', $customField->id) }}" 
                                                   class="btn btn-sm btn-info" title="View">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                <a href="{{ route('custom-fields.edit', $customField->id) }}" 
                                                   class="btn btn-sm btn-warning" title="Edit">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <button type="button" 
                                                        class="btn btn-sm btn-danger btn-delete-custom-field" 
                                                        data-id="{{ $customField->id }}"
                                                        data-name="{{ $customField->field_label }}"
                                                        title="Delete">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="alert alert-info text-center">
                        <i class="bi bi-info-circle"></i> No custom fields found. 
                        <a href="{{ route('custom-fields.create') }}" class="alert-link">Create your first custom field</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Delete Custom Field via AJAX
    $(document).on('click', '.btn-delete-custom-field', function(e) {
        e.preventDefault();
        const fieldId = $(this).data('id');
        const fieldName = $(this).data('name');
        const btn = $(this);
        
        if (!confirm(`Are you sure you want to delete "${fieldName}"? This will also remove all values for this field from contacts.`)) {
            return;
        }

        setButtonLoading(btn, true);
        showLoader();
        $.ajax({
            url: `/custom-fields/${fieldId}`,
            type: 'DELETE',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            success: function(response) {
                hideLoader();
                setButtonLoading(btn, false);
                if (response.success) {
                    showAlert(response.message, 'success');
                    setTimeout(function() {
                        location.reload();
                    }, 1000);
                }
            },
            error: function(xhr) {
                hideLoader();
                setButtonLoading(btn, false);
                const message = xhr.responseJSON?.message || 'Error deleting custom field!';
                showAlert(message, 'danger');
            }
        });
    });
});
</script>
@endpush

