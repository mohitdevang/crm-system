<?php

namespace App\Http\Controllers;

use App\Models\CustomField;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CustomFieldController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $customFields = CustomField::orderBy('created_at', 'desc')->get();
        return view('custom-fields.index', compact('customFields'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('custom-fields.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'field_name' => 'required|string|max:255|unique:custom_fields,field_name',
            'field_type' => 'required|in:text,number,date,email,textarea,file',
            'field_label' => 'required|string|max:255',
            'is_required' => 'boolean',
        ]);

        if ($validator->fails()) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }
            return back()->withErrors($validator)->withInput();
        }

        $customField = CustomField::create([
            'field_name' => $request->field_name,
            'field_type' => $request->field_type,
            'field_label' => $request->field_label,
            'is_required' => $request->has('is_required') ? true : false,
        ]);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Custom field created successfully!',
                'custom_field' => $customField
            ]);
        }

        return redirect()->route('custom-fields.index')->with('success', 'Custom field created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $customField = CustomField::findOrFail($id);
        return view('custom-fields.show', compact('customField'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $customField = CustomField::findOrFail($id);
        return view('custom-fields.edit', compact('customField'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $customField = CustomField::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'field_name' => 'required|string|max:255|unique:custom_fields,field_name,' . $id,
            'field_type' => 'required|in:text,number,date,email,textarea,file',
            'field_label' => 'required|string|max:255',
            'is_required' => 'boolean',
        ]);

        if ($validator->fails()) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }
            return back()->withErrors($validator)->withInput();
        }

        $customField->update([
            'field_name' => $request->field_name,
            'field_type' => $request->field_type,
            'field_label' => $request->field_label,
            'is_required' => $request->has('is_required') ? true : false,
        ]);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Custom field updated successfully!',
                'custom_field' => $customField
            ]);
        }

        return redirect()->route('custom-fields.index')->with('success', 'Custom field updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id, Request $request)
    {
        $customField = CustomField::findOrFail($id);
        $customField->delete();

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Custom field deleted successfully!'
            ]);
        }

        return redirect()->route('custom-fields.index')->with('success', 'Custom field deleted successfully!');
    }
}
