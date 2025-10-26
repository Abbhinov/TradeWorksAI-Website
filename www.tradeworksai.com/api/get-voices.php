<?php
/**
 * Backend Proxy for ElevenLabs API
 * This file securely handles the ElevenLabs API key and fetches voices
 * 
 * SECURITY: Store your ElevenLabs API key in environment variables or a secure config file
 * NEVER commit API keys to version control
 */

// Set headers for CORS and JSON response
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Get API key from environment variable or use hardcoded key for local testing
// IMPORTANT: For production, use environment variables instead of hardcoded keys
$apiKey = getenv('ELEVENLABS_API_KEY') ?: 'sk_4bd6ce0705df15eda4ee7ea765f9590ddd8b80f3608e0bdd';

try {
    // ElevenLabs API endpoint
    $url = 'https://api.elevenlabs.io/v1/voices';
    
    // Initialize cURL
    $ch = curl_init($url);
    
    // Set cURL options
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
            'xi-api-key: ' . $apiKey
        ],
        CURLOPT_TIMEOUT => 10,
        CURLOPT_CUSTOMREQUEST => 'GET'
    ]);
    
    // Execute request
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    
    // Check for cURL errors
    if (curl_errno($ch)) {
        throw new Exception('cURL error: ' . curl_error($ch));
    }
    
    curl_close($ch);
    
    // Check HTTP status code
    if ($httpCode !== 200) {
        throw new Exception("API returned status code: $httpCode");
    }
    
    // Decode JSON response
    $data = json_decode($response, true);
    
    if (!$data || !isset($data['voices'])) {
        throw new Exception('Invalid response from API');
    }
    
    // Format response
    $voices = array_map(function($voice) {
        return [
            'name' => $voice['name'] ?? '',
            'voiceId' => $voice['voice_id'] ?? '',
            'previewUrl' => $voice['preview_url'] ?? ''
        ];
    }, $data['voices']);
    
    // Return voices
    echo json_encode([
        'voices' => $voices,
        'count' => count($voices)
    ]);
    
} catch (Exception $e) {
    // Log error (in production, log to a file or error tracking service)
    error_log("ElevenLabs API Error: " . $e->getMessage());
    
    // Return error response
    http_response_code(500);
    echo json_encode([
        'error' => 'Failed to fetch voices: ' . $e->getMessage(),
        'voices' => []
    ]);
}
?>
