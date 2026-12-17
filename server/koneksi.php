<?php
// Pengaturan database lokal dan kunci latihan
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$db = new mysqli('localhost', 'root', '', 'web_iot');
$db->set_charset('utf8mb4');
$db->query("SET time_zone = '+08:00'");
const API_KEY = '1f4d242abcddfb99a816a790a3502971bf21eb3e05ec231e4992a61c2704f26d';