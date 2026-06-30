<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
     header('Location: admin_login.html');
exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Admin menu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>


<body class="d-flex align-items-center min-vh-100 py-5">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6 animate-fade-up">
                
                <div class="funky-card">
                    
                    <div class="text-center mb-4">
                        <div class="mb-2">
                            <i class="fa-solid fa-gauge-high fa-3x text-info"></i>
                        </div>
                        <h1 class="h3 text-white fw-bold">Cit-E Cycling <span style="color: #ccff00;">Web Portal</span></h1>
                        
                        <div class="text-white-50 small bg-white bg-opacity-5 d-inline-block px-3 py-1 rounded-pill mt-2 border border-white border-opacity-10">
                            <?php
                            echo "<p class='mb-0'>Welcome, " . htmlspecialchars($_SESSION['username']) . "</p>";
                            ?>
                        </div>
                    </div>
                    
                    <ul class="list-group funky-list-group">
                        <li class="list-group-item">
                            <a href="search_form.php">
                                <span><i class="fa-solid fa-magnifying-glass me-3 text-info"></i>Search for clubs or participants</span>
                                <i class="fa-solid fa-chevron-right text-muted small"></i>
                            </a>
                        </li>
                        <li class="list-group-item">
                            <a href="view_participants_edit_delete.php">
                                <span><i class="fa-solid fa-user-gear me-3 text-danger"></i>View all participants to either edit or delete</span>
                                <i class="fa-solid fa-chevron-right text-muted small"></i>
                            </a>
                        </li>
                        <li class="list-group-item">
                            <a href="view_interest.php">
                                <span><i class="fa-solid fa-envelope-open-text me-3" style="color: #ccff00;"></i>View registered interest</span>
                                <i class="fa-solid fa-chevron-right text-muted small"></i>
                            </a>
                        </li>
                        
                        <li class="list-group-item pt-4 border-0 bg-transparent">
                            <a href="login.php?action=logout" class="btn btn-funky-secondary w-100 justify-content-center py-2.5 text-uppercase tracking-wider fw-semibold small">
                                <i class="fa-solid fa-right-from-bracket me-2"></i>Logout System
                            </a>
                        </li>
                    </ul> 
                    
                </div>
                
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>