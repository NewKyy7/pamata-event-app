<?php
require "../src/services/Session.php";
SessionService::logout();
header("Location: login.php");
exit;
