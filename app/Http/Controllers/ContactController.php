<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\CustomField;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

class ContactController extends Controller
{
    public function index(Request $request)
    {
        $contacts = Contact::where('is_active', true)
            ->with('customFields.customField')
            ->latest()
            ->paginate(10);

        $customFields = CustomField::where('is_active', true)->get();

        if ($request->ajax()) {
            return response()->json([
                'html' => view('contacts.partials.contacts-table', compact('contacts'))->render()
            ]);
        }

        return view('contacts.index', compact('contacts', 'customFields'));
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:contacts,email',
            'phone' => 'required|string|max:20',
            'gender' => 'required|in:male,female,other',
            'profile_image' => 'nullable|image|max:2048',
            'additional_file' => 'nullable|file|max:5120',
        ]);

        $profileImagePath = $this->handleFileUpload($request->file('profile_image'));
        $additionalFilePath = $this->handleFileUpload($request->file('additional_file'));

        $contact = Contact::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'gender' => $request->gender,
            'profile_image' => $profileImagePath,
            'additional_file' => $additionalFilePath,
        ]);

        $this->saveCustomFields($contact, $request->custom_fields ?? []);

        $contacts = Contact::where('is_active', true)
            ->with('customFields.customField')
            ->latest()
            ->paginate(10);

        return response()->json([
            'success' => true,
            'html' => view('contacts.partials.contacts-table', compact('contacts'))->render()
        ]);
    }

    public function update(Request $request, Contact $contact): JsonResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:contacts,email,' . $contact->id,
            'phone' => 'required|string|max:20',
            'gender' => 'required|in:male,female,other',
            'profile_image' => 'nullable|image|max:2048',
            'additional_file' => 'nullable|file|max:5120',
        ]);

        $profileImagePath = $this->handleFileUpload($request->file('profile_image'), $contact->profile_image);
        $additionalFilePath = $this->handleFileUpload($request->file('additional_file'), $contact->additional_file);

        $contact->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'gender' => $request->gender,
            'profile_image' => $profileImagePath ?? $contact->profile_image,
            'additional_file' => $additionalFilePath ?? $contact->additional_file,
        ]);

        $this->saveCustomFields($contact, $request->custom_fields ?? []);

        $contacts = Contact::where('is_active', true)
            ->with('customFields.customField')
            ->latest()
            ->paginate(10);

        return response()->json([
            'success' => true,
            'html' => view('contacts.partials.contacts-table', compact('contacts'))->render()
        ]);
    }

    public function destroy(Contact $contact): JsonResponse
    {
        if ($contact->profile_image) {
            Storage::disk('public')->delete($contact->profile_image);
        }
        if ($contact->additional_file) {
            Storage::disk('public')->delete($contact->additional_file);
        }

        $contact->delete();

        $contacts = Contact::where('is_active', true)
            ->with('customFields.customField')
            ->latest()
            ->paginate(10);

        return response()->json([
            'success' => true,
            'html' => view('contacts.partials.contacts-table', compact('contacts'))->render()
        ]);
    }

    public function search(Request $request): JsonResponse
    {
        $query = Contact::where('is_active', true)
            ->with('customFields.customField');

        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('email', 'like', "%{$request->search}%")
                  ->orWhere('phone', 'like', "%{$request->search}%");
            });
        }

        if ($request->gender) {
            $query->where('gender', $request->gender);
        }

        $contacts = $query->latest()->paginate(10);

        return response()->json([
            'html' => view('contacts.partials.contacts-table', compact('contacts'))->render()
        ]);
    }

    public function edit(Contact $contact): JsonResponse
    {
        $customFields = CustomField::where('is_active', true)->get();
        
        return response()->json([
            'contact' => $contact->load('customFields.customField'),
            'customFields' => $customFields
        ]);
    }

    private function handleFileUpload($file, $existingFile = null): ?string
    {
        if ($file) {
            // Delete existing file if present
            if ($existingFile) {
                Storage::disk('public')->delete($existingFile);
            }
            return $file->store('contacts', 'public');
        }
        
        return $existingFile;
    }

    private function saveCustomFields(Contact $contact, array $customFields): void
    {
        foreach ($customFields as $fieldId => $value) {
            if (!empty($value)) {
                $contact->customFields()->updateOrCreate(
                    ['custom_field_id' => $fieldId],
                    ['field_value' => $value]
                );
            } else {
                $contact->customFields()->where('custom_field_id', $fieldId)->delete();
            }
        }
    }
}
