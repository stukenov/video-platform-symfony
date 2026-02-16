<?php

require dirname(__DIR__, 2).'/vendor/autoload.php';

use Symfony\Component\HttpFoundation\Response;

$response = new Response('articles/index', 200, ['Content-Type' => 'text/plain']);
$response->send();
