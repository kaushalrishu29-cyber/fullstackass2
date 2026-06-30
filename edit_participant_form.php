<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Update participant scores</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body class="d-flex align-items-center min-vh-100 py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6 animate-fade-up">
                
                <div class="funky-card">
                    <h2 class="h4 text-white mb-4 border-bottom border-secondary pb-3">
                        <i class="fa-solid fa-sliders me-2 text-info"></i>Telemetry Adjustment
                    </h2>
                    
                    <form action="edit_participant.php" method="POST" class="telemetry-form">
                        
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label text-white-50 small text-uppercase fw-bold">Particpant Firstname</label>
                                <input type="text" name="firstname" class="form-control" disabled value="<?php echo $row['firstname']; ?>">
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label text-white-50 small text-uppercase fw-bold">Particpant Surname</label>
                                <input type="text" name="surname" class="form-control" disabled value="<?php echo $row['surname']; ?>">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-white-50 small text-uppercase fw-bold">Power output in watts</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa-solid fa-bolt"></i></span>
                                <input type="text" name="power_output" class="form-control" value="<?php echo $row['power_output']; ?>">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label text-white-50 small text-uppercase fw-bold">Distance in KM</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa-solid fa-route"></i></span>
                                <input type="text" name="distance_travelled" class="form-control" value="<?php echo $row['distance']; ?>">
                            </div>
                        </div>

                        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                        
                        <div class="d-grid mt-4 pt-2">
                            <input type="submit" class="btn btn-funky-primary text-uppercase fw-bold letter-spacing-1" value="Update this rider">
                        </div>
                        
                    </form>
                </div>
                
            </div>
        </div>
    </div>
</body>
</html>