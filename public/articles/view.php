<?php

require dirname(__DIR__, 2).'/vendor/autoload.php';

$request = Symfony\Component\HttpFoundation\Request::createFromGlobals();
$id = $request->query->get('id');

$response = new Symfony\Component\HttpFoundation\Response(
    'articles/view '.$id,
    200,
    ['Content-Type' => 'text/plain']
);
$response->send();
