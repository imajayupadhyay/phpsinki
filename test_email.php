<?php
// Test script to debug email sending
require_once 'config/email.php';
require_once 'config/geolocation.php';

echo "<h2>SendGrid Email Test</h2>";

// Get location automatically like the real form
$geoService = new GeolocationService();
$testIP = '8.8.8.8'; // Google DNS for testing
$location = $geoService->getLocationWithFallback($testIP);

// Test form data
$testFormData = [
    'name' => 'Test User',
    'email' => 'test@example.com',
    'phone' => '+1234567890',
    'company' => 'Test Company',
    'services' => 'databricks-implementation',
    'country' => $location['country'],
    'city' => $location['city'],
    'message' => 'This is a test message to check if SendGrid email is working properly with automatic geolocation.',
    'ip_address' => $testIP,
    'user_agent' => 'Mozilla/5.0 (Test Browser - Automated)'
];

echo "<h3>Test Data:</h3>";
echo "<pre>" . print_r($testFormData, true) . "</pre>";

echo "<h3>Environment Variables:</h3>";
echo "SENDGRID_API_KEY: " . (isset($_ENV['SENDGRID_API_KEY']) ? 'Set (' . substr($_ENV['SENDGRID_API_KEY'], 0, 10) . '...)' : 'Not Set') . "<br>";
echo "FROM_EMAIL: " . ($_ENV['FROM_EMAIL'] ?? 'Not Set') . "<br>";
echo "TO_EMAIL: " . ($_ENV['TO_EMAIL'] ?? 'Not Set') . "<br>";

echo "<h3>Sending Test Email...</h3>";

try {
    $emailService = new EmailService();
    $result = $emailService->sendContactFormEmail($testFormData);

    echo "<h3>Email Result:</h3>";
    echo "Success: " . ($result['success'] ? 'YES' : 'NO') . "<br>";
    echo "HTTP Code: " . $result['http_code'] . "<br>";
    echo "Response: " . $result['response'] . "<br>";

    if (!$result['success']) {
        echo "<h3>Error Details:</h3>";
        echo "<pre>" . htmlspecialchars($result['response']) . "</pre>";
    }

} catch (Exception $e) {
    echo "<h3>Exception:</h3>";
    echo "<pre>" . htmlspecialchars($e->getMessage()) . "</pre>";
}

echo "<h3>PHP Error Log:</h3>";
$errorLog = error_get_last();
if ($errorLog) {
    echo "<pre>" . print_r($errorLog, true) . "</pre>";
} else {
    echo "No recent PHP errors found.";
}
?>