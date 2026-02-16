<?php
ob_start();
require_once "../config/security.php";
require_once "../config/db_config.php";
ob_clean();
verifyCSRF();