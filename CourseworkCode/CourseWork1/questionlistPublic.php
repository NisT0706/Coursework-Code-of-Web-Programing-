<?php
$title = 'Student For Room';
ob_start();
include 'templates/questionlistPublic.html.php';
$output = ob_get_clean();
include 'templates/layout.html.php';