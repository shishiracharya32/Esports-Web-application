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
    <title>View Participants - UK E-Sports League</title>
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
                <a class="nav-link" href="search_form.php"><i class="bi bi-search"></i> Search</a>
                <a class="nav-link" href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="card gaming-card">
            <div class="card-header bg-primary text-white">
                <h3 class="mb-0"><i class="bi bi-people"></i> All Participants - Edit or Delete</h3>
            </div>
            <div class="card-body">
                <?php
                //including connection variables   
                include 'dbconnect.php';
                
                try {
                    $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
                    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                    
                    // SELECT - view the participants with links to edit or delete them
                    $stmt = $conn->prepare("SELECT p.*, t.name as team_name 
                                          FROM participant p 
                                          LEFT JOIN team t ON p.team_id = t.id 
                                          ORDER BY p.id");
                    $stmt->execute();
                    $participants = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    
                    if(count($participants) > 0) {
                        echo '<div class="alert alert-info mb-3">';
                        echo '<i class="bi bi-info-circle"></i> Total Participants: <strong>' . count($participants) . '</strong>';
                        echo '</div>';
                        
                        echo '<div class="table-responsive">';
                        echo '<table class="table table-dark table-striped table-hover align-middle">';
                        echo '<thead>';
                        echo '<tr>';
                        echo '<th>ID</th>';
                        echo '<th>Name</th>';
                        echo '<th>Email</th>';
                        echo '<th>Team</th>';
                        echo '<th>Kills</th>';
                        echo '<th>Deaths</th>';
                        echo '<th>K/D Ratio</th>';
                        echo '<th class="text-center">Actions</th>';
                        echo '</tr>';
                        echo '</thead>';
                        echo '<tbody>';
                        
                        foreach($participants as $participant) {
                            $kdRatio = $participant['deaths'] > 0 ? 
                                      number_format($participant['kills'] / $participant['deaths'], 2) : 
                                      $participant['kills'];
                            $kdClass = $kdRatio >= 1 ? 'text-success' : 'text-danger';
                            
                            echo '<tr>';
                            echo '<td>' . $participant['id'] . '</td>';
                            echo '<td><strong>' . htmlspecialchars($participant['firstname'] . ' ' . $participant['surname']) . '</strong></td>';
                            echo '<td>' . htmlspecialchars($participant['email']) . '</td>';
                            echo '<td><span class="badge bg-info">' . htmlspecialchars($participant['team_name'] ?: 'No Team') . '</span></td>';
                            echo '<td><span class="badge bg-success">' . $participant['kills'] . '</span></td>';
                            echo '<td><span class="badge bg-danger">' . $participant['deaths'] . '</span></td>';
                            echo '<td><strong class="' . $kdClass . '">' . $kdRatio . '</strong></td>';
                            echo '<td class="text-center">';
                            echo '<div class="btn-group" role="group">';
                            echo '<a href="edit_participant.php?id=' . $participant['id'] . '" class="btn btn-sm btn-warning" title="Edit Scores">';
                            echo '<i class="bi bi-pencil"></i> Edit';
                            echo '</a>';
                            echo '<button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete(' . $participant['id'] . ', \'' . htmlspecialchars($participant['firstname'] . ' ' . $participant['surname']) . '\')" title="Delete Participant">';
                            echo '<i class="bi bi-trash"></i> Delete';
                            echo '</button>';
                            echo '</div>';
                            echo '</td>';
                            echo '</tr>';
                        }
                        
                        echo '</tbody>';
                        echo '</table>';
                        echo '</div>';
                    } else {
                        echo '<div class="alert alert-warning">';
                        echo '<i class="bi bi-exclamation-triangle"></i> No participants found in the database.';
                        echo '</div>';
                    }
                }
                catch(PDOException $e) {
                    echo '<div class="alert alert-danger">Database error: ' . $e->getMessage() . '</div>';
                }
                ?>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content bg-dark text-white">
                <div class="modal-header bg-danger">
                    <h5 class="modal-title"><i class="bi bi-exclamation-triangle"></i> Confirm Delete</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete this participant?</p>
                    <p class="mb-0"><strong id="participantName"></strong></p>
                    <p class="text-warning mt-3"><small>This action cannot be undone!</small></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <form id="deleteForm" action="delete.php" method="POST" style="display: inline;">
                        <input type="hidden" name="id" id="deleteId">
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-trash"></i> Delete Participant
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function confirmDelete(id, name) {
            document.getElementById('deleteId').value = id;
            document.getElementById('participantName').textContent = name;
            var modal = new bootstrap.Modal(document.getElementById('deleteModal'));
            modal.show();
        }
    </script>
</body>
</html>