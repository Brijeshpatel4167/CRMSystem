@extends('layouts.app')

@section('title', 'Contacts')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="fas fa-users me-2"></i>Contacts</h1>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createContactModal">
        <i class="fas fa-plus"></i> Add Contact
    </button>
</div>

<!-- Search and Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form id="searchForm" data-url="{{ route('contacts.search') }}">
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label">Search</label>
                    <input type="text" name="search" class="form-control" placeholder="Search name, email, or phone...">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Gender</label>
                    <select name="gender" class="form-control">
                        <option value="">All Genders</option>
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i> Search
                    </button>
                    <button type="button" id="resetFilters" class="btn btn-secondary">
                        <i class="fas fa-redo"></i> Reset
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Contacts Table -->
<div id="contactsTable">
    @include('contacts.partials.contacts-table', ['contacts' => $contacts])
</div>

<!-- Create Contact Modal -->
@include('contacts.partials.create-modal')

<!-- Edit Contact Modal -->
@include('contacts.partials.edit-modal')

<!-- Merge Contacts Modal -->
@include('contacts.partials.merge-modal')
@endsection

@section('scripts')
<script src="{{ asset('js/contacts.js') }}"></script>
@endsection