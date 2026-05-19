<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Portal | SIT Digital Notice Board</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../asset/css/style.css">
</head>
<body class="admin-body">

    <div class="d-flex" id="wrapper">
        <div class="bg-navy text-white" id="sidebar-wrapper">
            <div class="sidebar-heading text-center py-4 border-bottom border-secondary">
                <i class="fas fa-user-shield fa-2x mb-2 text-gold"></i>
                <h5 class="mb-0">SIT Admin</h5>
                <small class="text-muted">Portal Management</small>
            </div>
            <div class="list-group list-group-flush mt-3">
                <a href="index.php" class="list-group-item list-group-item-action bg-navy text-white active border-0">
                    <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                </a>
                <a href="create-notice.php" class="list-group-item list-group-item-action bg-navy text-white border-0">
                    <i class="fas fa-edit me-2"></i> Create New Notice
                </a>
                <a href="Manage-notices.php" class="list-group-item list-group-item-action bg-navy text-white border-0">
                    <i class="fas fa-list me-2"></i> Manage Notices
                </a>
                <a href="board-settings.php" class="list-group-item list-group-item-action bg-navy text-white border-0">
                    <i class="fas fa-cog me-2"></i> Board Settings
                </a>
                <a href="index.php" class="list-group-item list-group-item-action bg-navy text-white border-0 mt-5">
                    <i class="fas fa-external-link-alt me-2"></i> View Live Board
                </a>
            </div>
        </div>

        <div id="page-content-wrapper" class="w-100">
            <nav class="navbar navbar-expand-lg navbar-light bg-white py-3 px-4 shadow-sm">
                <div class="container-fluid">
                    <h4 class="mb-0 fw-bold text-navy">Board Overview</h4>
                    <div class="ms-auto d-flex align-items-center">
                        <span class="me-3 d-none d-md-block text-muted">Welcome, <strong>Admin</strong></span>
                        <button class="btn btn-danger btn-sm">Logout</button>
                    </div>
                </div>
            </nav>

            <div class="container-fluid p-4">
                <div class="row g-3 mb-4">
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm p-3">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6 class="text-muted">Active Notices</h6>
                                    <h3 class="fw-bold">12</h3>
                                </div>
                                <i class="fas fa-file-alt fa-2x text-primary opacity-50"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm p-3">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6 class="text-muted">Urgent Alerts</h6>
                                    <h3 class="fw-bold text-danger">3</h3>
                                </div>
                                <i class="fas fa-exclamation-circle fa-2x text-danger opacity-50"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 fw-bold"><i class="fas fa-plus-circle me-2 text-primary"></i>Compose New Notice</h5>
                    </div>
                    <div class="card-body p-4">
                        <form>
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Notice Title</label>
                                        <input type="text" class="form-control" placeholder="e.g. 2026 Convocation Schedule">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Content Body</label>
                                        <textarea class="form-control" rows="6" placeholder="Type the full official notice here..."></textarea>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Category</label>
                                        <select class="form-select">
                                            <option>General Announcement</option>
                                            <option>Urgent Alert</option>
                                            <option>Examination</option>
                                            <option>Academic Calendar</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Signatory Authority</label>
                                        <input type="text" class="form-control" placeholder="e.g. Registrar">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Expiry Date</label>
                                        <input type="date" class="form-control">
                                        <small class="text-muted">Notice will auto-remove after this date.</small>
                                    </div>
                                    <button type="submit" class="btn btn-navy w-100 py-2 mt-2">
                                        <i class="fas fa-paper-plane me-2"></i>Publish to Board
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>