<?php
$badge_class = 'badge-active';
if ($case['status_type'] === 'stop_clock') $badge_class = 'badge-stopped';
elseif ($case['status_type'] === 'closed') $badge_class = 'badge-closed';
?>

<a href="<?php echo BASE_URL; ?>cases" style="color:var(--text-muted);text-decoration:none;font-size:12px;display:inline-flex;align-items:center;gap:6px;margin-bottom:18px;">
    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
    Back to Cases
</a>

<!-- Case Header -->
<div class="card mb-6">
    <div class="flex-between">
        <div>
            <div style="display:flex;align-items:center;gap:14px;margin-bottom:8px;">
                <h2 style="font-size:20px;font-weight:700;"><?php echo $case['case_number']; ?></h2>
                <span class="badge <?php echo $badge_class; ?>">
                    <span class="badge-dot <?php echo $case['status_type'] === 'stop_clock' ? 'pulse' : ''; ?>"></span>
                    <?php echo $case['current_status']; ?>
                </span>
                <span class="badge badge-<?php echo $case['priority']; ?>"><?php echo ucfirst($case['priority']); ?></span>
            </div>
            <h3 style="font-size:15px;font-weight:400;color:var(--text-secondary);"><?php echo htmlspecialchars($case['title']); ?></h3>
        </div>
        <?php if ($case['status_type'] !== 'closed'): ?>
        <button class="btn <?php echo $case['status_type'] === 'active' ? 'btn-danger' : 'btn-success'; ?>"
                onclick="openStatusModal('<?php echo $case['id']; ?>')">
            <?php if ($case['status_type'] === 'active'): ?>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="6" y="4" width="4" height="16"/><rect x="14" y="4" width="4" height="16"/></svg>
                Stop Clock
            <?php else: ?>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="5 3 19 12 5 21 5 3"/></svg>
                Resume Clock
            <?php endif; ?>
        </button>
        <?php endif; ?>
    </div>
</div>

<!-- TAT Stats -->
<div class="stats-grid mb-6">
    <div class="stat-card green">
        <div class="stat-label">Active TAT</div>
        <div class="stat-value green"><?php echo $case['tat']['active_tat_days']; ?></div>
        <div class="stat-sub">Processing days</div>
    </div>
    <div class="stat-card amber">
        <div class="stat-label">Stop Clock Duration</div>
        <div class="stat-value amber"><?php echo $case['tat']['stop_clock_days']; ?></div>
        <div class="stat-sub">Paused days</div>
    </div>
    <div class="stat-card blue">
        <div class="stat-label">Calendar Days</div>
        <div class="stat-value blue"><?php echo $case['tat']['calendar_days']; ?></div>
        <div class="stat-sub">Since filed</div>
    </div>
    <div class="stat-card purple">
        <div class="stat-label">TAT Efficiency</div>
        <?php 
        $eff = $case['tat']['calendar_days'] > 0 ? round(($case['tat']['active_tat_days'] / $case['tat']['calendar_days']) * 100) : 100;
        ?>
        <div class="stat-value purple"><?php echo $eff; ?>%</div>
        <div class="stat-sub">Active vs Calendar</div>
    </div>
</div>

<!-- TAT Visual Bar -->
<div class="card mb-6">
    <div class="card-header">
        <span class="card-title">TAT Breakdown</span>
    </div>
    <?php 
    $total = max($case['tat']['calendar_days'], 1);
    $active_pct = round(($case['tat']['active_tat_days'] / $total) * 100);
    $stopped_pct = 100 - $active_pct;
    ?>
    <div class="tat-bar" style="height:40px;border-radius:var(--radius-md);">
        <div class="tat-bar-segment tat-bar-active" style="width:<?php echo $active_pct; ?>%;font-size:12px;">
            Active <?php echo $case['tat']['active_tat_days']; ?>d (<?php echo $active_pct; ?>%)
        </div>
        <?php if ($stopped_pct > 0): ?>
        <div class="tat-bar-segment tat-bar-stopped" style="width:<?php echo $stopped_pct; ?>%;font-size:12px;">
            Stopped <?php echo $case['tat']['stop_clock_days']; ?>d (<?php echo $stopped_pct; ?>%)
        </div>
        <?php endif; ?>
    </div>
    <div style="display:flex;gap:24px;margin-top:14px;">
        <div style="display:flex;align-items:center;gap:8px;">
            <div style="width:12px;height:12px;border-radius:3px;background:rgba(52,211,153,0.25);"></div>
            <span style="font-size:12px;color:var(--text-secondary);">Active Processing</span>
        </div>
        <div style="display:flex;align-items:center;gap:8px;">
            <div style="width:12px;height:12px;border-radius:3px;background:rgba(251,191,36,0.25);"></div>
            <span style="font-size:12px;color:var(--text-secondary);">Stop Clock</span>
        </div>
    </div>
</div>

