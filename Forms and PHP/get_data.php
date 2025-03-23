<?php
$file="data.txt";
$json_data = @file_get_contents($file);
$data = json_decode($json_data, true) ?: array();

$response = array(
    'fullname' => $data['fullname'] ?? '',
    'email' => $data['email'] ?? '',
    'age' => $data['age'] ?? '',
    'favorite_color' => $data['favorite_color'] ?? '',
    'hobbies' => $data['hobbies'] ?? '',
    'birthplace' => $data['birthplace'] ?? '',
    'current_city' => $data['current_city'] ?? '',
    'occupation' =>$data['occupation'] ?? '',
    'favorite_book' =>$data['favorite_book'] ?? '',
    'dream_vacation' => $data['dream_vacation'] ?? ''
);

header('Content-Type: application/json');
echo json_encode( $response);
?>
