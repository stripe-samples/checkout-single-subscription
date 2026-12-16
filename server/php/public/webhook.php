<?php

require_once __DIR__ . '/../vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->safeLoad();
$webhookSecret = $_ENV['STRIPE_WEBHOOK_SECRET'] ?? '';
if ($webhookSecret === '') {
	http_response_code(500);
	exit;
}

try {
	// Make sure the event is coming from Stripe by checking the signature header
	$event = \Stripe\Webhook::constructEvent(
		file_get_contents('php://input'),
		$_SERVER['HTTP_STRIPE_SIGNATURE'] ?? '',
		$webhookSecret
	);
}
catch (Exception $e) {
	http_response_code(403);
	echo json_encode([ 'error' => $e->getMessage() ]);
	exit;
}

$details = '';

$type = $event['type'];
$object = $event['data']['object'];

if($type == 'checkout.session.completed') {
  error_log('🔔  Checkout Session was completed!');
} else {
	error_log('🔔  Other webhook received! ' . $type);
}

$output = [
	'status' => 'success'
];

echo json_encode($output, JSON_PRETTY_PRINT);