<!-- Case Details + Stop Clock History -->
<div class="grid-2 mb-6">
    <!-- Case Info -->
    <div class="card">
        <div class="card-header">
            <span class="card-title">Case Details</span>
        </div>
        <div style="display:grid;gap:14px;">
            <div>
                <div style="font-size:11px;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:3px;">Description</div>
                <div style="font-size:13px;"><?php echo htmlspecialchars($case['description']); ?></div>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
                <div>
                    <div style="font-size:11px;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:3px;">Assigned To</div>
                    <div style="font-size:13px;"><?php echo htmlspecialchars($case['assigned_to']); ?></div>
                </div>
                <div>
                    <div style="font-size:11px;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:3px;">Filed Date</div>
                    <div style="font-size:13px;font-family:'JetBrains Mono',monospace;"><?php echo date('M d, Y H:i', strtotime($case['filed_date'])); ?></div>
                </div>
                <div>
                    <div style="font-size:11px;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:3px;">Last Updated</div>
                    <div style="font-size:13px;font-family:'JetBrains Mono',monospace;"><?php echo date('M d, Y H:i', strtotime($case['updated_at'])); ?></div>
                </div>
                <div>
                    <div style="font-size:11px;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:3px;">Priority</div>
                    <div><span class="badge badge-<?php echo $case['priority']; ?>"><?php echo ucfirst($case['priority']); ?></span></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stop Clock History -->
    <div class="card">
        <div class="card-header">
            <span class="card-title">Stop Clock History</span>
        </div>
        <?php if (!empty($case['stop_clock_history'])): ?>
        <div class="timeline">
            <?php foreach ($case['stop_clock_history'] as $sc): ?>
            <div class="timeline-item">
                <div class="timeline-dot <?php echo $sc['is_active'] ? 'stopped' : 'ended'; ?>"></div>
                <div class="timeline-time"><?php echo date('M d, Y H:i', strtotime($sc['start_time'])); ?></div>
                <div class="timeline-text">
                    <?php echo htmlspecialchars($sc['reason']); ?>
                    <?php if ($sc['is_active']): ?>
                        <span class="badge badge-stopped" style="margin-left:8px;font-size:10px;">Active</span>
                    <?php endif; ?>
                </div>
                <div class="timeline-sub">
                    Status: <?php echo $sc['status_on_pause']; ?>
                    <?php if ($sc['end_time']): ?>
                        &bull; Ended: <?php echo date('M d, Y H:i', strtotime($sc['end_time'])); ?>
                        &bull; Duration: 
                        <?php 
                        $start = new DateTime($sc['start_time']);
                        $end = new DateTime($sc['end_time']);
                        $diff = $start->diff($end);
                        echo $diff->days . 'd ' . $diff->h . 'h';
                        ?>
                        &bull; Resumed to: <?php echo $sc['status_on_resume']; ?>
                    <?php else: ?>
                        &bull; <span style="color:var(--accent-amber);">Currently paused</span>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="empty-state">
            <p>No stop clock events recorded</p>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Audit Trail -->
<div class="card">
    <div class="card-header">
        <span class="card-title">Audit Trail</span>
    </div>
    <?php if (!empty($audit_logs)): ?>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Timestamp</th>
                    <th>Action</th>
                    <th>Description</th>
                    <th>From</th>
                    <th>To</th>
                    <th>User</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($audit_logs as $log): ?>
                <tr>
                    <td style="font-family:'JetBrains Mono',monospace;font-size:12px;color:var(--text-muted);">
                        <?php echo date('M d, Y H:i:s', strtotime($log['created_at'])); ?>
                    </td>
                    <td>
                        <?php
                        $action_colors = [
                            'stop_clock_start' => 'badge-stopped',
                            'stop_clock_end' => 'badge-active',
                            'status_change' => 'badge-low',
                            'case_created' => 'badge-active',
                        ];
                        $action_class = isset($action_colors[$log['action']]) ? $action_colors[$log['action']] : 'badge-closed';
                        ?>
                        <span class="badge <?php echo $action_class; ?>" style="font-size:10px;">
                            <?php echo strtoupper(str_replace('_', ' ', $log['action'])); ?>
                        </span>
                    </td>
                    <td style="font-size:13px;"><?php echo htmlspecialchars($log['description']); ?></td>
                    <td style="color:var(--text-muted);font-size:12px;"><?php echo $log['old_status'] ?: '-'; ?></td>
                    <td style="font-size:12px;"><?php echo $log['new_status'] ?: '-'; ?></td>
                    <td style="color:var(--text-muted);font-size:12px;"><?php echo $log['user']; ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php else: ?>
    <div class="empty-state"><p>No audit entries yet</p></div>
    <?php endif; ?>
</div>

<!-- Status Change Modal -->
<div class="modal-overlay" id="statusModal">
    <div class="modal">
        <div class="modal-header">
            <h3>Change Status</h3>
            <button class="modal-close" onclick="closeModal()">✕</button>
        </div>
        <div class="modal-body">
            <input type="hidden" id="modal_case_id">
            <div class="form-group">
                <label class="form-label">New Status</label>
                <select class="form-control" id="modal_status_id" onchange="toggleReason()">
                    <?php foreach ($statuses as $status): ?>
                    <option value="<?php echo $status['id']; ?>" data-type="<?php echo $status['type']; ?>">
                        <?php echo $status['name']; ?> (<?php echo ucfirst(str_replace('_', ' ', $status['type'])); ?>)
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group" id="reasonGroup" style="display:none;">
                <label class="form-label">Reason for Stop Clock</label>
                <textarea class="form-control" id="modal_reason" placeholder="Enter reason for pausing..."></textarea>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-secondary" onclick="closeModal()">Cancel</button>
            <button class="btn btn-primary" onclick="submitStatusChange()">Update Status</button>
        </div>
    </div>
</div>

<script>
function openStatusModal(caseId) {
    document.getElementById('modal_case_id').value = caseId;
    document.getElementById('statusModal').classList.add('show');
    toggleReason();
}

function closeModal() {
    document.getElementById('statusModal').classList.remove('show');
    document.getElementById('modal_reason').value = '';
}

function toggleReason() {
    var select = document.getElementById('modal_status_id');
    var opt = select.options[select.selectedIndex];
    var type = opt.getAttribute('data-type');
    document.getElementById('reasonGroup').style.display = type === 'stop_clock' ? 'block' : 'none';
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
