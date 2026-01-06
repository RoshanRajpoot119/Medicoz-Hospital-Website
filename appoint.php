<?php
include "db.php";
$success = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name   = $_POST['name'];
    $email  = $_POST['email'];
    $phone  = $_POST['phone'];
    $doctor = $_POST['doctor'];
    $date   = $_POST['date'];
    $time   = $_POST['time'];
    $problem= $_POST['problem'];

    $sql = "INSERT INTO appointments 
            (patient_name, email, phone, doctor, appointment_date, appointment_time, problem)
            VALUES 
            ('$name', '$email', '$phone', '$doctor', '$date', '$time', '$problem')";

    if (mysqli_query($conn, $sql)) {
        $success = true;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Book Appointment | Medicoz</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <link rel="stylesheet" href="style.css">

    <?php if ($success): ?>
        <meta http-equiv="refresh" content="3;url=start.php">
    <?php endif; ?>
</head>
<body>

<nav class="navbar navbar-dark bg-dark px-4">
    <a class="navbar-brand fw-bold" href="start.php">
    <img src="logo2.png" width="30" height="30" class="me-2">Medicoz</a>
</nav>

<section class="appointment-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">

                <div class="appointment-card">

                    <?php if ($success): ?>

                        <div class="alert alert-success text-center">
                            <h4><i class="fa-solid fa-circle-check"></i> Appointment Confirmed</h4>
                            <p>Your appointment has been saved successfully.<br>
                               Redirecting to home page...</p>
                        </div>

                    <?php else: ?>

                        <h2 class="text-center mb-4">
                            Book <span class="appoint">Doctor Appointment</span>
                        </h2>

                        <form method="POST">

                            <div class="mb-3">
                                <label class="form-label">Patient Name</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Phone</label>
                                <input type="text" name="phone" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Select Doctor</label>
                                <select name="doctor" class="form-select" required>
                                    <option value="">Choose Doctor</option>
                                    <option>Dr. Ahmed – Cardiologist</option>
                                    <option>Dr. Sarah – Dermatologist</option>
                                    <option>Dr. Sameer – Neurologist</option>
                                    <option>Dr. Kiran – Gynacoligist</option>
                                    <option>Dr. Mobeen – Dentist</option>
                                    <option>Dr. Taimooor – Orthopedist</option>
                                    <option>Dr. Khattak – psychiatrist</option>
                                </select>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Date</label>
                                    <input type="date" name="date" class="form-control" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Time</label>
                                    <input type="time" name="time" class="form-control" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Problem</label>
                                <textarea name="problem" class="form-control" rows="3"></textarea>
                            </div>

                            <div class="text-center">
                                <button class="btn btn-primary px-5">
                                    <i class="fa-solid fa-calendar-check me-2"></i>
                                    Book Appointment
                                </button>
                            </div>

                        </form>

                    <?php endif; ?>

                </div>

            </div>
        </div>
    </div>
</section>

</body>
</html>
