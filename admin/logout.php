<?php
require_once dirname(__DIR__).'/includes/functions.php';
if(!empty($_SESSION['admin_id'])) admin_log('admin.logout');
$_SESSION=[];session_destroy();header('Location: login.php');exit;
