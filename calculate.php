<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $birthdayString = $_POST['date'];
    $birthday = new DateTime($birthdayString);
    $currentDate = new DateTime();
    $age = $currentDate->diff($birthday)->y;
}
?>