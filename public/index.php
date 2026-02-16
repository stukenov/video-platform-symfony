<?php

$db = new PDO(
    'sqlite:' . dirname(__DIR__) . '/data.db',
    null,
    null,
    [PDO::ATTR_PERSISTENT => true]
);

$stmt = $db->prepare('SELECT * FROM users');
$stmt->execute();

$users = [];
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $users[] = $row;
}

unset($stmt);

echo 'index ' . json_encode($users, JSON_UNESCAPED_UNICODE);
