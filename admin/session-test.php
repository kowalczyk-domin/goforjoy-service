<?php
ini_set('session.save_path', __DIR__ . '/sessions');
session_start();

echo 'SESSION SAVE PATH: ';
echo ini_get('session.save_path');
echo '<br>';

$_SESSION['check'] = 'DZIALA';
echo 'SESSION VALUE: ' . $_SESSION['check'];
