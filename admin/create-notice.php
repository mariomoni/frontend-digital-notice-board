<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Notice | SIT Admin Portal</title>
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
                <a href="create-notice.php" class="list-group-item list-group-item-action bg-navy text-white active border-0">
                    <i class="fas fa-edit me-2"></i> Create New Notice
                </a>
                <a href="Manage-notices.php" class="list-group-item list-group-item-action bg-navy text-white border-0">
                    <i class="fas fa-list me-2"></i> Manage Notices
                </a>
                <a href="board-settings.php" class="list-group-item list-group-item-action bg-navy text-white border-0">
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
                    <h4 class="mb-0 fw-bold text-navy">Compose New Notice</h4>
                    <div class="ms-auto d-flex align-items-center">
                        <span class="me-3 d-none d-md-block text-muted">Welcome, <strong>Admin</strong></span>
                        <button class="btn btn-danger btn-sm">Logout</button>
                    </div>
                </div>
            </nav>

            <div class="container-fluid p-4">
                <div class="row g-4">
                    <div class="col-lg-7">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body p-4">
                                <form id="noticeForm">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Notice Title</label>
                                        <input type="text" id="titleIn" class="form-control" placeholder="Enter notice headline..." onkeyup="updatePreview()">
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-bold">Category</label>
                                            <select id="catIn" class="form-select" onchange="updatePreview()">
                                                <option value="General">General Announcement</option>
                                                <option value="Academic">Academic Affairs</option>
                                                <option value="Urgent">Urgent / Emergency</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-bold">Signatory</label>
                                            <input type="text" id="sigIn" class="form-control" placeholder="e.g., Registrar" onkeyup="updatePreview()">
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Expiry Date</label>
                                        <input type="date" class="form-control">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Notice Content</label>
                                        <textarea id="contentIn" class="form-control" rows="8" placeholder="Enter detailed information..." onkeyup="updatePreview()"></textarea>
                                    </div>
                                    <button type="button" class="btn btn-navy w-100 py-2 mt-2 shadow-sm">
                                        <i class="fas fa-paper-plane me-2"></i>Publish to Board
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-5">
                        <div class="sticky-top" style="top: 20px;">
                            <h6 class="text-muted fw-bold mb-3"><i class="fas fa-eye me-2"></i>Live Board Preview</h6>
                            <div class="card border-0 shadow-lg p-4 bg-white" style="border-top: 5px solid #002147 !important;">
                                <div class="text-center mb-4">
                                    <i class="fas fa-university text-navy fa-2x mb-2"></i>
                                    <h6 class="fw-bold text-uppercase mb-0" style="letter-spacing: 1px; font-size: 0.8rem;">Official Notice</h6>
                                    <div style="height: 2px; width: 40px; background: #D4AF37; margin: 8px auto;"></div>
                                </div>
                                <h4 id="previewTitle" class="fw-bold text-navy mb-3">Headline Appears Here</h4>
                                <span id="previewCat" class="badge bg-gold text-dark mb-3">General</span>
                                <p id="previewContent" class="text-muted small mb-4" style="line-height: 1.6;">Your content will render here in real-time as you type...</p>
                                <div class="pt-3 border-top mt-auto">
                                    <p class="mb-0 fw-bold small">Signed:</p>
                                    <p class="mb-0" id="previewSig">Authority Name</p>
                                    <small class="x-small text-muted">Savannah Institute of Technology</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> </div> </div> </div> <script>
        function updatePreview() {
            document.getElementById('previewTitle').innerText = document.getElementById('titleIn').value || "Headline Appears Here";
            document.getElementById('previewContent').innerText = document.getElementById('contentIn').value || "Your content will render here in real-time as you type...";
            document.getElementById('previewSig').innerText = document.getElementById('sigIn').value || "Authority Name";
            document.getElementById('previewCat').innerText = document.getElementById('catIn').value;
        }
    </script>
</body>
</html>