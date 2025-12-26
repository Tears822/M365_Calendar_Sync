<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>M365 Calendar Sync - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .stat-card {
            transition: transform 0.2s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
        .log-entry {
            font-family: 'Courier New', monospace;
            font-size: 0.9em;
            padding: 0.5rem;
            margin-bottom: 0.25rem;
            border-left: 3px solid #dee2e6;
            background-color: #f8f9fa;
        }
        .log-entry.error {
            border-left-color: #dc3545;
            background-color: #f8d7da;
        }
        .log-entry.warning {
            border-left-color: #ffc107;
            background-color: #fff3cd;
        }
        .log-entry.info {
            border-left-color: #0d6efd;
            background-color: #cfe2ff;
        }
        .status-badge {
            font-size: 0.85em;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-dark bg-primary">
        <div class="container-fluid">
            <span class="navbar-brand mb-0 h1">
                <i class="bi bi-calendar-check"></i> M365 Calendar Sync
            </span>
        </div>
    </nav>

    <div class="container-fluid mt-4">
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="d-flex justify-content-between align-items-center">
                    <h2>Dashboard</h2>
                    <button class="btn btn-primary" id="syncBtn" onclick="triggerSync()">
                        <i class="bi bi-arrow-clockwise"></i> Sync Now
                    </button>
                </div>
            </div>
        </div>

        <div class="row mb-4" id="statsRow">
            <div class="col-md-3 mb-3">
                <div class="card stat-card border-success">
                    <div class="card-body">
                        <h5 class="card-title text-success">
                            <i class="bi bi-check-circle"></i> Success
                        </h5>
                        <h2 class="mb-0" id="statSuccess">-</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card stat-card border-danger">
                    <div class="card-body">
                        <h5 class="card-title text-danger">
                            <i class="bi bi-x-circle"></i> Failed
                        </h5>
                        <h2 class="mb-0" id="statFailed">-</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card stat-card border-warning">
                    <div class="card-body">
                        <h5 class="card-title text-warning">
                            <i class="bi bi-clock"></i> Pending
                        </h5>
                        <h2 class="mb-0" id="statPending">-</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card stat-card border-info">
                    <div class="card-body">
                        <h5 class="card-title text-info">
                            <i class="bi bi-list-ul"></i> Total
                        </h5>
                        <h2 class="mb-0" id="statTotal">-</h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-clock-history"></i> Recent Activity</h5>
                    </div>
                    <div class="card-body">
                        <div id="recentActivity">
                            <div class="text-center text-muted">Loading...</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="bi bi-file-text"></i> Recent Logs</h5>
                        <button class="btn btn-sm btn-outline-secondary" onclick="refreshLogs()">
                            <i class="bi bi-arrow-clockwise"></i> Refresh
                        </button>
                    </div>
                    <div class="card-body" style="max-height: 400px; overflow-y: auto;">
                        <div id="logsContainer">
                            <div class="text-center text-muted">Loading...</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-info-circle"></i> System Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Last Sync:</strong> <span id="lastSync">-</span></p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Status:</strong> <span id="systemStatus" class="badge bg-secondary">Unknown</span></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="syncModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Sync in Progress</h5>
                </div>
                <div class="modal-body">
                    <div class="text-center">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-3">Synchronizing calendar appointments...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function loadStats() {
            fetch('api/stats.php')
                .then(response => response.json())
                .then(data => {
                    if (data.error) {
                        console.error('Error loading stats:', data.error);
                        return;
                    }
                    
                    document.getElementById('statSuccess').textContent = data.sync_status.success || 0;
                    document.getElementById('statFailed').textContent = data.sync_status.failed || 0;
                    document.getElementById('statPending').textContent = data.sync_status.pending || 0;
                    document.getElementById('statTotal').textContent = data.sync_status.total || 0;
                    document.getElementById('lastSync').textContent = data.last_sync || 'Never';
                    
                    const activityHtml = data.recent_activity.length > 0
                        ? data.recent_activity.map(item => {
                            const statusClass = item.status === 'success' ? 'success' : 
                                               item.status === 'failed' ? 'danger' : 'warning';
                            return `
                                <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                                    <div>
                                        <strong>Visit ID:</strong> ${item.visit_id}
                                        ${item.user_email ? `<br><small class="text-muted">${item.user_email}</small>` : ''}
                                    </div>
                                    <div class="text-end">
                                        <span class="badge bg-${statusClass} status-badge">${item.status}</span>
                                        <br><small class="text-muted">${item.sync_date || 'N/A'}</small>
                                    </div>
                                </div>
                            `;
                        }).join('')
                        : '<div class="text-center text-muted">No recent activity</div>';
                    
                    document.getElementById('recentActivity').innerHTML = activityHtml;
                })
                .catch(error => {
                    console.error('Error:', error);
                    document.getElementById('recentActivity').innerHTML = 
                        '<div class="text-center text-danger">Error loading activity</div>';
                });
        }

        function refreshLogs() {
            fetch('api/logs.php?lines=50')
                .then(response => response.json())
                .then(data => {
                    if (data.error) {
                        document.getElementById('logsContainer').innerHTML = 
                            '<div class="text-center text-danger">Error loading logs</div>';
                        return;
                    }
                    
                    const logsHtml = data.logs.length > 0
                        ? data.logs.reverse().map(log => {
                            let className = '';
                            if (log.includes('[ERROR]')) className = 'error';
                            else if (log.includes('[WARNING]')) className = 'warning';
                            else if (log.includes('[INFO]')) className = 'info';
                            
                            return `<div class="log-entry ${className}">${escapeHtml(log)}</div>`;
                        }).join('')
                        : '<div class="text-center text-muted">No logs available</div>';
                    
                    document.getElementById('logsContainer').innerHTML = logsHtml;
                    const container = document.getElementById('logsContainer');
                    container.scrollTop = container.scrollHeight;
                })
                .catch(error => {
                    console.error('Error:', error);
                    document.getElementById('logsContainer').innerHTML = 
                        '<div class="text-center text-danger">Error loading logs</div>';
                });
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        function triggerSync() {
            const btn = document.getElementById('syncBtn');
            const originalText = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Syncing...';
            
            const formData = new FormData();
            fetch('api/sync.php', {
                method: 'POST',
                body: formData
            })
                .then(response => response.json())
                .then(data => {
                    btn.disabled = false;
                    btn.innerHTML = originalText;
                    
                    if (data.success) {
                        alert(`Sync completed!\nTotal: ${data.results.total}\nSuccess: ${data.results.success}\nFailed: ${data.results.failed}`);
                        loadStats();
                        refreshLogs();
                    } else {
                        alert('Sync failed: ' + (data.error || 'Unknown error'));
                    }
                })
                .catch(error => {
                    btn.disabled = false;
                    btn.innerHTML = originalText;
                    alert('Error triggering sync: ' + error.message);
                });
        }

        loadStats();
        refreshLogs();
        
        setInterval(loadStats, 30000);
        setInterval(refreshLogs, 60000);
    </script>
</body>
</html>

