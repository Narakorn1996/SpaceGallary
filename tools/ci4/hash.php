<?php

$password = rtrim((string) fgets(STDIN), "\r\n");
if ($password === '') {
    exit(1);
}
echo password_hash($password, PASSWORD_DEFAULT), PHP_EOL;
