<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Board Settings | SIT Admin</title>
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
                <a href="dashboard.php" class="list-group-item list-group-item-action bg-navy text-white border-0">
                    <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                </a>
                <a href="create-notice.php" class="list-group-item list-group-item-action bg-navy text-white border-0">
                    <i class="fas fa-edit me-2"></i> Create New Notice
                </a>
                <a href="Manage-notices.php" class="list-group-item list-group-item-action bg-navy text-white border-0">
                    <i class="fas fa-list me-2"></i> Manage Notices
                </a>
                <a href="board-settings.php" class="list-group-item list-group-item-action bg-navy text-white active border-0">
                    <i class="fas fa-cog me-2"></i> Board Settings
                </a>
                <a href="../index.php" class="list-group-item list-group-item-action bg-navy text-white border-0 mt-5">
                    <i class="fas fa-external-link-alt me-2"></i> View Live Board
                </a>
            </div>
        </div>

        <div id="page-content-wrapper" class="w-100">
            <nav class="navbar navbar-expand-lg navbar-light bg-white py-3 px-4 shadow-sm">
                <div class="container-fluid">
                    <h4 class="mb-0 fw-bold text-navy">System Settings</h4>
                    <div class="ms-auto d-flex align-items-center">
                        <span class="me-3 d-none d-md-block text-muted">Welcome, <strong>Admin</strong></span>
                        <button class="btn btn-danger btn-sm">Logout</button>
                    </div>
                </div>
            </nav>

            <div class="container-fluid p-4">
                <div class="row">
                    <div class="col-lg-8">
                        <div class="card border-0 shadow-sm mb-4">
                            <div class="card-header bg-white py-3">
                                <h5 class="mb-0 fw-bold text-navy"><i class="fas fa-scroll me-2"></i>Scrolling Ticker Message</h5>
                            </div>
                            <div class="card-body p-4">
                                <form>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Live Ticker Text</label>
                                        <textarea class="form-control" rows="3">Welcome to Savannah Institute of Technology Digital Notice Board. Admissions for 2026/2027 session are now ongoing.</textarea>
                                        <small class="text-muted">This text scrolls at the bottom of the public board.</small>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-bold">Scroll Speed</label>
                                            <select class="form-select">
                                                <option>Slow</option>
                                                <option selected>Normal</option>
                                                <option>Fast</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6 mb-3 text-end pt-4">
                                            <button type="button" class="btn btn-navy px-4">Update Ticker</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <div class="card border-0 shadow-sm mb-4">
                            <div class="card-header bg-white py-3">
                                <h5 class="mb-0 fw-bold text-navy"><i class="fas fa-tools me-2"></i>Display Preferences</h5>
                            </div>
                            <div class="card-body p-4">
                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold d-block">Public Board Refresh Rate</label>
                                        <div class="input-group">
                                            <input type="number" class="form-control" value="5">
                                            <span class="input-group-text">Minutes</span>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold d-block">Emergency Alert Mode</label>
                                        <div class="form-check form-switch pt-1">
                                            <input class="form-check-input" type="checkbox" id="emergencySwitch">
                                            <label class="form-check-label text-danger fw-bold" for="emergencySwitch">Disable All / Show Alert Only</label>
                                        </div>
                                    </div>
                                </div>
                                <hr class="my-4">
                                <button class="btn btn-navy px-4">Save All Configuration</button>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="card border-0 shadow-sm bg-navy text-white p-4 mb-4">
                            <h6 class="text-gold text-uppercase fw-bold mb-3 small">Admin Profile</h6>
                            <div class="d-flex align-items-center">
                                <div class="bg-white rounded-circle p-2 me-3">
                                    <i class="fas fa-user text-navy fa-2x"></i>
                                </div>
                                <div>
                                    <p class="mb-0 fw-bold">SIT Registrar</p>
                                    <p class="mb-0 x-small opacity-75">Full Access Level</p>
                                </div>
                            </div>
                            <hr class="border-secondary">
                            <button class="btn btn-outline-light btn-sm w-100">Update Password</button>
                        </div>

                        <div class="card border-0 shadow-sm p-4">
                            <h6 class="text-muted fw-bold mb-3 small">Board Information</h6>
                            <ul class="list-unstyled mb-0 small">
                                <li class="d-flex justify-content-between mb-2">
                                    <span>Server Status:</span>
                                    <span class="text-success fw-bold">Online</span>
                                </li>
                                <li class="d-flex justify-content-between mb-2">
                                    <span>Last Sync:</span>
                                    <span>2 mins ago</span>
                                </li>
                                <li class="d-flex justify-content-between">
                                    <span>Screen Nodes:</span>
                                    <span>04 Active</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div> 
        </div> 
    </div> 
</body>
</html>