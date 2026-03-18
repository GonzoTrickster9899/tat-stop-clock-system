<a href="<?php echo BASE_URL; ?>cases" style="color:var(--text-muted);text-decoration:none;font-size:12px;display:inline-flex;align-items:center;gap:6px;margin-bottom:18px;">
    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
    Back to Cases
</a>

<div class="card" style="max-width:640px;">
    <div class="card-header">
        <span class="card-title">Create New Case</span>
    </div>
    <form id="createCaseForm" onsubmit="return createCase(event)">
        <div class="form-group">
            <label class="form-label">Case Title</label>
            <input type="text" class="form-control" id="title" name="title" required placeholder="e.g., Compliance Review - Company Name">
        </div>
        <div class="form-group">
            <label class="form-label">Description</label>
            <textarea class="form-control" id="description" name="description" required placeholder="Brief description of the case..."></textarea>
        </div>
        <div class="grid-2">
            <div class="form-group">
                <label class="form-label">Priority</label>
                <select class="form-control" id="priority" name="priority">
                    <option value="high">High</option>
                    <option value="medium" selected>Medium</option>
                    <option value="low">Low</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Assigned To</label>
                <input type="text" class="form-control" id="assigned_to" name="assigned_to" required placeholder="Full name">
            </div>
        </div>
        <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:8px;">
            <a href="<?php echo BASE_URL; ?>cases" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg>
                Create Case
            </button>
        </div>
    </form>
</div>

<script>
function createCase(e) {
    e.preventDefault();
    var data = {
        title: document.getElementById('title').value,
        description: document.getElementById('description').value,
        priority: document.getElementById('priority').value,
        assigned_to: document.getElementById('assigned_to').value
    };
    apiRequest('api/create_case', 'POST', data, function(status, response) {
        if (status === 200 && response && response.success) {
            showToast('Case created: ' + response['case']['case_number'], 'success');
            setTimeout(function() { window.location.href = '<?php echo BASE_URL; ?>cases'; }, 1000);
        } else {
            showToast('Failed to create case', 'error');
        }
    });
    return false;
}
</script>
