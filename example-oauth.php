<?php
// Connects a MathCelebrity member. Register the app at https://www.mathcelebrity.com/developer-apps.php
// with the address of this page as the return address. Keep the secret in a private setting, never in public code.
require_once __DIR__ . '/Mathcelebrity.php';
session_start();
$oauth = new MathCelebrityOAuth(getenv('MC_CLIENT_ID'), getenv('MC_CLIENT_SECRET') ?: null, 'https://app.example.com/example-oauth.php');

if (isset($_GET['state'], $_SESSION['mc'])) {
    $kept = $_SESSION['mc'];
    unset($_SESSION['mc']);
    $tokens = $oauth->exchange($_GET, $kept['state'], $kept['codeVerifier']);
    $api = new MathCelebrityAPI($tokens['access_token']);
    header('Content-Type: text/plain; charset=utf-8');
    print_r($api->solve('2x + 5 = 15'));
    exit;
}
$_SESSION['mc'] = $oauth->authorizationUrl(['math:solve']);
header('Location: ' . $_SESSION['mc']['url']);
