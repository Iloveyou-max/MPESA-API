<?php

date_default_timezone_set('Africa/Nairobi');

/* ===============================
   REQUIRED VARIABLES
   =============================== */

// OAuth access token 
$access_token = $access_token; 

// STK Push URL (Sandbox)
$initiate_url = "https://sandbox.safaricom.co.ke/mpesa/stkpush/v1/processrequest";

// Callback URL
$CallBackURL = "https://yourdomain.com/callback.php";

// Business details
$BusinessShortCode = "174379"; // Sandbox Paybill
$Passkey = "YOUR_PASSKEY_FROM_DARAJA";

// Transaction details
$Amount = 100; // Amount to charge
$PartyA = "2547XXXXXXXX"; // Customer phone number
$AccountReference = "TestPayment";
$TransactionDesc = "STK Push Payment";

/* ===============================
   AUTO-GENERATED VALUES
   =============================== */

$Timestamp = date('YmdHis');

$Password = base64_encode(
    $BusinessShortCode . $Passkey . $Timestamp
);

/* ===============================
   HEADERS
   =============================== */

$stkpushheader = [
    'Content-Type: application/json',
    'Authorization: Bearer ' . $access_token
];

/* ===============================
   REQUEST BODY (MERGED PART)
   =============================== */

$curl_post_data = [
    'BusinessShortCode' => $BusinessShortCode,
    'Password' => $Password,
    'Timestamp' => $Timestamp,
    'TransactionType' => 'CustomerPayBillOnline',
    'Amount' => $Amount,
    'PartyA' => $PartyA,
    'PartyB' => $BusinessShortCode,
    'PhoneNumber' => $PartyA,
    'CallBackURL' => $CallBackURL,
    'AccountReference' => $AccountReference,
    'TransactionDesc' => $TransactionDesc
];

/* ===============================
   cURL REQUEST
   =============================== */

$curl = curl_init($initiate_url);

curl_setopt($curl, CURLOPT_HTTPHEADER, $stkpushheader);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
curl_setopt($curl, CURLOPT_POST, true);
curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($curl_post_data));

$curl_response = curl_exec($curl);

curl_close($curl);

/* ===============================
   OUTPUT RESPONSE
   =============================== */

echo $curl_response;
