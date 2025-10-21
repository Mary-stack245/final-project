<?php
require_once __DIR__ . '/../includes/config.php';
session_start();

// Get user info and booking details
$user_id = $_SESSION['user']['user_id'] ?? null;
$phone   = $_POST['phone'] ?? null;   // format: 2547xxxxxxxx
$amount  = $_POST['amount'] ?? null;  // amount to pay
$booking_id = $_POST['booking_id'] ?? null;

if (!$user_id || !$phone || !$amount || !$booking_id) {
    die(json_encode(['status'=>'error','message'=>'Missing parameters']));
}

// M-Pesa credentials
$consumerKey = 'YOUR_CONSUMER_KEY';
$consumerSecret = 'YOUR_CONSUMER_SECRET';
$shortCode = 'YOUR_SHORTCODE';
$passkey   = 'YOUR_PASSKEY';
$callbackUrl = 'https://your-public-url/callback.php'; // use ngrok if testing locally

// 1️⃣ Get Access Token
$credentials = base64_encode("$consumerKey:$consumerSecret");
$tokenUrl = "https://sandbox.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials";
$curl = curl_init();
curl_setopt($curl, CURLOPT_URL, $tokenUrl);
curl_setopt($curl, CURLOPT_HTTPHEADER, ["Authorization: Basic $credentials"]);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
$result = curl_exec($curl);
curl_close($curl);
$result = json_decode($result, true);
$accessToken = $result['access_token'] ?? null;
if (!$accessToken) die(json_encode(['status'=>'error','message'=>'Failed to get access token']));

// 2️⃣ Prepare STK Push payload
$timestamp = date('YmdHis');
$password = base64_encode($shortCode.$passkey.$timestamp);

$stkPayload = [
    "BusinessShortCode" => $shortCode,
    "Password"          => $password,
    "Timestamp"         => $timestamp,
    "TransactionType"   => "CustomerPayBillOnline",
    "Amount"            => $amount,
    "PartyA"            => $phone,
    "PartyB"            => $shortCode,
    "PhoneNumber"       => $phone,
    "CallBackURL"       => $callbackUrl,
    "AccountReference"  => "Booking_$booking_id",
    "TransactionDesc"   => "Shuttle Booking Payment"
];

// 3️⃣ Send STK Push request
$stkUrl = "https://sandbox.safaricom.co.ke/mpesa/stkpush/v1/processrequest";
$curl = curl_init();
curl_setopt($curl, CURLOPT_URL, $stkUrl);
curl_setopt($curl, CURLOPT_HTTPHEADER, ["Authorization: Bearer $accessToken", "Content-Type: application/json"]);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
curl_setopt($curl, CURLOPT_POST, true);
curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($stkPayload));
$response = curl_exec($curl);
curl_close($curl);

echo $response; // shows M-Pesa response
