<div class="modal fade" id="mergeModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Merge Contacts</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="mergeForm" data-url="{{ route('merge.contacts') }}">
                @csrf
                <input type="hidden" name="merge_contact_id" id="mergeContactId">
                <div class="modal-body">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i>
                        Select the master contact that will remain after merging. 
                        The other contact will be marked as merged.
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Select Master Contact *</label>
                        <select name="master_contact_id" id="masterContactSelect" class="form-control" required>
                            <option value="">Select a contact</option>
                        </select>
                    </div>

                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i>
                        This action cannot be undone. The merged contact will be deactivated.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-merge"></i> Merge Contacts
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>