<?php
session_start();

if (isset($_GET['action']) && $_GET['action'] == 'logout') {
    session_destroy();
    header('Location: index.html');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>

<body class="d-flex align-items-center min-vh-100 py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6 animate-fade-up">
                
                <div class="funky-card text-center text-white">
                    <i class="fa-solid fa-shield-halved fa-3x text-info mb-3"></i>
                    <h2 class="h4 mb-4">Authentication Status</h2>
                    
                    <div class="fs-5 text-white-50 form-links">
                        <?php
                        include 'dbconnect.php';

                        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

                            try {
                                $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
                                $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                                $inputUsername = $_POST['username'];
                                $inputPassword = $_POST['password'];

                                $stmt = $conn->prepare(
                                    "SELECT * FROM user
                                    WHERE username = :username
                                    AND password = :password
                                    LIMIT 1"
                                );
                                $stmt->bindParam(':username', $inputUsername);
                                $stmt->bindParam(':password', $inputPassword);
                                $stmt->execute();

                                $user = $stmt->fetch(PDO::FETCH_ASSOC);

                                if ($user) {
                                    $_SESSION['loggedin'] = true;
                                    $_SESSION['username'] = $user['username'];
                                    header('Location: admin_menu.php');
                                    exit;
                                } else {
                                    echo "<p>Invalid username or password. Please try again.</p>";
                                    echo "<a href='admin_login.html' class='btn btn-funky-secondary mt-3'>Go back</a>";
                                }

                            } catch (PDOException $e) {
                                echo $e->getMessage();
                            }

                        } else {
                            echo "<p>You're here by mistake</p>";
                            echo "<a href='admin_login.html' class='btn btn-funky-secondary mt-3'>Go to login</a>";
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