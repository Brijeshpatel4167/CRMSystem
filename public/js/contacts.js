$(document).ready(function() {
    // Show alert function
    function showAlert(message, type) {
        const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
        const icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';
        
        const alert = `
            <div class="alert ${alertClass} alert-dismissible fade show" role="alert">
                <i class="fas ${icon} me-2"></i>
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;
        
        $('#alertContainer').html(alert);
        
        setTimeout(() => {
            $('.alert').alert('close');
        }, 5000);
    }

    // Create contact form
    $('#createContactForm').on('submit', function(e) {
        e.preventDefault();
        const form = $(this);
        const formData = new FormData(form[0]);
        const submitBtn = form.find('button[type="submit"]');
        const storeurl = form.data('url');
        
        submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Saving...');

        $.ajax({
            // url: '{{ route("contacts.store") }}',
            url: storeurl,
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    $('#contactsTable').html(response.html);
                    $('#createContactModal').modal('hide');
                    form[0].reset();
                    showAlert('Contact created successfully!', 'success');
                }
            },
            error: function(xhr) {
                let errorMessage = 'Error creating contact. Please try again.';
                if (xhr.responseJSON && xhr.responseJSON.errors) {
                    errorMessage = Object.values(xhr.responseJSON.errors).flat().join('<br>');
                }
                showAlert(errorMessage, 'error');
            },
            complete: function() {
                submitBtn.prop('disabled', false).html('<i class="fas fa-save"></i> Save Contact');
            }
        });
    });

    // Edit contact - load data
    $(document).on('click', '.edit-contact', function() {
        const contactId = $(this).data('id');
        
        $.ajax({
            url: `/contacts/${contactId}/edit`,
            method: 'GET',
            success: function(response) {
                $('#edit_contact_id').val(contactId);
                $('#editContactForm').attr('action', `/contacts/${contactId}`);
                $('#editContactModalBody').html(generateEditForm(response.contact, response.customFields));
                $('#editContactModal').modal('show');
            },
            error: function() {
                showAlert('Error loading contact data.', 'error');
            }
        });
    });

    // Generate edit form dynamically
    function generateEditForm(contact, customFields) {
        let formHtml = `
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Name *</label>
                        <input type="text" name="name" class="form-control" value="${contact.name}" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Email *</label>
                        <input type="email" name="email" class="form-control" value="${contact.email}" required>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Phone *</label>
                        <input type="text" name="phone" class="form-control" value="${contact.phone}" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Gender *</label>
                        <div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="gender" value="male" ${contact.gender === 'male' ? 'checked' : ''} required>
                                <label class="form-check-label">Male</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="gender" value="female" ${contact.gender === 'female' ? 'checked' : ''}>
                                <label class="form-check-label">Female</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="gender" value="other" ${contact.gender === 'other' ? 'checked' : ''}>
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
                        ${contact.profile_image ? `<div class="mt-2"><img src="${contact.profile_image_url}" alt="Current Image" style="max-width: 100px;"></div>` : ''}
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Additional File</label>
                        <input type="file" name="additional_file" class="form-control">
                        ${contact.additional_file ? `<div class="mt-2"><small>Current file: <a href="${contact.additional_file_url}" target="_blank">Download</a></small></div>` : ''}
                    </div>
                </div>
            </div>
        `;

        // Custom Fields
        if (customFields.length > 0) {
            formHtml += `<div class="mb-3"><label class="form-label">Custom Fields</label><div class="row">`;
            
            customFields.forEach(field => {
                const contactField = contact.custom_fields.find(cf => cf.custom_field_id === field.id);
                const fieldValue = contactField ? contactField.field_value : '';
                
                formHtml += `<div class="col-md-6 mb-2">`;
                formHtml += `<label class="form-label">${field.field_name}</label>`;
                
                if (field.field_type === 'text') {
                    formHtml += `<input type="text" name="custom_fields[${field.id}]" class="form-control" value="${fieldValue}">`;
                } else if (field.field_type === 'textarea') {
                    formHtml += `<textarea name="custom_fields[${field.id}]" class="form-control" rows="2">${fieldValue}</textarea>`;
                } else if (field.field_type === 'select') {
                    formHtml += `<select name="custom_fields[${field.id}]" class="form-control">`;
                    formHtml += `<option value="">Select ${field.field_name}</option>`;
                    field.formatted_options.forEach(option => {
                        formHtml += `<option value="${option}" ${fieldValue === option ? 'selected' : ''}>${option}</option>`;
                    });
                    formHtml += `</select>`;
                } else if (field.field_type === 'date') {
                    formHtml += `<input type="date" name="custom_fields[${field.id}]" class="form-control" value="${fieldValue}">`;
                } else if (field.field_type === 'email') {
                    formHtml += `<input type="email" name="custom_fields[${field.id}]" class="form-control" value="${fieldValue}">`;
                } else if (field.field_type === 'number') {
                    formHtml += `<input type="number" name="custom_fields[${field.id}]" class="form-control" value="${fieldValue}">`;
                }
                
                formHtml += `</div>`;
            });
            
            formHtml += `</div></div>`;
        }

        return formHtml;
    }

    // Update contact form
    $('#editContactForm').on('submit', function(e) {
        e.preventDefault();
        const form = $(this);
        const formData = new FormData(form[0]);
        const submitBtn = form.find('button[type="submit"]');
        
        submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Updating...');

        $.ajax({
            url: form.attr('action'),
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    $('#contactsTable').html(response.html);
                    $('#editContactModal').modal('hide');
                    showAlert('Contact updated successfully!', 'success');
                }
            },
            error: function(xhr) {
                let errorMessage = 'Error updating contact. Please try again.';
                if (xhr.responseJSON && xhr.responseJSON.errors) {
                    errorMessage = Object.values(xhr.responseJSON.errors).flat().join('<br>');
                }
                showAlert(errorMessage, 'error');
            },
            complete: function() {
                submitBtn.prop('disabled', false).html('<i class="fas fa-save"></i> Update Contact');
            }
        });
    });

    // Delete contact
    $(document).on('click', '.delete-contact', function() {
        const contactId = $(this).data('id');
        
        if (confirm('Are you sure you want to delete this contact? This action cannot be undone.')) {
            $.ajax({
                url: `/contacts/${contactId}`,
                method: 'DELETE',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.success) {
                        $('#contactsTable').html(response.html);
                        showAlert('Contact deleted successfully!', 'success');
                    }
                },
                error: function() {
                    showAlert('Error deleting contact.', 'error');
                }
            });
        }
    });

    // Search and filter
    $('#searchForm').on('submit', function(e) {
        e.preventDefault();
        performSearch();
    });

    $('#resetFilters').on('click', function() {
        $('#searchForm')[0].reset();
        performSearch();
    });

    function performSearch() {
        const form = $('#searchForm');
        const formData = $('#searchForm').serialize();
        const url = form.data('url'); // Get URL from data attribute
        
        $.ajax({
            // url: '{{ route("contacts.search") }}',
            url: url,
            method: 'GET',
            data: formData,
            success: function(response) {
                $('#contactsTable').html(response.html);
            }
        });
    }

    // Merge contacts
    $(document).on('click', '.merge-contact', function() {
        const contactId = $(this).data('id');
        $('#mergeContactId').val(contactId);
        $('#mergeModal').modal('show');
        
        loadMasterContacts(contactId);
    });

    function loadMasterContacts(excludeId) {
        const mergeUrl = $('#app-routes').data('merge-contacts-url');
        $.ajax({
            // url: '{{ route("merge.get-contacts") }}',
            url: mergeUrl,
            method: 'GET',
            data: { exclude_id: excludeId },
            success: function(response) {
                $('#masterContactSelect').html('<option value="">Select a contact</option>' + response.options);
            }
        });
    }

    $('#mergeForm').on('submit', function(e) {
        e.preventDefault();
        const form = $(this);
        const formData = form.serialize();
        const submitBtn = form.find('button[type="submit"]');
        const url = form.data('url');
        
        submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Merging...');

        $.ajax({
            // url: '{{ route("merge.contacts") }}',
            url: url,
            method: 'POST',
            data: formData,
            success: function(response) {
                if (response.success) {
                    $('#contactsTable').html(response.html);
                    $('#mergeModal').modal('hide');
                    showAlert(response.message, 'success');
                }
            },
            error: function(xhr) {
                let errorMessage = 'Error merging contacts. Please try again.';
                if (xhr.responseJSON && xhr.responseJSON.errors) {
                    errorMessage = Object.values(xhr.responseJSON.errors).flat().join('<br>');
                }
                showAlert(errorMessage, 'error');
            },
            complete: function() {
                submitBtn.prop('disabled', false).html('<i class="fas fa-merge"></i> Merge Contacts');
            }
        });
    });
});