<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Notices | SIT Admin</title>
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
                    <h4 class="mb-0 fw-bold text-navy">Manage Records</h4>
                    <div class="ms-auto d-flex align-items-center">
                        <div class="text-end me-3 d-none d-md-block">
                            <p class="mb-0 small fw-bold">Admin User</p>
                            <p class="mb-0 x-small text-muted">Registrar's Office</p>
                        </div>
                        <button class="btn btn-sm btn-outline-danger">Logout</button>
                    </div>
                </div>
            </nav>

            <div class="container-fluid p-4">
                
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body py-3">
                        <div class="row align-items-center g-3">
                            <div class="col-md-6">
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-light border-0"><i class="fas fa-search"></i></span>
                                    <input type="text" class="form-control border-0 bg-light" placeholder="Search notices...">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <select class="form-select form-select-sm border-0 bg-light text-muted">
                                    <option>All Categories</option>
                                    <option>Academic</option>
                                    <option>Events</option>
                                </select>
                            </div>
                            <div class="col-md-3 text-end">
                                <button class="btn btn-sm btn-navy w-100"><i class="fas fa-filter me-1"></i> Apply Filter</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4 py-3">ID</th>
                                    <th>Notice Title</th>
                                    <th>Category</th>
                                    <th>Signatory</th>
                                    <th>Status</th>
                                    <th class="text-end pe-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="ps-4">#042</td>
                                    <td>
                                        <div class="fw-bold">2026 First Semester Exams</div>
                                        <span class="x-small text-muted">Added: 27/04/2026</span>
                                    </td>
                                    <td><span class="badge bg-navy-light text-navy fw-normal">Examination</span></td>
                                    <td>Registrar</td>
                                    <td><span class="badge bg-success">Active</span></td>
                                    <td class="text-end pe-4">
                                        <div class="btn-group">
                                            <button class="btn btn-sm btn-light border"><i class="fas fa-eye"></i></button>
                                            <button class="btn btn-sm btn-light border text-primary"><i class="fas fa-edit"></i></button>
                                            <button class="btn btn-sm btn-light border text-danger"><i class="fas fa-trash-alt"></i></button>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="ps-4">#039</td>
                                    <td>
                                        <div class="fw-bold">Student Union Week</div>
                                        <span class="x-small text-muted">Added: 20/04/2026</span>
                                    </td>
                                    <td><span class="badge bg-gold-light text-dark fw-normal">Events</span></td>
                                    <td>Dean of Students</td>
                                    <td><span class="badge bg-secondary">Expired</span></td>
                                    <td class="text-end pe-4">
                                        <div class="btn-group">
                                            <button class="btn btn-sm btn-light border"><i class="fas fa-eye"></i></button>
                                            <button class="btn btn-sm btn-light border text-primary"><i class="fas fa-edit"></i></button>
                                            <button class="btn btn-sm btn-light border text-danger"><i class="fas fa-trash-alt"></i></button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div> </div> </div> </body>
</html>