<?php

define('HOST', 'localhost');
define('USERNAME', 'root');
define('PASSWORD', '');
define('DATABASE', 'UHMS');

$conn = mysqli_connect(HOST, USERNAME, PASSWORD, DATABASE);

if (!$conn)
    exit(1);