<?php
require_once($_SERVER['DOCUMENT_ROOT'] . '/vendor/autoload.php');

$mollie = new \Mollie\Api\MollieApiClient();
//$mollie->setApiKey("test_EpCScRKC5nAr5jvTeRK82bCC7qrEeQ"); // Stichting La Pellegrina test key
$mollie->setApiKey("live_58Qk2U72tMzVH3Du85U8x3aBxJccjM"); // Stichting La Pellegrina live key