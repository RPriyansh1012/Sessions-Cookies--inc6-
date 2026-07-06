<?php

session_start();

$processingOK = 'not yet';

if (isset($_SESSION['authorized'])) {
    $processingOK = $_SESSION['authorized'];
}

if ($processingOK !== 'ok') {
    exit();
}

?>