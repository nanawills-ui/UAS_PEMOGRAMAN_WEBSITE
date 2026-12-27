<?php
require_once __DIR__ . '/../includes/bootstrap.php'; require_login();
if($_SERVER['REQUEST_METHOD']!=='POST') redirect('pages/barang.php');
verify_csrf();$id=(int)($_POST['id']??0);
if($id>0){$stmt=stmt_execute(db(),"DELETE FROM barang WHERE id=?","i",[$id]);set_flash('success','Barang berhasil dihapus.');}
redirect('pages/barang.php');
