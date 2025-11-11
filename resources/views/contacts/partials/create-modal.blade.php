<div class="modal fade" id="createContactModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Create New Contact</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="createContactForm" enctype="multipart/form-data" data-url="{{ route('contacts.store') }}">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Name *</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Email *</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Phone *</label>
                                <input type="text" name="phone" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Gender *</label>
                                <div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="gender" value="male" required>
                                        <label class="form-check-label">Male</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="gender" value="female">
                                        <label class="form-check-label">Female</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="gender" value="other">
                                        <label class="form-check-label">Other</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Profile Image</label>
                                <input type="file" name="profile_image" class="form-control" accept="image/*">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Additional File</label>
                                <input type="file" name="additional_file" class="form-control">
                            </div>
                        </div>
                    </div>

                    <!-- Custom Fields -->
                    @if($customFields->count() > 0)
                        <div class="mb-3">
                            <label class="form-label">Custom Fields</label>
                            <div class="row">
                                @foreach($customFields as $field)
                                    <div class="col-md-6 mb-2">
                                        <label class="form-label">{{ $field->field_name }}</label>
                                        @if($field->field_type === 'text')
                                            <input type="text" 
                                                   name="custom_fields[{{ $field->id }}]" 
                                                   class="form-control">
                                        @elseif($field->field_type === 'textarea')
                                            <textarea name="custom_fields[{{ $field->id }}]" 
                                                      class="form-control" 
                                                      rows="2"></textarea>
                                        @elseif($field->field_type === 'select')
                                            <select name="custom_fields[{{ $field->id }}]" 
                                                    class="form-control">
                                                <option value="">Select {{ $field->field_name }}</option>
                                                @foreach($field->formatted_options as $option)
                                                    <option value="{{ $option }}">{{ $option }}</option>
                                                @endforeach
                                            </select>
                                        @elseif($field->field_type === 'date')
                                            <input type="date" 
                                                   name="custom_fields[{{ $field->id }}]" 
                                                   class="form-control">
                                        @elseif($field->field_type === 'email')
                                            <input type="email" 
                                                   name="custom_fields[{{ $field->id }}]" 
                                                   class="form-control">
                                        @elseif($field->field_type === 'number')
                                            <input type="number" 
                                                   name="custom_fields[{{ $field->id }}]" 
                                                   class="form-control">
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Save Contact
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>