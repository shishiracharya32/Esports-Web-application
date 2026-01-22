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
    <title>Search Results - UK E-Sports League</title>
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
                <a class="nav-link" href="search_form.php"><i class="bi bi-search"></i> New Search</a>
                <a class="nav-link" href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <?php
                include 'dbconnect.php';
                
                try {
                    $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
                    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                    
                    //checking which form has been posted. If $_POST['participant'] exists and is equal to 1 then the user must be searching for individual participants. Otherwise they're searching for a team 
                    if (isset($_POST['participant']) && $_POST['participant'] == "1") {
                        // Search for a participant here and display the results
                        $searchTerm = isset($_POST['firstname_surname']) ? trim($_POST['firstname_surname']) : '';
                        
                        if(empty($searchTerm)) {
                            echo '<div class="alert alert-warning"><i class="bi bi-exclamation-triangle"></i> Please enter a search term.</div>';
                        } else {
                            $stmt = $conn->prepare("SELECT p.*, t.name as team_name, t.location 
                                                   FROM participant p 
                                                   LEFT JOIN team t ON p.team_id = t.id 
                                                   WHERE p.firstname LIKE :term OR p.surname LIKE :term");
                            $searchPattern = '%' . $searchTerm . '%';
                            $stmt->bindParam(':term', $searchPattern);
                            $stmt->execute();
                            
                            $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
                            
                            echo '<div class="card gaming-card">';
                            echo '<div class="card-header bg-primary text-white">';
                            echo '<h3 class="mb-0"><i class="bi bi-person-search"></i> Participant Search Results</h3>';
                            echo '</div>';
                            echo '<div class="card-body">';
                            
                            if(count($results) > 0) {
                                echo '<p class="alert alert-success"><i class="bi bi-check-circle"></i> Found ' . count($results) . ' participant(s) matching "' . htmlspecialchars($searchTerm) . '"</p>';
                                echo '<div class="table-responsive">';
                                echo '<table class="table table-dark table-striped table-hover">';
                                echo '<thead>';
                                echo '<tr>';
                                echo '<th>ID</th>';
                                echo '<th>Name</th>';
                                echo '<th>Email</th>';
                                echo '<th>Team</th>';
                                echo '<th>Location</th>';
                                echo '<th>Kills</th>';
                                echo '<th>Deaths</th>';
                                echo '<th>K/D Ratio</th>';
                                echo '</tr>';
                                echo '</thead>';
                                echo '<tbody>';
                                
                                foreach($results as $row) {
                                    $kdRatio = $row['deaths'] > 0 ? number_format($row['kills'] / $row['deaths'], 2) : $row['kills'];
                                    $kdClass = $kdRatio >= 1 ? 'text-success' : 'text-danger';
                                    
                                    echo '<tr>';
                                    echo '<td>' . $row['id'] . '</td>';
                                    echo '<td><strong>' . htmlspecialchars($row['firstname'] . ' ' . $row['surname']) . '</strong></td>';
                                    echo '<td>' . htmlspecialchars($row['email']) . '</td>';
                                    echo '<td><span class="badge bg-info">' . htmlspecialchars($row['team_name'] ?: 'No Team') . '</span></td>';
                                    echo '<td>' . htmlspecialchars($row['location'] ?: 'N/A') . '</td>';
                                    echo '<td><span class="badge bg-success">' . $row['kills'] . '</span></td>';
                                    echo '<td><span class="badge bg-danger">' . $row['deaths'] . '</span></td>';
                                    echo '<td><strong class="' . $kdClass . '">' . $kdRatio . '</strong></td>';
                                    echo '</tr>';
                                }
                                
                                echo '</tbody>';
                                echo '</table>';
                                echo '</div>';
                            } else {
                                echo '<div class="alert alert-warning">';
                                echo '<i class="bi bi-exclamation-triangle"></i> No participants found matching "' . htmlspecialchars($searchTerm) . '"';
                                echo '</div>';
                            }
                            echo '</div>';
                            echo '</div>';
                        }
                    }
                    else if(isset($_POST['team'])) {
                        // Search for a team here and display the team members as well as their individual and combined stats
                        $teamName = isset($_POST['team']) ? trim($_POST['team']) : '';
                        
                        if(empty($teamName)) {
                            echo '<div class="alert alert-warning"><i class="bi bi-exclamation-triangle"></i> Please enter a team name.</div>';
                        } else {
                            // First get team info
                            $teamStmt = $conn->prepare("SELECT * FROM team WHERE name LIKE :name");
                            $searchPattern = '%' . $teamName . '%';
                            $teamStmt->bindParam(':name', $searchPattern);
                            $teamStmt->execute();
                            $teamInfo = $teamStmt->fetch(PDO::FETCH_ASSOC);
                            
                            if($teamInfo) {
                                // Get all team members
                                $membersStmt = $conn->prepare("SELECT * FROM participant WHERE team_id = :team_id");
                                $membersStmt->bindParam(':team_id', $teamInfo['id']);
                                $membersStmt->execute();
                                $members = $membersStmt->fetchAll(PDO::FETCH_ASSOC);
                                
                                // Calculate team statistics
                                $totalKills = 0;
                                $totalDeaths = 0;
                                foreach($members as $member) {
                                    $totalKills += $member['kills'];
                                    $totalDeaths += $member['deaths'];
                                }
                                $teamKDRatio = $totalDeaths > 0 ? number_format($totalKills / $totalDeaths, 2) : $totalKills;
                                
                                echo '<div class="card gaming-card mb-4">';
                                echo '<div class="card-header bg-success text-white">';
                                echo '<h3 class="mb-0"><i class="bi bi-people"></i> Team Information</h3>';
                                echo '</div>';
                                echo '<div class="card-body">';
                                echo '<div class="row mb-4">';
                                echo '<div class="col-md-3">';
                                echo '<h5>Team Name</h5>';
                                echo '<p class="h4"><span class="badge bg-primary">' . htmlspecialchars($teamInfo['name']) . '</span></p>';
                                echo '</div>';
                                echo '<div class="col-md-3">';
                                echo '<h5>Location</h5>';
                                echo '<p class="h4"><span class="badge bg-info">' . htmlspecialchars($teamInfo['location']) . '</span></p>';
                                echo '</div>';
                                echo '<div class="col-md-2">';
                                echo '<h5>Total Kills</h5>';
                                echo '<p class="h4"><span class="badge bg-success">' . $totalKills . '</span></p>';
                                echo '</div>';
                                echo '<div class="col-md-2">';
                                echo '<h5>Total Deaths</h5>';
                                echo '<p class="h4"><span class="badge bg-danger">' . $totalDeaths . '</span></p>';
                                echo '</div>';
                                echo '<div class="col-md-2">';
                                echo '<h5>Team K/D</h5>';
                                $teamKDClass = $teamKDRatio >= 1 ? 'text-success' : 'text-danger';
                                echo '<p class="h4"><strong class="' . $teamKDClass . '">' . $teamKDRatio . '</strong></p>';
                                echo '</div>';
                                echo '</div>';
                                echo '</div>';
                                echo '</div>';
                                
                                // Display team members
                                echo '<div class="card gaming-card">';
                                echo '<div class="card-header bg-primary text-white">';
                                echo '<h4 class="mb-0">Team Members (' . count($members) . ')</h4>';
                                echo '</div>';
                                echo '<div class="card-body">';
                                
                                if(count($members) > 0) {
                                    echo '<div class="table-responsive">';
                                    echo '<table class="table table-dark table-striped table-hover">';
                                    echo '<thead>';
                                    echo '<tr>';
                                    echo '<th>#</th>';
                                    echo '<th>Name</th>';
                                    echo '<th>Email</th>';
                                    echo '<th>Kills</th>';
                                    echo '<th>Deaths</th>';
                                    echo '<th>K/D Ratio</th>';
                                    echo '<th>Performance</th>';
                                    echo '</tr>';
                                    echo '</thead>';
                                    echo '<tbody>';
                                    
                                    $counter = 1;
                                    foreach($members as $member) {
                                        $memberKD = $member['deaths'] > 0 ? number_format($member['kills'] / $member['deaths'], 2) : $member['kills'];
                                        $kdClass = $memberKD >= 1 ? 'text-success' : 'text-danger';
                                        
                                        // Performance indicator
                                        $performance = '';
                                        if($memberKD >= 2) {
                                            $performance = '<span class="badge bg-success">Excellent</span>';
                                        } elseif($memberKD >= 1.5) {
                                            $performance = '<span class="badge bg-primary">Very Good</span>';
                                        } elseif($memberKD >= 1) {
                                            $performance = '<span class="badge bg-info">Good</span>';
                                        } elseif($memberKD >= 0.5) {
                                            $performance = '<span class="badge bg-warning">Average</span>';
                                        } else {
                                            $performance = '<span class="badge bg-danger">Needs Improvement</span>';
                                        }
                                        
                                        echo '<tr>';
                                        echo '<td>' . $counter++ . '</td>';
                                        echo '<td><strong>' . htmlspecialchars($member['firstname'] . ' ' . $member['surname']) . '</strong></td>';
                                        echo '<td>' . htmlspecialchars($member['email']) . '</td>';
                                        echo '<td><span class="badge bg-success">' . $member['kills'] . '</span></td>';
                                        echo '<td><span class="badge bg-danger">' . $member['deaths'] . '</span></td>';
                                        echo '<td><strong class="' . $kdClass . '">' . $memberKD . '</strong></td>';
                                        echo '<td>' . $performance . '</td>';
                                        echo '</tr>';
                                    }
                                    
                                    echo '</tbody>';
                                    echo '</table>';
                                    echo '</div>';
                                } else {
                                    echo '<div class="alert alert-info">No members found for this team.</div>';
                                }
                                echo '</div>';
                                echo '</div>';
                            } else {
                                echo '<div class="card gaming-card">';
                                echo '<div class="card-body">';
                                echo '<div class="alert alert-warning">';
                                echo '<i class="bi bi-exclamation-triangle"></i> No team found matching "' . htmlspecialchars($teamName) . '"';
                                echo '</div>';
                                echo '</div>';
                                echo '</div>';
                            }
                        }
                    }
                    else {
                        echo '<div class="alert alert-warning">Invalid search request.</div>';
                    }
                }
                catch(PDOException $e) {
                    echo '<div class="alert alert-danger">Database error: ' . $e->getMessage() . '</div>';
                }
                ?>
                
                <div class="mt-4 text-center">
                    <a href="search_form.php" class="btn btn-primary">
                        <i class="bi bi-search"></i> New Search
                    </a>
                    <a href="admin_menu.php" class="btn btn-secondary">
                        <i class="bi bi-house"></i> Back to Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>