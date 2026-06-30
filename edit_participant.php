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
    <title>Update participants score</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>

<body class="d-flex align-items-center min-vh-100 py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6 animate-fade-up">

                <div class="mb-4">
                    <a href="view_participants_edit_delete.php" class="btn btn-funky-secondary btn-sm">
                        <i class="fa-solid fa-arrow-left me-2"></i>Back to participants
                    </a>
                </div>

                <div class="funky-card edit-page-wrapper">
                    <h2 class="h4 text-white mb-4 telemetry-card-title">
                        <i class="fa-solid fa-user-gear me-2 text-info"></i>Update Rider Telemetry
                    </h2>

                    <?php
                    include 'dbconnect.php';

                    try {
                        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

                            $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
                            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                            $id = $_POST['id'];
                            $power_output = $_POST['power_output'];
                            $distance = $_POST['distance_travelled'];

                            if (empty($power_output) || empty($distance)) {
                                echo "<p>Power output and distance cannot be empty.</p>";
                                echo "<a href='view_participants_edit_delete.php'>Back to participants</a>";
                            } else {
                                $stmt = $conn->prepare(
                                    "UPDATE participant
                    SET power_output = :power_output,
                    distance = :distance
                    WHERE id = :id"
                                );
                                $stmt->bindParam(':power_output', $power_output);
                                $stmt->bindParam(':distance', $distance);
                                $stmt->bindParam(':id', $id);
                                $stmt->execute();

                                echo "<p>Participant updated successfully.</p>";
                                echo "<a href='view_participants_edit_delete.php'>Back to participants</a>";
                            }

                        } else {

                            $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
                            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                            $id = $_GET['id'];

                            $stmt = $conn->prepare("SELECT * FROM participant WHERE id = :id");
                            $stmt->bindParam(':id', $id);
                            $stmt->execute();

                            $row = $stmt->fetch(PDO::FETCH_ASSOC);

                            include "edit_participant_form.php";
                        }

                    } catch (PDOException $e) {
                        echo $e->getMessage();
                    }
                    ?>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>