<?php
// Test response directly with Symfony
use Symfony\Component\HttpFoundation\Response;

require '/Users/riche/midterm-project/vendor/autoload.php';

$response = new Response('Hello World');
$response->send();
