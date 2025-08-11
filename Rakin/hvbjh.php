<?php
$user = ["name" => "John", "age" => 30];
if (array_key_exists("name", $user)) {
    echo "Name exists: " . $user['name'];
}
?>