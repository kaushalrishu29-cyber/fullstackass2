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
    <title>Search for participants or clubs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>

<body class="d-flex align-items-center min-vh-100 py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6 animate-fade-up">
                
                <div class="mb-4">
                    <a href="admin_menu.php" class="btn btn-funky-secondary btn-sm">
                        <i class="fa-solid fa-arrow-left me-2"></i>Back to menu
                    </a>
                </div>
                
                <div class="funky-card">
                    <div class="text-center mb-4">
                        <i class="fa-solid fa-magnifying-glass fa-3x text-info mb-3"></i>
                        <h1 class="h3 text-white">Search Database</h1>
                        <p class="text-white-50 small">Find specific participants or locate cycling clubs.</p>
                    </div>

                    <div class="p-3 rounded mb-4" style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.05);">
                        <h2 class="h6 text-info mb-3"><i class="fa-solid fa-user me-2"></i>Search for an individual participant</h2>
                        <form action="search_result.php" method="POST">
                            <div class="mb-3">
                                <label class="form-label text-white-50 small fw-semibold">Participant firstname or surname</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-transparent border-end-0 text-white-50" style="border: 2px solid rgba(255,255,255,0.15); border-radius: 12px 0 0 12px;">
                                        <i class="fa-solid fa-font"></i>
                                    </span>
                                    <input type="text" name="firstname" class="form-control border-start-0" style="border-radius: 0 12px 12px 0;" placeholder="Enter name..." required>
                                </div>
                            </div>
                            <input type="hidden" name="participant" value="1">
                            <button type="submit" class="btn btn-funky-primary w-100 py-2">
                                Search Participant
                            </button>
                        </form>
                    </div>

                    <div class="d-flex align-items-center mb-4">
                        <div class="flex-grow-1 border-bottom" style="border-color: rgba(255,255,255,0.1) !important;"></div>
                        <span class="px-3 text-white-50 small text-uppercase">OR</span>
                        <div class="flex-grow-1 border-bottom" style="border-color: rgba(255,255,255,0.1) !important;"></div>
                    </div>

                    <div class="p-3 rounded" style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.05);">
                        <h2 class="h6" style="color: #ccff00; margin-bottom: 1rem;"><i class="fa-solid fa-users me-2"></i>Search for a club / team</h2>
                        <form action="search_result.php" method="POST">
                            <div class="mb-3">
                                <label class="form-label text-white-50 small fw-semibold">Club name</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-transparent border-end-0 text-white-50" style="border: 2px solid rgba(255,255,255,0.15); border-radius: 12px 0 0 12px;">
                                        <i class="fa-solid fa-shield"></i>
                                    </span>
                                    <input type="text" name="club" class="form-control border-start-0" style="border-radius: 0 12px 12px 0;" placeholder="Enter club name..." required>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-funky-primary w-100 py-2" style="background: linear-gradient(135deg, #a4cc00 0%, #7a9900 100%);">
                                Search Club
                            </button>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>