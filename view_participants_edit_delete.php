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
    <title>View participants</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>

<body class="d-flex flex-column min-vh-100 py-5">
    <div class="container-fluid px-md-5">
        <div class="row justify-content-center">
            <div class="col-12 animate-fade-up">

                <div class="mb-4">
                    <a href="admin_menu.php" class="btn btn-funky-secondary btn-sm">
                        <i class="fa-solid fa-arrow-left me-2"></i>Back to menu
                    </a>
                </div>

                <div class="funky-card">
                    <div class="d-flex align-items-center mb-4 flex-wrap gap-3">
                        <div class="p-2 rounded bg-info bg-opacity-10 text-info">
                            <i class="fa-solid fa-users-gear fa-2x"></i>
                        </div>
                        <div>
                            <h1 class="h3 text-white mb-1">View all of the participants for edit or delete</h1>
                            <p class="text-white-50 small mb-0">Administrative Dashboard & System Telemetry Roster</p>
                        </div>
                    </div>

                    <div class="table-responsive participants-management-container">
                        <?php
                        include 'dbconnect.php';

                        try {
                            $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
                            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                            $stmt = $conn->query("SELECT * FROM participant ORDER BY surname ASC");
                            $participants = $stmt->fetchAll(PDO::FETCH_ASSOC);

                            echo "<table border='1'>";
                            echo "<tr>
                <th>ID</th>
                <th>Firstname</th>
                <th>Surname</th>
                <th>Email</th>
                <th>Power Output</th>
                <th>Distance</th>
                <th>Actions</th>
            </tr>";

                            foreach ($participants as $p) {
                                echo "<tr>";
                                echo "<td>" . $p['id'] . "</td>";
                                echo "<td>" . $p['firstname'] . "</td>";
                                echo "<td>" . $p['surname'] . "</td>";
                                echo "<td>" . $p['email'] . "</td>";
                                echo "<td>" . $p['power_output'] . "</td>";
                                echo "<td>" . $p['distance'] . "</td>";
                                echo "<td>
                    <a href='edit_participant.php?id=" . $p['id'] . "'>Edit</a> |
                    <a href='delete.php?id=" . $p['id'] . "'>Delete</a>
                </td>";
                                echo "</tr>";
                            }

                            echo "</table>";

                        } catch (PDOException $e) {
                            echo $e->getMessage();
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