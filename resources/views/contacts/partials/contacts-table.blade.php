<div id="app-routes" data-merge-contacts-url="{{ route('merge.get-contacts') }}"></div>
<div class="card">
    <div class="card-body">
        @if ($contacts->count() > 0)
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Gender</th>
                            <th>Custom Fields</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($contacts as $contact)
                            <tr>
                                <td>
                                    <img src="{{ $contact->profile_image_url }}" alt="Profile Image" class="contact-image"
                                        onerror="this.src='{{ asset('images/default-avatar.png') }}'">
                                </td>
                                <td>{{ $contact->name }}</td>
                                <td>{{ $contact->email }}</td>
                                <td>{{ $contact->phone }}</td>
                                <td>
                                    <span
                                        class="badge bg-{{ $contact->gender === 'male' ? 'primary' : ($contact->gender === 'female' ? 'danger' : 'secondary') }}">
                                        {{ ucfirst($contact->gender) }}
                                    </span>
                                </td>
                                <td>
                                    @foreach ($contact->customFields as $customField)
                                        <small class="d-block">
                                            <strong>{{ $customField->customField->field_name }}:</strong>
                                            {{ $customField->field_value }}
                                        </small>
                                    @endforeach
                                </td>
                                <td class="table-actions">
                                    <button class="btn btn-sm btn-warning edit-contact" data-id="{{ $contact->id }}"
                                        title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-info merge-contact" data-id="{{ $contact->id }}"
                                        title="Merge">
                                        <i class="fas fa-code-merge"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger delete-contact" data-id="{{ $contact->id }}"
                                        title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    Showing {{ $contacts->firstItem() }} to {{ $contacts->lastItem() }} of {{ $contacts->total() }}
                    results
                </div>
                <nav>
                    {{ $contacts->links() }}
                </nav>
            </div>
        @else
            <div class="text-center py-4">
                <i class="fas fa-users fa-3x text-muted mb-3"></i>
                <h4>No contacts found</h4>
                <p class="text-muted">Get started by creating your first contact.</p>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createContactModal">
                    <i class="fas fa-plus"></i> Add Contact
                </button>
            </div>
        @endif
    </div>
</div>
