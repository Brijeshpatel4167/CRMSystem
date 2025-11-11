<div class="modal fade" id="editFieldModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Custom Field</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editFieldForm">
                @csrf
                @method('PUT')
                <input type="hidden" name="field_id" id="edit_field_id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Field Name *</label>
                        <input type="text" name="field_name" id="edit_field_name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Field Type *</label>
                        <select name="field_type" class="form-control" id="edit_field_type" required>
                            <option value="text">Text</option>
                            <option value="textarea">Textarea</option>
                            <option value="select">Select Dropdown</option>
                            <option value="date">Date</option>
                            <option value="email">Email</option>
                            <option value="number">Number</option>
                        </select>
                    </div>

                    <div class="mb-3" id="edit_optionsField">
                        <label class="form-label">Options (one per line) *</label>
                        <textarea name="options" id="edit_options" class="form-control" rows="4" 
                                  placeholder="Enter each option on a new line"></textarea>
                        <small class="text-muted">Enter each option on a separate line</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update Field
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>