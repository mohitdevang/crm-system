@extends('layouts.app')

@section('title', 'Contacts')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-person-lines-fill"></i> Contacts</h2>
            <a href="{{ route('contacts.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Add New Contact
            </a>
        </div>

        <!-- Filter Section -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-funnel"></i> Filter & Search</h5>
            </div>
            <div class="card-body">
                <form id="filter-form" method="GET" action="{{ route('contacts.index') }}">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label for="search_name" class="form-label">Name</label>
                            <input type="text" class="form-control" id="search_name" name="search_name" 
                                   value="{{ request('search_name') }}" placeholder="Search by name...">
                        </div>
                        <div class="col-md-3">
                            <label for="search_email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="search_email" name="search_email" 
                                   value="{{ request('search_email') }}" placeholder="Search by email...">
                        </div>
                        <div class="col-md-3">
                            <label for="search_gender" class="form-label">Gender</label>
                            <select class="form-select" id="search_gender" name="search_gender">
                                <option value="">All</option>
                                <option value="male" {{ request('search_gender') == 'male' ? 'selected' : '' }}>Male</option>
                                <option value="female" {{ request('search_gender') == 'female' ? 'selected' : '' }}>Female</option>
                                <option value="other" {{ request('search_gender') == 'other' ? 'selected' : '' }}>Other</option>
                            </select>
                        </div>
                        <div class="col-md-3 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary me-2" id="search-btn">
                                <i class="bi bi-search"></i> Search
                            </button>
                            <a href="{{ route('contacts.index') }}" class="btn btn-secondary" id="clear-btn">
                                <i class="bi bi-x-circle"></i> Clear
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Contacts List -->
        <div class="card">
            <div class="card-body">
                <div id="contacts-list-container">
                    @include('contacts.partials.contact-list', ['contacts' => $contacts])
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Merge Modal -->
<div class="modal fade" id="mergeModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-arrow-left-right"></i> Merge Contacts</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="merge-form">
                    <input type="hidden" id="secondary_contact_id" name="secondary_id">
                    <div class="mb-3">
                        <label for="master_contact_id" class="form-label">Select Master Contact</label>
                        <select class="form-select" id="master_contact_id" name="master_id" required>
                            <option value="">-- Select Master Contact --</option>
                        </select>
                    </div>
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> The master contact will be retained. Data from the secondary contact will be merged into it.
                    </div>
                </form>
                <div id="merge-confirmation-container"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="btn-show-confirmation" style="display:none;">
                    <i class="bi bi-eye"></i> Review Merge
                </button>
                <button type="button" class="btn btn-success" id="btn-execute-merge" style="display:none;">
                    <i class="bi bi-check-circle"></i> Confirm Merge
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    let secondaryContactId = null;

    // Function to reload contacts list without showing filter message
    function reloadContactsList(showMessage = false) {
        const formData = $('#filter-form').serialize();
        showLoader();
        $.ajax({
            url: '{{ route("contacts.index") }}',
            type: 'GET',
            data: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            success: function(response) {
                hideLoader();
                if (response.success) {
                    $('#contacts-list-container').html(response.html);
                    if (showMessage) {
                        showAlert('Filter applied successfully!', 'success');
                    }
                }
            },
            error: function() {
                hideLoader();
                showAlert('Error loading contacts!', 'danger');
            }
        });
    }

    // AJAX Filtering
    $('#filter-form').on('submit', function(e) {
        e.preventDefault();
        const formData = $(this).serialize();
        
        showLoader();
        setButtonLoading('#search-btn', true);
        $.ajax({
            url: '{{ route("contacts.index") }}',
            type: 'GET',
            data: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            success: function(response) {
                hideLoader();
                setButtonLoading('#search-btn', false);
                if (response.success) {
                    $('#contacts-list-container').html(response.html);
                    showAlert('Filter applied successfully!', 'success');
                }
            },
            error: function() {
                hideLoader();
                setButtonLoading('#search-btn', false);
                showAlert('Error applying filter!', 'danger');
            }
        });
    });

    // Real-time search on input change
    let searchTimeout;
    $('#search_name, #search_email, #search_gender').on('change', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(function() {
            reloadContactsList(true);
        }, 500);
    });

    // Delete Contact via AJAX
    $(document).on('click', '.btn-delete-contact', function(e) {
        e.preventDefault();
        const contactId = $(this).data('id');
        const contactName = $(this).data('name');
        const btn = $(this);
        
        if (!confirm(`Are you sure you want to delete "${contactName}"?`)) {
            return;
        }

        setButtonLoading(btn, true);
        showLoader();
        $.ajax({
            url: `/contacts/${contactId}`,
            type: 'DELETE',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            success: function(response) {
                hideLoader();
                setButtonLoading(btn, false);
                if (response.success) {
                    showAlert('Contact: ' + contactName + ' deleted successfully!', 'success');
                    // Reload contacts list without showing filter message
                    reloadContactsList();
                }
            },
            error: function(xhr) {
                hideLoader();
                setButtonLoading(btn, false);
                const message = xhr.responseJSON?.message || 'Error deleting contact!';
                showAlert(message, 'danger');
            }
        });
    });

    // Open Merge Modal
    $(document).on('click', '.btn-merge-contact', function(e) {
        e.preventDefault();
        secondaryContactId = $(this).data('id');
        $('#secondary_contact_id').val(secondaryContactId);
        $('#master_contact_id').val('');
        $('#merge-confirmation-container').html('');
        $('#btn-show-confirmation').hide();
        $('#btn-execute-merge').hide();
        
        showLoader();
        // Load contacts for master selection
        $.ajax({
            url: '{{ route("contacts.get-for-merge") }}',
            type: 'GET',
            data: { exclude_id: secondaryContactId },
            success: function(response) {
                hideLoader();
                if (response.success) {
                    const select = $('#master_contact_id');
                    select.html('<option value="">-- Select Master Contact --</option>');
                    response.contacts.forEach(function(contact) {
                        select.append(`<option value="${contact.id}">${contact.name} (${contact.email})</option>`);
                    });
                    $('#mergeModal').modal('show');
                }
            },
            error: function() {
                hideLoader();
                showAlert('Error loading contacts!', 'danger');
            }
        });
    });

    // Show merge confirmation
    $('#master_contact_id').on('change', function() {
        const masterId = $(this).val();
        if (!masterId || !secondaryContactId) return;

        showLoader();
        $.ajax({
            url: '{{ route("contacts.merge.confirmation") }}',
            type: 'POST',
            data: {
                master_id: masterId,
                secondary_id: secondaryContactId
            },
            success: function(response) {
                hideLoader();
                if (response.success) {
                    $('#merge-confirmation-container').html(response.html);
                    $('#btn-show-confirmation').hide();
                    $('#btn-execute-merge').show();
                }
            },
            error: function() {
                hideLoader();
                showAlert('Error loading merge confirmation!', 'danger');
            }
        });
    });

    // Execute merge
    $('#btn-execute-merge').on('click', function() {
        const masterId = $('#master_contact_id').val();
        if (!masterId || !secondaryContactId) return;

        if (!confirm('Are you sure you want to merge these contacts? This action cannot be undone.')) {
            return;
        }

        const btn = $(this);
        setButtonLoading(btn, true);
        showLoader();
        $.ajax({
            url: '{{ route("contacts.merge.execute") }}',
            type: 'POST',
            data: {
                master_id: masterId,
                secondary_id: secondaryContactId
            },
            success: function(response) {
                hideLoader();
                setButtonLoading(btn, false);
                if (response.success) {
                    showAlert(response.message, 'success');
                    $('#mergeModal').modal('hide');
                    // Reload contacts list
                    reloadContactsList();
                }
            },
            error: function(xhr) {
                hideLoader();
                setButtonLoading(btn, false);
                const message = xhr.responseJSON?.message || 'Error merging contacts!';
                showAlert(message, 'danger');
            }
        });
    });
});
</script>
@endpush

