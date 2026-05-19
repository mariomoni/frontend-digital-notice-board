<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIT | Digital Information System</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="asset/css/style.css">
</head>
<body>

    <nav class="univ-header py-3">
        <div class="container-fluid px-5">
            <div class="row align-items-center">
                <div class="col-md-8 d-flex align-items-center">
                    <div class="univ-logo-placeholder me-3">
                        <i class="fas fa-graduation-cap fa-3x"></i>
                    </div>
                    <div class="border-start ps-3 border-secondary border-2">
                        <h1 class="school-name mb-0">Savannah Institute of Technology</h1>
                        <p class="affiliation-text mb-0 text-uppercase tracking-widest">
                            Affiliated to Alex-Ekwueme Federal University Ndufu Alike Ikwo
                        </p>
                    </div>
                </div>
                <div class="col-md-4 text-end border-start border-secondary d-none d-md-block">
                    <div id="live-clock" class="h2 fw-bold mb-0">00:00:00</div>
                    <div id="live-date" class="small text-muted text-uppercase">Monday, 27 April 2026</div>
                </div>
            </div>
        </div>
    </nav>

    <div class="container-fluid px-5 my-5">
        <div class="row g-4">
            
            <div class="col-lg-8">
                <div class="main-notice-card shadow-lg border-0 card overflow-hidden">
                    <div class="row g-0">
                        <div class="col-md-5 bg-dark d-flex align-items-center justify-content-center text-white p-4 featured-img">
                            <div class="text-center">
                                <i class="fas fa-award fa-5x mb-3 text-gold"></i>
                                <h3><a href="notice-detail.php" class="text-decoration-none text-white">Excellence in Innovation</a></h3>
                            </div>
                        </div>
                        <div class="col-md-7 p-4">
                            <span class="badge bg-gold text-dark mb-2">URGENT ANNOUNCEMENT</span>
                            <h2 class="display-6 fw-bold"><a href="notice-detail.php" class="text-decoration-none text-navy">2026 Convocation Ceremony</a></h2>
                            <p class="lead">The Governing Council invites the general public to the 5th Convocation Ceremony. All graduating students are required to complete their clearance by Friday.</p>
                            <hr>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted"><i class="far fa-clock me-1"></i> Posted 1 hour ago</span>
                                <span class="fw-bold">Registrar's Office</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mt-4 g-4">
                    <div class="col-md-6">
                        <div class="info-card p-4 shadow-sm border-0 bg-white">
                            <div class="d-flex align-items-center mb-3">
                                <div class="icon-box bg-navy-light text-navy me-3"><i class="fas fa-microscope"></i></div>
                                <h5 class="mb-0 fw-bold">Research Grants</h5>
                            </div>
                            <p class="text-muted">Applications for the SIT-AEFUNAI collaborative research grant are now open for faculty members.</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-card p-4 shadow-sm border-0 bg-white">
                            <div class="d-flex align-items-center mb-3">
                                <div class="icon-box bg-gold-light text-brown me-3"><i class="fas fa-wifi"></i></div>
                                <h5 class="mb-0 fw-bold">Campus Connectivity</h5>
                            </div>
                            <p class="text-muted">New high-speed fiber optic nodes have been activated in the Engineering block and Library.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="sidebar-section mb-4 p-4 shadow-sm text-white bg-navy rounded-3">
                    <h4 class="border-bottom border-secondary pb-2 mb-3">Daily Schedule</h4>
                    <ul class="list-unstyled">
                        <li class="mb-3 d-flex justify-content-between">
                            <span>Morning Lectures</span>
                            <span class="badge bg-success">ONGOING</span>
                        </li>
                        <li class="mb-3 d-flex justify-content-between">
                            <span>Library Hours</span>
                            <span>08:00 - 21:00</span>
                        </li>
                        <li class="d-flex justify-content-between">
                            <span>ICT Support</span>
                            <span>Available</span>
                        </li>
                    </ul>
                </div>

                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white fw-bold py-3">Academic Calendar</div>
                    <div class="card-body">
                        <div class="calendar-item border-start border-4 border-primary ps-3 mb-3">
                            <div class="small text-muted">May 10, 2026</div>
                            <div class="fw-bold">Mid-Semester Tests Begin</div>
                        </div>
                        <div class="calendar-item border-start border-4 border-warning ps-3">
                            <div class="small text-muted">June 02, 2026</div>
                            <div class="fw-bold">Students' Week Opening</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="footer-ticker fixed-bottom bg-navy text-white py-2">
        <div class="container-fluid d-flex align-items-center">
            <div class="ticker-label text-uppercase small fw-bold px-3">Official Notices:</div>
            <marquee behavior="scroll" direction="left" scrollamount="6" class="ticker-content">
                • Admission into the Pre-Degree program for 2026 is now open • Please report any technical issues to the ICT directorate • Maintain academic integrity in all examinations • SIT - Elevating Technology and Innovation.
            </marquee>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>