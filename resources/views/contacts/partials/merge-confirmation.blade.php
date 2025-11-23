<div class="merge-confirmation">
    <h6 class="mb-3"><i class="bi bi-info-circle"></i> Merge Preview</h6>
    
    <div class="row">
        <div class="col-md-6">
            <div class="card border-primary">
                <div class="card-header bg-primary text-white">
                    <strong>Master Contact (Will be retained)</strong>
                </div>
                <div class="card-body">
                    <p><strong>Name:</strong> {{ $master->name }}</p>
                    <p><strong>Email:</strong> {{ $master->email }}</p>
                    <p><strong>Phone:</strong> {{ $master->phone ?? 'N/A' }}</p>
                    <p><strong>Gender:</strong> {{ $master->gender ? ucfirst($master->gender) : 'N/A' }}</p>
                    
                    @if($master->customFields->count() > 0)
                        <hr>
                        <strong>Custom Fields:</strong>
                        <ul class="mb-0">
                            @foreach($master->customFields as $field)
                                <li>{{ $field->customField->field_label }}: {{ $field->field_value }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card border-warning">
                <div class="card-header bg-warning text-dark">
                    <strong>Secondary Contact (Will be merged)</strong>
                </div>
                <div class="card-body">
                    <p><strong>Name:</strong> {{ $secondary->name }}</p>
                    <p><strong>Email:</strong> {{ $secondary->email }}</p>
                    <p><strong>Phone:</strong> {{ $secondary->phone ?? 'N/A' }}</p>
                    <p><strong>Gender:</strong> {{ $secondary->gender ? ucfirst($secondary->gender) : 'N/A' }}</p>
                    
                    @if($secondary->customFields->count() > 0)
                        <hr>
                        <strong>Custom Fields:</strong>
                        <ul class="mb-0">
                            @foreach($secondary->customFields as $field)
                                <li>{{ $field->customField->field_label }}: {{ $field->field_value }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>
    </div>
    
    <div class="alert alert-warning mt-3">
        <i class="bi bi-exclamation-triangle"></i> 
        <strong>Merge Policy:</strong>
        <ul class="mb-0 mt-2">
            <li>Master contact data will be retained</li>
            <li>Additional emails/phones from secondary will be stored</li>
            <li>Custom fields from secondary will be added if master doesn't have them</li>
            <li>If both have the same custom field with different values, master's value will be kept</li>
            <li>Secondary contact will be marked as merged (not deleted)</li>
        </ul>
    </div>
</div>

