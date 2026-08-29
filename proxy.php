<?php
// CBE & Telebirr Proxy to bypass CORS
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

if (!isset($_GET['id']) || empty($_GET['id'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing transaction ID']);
    exit;
}

$id = $_GET['id'];
$type = isset($_GET['type']) ? $_GET['type'] : 'cbe';

if ($type === 'telebirr') {
    $url = "https://transactioninfo.ethiotelecom.et/receipt/" . urlencode($id);
} else {
    $url = "https://apps.cbe.com.et:100/BranchReceipt/" . urlencode($id) . "&14610167";
}

// Initialize cURL
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 30);
curl_setopt($ch, CURLOPT_TIMEOUT, 60);
curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36');

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$contentType = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
$error = curl_error($ch);




if ($response === false) {
    http_response_code(500);
    echo json_encode(['error' => 'Connection error: ' . $error]);
    exit;
}

if ($httpCode !== 200) {
    http_response_code($httpCode);
    echo json_encode(['error' => 'Server error (Code ' . $httpCode . ')']);
    exit;
}

// Forward the content type and body
header('Content-Type: ' . $contentType);
echo $response;
?>