@extends('layouts.app')

@section('title', 'Create Contact')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card">
            <div class="card-header">
                <h4><i class="bi bi-person-plus"></i> Create New Contact</h4>
            </div>
            <div class="card-body">
                <form id="create-contact-form" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="name" name="name">
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="email" name="email">
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="phone" class="form-label">Phone</label>
                            <input type="text" class="form-control" id="phone" name="phone" pattern="[0-9]*" inputmode="numeric">
                            <small class="form-text text-muted">5-15 digits only</small>
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Gender</label>
                            <div class="mt-2">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="gender" id="gender_male" value="male">
                                    <label class="form-check-label" for="gender_male">Male</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="gender" id="gender_female" value="female">
                                    <label class="form-check-label" for="gender_female">Female</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="gender" id="gender_other" value="other">
                                    <label class="form-check-label" for="gender_other">Other</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="profile_image" class="form-label">Profile Image</label>
                            <input type="file" class="form-control" id="profile_image" name="profile_image" accept="image/*">
                            <small class="form-text text-muted">Max size: 2MB (jpeg, png, jpg, gif)</small>
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="additional_file" class="form-label">Additional File</label>
                            <input type="file" class="form-control" id="additional_file" name="additional_file">
                            <small class="form-text text-muted">Max size: 5MB</small>
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>

                    <!-- Custom Fields -->
                    @if($customFields->count() > 0)
                        <hr>
                        <h5><i class="bi bi-gear"></i> Custom Fields</h5>
                        <div class="row">
                            @foreach($customFields as $customField)
                                <div class="col-md-6 mb-3">
                                    <label for="custom_field_{{ $customField->id }}" class="form-label">
                                        {{ $customField->field_label }}
                                        @if($customField->is_required)
                                            <span class="text-danger">*</span>
                                        @endif
                                    </label>
                                    @if($customField->field_type == 'textarea')
                                        <textarea class="form-control" 
                                                  id="custom_field_{{ $customField->id }}" 
                                                  name="custom_fields[{{ $customField->id }}]"
                                                  rows="3"></textarea>
                                    @elseif($customField->field_type == 'date')
                                        <input type="date" 
                                               class="form-control" 
                                               id="custom_field_{{ $customField->id }}" 
                                               name="custom_fields[{{ $customField->id }}]">
                                    @elseif($customField->field_type == 'number')
                                        <input type="number" 
                                               class="form-control" 
                                               id="custom_field_{{ $customField->id }}" 
                                               name="custom_fields[{{ $customField->id }}]">
                                    @elseif($customField->field_type == 'file')
                                        <input type="file" 
                                               class="form-control" 
                                               id="custom_field_{{ $customField->id }}" 
                                               name="custom_fields[{{ $customField->id }}]">
                                        <small class="form-text text-muted">Max size: 5MB</small>
                                    @else
                                        <input type="{{ $customField->field_type }}" 
                                               class="form-control" 
                                               id="custom_field_{{ $customField->id }}" 
                                               name="custom_fields[{{ $customField->id }}]">
                                    @endif
                                    <div class="invalid-feedback"></div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary" id="submit-btn">
                            <i class="bi bi-check-circle"></i> Create Contact
                        </button>
                        <a href="{{ route('contacts.index') }}" class="btn btn-secondary">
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
    $('#create-contact-form').on('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        formData.append('_method', 'POST');

        // Clear previous errors
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').text('');

        // Show loader and disable button
        showLoader();
        setButtonLoading('#submit-btn', true);

        $.ajax({
            url: '{{ route("contacts.store") }}',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            success: function(response) {
                hideLoader();
                setButtonLoading('#submit-btn', false);
                if (response.success) {
                    showAlert(response.message, 'success');
                    setTimeout(function() {
                        window.location.href = '{{ route("contacts.index") }}';
                    }, 1500);
                }
            },
            error: function(xhr) {
                hideLoader();
                setButtonLoading('#submit-btn', false);
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;
                    $.each(errors, function(key, value) {
                        const fieldName = key.replace('custom_fields.', 'custom_fields[') + ']';
                        const field = $(`[name="${key}"], [name="${fieldName}"]`).first();
                        if (field.length) {
                            field.addClass('is-invalid');
                            const feedback = field.siblings('.invalid-feedback');
                            if (feedback.length) {
                                feedback.text(value[0]);
                            } else {
                                field.after('<div class="invalid-feedback">' + value[0] + '</div>');
                            }
                        }
                    });
                    showAlert('Please fix the validation errors!', 'danger');
                } else {
                    const message = xhr.responseJSON?.message || 'Error creating contact!';
                    showAlert(message, 'danger');
                }
            }
        });
    });
});
</script>
@endpush

