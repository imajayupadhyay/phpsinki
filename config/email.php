<?php

class EmailService {
    private $apiKey;
    private $fromEmail;
    private $toEmail;

    public function __construct() {
        // Load environment variables
        $this->loadEnv();

        $this->apiKey = $_ENV['SENDGRID_API_KEY'] ?? '';
        $this->fromEmail = $_ENV['FROM_EMAIL'] ?? 'noreply@sinki.ai';
        $this->toEmail = $_ENV['TO_EMAIL'] ?? 'ajay.upadhyay@jellyfishtechnologies.com';
    }

    private function loadEnv() {
        $envFile = __DIR__ . '/../.env';
        if (!file_exists($envFile)) {
            return;
        }

        $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            if (strpos(trim($line), '#') === 0) {
                continue;
            }

            list($name, $value) = explode('=', $line, 2);
            $name = trim($name);
            $value = trim($value);

            // Remove quotes if present
            if ((substr($value, 0, 1) === '"' && substr($value, -1) === '"') ||
                (substr($value, 0, 1) === "'" && substr($value, -1) === "'")) {
                $value = substr($value, 1, -1);
            }

            if (!array_key_exists($name, $_ENV)) {
                $_ENV[$name] = $value;
            }
        }
    }

    public function sendContactFormEmail($formData) {
        $subject = "Sinki | Contact Form Submission From " . $formData['email'];

        $htmlContent = $this->buildEmailTemplate($formData);

        $data = [
            'personalizations' => [
                [
                    'to' => [
                        [
                            'email' => $this->toEmail
                        ]
                    ],
                    'subject' => $subject
                ]
            ],
            'from' => [
                'email' => $this->fromEmail,
                'name' => 'Sinki.ai Website'
            ],
            'content' => [
                [
                    'type' => 'text/html',
                    'value' => $htmlContent
                ]
            ]
        ];

        return $this->sendEmail($data);
    }

    private function buildEmailTemplate($formData) {
        $html = '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <title>Contact Form Submission</title>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background-color: #FF3621; color: white; padding: 20px; text-align: center; border-radius: 8px 8px 0 0; }
                .content { background-color: #f9f9f9; padding: 20px; border-radius: 0 0 8px 8px; }
                .field { margin-bottom: 15px; }
                .field-label { font-weight: bold; color: #FF3621; }
                .field-value { background-color: white; padding: 10px; border-radius: 4px; border-left: 4px solid #FF3621; }
                .footer { text-align: center; margin-top: 20px; font-size: 12px; color: #666; }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="header">
                    <h1>New Contact Form Submission</h1>
                    <p>Sinki.ai Website</p>
                </div>
                <div class="content">
                    <div class="field">
                        <div class="field-label">Name:</div>
                        <div class="field-value">' . htmlspecialchars($formData['name']) . '</div>
                    </div>

                    <div class="field">
                        <div class="field-label">Email:</div>
                        <div class="field-value">' . htmlspecialchars($formData['email']) . '</div>
                    </div>

                    <div class="field">
                        <div class="field-label">Phone:</div>
                        <div class="field-value">' . htmlspecialchars($formData['phone']) . '</div>
                    </div>

                    <div class="field">
                        <div class="field-label">Company:</div>
                        <div class="field-value">' . htmlspecialchars($formData['company']) . '</div>
                    </div>

                    <div class="field">
                        <div class="field-label">Services Interested In:</div>
                        <div class="field-value">' . htmlspecialchars($formData['services']) . '</div>
                    </div>

                    <div class="field">
                        <div class="field-label">Country:</div>
                        <div class="field-value">' . htmlspecialchars($formData['country']) . '</div>
                    </div>

                    <div class="field">
                        <div class="field-label">City:</div>
                        <div class="field-value">' . htmlspecialchars($formData['city']) . '</div>
                    </div>

                    <div class="field">
                        <div class="field-label">Message:</div>
                        <div class="field-value">' . nl2br(htmlspecialchars($formData['message'])) . '</div>
                    </div>

                    <div class="field">
                        <div class="field-label">IP Address:</div>
                        <div class="field-value">' . htmlspecialchars($formData['ip_address']) . '</div>
                    </div>

                    <div class="field">
                        <div class="field-label">User Agent:</div>
                        <div class="field-value">' . htmlspecialchars($formData['user_agent']) . '</div>
                    </div>
                </div>
                <div class="footer">
                    <p>This email was sent from the Sinki.ai website contact form.</p>
                    <p>Submitted on: ' . date('Y-m-d H:i:s') . '</p>
                </div>
            </div>
        </body>
        </html>';

        return $html;
    }

    private function sendEmail($data) {
        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, 'https://api.sendgrid.com/v3/mail/send');
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $this->apiKey,
            'Content-Type: application/json'
        ]);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        return [
            'success' => $httpCode >= 200 && $httpCode < 300,
            'http_code' => $httpCode,
            'response' => $response
        ];
    }
}
?>