<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Register your interest - UK E-Sports League</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="styles.css">
</head>
<body class="bg-dark">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card gaming-card">
                    <div class="card-header bg-primary text-white">
                        <h3 class="mb-0"><i class="bi bi-gift"></i> Merchandise Registration</h3>
                    </div>
                    <div class="card-body p-5">
                        <?php
                        //including connection variables  
                        include 'dbconnect.php';

                        if($_SERVER['REQUEST_METHOD'] == 'POST') {
                            try {
                                $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
                                $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                                
                                // Get form data
                                $firstname = trim($_POST['firstname']);
                                $surname = trim($_POST['surname']);
                                $email = trim($_POST['email']);
                                $terms = isset($_POST['terms']) && $_POST['terms'] == 'yes' ? 1 : 0;
                                
                                // Server-side validation
                                $errors = [];
                                
                                if(empty($firstname)) {
                                    $errors[] = "First name is required";
                                }
                                if(empty($surname)) {
                                    $errors[] = "Surname is required";
                                }
                                if(empty($email)) {
                                    $errors[] = "Email is required";
                                } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                                    $errors[] = "Invalid email format";
                                }
                                if($terms == 0) {
                                    $errors[] = "You must accept the terms and conditions";
                                }
                                
                                if(empty($errors)) {
                                    // Check if email already exists
                                    $checkStmt = $conn->prepare("SELECT email FROM merchandise WHERE email = :email");
                                    $checkStmt->bindParam(':email', $email);
                                    $checkStmt->execute();
                                    
                                    if($checkStmt->rowCount() > 0) {
                                        echo '<div class="alert alert-warning">
                                                <i class="bi bi-exclamation-triangle"></i> This email is already registered for merchandise.
                                              </div>';
                                    } else {
                                        // INSERT QUERY - complete the functionality to allow a user to register for merchandise
                                        $stmt = $conn->prepare("INSERT INTO merchandise (firstname, surname, email, terms) 
                                                              VALUES (:firstname, :surname, :email, :terms)");
                                        $stmt->bindParam(':firstname', $firstname);
                                        $stmt->bindParam(':surname', $surname);
                                        $stmt->bindParam(':email', $email);
                                        $stmt->bindParam(':terms', $terms);
                                        
                                        if($stmt->execute()) {
                                            echo '<div class="alert alert-success">
                                                    <i class="bi bi-check-circle"></i> <strong>Registration Successful!</strong><br>
                                                    Thank you for registering your interest in UK E-Sports League merchandise!
                                                    We\'ll be in touch soon with exclusive offers.
                                                  </div>';
                                            echo '<div class="text-center mt-4">
                                                    <a href="index.html" class="btn btn-primary me-2">
                                                        <i class="bi bi-house"></i> Back to Homepage
                                                    </a>
                                                    <a href="register_form.html" class="btn btn-outline-primary">
                                                        <i class="bi bi-plus-circle"></i> Register Another
                                                    </a>
                                                  </div>';
                                        } else {
                                            echo '<div class="alert alert-danger">
                                                    <i class="bi bi-x-circle"></i> Registration failed. Please try again.
                                                  </div>';
                                        }
                                    }
                                } else {
                                    echo '<div class="alert alert-danger">
                                            <h5><i class="bi bi-exclamation-octagon"></i> Please correct the following errors:</h5>
                                            <ul class="mb-0">';
                                    foreach($errors as $error) {
                                        echo '<li>' . htmlspecialchars($error) . '</li>';
                                    }
                                    echo '</ul></div>';
                                    echo '<a href="register_form.html" class="btn btn-primary">Go Back</a>';
                                }
                            }
                            catch(PDOException $e) {
                                echo '<div class="alert alert-danger">
                                        <i class="bi bi-database-x"></i> Database error: ' . $e->getMessage() . '
                                      </div>';
                            }
                        } else {
                            echo '<div class="alert alert-info">
                                    <i class="bi bi-info-circle"></i> Please use the registration form to submit your details.
                                  </div>';
                            echo '<a href="register_form.html" class="btn btn-primary">Go to Registration Form</a>';
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>