<?php
session_start();

//ensure users are logged in to access this page
if(!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: admin_login.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Search - UK E-Sports League</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="styles.css">
</head>

<body class="bg-dark">
    <nav class="navbar navbar-expand-lg navbar-dark gaming-nav">
        <div class="container">
            <a class="navbar-brand" href="admin_menu.php">
                <i class="bi bi-controller"></i> UK E-Sports League Admin
            </a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="admin_menu.php"><i class="bi bi-house"></i> Dashboard</a>
                <a class="nav-link" href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card gaming-card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h3 class="mb-0"><i class="bi bi-search"></i> Search for Participants or Teams</h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <div class="card h-100 border-primary">
                                    <div class="card-body">
                                        <h4 class="card-title text-primary">
                                            <i class="bi bi-person-search"></i> Search Individual Participant
                                        </h4>
                                        <form action="search_result.php" method="POST" id="participantSearchForm">
                                            <div class="mb-3">
                                                <label for="firstname_surname" class="form-label">Enter firstname or surname:</label>
                                                <input type="text" 
                                                       class="form-control" 
                                                       id="firstname_surname"
                                                       name="firstname_surname" 
                                                       placeholder="e.g., John or Smith"
                                                       required>
                                                <div class="invalid-feedback">
                                                    Please enter a name to search.
                                                </div>
                                            </div>
                                            <!--leave this hidden input in. Use it to determine whether you are searching for a participant or a team -->
                                            <input type="hidden" name="participant" value="1">
                                            <button type="submit" class="btn btn-primary w-100">
                                                <i class="bi bi-search"></i> Search Participant
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6 mb-4">
                                <div class="card h-100 border-success">
                                    <div class="card-body">
                                        <h4 class="card-title text-success">
                                            <i class="bi bi-people"></i> Search Team
                                        </h4>
                                        <form action="search_result.php" method="POST" id="teamSearchForm">
                                            <div class="mb-3">
                                                <label for="team" class="form-label">Enter team name:</label>
                                                <input type="text" 
                                                       class="form-control" 
                                                       id="team"
                                                       name="team" 
                                                       placeholder="e.g., NovaCore"
                                                       required>
                                                <div class="invalid-feedback">
                                                    Please enter a team name to search.
                                                </div>
                                            </div>
                                            <button type="submit" class="btn btn-success w-100">
                                                <i class="bi bi-search"></i> Search Team
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="alert alert-info mt-3">
                            <i class="bi bi-info-circle"></i> <strong>Search Tips:</strong>
                            <ul class="mb-0 mt-2">
                                <li>Participant search works with partial matches</li>
                                <li>Team search is case-insensitive</li>
                                <li>View kill/death ratios for teams and players</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Form validation
        (function() {
            'use strict';
            
            var forms = document.querySelectorAll('form');
            
            Array.prototype.slice.call(forms).forEach(function(form) {
                form.addEventListener('submit', function(event) {
                    if (!form.checkValidity()) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add('was-validated');
                }, false);
            });
        })();
    </script>
</body>
</html>