<?php
 
 declare(strict_types=1);
 
 header('Content-Type: application/json');
 
 $action = $_GET['action'] ?? 'ping';
 
 if ($action === 'ping') {
     echo json_encode(['status' => 'ok']);
     exit;
 }
 
 if ($action === 'payload') {
     $provider = $_GET['provider'] ?? 'stripe';
     echo json_encode(buildPayload($provider), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
     exit;
 }
 
 if ($action === 'send') {
     $provider = $_GET['provider'] ?? 'stripe';
     $targetUrl = rtrim(getenv('TARGET_URL') ?: 'http://nginx:8080/api/webhooks/', '/') . '/' . $provider;
     $payload = json_encode(buildPayload($provider), JSON_UNESCAPED_SLASHES);
 
     if ($payload === false) {
         http_response_code(500);
         echo json_encode(['status' => 'error', 'message' => 'Failed to encode payload']);
         exit;
     }
 
     $headers = [
         'Content-Type: application/json',
     ];
 
     if ($provider === 'stripe') {
         $secret = getenv('STRIPE_WEBHOOK_SECRET') ?: 'whsec_test_secret';
         $timestamp = time();
         $signature = hash_hmac('sha256', $timestamp . '.' . $payload, $secret);
         $headers[] = 'Stripe-Signature: t=' . $timestamp . ',v1=' . $signature;
     }
 
     if ($provider === 'yookassa') {
         $secret = getenv('YOOKASSA_SECRET_KEY') ?: 'test_secret';
         $headers[] = 'Authorization: Basic ' . base64_encode(':' . $secret);
     }
 
     $result = sendWebhook($targetUrl, $payload, $headers);
 
     echo json_encode([
         'status' => 'sent',
         'target' => $targetUrl,
         'provider' => $provider,
         'request_headers' => $headers,
         'response' => $result,
     ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
     exit;
 }
 
 http_response_code(404);
 echo json_encode(['status' => 'error', 'message' => 'Not found']);
 
 function buildPayload(string $provider): array
 {
     if ($provider === 'yookassa') {
         return [
             'type' => 'notification',
             'event' => 'payment.succeeded',
             'object' => [
                 'id' => '2b9f0d2a-000f-5000-a000-1f9b2d3c4e5f',
                 'status' => 'succeeded',
                 'paid' => true,
                 'amount' => [
                     'value' => '1990.00',
                     'currency' => 'RUB',
                 ],
                 'created_at' => gmdate('c'),
             ],
         ];
     }
 
     return [
         'id' => 'evt_test_' . substr(md5((string) microtime(true)), 0, 12),
         'type' => 'payment_intent.succeeded',
         'created' => time(),
         'data' => [
             'object' => [
                 'id' => 'pi_test_123456',
                 'amount' => 199000,
                 'currency' => 'rub',
                 'status' => 'succeeded',
             ],
         ],
     ];
 }
 
 function sendWebhook(string $url, string $payload, array $headers): array
 {
     $context = stream_context_create([
         'http' => [
             'method' => 'POST',
             'header' => implode("\r\n", $headers),
             'content' => $payload,
             'ignore_errors' => true,
             'timeout' => 10,
         ],
     ]);
 
     $responseBody = @file_get_contents($url, false, $context);
     $responseHeaders = $http_response_header ?? [];
 
     return [
         'headers' => $responseHeaders,
         'body' => $responseBody,
     ];
 }
