<!-- Summary Stats -->
<div class="stats-grid mb-6">
    <div class="stat-card cyan">
        <div class="stat-label">Avg Active TAT</div>
        <div class="stat-value cyan"><?php echo $stats['avg_active_tat']; ?> <span style="font-size:14px;color:var(--text-muted);">days</span></div>
        <div class="stat-sub">Active processing average</div>
    </div>
    <div class="stat-card blue">
        <div class="stat-label">Avg Calendar TAT</div>
        <div class="stat-value blue"><?php echo $stats['avg_calendar_tat']; ?> <span style="font-size:14px;color:var(--text-muted);">days</span></div>
        <div class="stat-sub">Total calendar average</div>
    </div>
    <div class="stat-card amber">
        <div class="stat-label">Total Stop Clock</div>
        <div class="stat-value amber"><?php echo $stats['total_stop_clock_days']; ?> <span style="font-size:14px;color:var(--text-muted);">days</span></div>
        <div class="stat-sub">All cases combined</div>
    </div>
    <div class="stat-card green">
        <div class="stat-label">Efficiency Rate</div>
        <?php 
        $eff_rate = $stats['avg_calendar_tat'] > 0 ? round(($stats['avg_active_tat'] / $stats['avg_calendar_tat']) * 100) : 100;
        ?>
        <div class="stat-value green"><?php echo $eff_rate; ?>%</div>
        <div class="stat-sub">Active vs Calendar</div>
    </div>
</div>

<!-- Detailed TAT Report Table -->
<div class="card mb-6">
    <div class="card-header">
        <span class="card-title">TAT Report &mdash; All Cases</span>
    </div>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Case No.</th>
                    <th>Title</th>
                    <th>Status</th>
                    <th>Filed Date</th>
                    <th>Active TAT (days)</th>
                    <th>Stop Clock (days)</th>
                    <th>Calendar Days</th>
                    <th>Efficiency</th>
                    <th>TAT Breakdown</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cases as $case): ?>
                <?php 
                $total = max($case['tat']['calendar_days'], 1);
                $eff = round(($case['tat']['active_tat_days'] / $total) * 100);
                $active_pct = $eff;
                $stopped_pct = 100 - $active_pct;
                ?>
                <tr>
                    <td>
                        <a href="<?php echo BASE_URL; ?>cases/view_case/<?php echo $case['id']; ?>" class="case-link">
                            <?php echo $case['case_number']; ?>
                        </a>
                    </td>
                    <td><?php echo htmlspecialchars($case['title']); ?></td>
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
                    <td style="font-family:'JetBrains Mono',monospace;font-size:12px;color:var(--text-muted);">
                        <?php echo date('M d, Y', strtotime($case['filed_date'])); ?>
                    </td>
                    <td><span class="tat-display tat-active"><?php echo $case['tat']['active_tat_days']; ?></span></td>
                    <td><span class="tat-display tat-stopped"><?php echo $case['tat']['stop_clock_days']; ?></span></td>
                    <td><span class="tat-display tat-calendar"><?php echo $case['tat']['calendar_days']; ?></span></td>
                    <td>
                        <span style="font-family:'JetBrains Mono',monospace;font-size:13px;font-weight:600;color:<?php echo $eff >= 80 ? 'var(--accent-green)' : ($eff >= 50 ? 'var(--accent-amber)' : 'var(--accent-red)'); ?>;">
                            <?php echo $eff; ?>%
                        </span>
                    </td>
                    <td style="min-width:180px;">
                        <div class="tat-bar">
                            <div class="tat-bar-segment tat-bar-active" style="width:<?php echo $active_pct; ?>%"><?php echo $active_pct; ?>%</div>
                            <?php if ($stopped_pct > 0): ?>
                            <div class="tat-bar-segment tat-bar-stopped" style="width:<?php echo $stopped_pct; ?>%"><?php echo $stopped_pct; ?>%</div>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Stop Clock Summary -->
<div class="card">
    <div class="card-header">
        <span class="card-title">Stop Clock Event Summary</span>
    </div>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Case No.</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Duration</th>
                    <th>Reason</th>
                    <th>Status During Pause</th>
                    <th>State</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cases as $case): ?>
                    <?php if (!empty($case['tat']['stop_clock_entries'])): ?>
                        <?php foreach ($case['tat']['stop_clock_entries'] as $entry): ?>
                        <tr>
                            <td><a href="<?php echo BASE_URL; ?>cases/view_case/<?php echo $case['id']; ?>" class="case-link"><?php echo $case['case_number']; ?></a></td>
                            <td style="font-family:'JetBrains Mono',monospace;font-size:12px;"><?php echo date('M d, Y H:i', strtotime($entry['start'])); ?></td>
                            <td style="font-family:'JetBrains Mono',monospace;font-size:12px;">
                                <?php echo $entry['end'] ? date('M d, Y H:i', strtotime($entry['end'])) : '<span style="color:var(--accent-amber);">Ongoing</span>'; ?>
                            </td>
                            <td><span class="tat-display tat-stopped"><?php echo $entry['duration_days']; ?>d</span></td>
                            <td style="font-size:12px;max-width:240px;"><?php echo htmlspecialchars($entry['reason']); ?></td>
                            <td><span class="badge badge-stopped"><?php echo isset($entry['status_on_pause']) ? $entry['status_on_pause'] : 'N/A'; ?></span></td>
                            <td>
                                <?php if ($entry['is_active']): ?>
                                    <span class="badge badge-stopped"><span class="badge-dot pulse"></span>Active</span>
                                <?php else: ?>
                                    <span class="badge badge-closed">Ended</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
