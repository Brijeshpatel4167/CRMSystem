$(document).ready(function() {
    
    // Get CSRF token from meta tag
    function getCsrfToken() {
        return $('meta[name="csrf-token"]').attr('content');
    }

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

    // Show/hide options field based on field type
    $('#fieldType').on('change', function() {
        if ($(this).val() === 'select') {
            $('#optionsField').show();
            $('#optionsField textarea').prop('required', true);
        } else {
            $('#optionsField').hide();
            $('#optionsField textarea').prop('required', false);
        }
    });

    // Create custom field
    $('#createFieldForm').on('submit', function(e) {
        e.preventDefault();
        const form = $(this);
        const formData = form.serialize();
        const submitBtn = form.find('button[type="submit"]');
        const storeurl = form.data('url');
        
        submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Saving...');

        $.ajax({
            // url: '{{ route("custom-fields.store") }}',
            url: storeurl,
            method: 'POST',
            data: formData,
            success: function(response) {
                if (response.success) {
                    location.reload(); // Reload to show new field
                }
            },
            error: function(xhr) {
                let errorMessage = 'Error creating custom field. Please try again.';
                if (xhr.responseJSON && xhr.responseJSON.errors) {
                    errorMessage = Object.values(xhr.responseJSON.errors).flat().join('<br>');
                }
                showAlert(errorMessage, 'error');
            },
            complete: function() {
                submitBtn.prop('disabled', false).html('<i class="fas fa-save"></i> Save Field');
            }
        });
    });

    // Edit custom field - load data
    $(document).on('click', '.edit-field', function() {
        const fieldData = $(this).data('field');
        $('#edit_field_id').val(fieldData.id);
        $('#edit_field_name').val(fieldData.field_name);
        $('#edit_field_type').val(fieldData.field_type);
        
        // Handle options
        if (fieldData.field_type === 'select') {
            $('#edit_optionsField').show();
            $('#edit_options').val(fieldData.options ? fieldData.options.join('\n') : '');
        } else {
            $('#edit_optionsField').hide();
        }
        
        $('#editFieldModal').modal('show');
    });

    // Show/hide options in edit form
    $('#edit_field_type').on('change', function() {
        if ($(this).val() === 'select') {
            $('#edit_optionsField').show();
        } else {
            $('#edit_optionsField').hide();
        }
    });

    // Update custom field
    $('#editFieldForm').on('submit', function(e) {
        e.preventDefault();
        const form = $(this);
        const formData = form.serialize();
        const fieldId = $('#edit_field_id').val();
        const submitBtn = form.find('button[type="submit"]');
        
        submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Updating...');

        $.ajax({
            url: `/custom-fields/${fieldId}`,
            method: 'POST',
            data: formData,
            success: function(response) {
                if (response.success) {
                    location.reload(); // Reload to show updated field
                }
            },
            error: function(xhr) {
                let errorMessage = 'Error updating custom field. Please try again.';
                if (xhr.responseJSON && xhr.responseJSON.errors) {
                    errorMessage = Object.values(xhr.responseJSON.errors).flat().join('<br>');
                }
                showAlert(errorMessage, 'error');
            },
            complete: function() {
                submitBtn.prop('disabled', false).html('<i class="fas fa-save"></i> Update Field');
            }
        });
    });

    // Toggle field status
    $(document).on('click', '.toggle-status', function() {
        const fieldId = $(this).data('id');
        
        $.ajax({
            url: `/custom-fields/${fieldId}/toggle-status`,
            method: 'POST',
            data: {
                // _token: '{{ csrf_token() }}'
                _token: getCsrfToken()
            },
            success: function(response) {
                if (response.success) {
                    location.reload(); // Reload to show updated status
                }
            },
            error: function() {
                showAlert('Error updating field status.', 'error');
            }
        });
    });

    // Delete custom field
    $(document).on('click', '.delete-field', function() {
        const fieldId = $(this).data('id');
        
        if (confirm('Are you sure you want to delete this custom field? This will also remove all associated data from contacts.')) {
            $.ajax({
                url: `/custom-fields/${fieldId}`,
                method: 'DELETE',
                data: {
                    // _token: '{{ csrf_token() }}'
                    _token: getCsrfToken()
                },
                success: function(response) {
                    if (response.success) {
                        location.reload(); // Reload to reflect deletion
                    }
                },
                error: function() {
                    showAlert('Error deleting custom field.', 'error');
                }
            });
        }
    });
});