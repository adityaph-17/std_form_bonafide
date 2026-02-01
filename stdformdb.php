<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (isset($_POST["stdform"])) {

    // Database connection
    $servername = "localhost";
    $username = "root";
    $password = "";
    $db = "std_form_bonafide";

    $conn = mysqli_connect($servername, $username, $password, $db);

    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    // Sanitize inputs
    $name = htmlspecialchars($_POST['name']);
    $dob = htmlspecialchars($_POST['dob']);
    $gender = htmlspecialchars($_POST['gender']);
    $your_no = htmlspecialchars($_POST['your_no']);
    $email = htmlspecialchars($_POST['email']);
    $address = htmlspecialchars($_POST['address']);
    $course = htmlspecialchars($_POST['course']);
    $admission_year = htmlspecialchars($_POST['admission_year']);
    $current_year = htmlspecialchars($_POST['current_year']);

    // Insert query
    $sql = "INSERT INTO stdform 
    (name, dob, gender, contactno, email, address, course, admissionyear, currentyear)
    VALUES 
    ('$name', '$dob', '$gender', '$your_no', '$email', '$address', '$course', '$admission_year', '$current_year')";

    if (mysqli_query($conn, $sql)) {
        // Get the auto-generated srno
        $srno = mysqli_insert_id($conn);
        // Show alert and redirect
        echo "<script>
                alert('✅ STUDENT FORM SUBMITTED SUCCESSFULLY.\\nYour Enrollment Number: $srno');
                window.location.href = 'dashboard.php';
              </script>";
    } else {
        echo "<script>
                alert('❌ ERROR: " . mysqli_error($conn) . "');
                window.history.back();
              </script>";
    }

    mysqli_close($conn);
}
?>