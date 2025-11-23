@extends('layouts.app')

@section('title', 'Edit Custom Field')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card">
            <div class="card-header">
                <h4><i class="bi bi-pencil"></i> Edit Custom Field</h4>
            </div>
            <div class="card-body">
                <form id="edit-custom-field-form">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="field_name" class="form-label">Field Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="field_name" name="field_name" 
                               value="{{ $customField->field_name }}" required>
                        <small class="form-text text-muted">Lowercase, no spaces. Used internally</small>
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="mb-3">
                        <label for="field_label" class="form-label">Field Label <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="field_label" name="field_label" 
                               value="{{ $customField->field_label }}" required>
                        <small class="form-text text-muted">Display name for the field</small>
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="mb-3">
                        <label for="field_type" class="form-label">Field Type <span class="text-danger">*</span></label>
                        <select class="form-select" id="field_type" name="field_type" required>
                            <option value="text" {{ $customField->field_type == 'text' ? 'selected' : '' }}>Text</option>
                            <option value="email" {{ $customField->field_type == 'email' ? 'selected' : '' }}>Email</option>
                            <option value="number" {{ $customField->field_type == 'number' ? 'selected' : '' }}>Number</option>
                            <option value="date" {{ $customField->field_type == 'date' ? 'selected' : '' }}>Date</option>
                            <option value="textarea" {{ $customField->field_type == 'textarea' ? 'selected' : '' }}>Textarea</option>
                            <option value="file" {{ $customField->field_type == 'file' ? 'selected' : '' }}>File Upload</option>
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="is_required" name="is_required" value="1" 
                                   {{ $customField->is_required ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_required">
                                Required Field
                            </label>
                        </div>
                        <small class="form-text text-muted">If checked, this field must be filled when creating/editing contacts</small>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary" id="submit-btn">
                            <i class="bi bi-check-circle"></i> Update Custom Field
                        </button>
                        <a href="{{ route('custom-fields.index') }}" class="btn btn-secondary">
                            <i class="bi bi-x-circle"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    $('#edit-custom-field-form').on('submit', function(e) {
        e.preventDefault();
        
        const formData = $(this).serialize();

        // Clear previous errors
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').text('');

        showLoader();
        setButtonLoading('#submit-btn', true);

        $.ajax({
            url: '{{ route("custom-fields.update", $customField->id) }}',
            type: 'POST',
            data: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            success: function(response) {
                hideLoader();
                setButtonLoading('#submit-btn', false);
                if (response.success) {
                    showAlert(response.message, 'success');
                    setTimeout(function() {
                        window.location.href = '{{ route("custom-fields.index") }}';
                    }, 1500);
                }
            },
            error: function(xhr) {
                hideLoader();
                setButtonLoading('#submit-btn', false);
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;
                    $.each(errors, function(key, value) {
                        const field = $(`[name="${key}"]`);
                        field.addClass('is-invalid');
                        field.siblings('.invalid-feedback').text(value[0]);
                    });
                    showAlert('Please fix the validation errors!', 'danger');
                } else {
                    const message = xhr.responseJSON?.message || 'Error updating custom field!';
                    showAlert(message, 'danger');
                }
            }
        });
    });
});
</script>
@endpush

