<?php

$conn = pg_connect("
host=ep-broad-meadow-aoz2e7ym-pooler.c-2.ap-southeast-1.aws.neon.tech
port=5432
dbname=neondb
user=neondb_owner
password=npg_s5cGEm8MCTyO
sslmode=require
");

if (!$conn) {
    die("Koneksi PostgreSQL gagal");
}   
?>