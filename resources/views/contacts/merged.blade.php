@extends('layouts.app')

@section('title', 'Merged Contacts')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="bi bi-arrow-left-right"></i> Merged Contacts</h2>
            <a href="{{ route('contacts.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back to Contacts
            </a>
        </div>

        <div class="alert alert-info">
            <i class="bi bi-info-circle"></i> This page shows all contacts that have been merged into other contacts. These are read-only records for reference purposes.
        </div>

        <div class="card">
            <div class="card-body">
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
                                    <th>Merged Into</th>
                                    <th>Merged Date</th>
                                    <th>Custom Fields</th>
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
                                            @if($contact->mergedInto)
                                                <a href="{{ route('contacts.show', $contact->mergedInto->id) }}" class="text-decoration-none">
                                                    <i class="bi bi-person-check"></i> {{ $contact->mergedInto->name }}
                                                </a>
                                            @else
                                                <span class="text-muted">N/A</span>
                                            @endif
                                        </td>
                                        <td>{{ $contact->updated_at->format('M d, Y h:i A') }}</td>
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
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="alert alert-info text-center">
                        <i class="bi bi-info-circle"></i> No merged contacts found.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

