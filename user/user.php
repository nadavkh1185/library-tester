<?php
include "../db.php";
$db=new db;

switch ($_GET['action'])
{

    case 'save':

        $id_user = $_POST['id_user'];
        $nama_user = $_POST['nama_user'];
        $password = $_POST['password'];

        $query = $db->add_user($id_user,$nama_user,$password);
        if ($query)
        {
            echo "Simpan Data Berhasil";
        }
        else
        {
            echo "Simpan Data Gagal :";
        }
    break;

    case 'edit':

        $id_user = $_POST['id_user'];
        $nama_user = $_POST['nama_user'];
        $password = $_POST['password'];
      
        $query = $db->update_user($id_user,$nama_user,$password);
       
        if ($query)
        {
            echo "Edit Data Berhasil";
        }
        else
        {
            echo "Edit Data Gagal :";
        }
    break;

    case 'delete':

        $id_user = $_POST['id_user'];
        $query = $db->del_user($id_user);
        if ($query)
        {
            echo "Hapus Data Berhasil";
        }
        else
        {
            echo "Hapus Data Gagal :" ;
        }
    break;
}
?>
