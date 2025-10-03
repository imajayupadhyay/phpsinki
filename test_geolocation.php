<?php
require_once 'config/geolocation.php';

echo "<h2>Geolocation Test</h2>";

// Get current IP
$ip_address = $_SERVER['REMOTE_ADDR'] ?? '';
if (isset($_SERVER['HTTP_X_FORWARDED_FOR'])) {
    $ip_address = $_SERVER['HTTP_X_FORWARDED_FOR'];
}

echo "<h3>Current IP Address: " . htmlspecialchars($ip_address) . "</h3>";

$geoService = new GeolocationService();

// Test with current IP
echo "<h3>Location Detection for Current IP:</h3>";
$location = $geoService->getLocationWithFallback($ip_address);
echo "<strong>Country:</strong> " . htmlspecialchars($location['country']) . "<br>";
echo "<strong>City:</strong> " . htmlspecialchars($location['city']) . "<br>";
echo "<strong>Region:</strong> " . htmlspecialchars($location['region']) . "<br>";
echo "<strong>Country Code:</strong> " . htmlspecialchars($location['country_code']) . "<br>";

// Test with a public IP
echo "<h3>Test with Public IP (8.8.8.8 - Google DNS):</h3>";
$testLocation = $geoService->getLocationWithFallback('8.8.8.8');
echo "<strong>Country:</strong> " . htmlspecialchars($testLocation['country']) . "<br>";
echo "<strong>City:</strong> " . htmlspecialchars($testLocation['city']) . "<br>";
echo "<strong>Region:</strong> " . htmlspecialchars($testLocation['region']) . "<br>";
echo "<strong>Country Code:</strong> " . htmlspecialchars($testLocation['country_code']) . "<br>";

// Test with another public IP
echo "<h3>Test with Another Public IP (1.1.1.1 - Cloudflare):</h3>";
$testLocation2 = $geoService->getLocationWithFallback('1.1.1.1');
echo "<strong>Country:</strong> " . htmlspecialchars($testLocation2['country']) . "<br>";
echo "<strong>City:</strong> " . htmlspecialchars($testLocation2['city']) . "<br>";
echo "<strong>Region:</strong> " . htmlspecialchars($testLocation2['region']) . "<br>";
echo "<strong>Country Code:</strong> " . htmlspecialchars($testLocation2['country_code']) . "<br>";

echo "<hr>";
echo "<p><strong>Note:</strong> Local/private IPs will show as 'Local/Private' for both country and city.</p>";
echo "<p><strong>API Info:</strong> Using free geolocation services (ipapi.co and ip-api.com) with fallback.</p>";
?>