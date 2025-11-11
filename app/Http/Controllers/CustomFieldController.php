<?php

namespace App\Http\Controllers;

use App\Models\CustomField;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class CustomFieldController extends Controller
{
    public function index()
    {
        $customFields = CustomField::latest()->paginate(10);
        return view('custom-fields.index', compact('customFields'));
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'field_name' => 'required|string|max:255|unique:custom_fields,field_name',
            'field_type' => 'required|in:text,textarea,select,date,email,number',
            'options' => 'nullable|array',
        ]);

        $customField = CustomField::create([
            'field_name' => $request->field_name,
            'field_type' => $request->field_type,
            'options' => $request->options,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Custom field created successfully!',
            'field' => $customField
        ]);
    }

    public function update(Request $request, CustomField $customField): JsonResponse
    {
        $request->validate([
            'field_name' => 'required|string|max:255|unique:custom_fields,field_name,' . $customField->id,
            'field_type' => 'required|in:text,textarea,select,date,email,number',
            'options' => 'nullable|array',
        ]);

        $customField->update([
            'field_name' => $request->field_name,
            'field_type' => $request->field_type,
            'options' => $request->options,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Custom field updated successfully!',
            'field' => $customField
        ]);
    }

    public function destroy(CustomField $customField): JsonResponse
    {
        $customField->delete();

        return response()->json([
            'success' => true,
            'message' => 'Custom field deleted successfully!'
        ]);
    }

    public function toggleStatus(CustomField $customField): JsonResponse
    {
        $customField->update([
            'is_active' => !$customField->is_active
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Status updated successfully!'
        ]);
    }
}