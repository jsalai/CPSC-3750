<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $data = array(
        'fullname' => $_POST['fullname'] ?? '',
        'email' => $_POST['email'] ?? '',
        'age' => $_POST['age'] ?? '',
        'favorite_color' => $_POST['favorite_color'] ?? '',
        'hobbies' => $_POST['hobbies'] ?? '',
        'birthplace' => $_POST['birthplace'] ?? '',
        'current_city' => $_POST['current_city'] ?? '',
        'occupation' => $_POST['occupation'] ?? '',
        'favorite_book' =>$_POST['favorite_book'] ?? '',
        'dream_vacation'=> $_POST['dream_vacation'] ?? ''
    );

    $json_data = json_encode($data);
    file_put_contents("data.txt", $json_data);
    header( "Location: index.html");
    exit();
} else {
    echo "Invalid request!";
}
?>
