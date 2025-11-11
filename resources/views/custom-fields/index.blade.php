@extends('layouts.app')

@section('title', 'Custom Fields')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="fas fa-cog me-2"></i>Custom Fields</h1>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createFieldModal">
        <i class="fas fa-plus"></i> Add Custom Field
    </button>
</div>

<div class="card">
    <div class="card-body">
        @if($customFields->count() > 0)
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>Field Name</th>
                            <th>Field Type</th>
                            <th>Options</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($customFields as $field)
                            <tr>
                                <td>{{ $field->field_name }}</td>
                                <td>
                                    <span class="badge bg-info text-dark">{{ ucfirst($field->field_type) }}</span>
                                </td>
                                <td>
                                    @if($field->options)
                                        {{ implode(', ', $field->options) }}
                                    @else
                                        <span class="text-muted">No options</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-{{ $field->is_active ? 'success' : 'danger' }}">
                                        {{ $field->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td class="table-actions">
                                    <button class="btn btn-sm btn-warning edit-field" 
                                            data-id="{{ $field->id }}"
                                            data-field="{{ json_encode($field) }}">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-{{ $field->is_active ? 'secondary' : 'success' }} toggle-status" 
                                            data-id="{{ $field->id }}">
                                        <i class="fas fa-{{ $field->is_active ? 'times' : 'check' }}"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger delete-field" 
                                            data-id="{{ $field->id }}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center">
                {{ $customFields->links() }}
            </div>
        @else
            <div class="text-center py-4">
                <i class="fas fa-cog fa-3x text-muted mb-3"></i>
                <h4>No custom fields found</h4>
                <p class="text-muted">Create custom fields to extend your contact information.</p>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createFieldModal">
                    <i class="fas fa-plus"></i> Add Custom Field
                </button>
            </div>
        @endif
    </div>
</div>

<!-- Create Field Modal -->
@include('custom-fields.partials.create-modal')

<!-- Edit Field Modal -->
@include('custom-fields.partials.edit-modal')
@endsection

@section('scripts')
<script src="{{ asset('js/custom-fields.js') }}"></script>
@endsection