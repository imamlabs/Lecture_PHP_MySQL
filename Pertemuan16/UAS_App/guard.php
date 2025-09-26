<?php // Tag pembuka PHP
// UAS - Guard helpers
session_start(); // Mulai session
function require_login(){ if(empty($_SESSION['uid'])){ header('Location: login.php'); exit; } } // Wajib login
function require_admin(){ if(($_SESSION['role']??'')!=='admin'){ http_response_code(403); die('Forbidden'); } } // Wajib admin
