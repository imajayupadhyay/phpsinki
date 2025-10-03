<?php
// Include database configuration
require_once 'config/database.php';
require_once 'config/email.php';
require_once 'config/geolocation.php';

// Get database connection
$conn = getDBConnection();

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data and sanitize
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $company = mysqli_real_escape_string($conn, $_POST['company']);
    $services = mysqli_real_escape_string($conn, $_POST['services']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    // Get IP address and user agent
    $ip_address = $_SERVER['REMOTE_ADDR'] ?? '';
    if (isset($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ip_address = $_SERVER['HTTP_X_FORWARDED_FOR'];
    }
    $ip_address = mysqli_real_escape_string($conn, $ip_address);
    $user_agent = mysqli_real_escape_string($conn, $_SERVER['HTTP_USER_AGENT'] ?? '');

    // Get location automatically based on IP
    $geoService = new GeolocationService();
    $location = $geoService->getLocationWithFallback($ip_address);
    $country = mysqli_real_escape_string($conn, $location['country']);
    $city = mysqli_real_escape_string($conn, $location['city']);

    // Validate required fields (country and city are auto-detected)
    if (empty($name) || empty($email) || empty($phone) || empty($company) || empty($services) || empty($message)) {
        echo "<script>alert('All fields are required!'); window.history.back();</script>";
        exit();
    }

    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Invalid email format!'); window.history.back();</script>";
        exit();
    }

    // Insert data into database
    $sql = "INSERT INTO contacts (name, email, phone, company, services, country, city, message, ip_address, user_agent)
            VALUES ('$name', '$email', '$phone', '$company', '$services', '$country', '$city', '$message', '$ip_address', '$user_agent')";

    if ($conn->query($sql) === TRUE) {
        // Send email notification
        $emailService = new EmailService();
        $formData = [
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'company' => $company,
            'services' => $services,
            'country' => $country,
            'city' => $city,
            'message' => $message,
            'ip_address' => $ip_address,
            'user_agent' => $user_agent
        ];

        $emailResult = $emailService->sendContactFormEmail($formData);

        // Log email result (for debugging)
        error_log("Email sending attempt - Success: " . ($emailResult['success'] ? 'YES' : 'NO') .
                  ", HTTP Code: " . $emailResult['http_code'] .
                  ", Response: " . $emailResult['response']);

        if (!$emailResult['success']) {
            error_log("Failed to send email: " . $emailResult['response']);
        }

        // Redirect to thank you page (regardless of email success to not block user flow)
        header("Location: thank-you.php");
        exit();
    } else {
        echo "<script>alert('Error: " . $conn->error . "'); window.history.back();</script>";
    }
}

$conn->close();
?>