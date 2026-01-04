<?php
header('Content-Type: application/json');

$response = [
  "status" => "online",
  "players" => 87,
  "maxPlayers" => 128,
  "jobs" => 45,
  "cars" => 300
];

echo json_encode($response);
