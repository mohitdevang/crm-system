<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\CustomField;
use App\Models\ContactCustomField;
use App\Models\MergedContact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ContactController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Contact::where('is_merged', false)->with(['customFields.customField']);

        // Filtering
        if ($request->has('search_name') && $request->search_name) {
            $query->where('name', 'like', '%' . $request->search_name . '%');
        }

        if ($request->has('search_email') && $request->search_email) {
            $query->where('email', 'like', '%' . $request->search_email . '%');
        }

        if ($request->has('search_gender') && $request->search_gender) {
            $query->where('gender', $request->search_gender);
        }

        $contacts = $query->orderBy('created_at', 'desc')->get();

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'contacts' => $contacts,
                'html' => view('contacts.partials.contact-list', compact('contacts'))->render()
            ]);
        }

        $customFields = CustomField::all();
        return view('contacts.index', compact('contacts', 'customFields'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $customFields = CustomField::all();
        return view('contacts.create', compact('customFields'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:contacts,email',
            'phone' => 'nullable|regex:/^[0-9]+$/|min:5|max:15',
            'gender' => 'nullable|in:male,female,other',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'additional_file' => 'nullable|file|max:5120',
        ];

        // Add validation for custom fields
        if ($request->has('custom_fields')) {
            $customFields = CustomField::whereIn('id', array_keys($request->custom_fields ?? []))->get();
            foreach ($customFields as $customField) {
                $fieldKey = "custom_fields.{$customField->id}";
                if ($customField->field_type === 'file') {
                    // For file uploads, validate file if present
                    if ($request->hasFile("custom_fields.{$customField->id}")) {
                        $rules[$fieldKey] = $customField->is_required ? 'required|file|max:5120' : 'nullable|file|max:5120';
                    } elseif ($customField->is_required) {
                        // Required file field but no file uploaded
                        $rules[$fieldKey] = 'required';
                    }
                } else {
                    $rules[$fieldKey] = $customField->is_required ? 'required' : 'nullable';
                    if ($customField->field_type === 'email') {
                        $rules[$fieldKey] .= '|email';
                    } elseif ($customField->field_type === 'number') {
                        $rules[$fieldKey] .= '|numeric';
                    }
                }
            }
        }

        $messages = [
            'name.required' => 'The name field is required.',
            'email.required' => 'The email field is required.',
            'email.email' => 'The email must be a valid email address.',
            'email.unique' => 'This email address is already in use.',
            'phone.regex' => 'The phone number must contain only numbers.',
            'phone.min' => 'The phone number must be at least 5 digits.',
            'phone.max' => 'The phone number must not exceed 15 digits.',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }
            return back()->withErrors($validator)->withInput();
        }

        $data = $request->only(['name', 'email', 'phone', 'gender']);

        // Handle profile image upload
        if ($request->hasFile('profile_image')) {
            try {
                // Ensure directory exists
                $path = storage_path('app/public/profile_images');
                if (!file_exists($path)) {
                    mkdir($path, 0755, true);
                }
                $storedPath = $request->file('profile_image')->store('profile_images', 'public');
                if (empty($storedPath)) {
                    throw new \Exception('File upload failed - empty path returned');
                }
                $data['profile_image'] = $storedPath;
            } catch (\Exception $e) {
                if ($request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Error uploading profile image: ' . $e->getMessage()
                    ], 422);
                }
                return back()->withErrors(['profile_image' => 'Error uploading profile image'])->withInput();
            }
        }

        // Handle additional file upload
        if ($request->hasFile('additional_file')) {
            try {
                // Ensure directory exists
                $path = storage_path('app/public/additional_files');
                if (!file_exists($path)) {
                    mkdir($path, 0755, true);
                }
                $storedPath = $request->file('additional_file')->store('additional_files', 'public');
                if (empty($storedPath)) {
                    throw new \Exception('File upload failed - empty path returned');
                }
                $data['additional_file'] = $storedPath;
            } catch (\Exception $e) {
                if ($request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Error uploading additional file: ' . $e->getMessage()
                    ], 422);
                }
                return back()->withErrors(['additional_file' => 'Error uploading additional file'])->withInput();
            }
        }

        $contact = Contact::create($data);

        // Save custom fields
        if ($request->has('custom_fields')) {
            foreach ($request->custom_fields as $fieldId => $value) {
                $customField = CustomField::find($fieldId);
                if (!$customField) continue;

                // Handle file upload for custom fields
                if ($customField->field_type === 'file' && $request->hasFile("custom_fields.{$fieldId}")) {
                    try {
                        $path = storage_path('app/public/custom_field_files');
                        if (!file_exists($path)) {
                            mkdir($path, 0755, true);
                        }
                        $filePath = $request->file("custom_fields.{$fieldId}")->store('custom_field_files', 'public');
                        if (empty($filePath)) {
                            throw new \Exception('File upload failed - empty path returned');
                        }
                        $value = $filePath;
                    } catch (\Exception $e) {
                        if ($request->ajax()) {
                            return response()->json([
                                'success' => false,
                                'message' => "Error uploading file for {$customField->field_label}: " . $e->getMessage()
                            ], 422);
                        }
                        continue;
                    }
                }

                if ($value !== null && $value !== '') {
                    ContactCustomField::create([
                        'contact_id' => $contact->id,
                        'custom_field_id' => $fieldId,
                        'field_value' => $value,
                    ]);
                }
            }
        }

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Contact created successfully!',
                'contact' => $contact->load('customFields.customField')
            ]);
        }

        return redirect()->route('contacts.index')->with('success', 'Contact created successfully!');
    }

    /**
     * Display merged contacts list
     */
    public function merged()
    {
        $contacts = Contact::where('is_merged', true)
            ->with(['customFields.customField', 'mergedInto'])
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('contacts.merged', compact('contacts'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $contact = Contact::with(['customFields.customField'])->findOrFail($id);
        return view('contacts.show', compact('contact'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $contact = Contact::with(['customFields.customField'])->findOrFail($id);
        $customFields = CustomField::all();
        return view('contacts.edit', compact('contact', 'customFields'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $contact = Contact::findOrFail($id);

        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:contacts,email,' . $id,
            'phone' => 'nullable|regex:/^[0-9]+$/|min:5|max:15',
            'gender' => 'nullable|in:male,female,other',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'additional_file' => 'nullable|file|max:5120',
        ];

        // Add validation for custom fields
        if ($request->has('custom_fields')) {
            $customFields = CustomField::whereIn('id', array_keys($request->custom_fields ?? []))->get();
            foreach ($customFields as $customField) {
                $fieldKey = "custom_fields.{$customField->id}";
                if ($customField->field_type === 'file') {
                    // For file uploads, validate file if present
                    if ($request->hasFile("custom_fields.{$customField->id}")) {
                        $rules[$fieldKey] = $customField->is_required ? 'required|file|max:5120' : 'nullable|file|max:5120';
                    } elseif ($customField->is_required) {
                        // Check if contact already has this field value (for updates)
                        $existingField = ContactCustomField::where('contact_id', $id)
                            ->where('custom_field_id', $customField->id)
                            ->first();
                        if (!$existingField || !$existingField->field_value) {
                            $rules[$fieldKey] = 'required';
                        }
                    }
                } else {
                    $rules[$fieldKey] = $customField->is_required ? 'required' : 'nullable';
                    if ($customField->field_type === 'email') {
                        $rules[$fieldKey] .= '|email';
                    } elseif ($customField->field_type === 'number') {
                        $rules[$fieldKey] .= '|numeric';
                    }
                }
            }
        }

        $messages = [
            'name.required' => 'The name field is required.',
            'email.required' => 'The email field is required.',
            'email.email' => 'The email must be a valid email address.',
            'email.unique' => 'This email address is already in use.',
            'phone.regex' => 'The phone number must contain only numbers.',
            'phone.min' => 'The phone number must be at least 5 digits.',
            'phone.max' => 'The phone number must not exceed 15 digits.',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }
            return back()->withErrors($validator)->withInput();
        }

        $data = $request->only(['name', 'email', 'phone', 'gender']);

        // Handle profile image upload
        if ($request->hasFile('profile_image')) {
            try {
                if ($contact->profile_image) {
                    Storage::disk('public')->delete($contact->profile_image);
                }
                $path = storage_path('app/public/profile_images');
                if (!file_exists($path)) {
                    mkdir($path, 0755, true);
                }
                $storedPath = $request->file('profile_image')->store('profile_images', 'public');
                if (empty($storedPath)) {
                    throw new \Exception('File upload failed - empty path returned');
                }
                $data['profile_image'] = $storedPath;
            } catch (\Exception $e) {
                if ($request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Error uploading profile image: ' . $e->getMessage()
                    ], 422);
                }
                return back()->withErrors(['profile_image' => 'Error uploading profile image'])->withInput();
            }
        }

        // Handle additional file upload
        if ($request->hasFile('additional_file')) {
            try {
                if ($contact->additional_file) {
                    Storage::disk('public')->delete($contact->additional_file);
                }
                $path = storage_path('app/public/additional_files');
                if (!file_exists($path)) {
                    mkdir($path, 0755, true);
                }
                $storedPath = $request->file('additional_file')->store('additional_files', 'public');
                if (empty($storedPath)) {
                    throw new \Exception('File upload failed - empty path returned');
                }
                $data['additional_file'] = $storedPath;
            } catch (\Exception $e) {
                if ($request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Error uploading additional file: ' . $e->getMessage()
                    ], 422);
                }
                return back()->withErrors(['additional_file' => 'Error uploading additional file'])->withInput();
            }
        }

        $contact->update($data);

        // Update custom fields
        if ($request->has('custom_fields')) {
            // Delete existing custom fields
            $existingCustomFields = ContactCustomField::where('contact_id', $contact->id)->get();
            foreach ($existingCustomFields as $existingField) {
                $customField = CustomField::find($existingField->custom_field_id);
                // Delete old file if it was a file type
                if ($customField && $customField->field_type === 'file' && $existingField->field_value) {
                    Storage::disk('public')->delete($existingField->field_value);
                }
            }
            ContactCustomField::where('contact_id', $contact->id)->delete();

            // Create new custom fields
            foreach ($request->custom_fields as $fieldId => $value) {
                $customField = CustomField::find($fieldId);
                if (!$customField) continue;

                // Handle file upload for custom fields
                if ($customField->field_type === 'file' && $request->hasFile("custom_fields.{$fieldId}")) {
                    try {
                        $path = storage_path('app/public/custom_field_files');
                        if (!file_exists($path)) {
                            mkdir($path, 0755, true);
                        }
                        $filePath = $request->file("custom_fields.{$fieldId}")->store('custom_field_files', 'public');
                        if (empty($filePath)) {
                            throw new \Exception('File upload failed - empty path returned');
                        }
                        $value = $filePath;
                    } catch (\Exception $e) {
                        if ($request->ajax()) {
                            return response()->json([
                                'success' => false,
                                'message' => "Error uploading file for {$customField->field_label}: " . $e->getMessage()
                            ], 422);
                        }
                        continue;
                    }
                }

                if ($value !== null && $value !== '') {
                    ContactCustomField::create([
                        'contact_id' => $contact->id,
                        'custom_field_id' => $fieldId,
                        'field_value' => $value,
                    ]);
                }
            }
        }

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Contact updated successfully!',
                'contact' => $contact->load('customFields.customField')
            ]);
        }

        return redirect()->route('contacts.index')->with('success', 'Contact updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id, Request $request)
    {
        $contact = Contact::findOrFail($id);

        // Delete files
        if ($contact->profile_image) {
            Storage::disk('public')->delete($contact->profile_image);
        }
        if ($contact->additional_file) {
            Storage::disk('public')->delete($contact->additional_file);
        }

        $contact->delete();

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Contact deleted successfully!'
            ]);
        }

        return redirect()->route('contacts.index')->with('success', 'Contact deleted successfully!');
    }

    /**
     * Get contacts for merge selection
     */
    public function getContactsForMerge(Request $request)
    {
        $contacts = Contact::where('is_merged', false)
            ->where('id', '!=', $request->exclude_id)
            ->select('id', 'name', 'email')
            ->get();

        return response()->json([
            'success' => true,
            'contacts' => $contacts
        ]);
    }

    /**
     * Show merge confirmation
     */
    public function showMergeConfirmation(Request $request)
    {
        $masterId = $request->master_id;
        $secondaryId = $request->secondary_id;

        $master = Contact::with(['customFields.customField'])->findOrFail($masterId);
        $secondary = Contact::with(['customFields.customField'])->findOrFail($secondaryId);

        return response()->json([
            'success' => true,
            'master' => $master,
            'secondary' => $secondary,
            'html' => view('contacts.partials.merge-confirmation', compact('master', 'secondary'))->render()
        ]);
    }

    /**
     * Merge two contacts
     */
    public function merge(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'master_id' => 'required|exists:contacts,id',
            'secondary_id' => 'required|exists:contacts,id|different:master_id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $master = Contact::with(['customFields.customField'])->findOrFail($request->master_id);
        $secondary = Contact::with(['customFields.customField'])->findOrFail($request->secondary_id);

        if ($master->is_merged || $secondary->is_merged) {
            return response()->json([
                'success' => false,
                'message' => 'One or both contacts are already merged.'
            ], 422);
        }

        $mergedData = [];
        $conflictsResolved = [];

        // Merge emails - store additional if different
        if ($secondary->email !== $master->email) {
            $mergedData['additional_emails'][] = $secondary->email;
        }

        // Merge phones - store additional if different
        if ($secondary->phone && $secondary->phone !== $master->phone) {
            $mergedData['additional_phones'][] = $secondary->phone;
        }

        // Merge custom fields
        $masterCustomFields = $master->customFields->keyBy('custom_field_id');
        $secondaryCustomFields = $secondary->customFields->keyBy('custom_field_id');

        foreach ($secondaryCustomFields as $fieldId => $secondaryField) {
            if (!isset($masterCustomFields[$fieldId])) {
                // Master doesn't have this field, add it
                ContactCustomField::create([
                    'contact_id' => $master->id,
                    'custom_field_id' => $fieldId,
                    'field_value' => $secondaryField->field_value,
                ]);
                $mergedData['custom_fields_added'][] = [
                    'field_id' => $fieldId,
                    'value' => $secondaryField->field_value
                ];
            } else {
                // Both have the field, check for conflicts
                if ($masterCustomFields[$fieldId]->field_value !== $secondaryField->field_value) {
                    // Conflict - keep master's value but track it
                    $conflictsResolved[] = [
                        'field_id' => $fieldId,
                        'master_value' => $masterCustomFields[$fieldId]->field_value,
                        'secondary_value' => $secondaryField->field_value,
                        'resolved_to' => 'master'
                    ];
                }
            }
        }

        // Mark secondary as merged
        $secondary->update([
            'is_merged' => true,
            'merged_into_id' => $master->id
        ]);

        // Create merge record
        MergedContact::create([
            'master_contact_id' => $master->id,
            'secondary_contact_id' => $secondary->id,
            'merged_data' => $mergedData,
            'conflicts_resolved' => $conflictsResolved,
        ]);

        // Reload master with updated data
        $master->refresh();
        $master->load('customFields.customField');

        return response()->json([
            'success' => true,
            'message' => 'Contacts merged successfully!',
            'master' => $master,
            'merged_data' => $mergedData,
            'conflicts_resolved' => $conflictsResolved
        ]);
    }
}
