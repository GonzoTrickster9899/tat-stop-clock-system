<!-- Stats Grid -->
<div class="stats-grid animate-in">
    <div class="stat-card blue">
        <div class="stat-label">Total Cases</div>
        <div class="stat-value blue"><?php echo $stats['total_cases']; ?></div>
        <div class="stat-sub">All filed cases</div>
    </div>
    <div class="stat-card green">
        <div class="stat-label">Active Processing</div>
        <div class="stat-value green"><?php echo $stats['active_cases']; ?></div>
        <div class="stat-sub">Clock running</div>
    </div>
    <div class="stat-card amber">
        <div class="stat-label">Clock Stopped</div>
        <div class="stat-value amber"><?php echo $stats['stopped_cases']; ?></div>
        <div class="stat-sub">Paused cases</div>
    </div>
    <div class="stat-card purple">
        <div class="stat-label">Closed / Resolved</div>
        <div class="stat-value purple"><?php echo $stats['closed_cases']; ?></div>
        <div class="stat-sub">Completed</div>
    </div>
    <div class="stat-card cyan">
        <div class="stat-label">Avg Active TAT</div>
        <div class="stat-value cyan"><?php echo $stats['avg_active_tat']; ?> <span style="font-size:14px;color:var(--text-muted);">days</span></div>
        <div class="stat-sub">Excluding stop clock</div>
    </div>
    <div class="stat-card red">
        <div class="stat-label">Total Stop Clock</div>
        <div class="stat-value red"><?php echo $stats['total_stop_clock_days']; ?> <span style="font-size:14px;color:var(--text-muted);">days</span></div>
        <div class="stat-sub">Cumulative paused time</div>
    </div>
</div>

<!-- Cases Overview -->
<div class="grid-auto mb-6">
    <!-- Cases Table -->
    <div class="card" style="grid-column: 1 / -1;">
        <div class="card-header">
            <span class="card-title">Case Overview</span>
            <a href="<?php echo BASE_URL; ?>cases/create" class="btn btn-primary btn-sm">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg>
                New Case
            </a>
        </div>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Case No.</th>
                        <th>Title</th>
                        <th>Status</th>
                        <th>Priority</th>
                        <th>Active TAT</th>
                        <th>Stop Clock</th>
                        <th>Calendar Days</th>
                        <th>TAT Breakdown</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cases as $case): ?>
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
                        <td>
                            <span class="badge badge-<?php echo $case['priority']; ?>">
                                <?php echo ucfirst($case['priority']); ?>
                            </span>
                        </td>
                        <td>
                            <span class="tat-display tat-active"><?php echo $case['tat']['active_tat_days']; ?>d</span>
                        </td>
                        <td>
                            <span class="tat-display tat-stopped"><?php echo $case['tat']['stop_clock_days']; ?>d</span>
                        </td>
                        <td>
                            <span class="tat-display tat-calendar"><?php echo $case['tat']['calendar_days']; ?>d</span>
                        </td>
                        <td style="min-width: 180px;">
                            <?php 
                            $total = max($case['tat']['calendar_days'], 1);
                            $active_pct = round(($case['tat']['active_tat_days'] / $total) * 100);
                            $stopped_pct = 100 - $active_pct;
                            ?>
                            <div class="tat-bar">
                                <div class="tat-bar-segment tat-bar-active" style="width:<?php echo $active_pct; ?>%">
                                    <?php echo $active_pct; ?>%
                                </div>
                                <?php if ($stopped_pct > 0): ?>
                                <div class="tat-bar-segment tat-bar-stopped" style="width:<?php echo $stopped_pct; ?>%">
                                    <?php echo $stopped_pct; ?>%
                                </div>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Status Distribution -->
<div class="grid-2 mb-6">
    <div class="card">
        <div class="card-header">
            <span class="card-title">Cases by Status</span>
        </div>
        <?php foreach ($stats['cases_by_status'] as $status => $count): ?>
        <div style="display:flex;align-items:center;justify-content:space-between;padding:10px 0;border-bottom:1px solid var(--border-subtle);">
            <span style="font-size:13px;"><?php echo $status; ?></span>
            <span style="font-family:'JetBrains Mono',monospace;font-size:13px;font-weight:600;color:var(--accent-blue);"><?php echo $count; ?></span>
        </div>
        <?php endforeach; ?>
    </div>
    <div class="card">
        <div class="card-header">
            <span class="card-title">Cases by Priority</span>
        </div>
        <?php foreach ($stats['cases_by_priority'] as $priority => $count): ?>
        <div style="display:flex;align-items:center;justify-content:space-between;padding:10px 0;border-bottom:1px solid var(--border-subtle);">
            <span>
                <span class="badge badge-<?php echo $priority; ?>"><?php echo ucfirst($priority); ?></span>
            </span>
            <span style="font-family:'JetBrains Mono',monospace;font-size:13px;font-weight:600;"><?php echo $count; ?></span>
        </div>
        <?php endforeach; ?>
    </div>
</div>
