<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\MergedContact;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class MergeController extends Controller
{
    public function getContacts(Request $request): JsonResponse
    {
        $contacts = Contact::where('is_active', true)
            ->where('id', '!=', $request->exclude_id)
            ->get();

        $options = '';
        foreach ($contacts as $contact) {
            $options .= "<option value='{$contact->id}'>{$contact->name} ({$contact->email})</option>";
        }

        return response()->json(['options' => $options]);
    }

    public function merge(Request $request): JsonResponse
    {
        $request->validate([
            'master_contact_id' => 'required|exists:contacts,id',
            'merge_contact_id' => 'required|exists:contacts,id|different:master_contact_id',
        ]);

        $masterContact = Contact::find($request->master_contact_id);
        $mergeContact = Contact::find($request->merge_contact_id);

        // Merge logic
        $this->mergeContactData($masterContact, $mergeContact);

        // Track the merge
        MergedContact::create([
            'master_contact_id' => $masterContact->id,
            'merged_contact_id' => $mergeContact->id,
            'merge_data' => $this->getMergeData($mergeContact),
        ]);

        // Deactivate merged contact
        $mergeContact->update(['is_active' => false]);

        $contacts = Contact::where('is_active', true)
            ->with('customFields.customField')
            ->latest()
            ->paginate(10);

        return response()->json([
            'success' => true,
            'html' => view('contacts.partials.contacts-table', compact('contacts'))->render(),
            'message' => 'Contacts merged successfully!'
        ]);
    }

    private function mergeContactData(Contact $master, Contact $merge): void
    {
        // Merge emails and phones (append if different)
        $this->mergeContactField($master, $merge, 'email');
        $this->mergeContactField($master, $merge, 'phone');

        // Merge custom fields
        $this->mergeCustomFields($master, $merge);
    }

    private function mergeContactField(Contact $master, Contact $merge, string $field): void
    {
        if ($master->$field !== $merge->$field && !empty($merge->$field)) {
            $existing = $master->$field;
            $new = $merge->$field;
            
            // Append the different value
            $master->update([
                $field => "{$existing}, {$new}"
            ]);
        }
    }

    private function mergeCustomFields(Contact $master, Contact $merge): void
    {
        foreach ($merge->customFields as $mergeCustomField) {
            $existingField = $master->customFields()
                ->where('custom_field_id', $mergeCustomField->custom_field_id)
                ->first();

            if (!$existingField) {
                // Add the custom field from merged contact
                $master->customFields()->create([
                    'custom_field_id' => $mergeCustomField->custom_field_id,
                    'field_value' => $mergeCustomField->field_value,
                ]);
            } elseif ($existingField->field_value !== $mergeCustomField->field_value) {
                // Append different values
                $existingField->update([
                    'field_value' => "{$existingField->field_value}, {$mergeCustomField->field_value}"
                ]);
            }
        }
    }

    private function getMergeData(Contact $contact): array
    {
        return [
            'name' => $contact->name,
            'email' => $contact->email,
            'phone' => $contact->phone,
            'custom_fields' => $contact->customFields->pluck('field_value', 'custom_field_id')->toArray(),
        ];
    }
}
