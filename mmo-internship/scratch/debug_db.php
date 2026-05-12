<?php
require 'spark';
$db = \Config\Database::connect();
$query = $db->query("SELECT id, date, is_approved FROM attendances");
print_r($query->getResultArray());
