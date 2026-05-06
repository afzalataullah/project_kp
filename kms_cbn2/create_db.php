<?php
try {
    $pdo = new PDO('mysql:host=localhost;port=3306', 'root', '');
    $pdo->exec('CREATE DATABASE IF NOT EXISTS cibinong2_elearning');
    echo 'DB created successfully';
} catch (PDOException $e) {
    echo 'Error: ' . $e->getMessage();
}
