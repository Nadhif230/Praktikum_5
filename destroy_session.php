<?php
require_once 'start_session.php';

session_unset();
session_destroy();

echo "Session telah dihapus";
?>