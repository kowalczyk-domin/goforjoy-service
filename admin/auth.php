<?php
ini_set('session.save_path', __DIR__ . '/sessions');
session_name('GFJ_ADMIN');
session_start();

if (empty($_SESSION['admin_logged'])) {
  header('Location: login.php');
  exit;
}
