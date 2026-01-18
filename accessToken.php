<?php
//Your Application Credentials
$consumerKey = "naf6fAYqk5isw6qNTUoNgP90TORGrqTDsjVVrga2OoQGU3qh"; //Application Username
$consumerSecret = "qFNe7EQLsL3WnmZ8SlW4R3EUf8uHoUUJmYj0AReF9Yd5GiIGVzhD3D47BymgVN5I"; //Application Password

//MPESA API URL
$access_token_url = "https://sandbox.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials"; //Access Token URL
$headers = ['Content-Type: application/json; charset=utf8']; //setting custom headers
$curl = curl_init($access_token_url); //initiating curl
curl_setopt($curl, CURLOPT_HTTPHEADER, $headers); //setting custom header
curl_setopt($curl, CURLOPT_RETURNTRANSFER, TRUE); //setting curl to return the response as a string
curl_setopt($curl, CURLOPT_HEADER, FALSE); //setting curl to exclude the header in the output
curl_setopt($curl, CURLOPT_USERPWD, $consumerKey . ':' . $consumerSecret); //setting the username and password
$result = curl_exec($curl); //executing the curl request
$status = curl_getinfo($curl, CURLINFO_HTTP_CODE); //getting the HTTP status code
$result = json_decode($result); //decoding the JSON response
echo $access_token = $result->access_token; //printing the access token
curl_close($curl); //closing the curl session
