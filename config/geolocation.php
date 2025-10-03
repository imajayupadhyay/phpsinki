<?php

class GeolocationService {

    /**
     * Get location information based on IP address
     * Uses ipapi.co (free service with 1000 requests/day)
     */
    public function getLocationByIP($ip_address) {
        // Default values
        $location = [
            'country' => 'Unknown',
            'city' => 'Unknown',
            'region' => 'Unknown',
            'country_code' => 'XX'
        ];

        // Skip localhost/private IPs
        if ($this->isPrivateIP($ip_address)) {
            $location['country'] = 'Local/Private';
            $location['city'] = 'Local/Private';
            return $location;
        }

        try {
            // Use ipapi.co free service
            $url = "http://ipapi.co/" . $ip_address . "/json/";

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 5);
            curl_setopt($ch, CURLOPT_USERAGENT, 'Sinki.ai Contact Form');

            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($httpCode == 200 && $response) {
                $data = json_decode($response, true);

                if ($data && !isset($data['error'])) {
                    $location['country'] = $data['country_name'] ?? 'Unknown';
                    $location['city'] = $data['city'] ?? 'Unknown';
                    $location['region'] = $data['region'] ?? 'Unknown';
                    $location['country_code'] = $data['country_code'] ?? 'XX';
                }
            }

        } catch (Exception $e) {
            // Log error but don't fail the form submission
            error_log("Geolocation API error: " . $e->getMessage());
        }

        return $location;
    }

    /**
     * Alternative method using ip-api.com (also free)
     */
    public function getLocationByIPAlternative($ip_address) {
        $location = [
            'country' => 'Unknown',
            'city' => 'Unknown',
            'region' => 'Unknown',
            'country_code' => 'XX'
        ];

        if ($this->isPrivateIP($ip_address)) {
            $location['country'] = 'Local/Private';
            $location['city'] = 'Local/Private';
            return $location;
        }

        try {
            // Use ip-api.com free service
            $url = "http://ip-api.com/json/" . $ip_address . "?fields=status,country,countryCode,region,city";

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 5);
            curl_setopt($ch, CURLOPT_USERAGENT, 'Sinki.ai Contact Form');

            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($httpCode == 200 && $response) {
                $data = json_decode($response, true);

                if ($data && $data['status'] === 'success') {
                    $location['country'] = $data['country'] ?? 'Unknown';
                    $location['city'] = $data['city'] ?? 'Unknown';
                    $location['region'] = $data['region'] ?? 'Unknown';
                    $location['country_code'] = $data['countryCode'] ?? 'XX';
                }
            }

        } catch (Exception $e) {
            error_log("Alternative geolocation API error: " . $e->getMessage());
        }

        return $location;
    }

    /**
     * Get location with fallback to alternative service
     */
    public function getLocationWithFallback($ip_address) {
        // Try primary service first
        $location = $this->getLocationByIP($ip_address);

        // If primary fails, try alternative
        if ($location['country'] === 'Unknown') {
            $location = $this->getLocationByIPAlternative($ip_address);
        }

        return $location;
    }

    /**
     * Check if IP address is private/local
     */
    private function isPrivateIP($ip) {
        if (empty($ip) || $ip === '127.0.0.1' || $ip === '::1' || $ip === 'localhost') {
            return true;
        }

        // Check for private IP ranges
        $private_ranges = [
            '10.0.0.0/8',
            '172.16.0.0/12',
            '192.168.0.0/16',
            '127.0.0.0/8'
        ];

        foreach ($private_ranges as $range) {
            if ($this->ipInRange($ip, $range)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Check if IP is in given range
     */
    private function ipInRange($ip, $range) {
        if (strpos($range, '/') === false) {
            return $ip === $range;
        }

        list($subnet, $bits) = explode('/', $range);
        $ip = ip2long($ip);
        $subnet = ip2long($subnet);
        $mask = -1 << (32 - $bits);
        $subnet &= $mask;

        return ($ip & $mask) === $subnet;
    }
}
?>