@extends('layouts.app')

@section('title', 'View Contact')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4><i class="bi bi-person"></i> Contact Details</h4>
                <div>
                    <a href="{{ route('contacts.edit', $contact->id) }}" class="btn btn-sm btn-warning">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                    <a href="{{ route('contacts.index') }}" class="btn btn-sm btn-secondary">
                        <i class="bi bi-arrow-left"></i> Back
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 text-center mb-4">
                        @if(!empty($contact->profile_image))
                            <img src="{{ asset('storage/' . $contact->profile_image) }}" 
                                 alt="Profile" class="img-thumbnail" style="max-width: 200px;">
                        @else
                            <div class="bg-secondary text-white rounded d-inline-flex align-items-center justify-content-center" 
                                 style="width: 200px; height: 200px; font-size: 4rem;">
                                <i class="bi bi-person"></i>
                            </div>
                        @endif
                    </div>
                    <div class="col-md-8">
                        <h3>{{ $contact->name }}</h3>
                        <hr>
                        <table class="table table-borderless">
                            <tr>
                                <th width="30%">Email:</th>
                                <td>{{ $contact->email }}</td>
                            </tr>
                            <tr>
                                <th>Phone:</th>
                                <td>{{ $contact->phone ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Gender:</th>
                                <td>
                                    @if($contact->gender)
                                        <span class="badge bg-info">{{ ucfirst($contact->gender) }}</span>
                                    @else
                                        <span class="text-muted">N/A</span>
                                    @endif
                                </td>
                            </tr>
                            @if(!empty($contact->additional_file))
                                <tr>
                                    <th>Additional File:</th>
                                    <td>
                                        <a href="{{ asset('storage/' . $contact->additional_file) }}" 
                                           target="_blank" 
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-file-earmark"></i> View File
                                        </a>
                                    </td>
                                </tr>
                            @endif
                            <tr>
                                <th>Created:</th>
                                <td>{{ $contact->created_at->format('M d, Y h:i A') }}</td>
                            </tr>
                            <tr>
                                <th>Updated:</th>
                                <td>{{ $contact->updated_at->format('M d, Y h:i A') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                @if($contact->customFields->count() > 0)
                    <hr>
                    <h5><i class="bi bi-gear"></i> Custom Fields</h5>
                    <div class="row">
                        @foreach($contact->customFields as $contactCustomField)
                            <div class="col-md-6 mb-3">
                                <strong>{{ $contactCustomField->customField->field_label }}:</strong>
                                @if($contactCustomField->customField->field_type == 'file' && !empty($contactCustomField->field_value))
                                    <p class="mb-0">
                                        <a href="{{ asset('storage/' . $contactCustomField->field_value) }}" 
                                           target="_blank" 
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-file-earmark"></i> View File
                                        </a>
                                    </p>
                                @else
                                    <p class="mb-0">{{ $contactCustomField->field_value ?? 'N/A' }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif

                @if($contact->mergedContactsAsMaster->count() > 0)
                    <hr>
                    <h5><i class="bi bi-arrow-left-right"></i> Merged Contacts</h5>
                    <div class="alert alert-info">
                        <p class="mb-0">This contact has been merged with {{ $contact->mergedContactsAsMaster->count() }} other contact(s).</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

