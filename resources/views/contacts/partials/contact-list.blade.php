@if($contacts->count() > 0)
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Profile</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Gender</th>
                    <th>Custom Fields</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($contacts as $contact)
                    <tr>
                        <td>
                            @if(!empty($contact->profile_image))
                                <img src="{{ asset('storage/' . $contact->profile_image) }}" 
                                     alt="Profile" class="profile-img">
                            @else
                                <div class="profile-img bg-secondary d-flex align-items-center justify-content-center text-white">
                                    <i class="bi bi-person"></i>
                                </div>
                            @endif
                        </td>
                        <td>{{ $contact->name }}</td>
                        <td>{{ $contact->email }}</td>
                        <td>{{ $contact->phone ?? 'N/A' }}</td>
                        <td>
                            @if($contact->gender)
                                <span class="badge bg-info">{{ ucfirst($contact->gender) }}</span>
                            @else
                                <span class="text-muted">N/A</span>
                            @endif
                        </td>
                        <td>
                            @if($contact->customFields->count() > 0)
                                <div class="d-flex flex-wrap gap-1">
                                    @foreach($contact->customFields as $customField)
                                        <span class="badge bg-secondary" title="{{ $customField->customField->field_label }}">
                                            {{ $customField->customField->field_label }}: {{ Str::limit($customField->field_value, 20) }}
                                        </span>
                                    @endforeach
                                </div>
                            @else
                                <span class="text-muted">None</span>
                            @endif
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('contacts.show', $contact->id) }}" 
                                   class="btn btn-sm btn-info" title="View">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('contacts.edit', $contact->id) }}" 
                                   class="btn btn-sm btn-warning" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button type="button" 
                                        class="btn btn-sm btn-primary btn-merge-contact" 
                                        data-id="{{ $contact->id }}"
                                        data-name="{{ $contact->name }}"
                                        title="Merge">
                                    <i class="bi bi-arrow-left-right"></i>
                                </button>
                                <button type="button" 
                                        class="btn btn-sm btn-danger btn-delete-contact" 
                                        data-id="{{ $contact->id }}"
                                        data-name="{{ $contact->name }}"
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
        <i class="bi bi-info-circle"></i> No contacts found. 
        <a href="{{ route('contacts.create') }}" class="alert-link">Create your first contact</a>
    </div>
@endif

