<div class="flex-between mb-4">
    <div>
        <div style="display:flex;gap:8px;">
            <button class="btn btn-secondary btn-sm filter-btn active-filter" data-filter="all" onclick="filterCases('all', this)">All</button>
            <button class="btn btn-secondary btn-sm filter-btn" data-filter="active" onclick="filterCases('active', this)">Active</button>
            <button class="btn btn-secondary btn-sm filter-btn" data-filter="stop_clock" onclick="filterCases('stop_clock', this)">Stopped</button>
            <button class="btn btn-secondary btn-sm filter-btn" data-filter="closed" onclick="filterCases('closed', this)">Closed</button>
        </div>
    </div>
    <a href="<?php echo BASE_URL; ?>cases/create" class="btn btn-primary">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg>
        New Case
    </a>
</div>

<div class="card">
    <div class="table-wrapper">
        <table id="casesTable">
            <thead>
                <tr>
                    <th>Case No.</th>
                    <th>Title</th>
                    <th>Assigned To</th>
                    <th>Status</th>
                    <th>Priority</th>
                    <th>Active TAT</th>
                    <th>Stop Clock</th>
                    <th>Calendar</th>
                    <th>Filed Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cases as $case): ?>
                <tr class="case-row" data-status-type="<?php echo $case['status_type']; ?>">
                    <td>
                        <a href="<?php echo BASE_URL; ?>cases/view_case/<?php echo $case['id']; ?>" class="case-link">
                            <?php echo $case['case_number']; ?>
                        </a>
                    </td>
                    <td><?php echo htmlspecialchars($case['title']); ?></td>
                    <td style="color:var(--text-secondary);"><?php echo htmlspecialchars($case['assigned_to']); ?></td>
                    <td>
                        <?php 
                        $badge_class = 'badge-active';
                        if ($case['status_type'] === 'stop_clock') $badge_class = 'badge-stopped';
                        elseif ($case['status_type'] === 'closed') $badge_class = 'badge-closed';
                        ?>
                        <span class="badge <?php echo $badge_class; ?>">
                            <span class="badge-dot <?php echo $case['status_type'] === 'stop_clock' ? 'pulse' : ''; ?>"></span>
                            <?php echo $case['current_status']; ?>
                        </span>
                    </td>
                    <td>
                        <span class="badge badge-<?php echo $case['priority']; ?>">
                            <?php echo ucfirst($case['priority']); ?>
                        </span>
                    </td>
                    <td><span class="tat-display tat-active"><?php echo $case['tat']['active_tat_days']; ?>d</span></td>
                    <td><span class="tat-display tat-stopped"><?php echo $case['tat']['stop_clock_days']; ?>d</span></td>
                    <td><span class="tat-display tat-calendar"><?php echo $case['tat']['calendar_days']; ?>d</span></td>
                    <td style="color:var(--text-muted);font-size:12px;"><?php echo date('M d, Y', strtotime($case['filed_date'])); ?></td>
                    <td>
                        <div style="display:flex;gap:6px;">
                            <a href="<?php echo BASE_URL; ?>cases/view_case/<?php echo $case['id']; ?>" class="btn btn-secondary btn-sm">View</a>
                            <?php if ($case['status_type'] !== 'closed'): ?>
                            <button class="btn btn-sm <?php echo $case['status_type'] === 'active' ? 'btn-danger' : 'btn-success'; ?>"
                                    onclick="openStatusModal('<?php echo $case['id']; ?>', '<?php echo $case['current_status']; ?>', '<?php echo $case['status_type']; ?>')">
                                <?php echo $case['status_type'] === 'active' ? 'Stop Clock' : 'Resume'; ?>
                            </button>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Status Change Modal -->
<div class="modal-overlay" id="statusModal">
    <div class="modal">
        <div class="modal-header">
            <h3 id="modalTitle">Change Case Status</h3>
            <button class="modal-close" onclick="closeModal()">✕</button>
        </div>
        <div class="modal-body">
            <input type="hidden" id="modal_case_id">
            <div class="form-group">
                <label class="form-label">New Status</label>
                <select class="form-control" id="modal_status_id">
                    <?php foreach ($statuses as $status): ?>
                    <option value="<?php echo $status['id']; ?>" data-type="<?php echo $status['type']; ?>">
                        <?php echo $status['name']; ?> (<?php echo ucfirst(str_replace('_', ' ', $status['type'])); ?>)
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group" id="reasonGroup" style="display:none;">
                <label class="form-label">Reason for Stop Clock</label>
                <textarea class="form-control" id="modal_reason" placeholder="Enter reason for pausing the case..."></textarea>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-secondary" onclick="closeModal()">Cancel</button>
            <button class="btn btn-primary" onclick="submitStatusChange()">Update Status</button>
        </div>
    </div>
</div>

<style>
.filter-btn.active-filter {
    background: var(--accent-blue-dim);
    color: var(--accent-blue);
    border-color: var(--accent-blue);
}
</style>

<script>
function filterCases(type, btn) {
    var rows = document.querySelectorAll('.case-row');
    rows.forEach(function(row) {
        if (type === 'all' || row.getAttribute('data-status-type') === type) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
    document.querySelectorAll('.filter-btn').forEach(function(b) { b.classList.remove('active-filter'); });
    btn.classList.add('active-filter');
}

function openStatusModal(caseId, currentStatus, statusType) {
    document.getElementById('modal_case_id').value = caseId;
    document.getElementById('modalTitle').textContent = statusType === 'active' ? 'Stop Clock' : 'Change Status';
    document.getElementById('statusModal').classList.add('show');
    
    var select = document.getElementById('modal_status_id');
    select.onchange = function() {
        var selectedOpt = select.options[select.selectedIndex];
        var type = selectedOpt.getAttribute('data-type');
        document.getElementById('reasonGroup').style.display = type === 'stop_clock' ? 'block' : 'none';
    };
    select.onchange();
}

function closeModal() {
    document.getElementById('statusModal').classList.remove('show');
    document.getElementById('modal_reason').value = '';
}

function submitStatusChange() {
    var caseId = document.getElementById('modal_case_id').value;
    var statusId = document.getElementById('modal_status_id').value;
    var reason = document.getElementById('modal_reason').value;

    apiRequest('api/update_status', 'POST', {
        case_id: caseId,
        status_id: statusId,
        reason: reason
    }, function(status, response) {
        if (status === 200 && response && response.success) {
            showToast('Status updated successfully', 'success');
            setTimeout(function() { window.location.reload(); }, 800);
        } else {
            showToast('Failed to update status', 'error');
        }
    });
    closeModal();
}
</script>
