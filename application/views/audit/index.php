<div class="card">
    <div class="card-header">
        <span class="card-title">System Audit Trail</span>
        <span style="font-size:12px;color:var(--text-muted);"><?php echo count($logs); ?> entries</span>
    </div>
    <?php if (!empty($logs)): ?>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Timestamp</th>
                    <th>Case No.</th>
                    <th>Action</th>
                    <th>Description</th>
                    <th>Previous Status</th>
                    <th>New Status</th>
                    <th>User</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($logs as $log): ?>
                <tr>
                    <td style="font-family:'JetBrains Mono',monospace;font-size:12px;color:var(--text-muted);white-space:nowrap;">
                        <?php echo date('M d, Y H:i:s', strtotime($log['created_at'])); ?>
                    </td>
                    <td>
                        <a href="<?php echo BASE_URL; ?>cases/view_case/<?php echo $log['case_id']; ?>" class="case-link">
                            <?php echo $log['case_number']; ?>
                        </a>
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
                    <td style="font-size:13px;max-width:280px;"><?php echo htmlspecialchars($log['description']); ?></td>
                    <td style="color:var(--text-muted);font-size:12px;"><?php echo $log['old_status'] ?: '&mdash;'; ?></td>
                    <td style="font-size:12px;"><?php echo $log['new_status'] ?: '&mdash;'; ?></td>
                    <td style="color:var(--text-muted);font-size:12px;"><?php echo $log['user']; ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php else: ?>
    <div class="empty-state">
        <p>No audit entries recorded yet.</p>
    </div>
    <?php endif; ?>
</div>
