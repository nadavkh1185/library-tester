<?php
include "../db.php";
$db=new db;

switch ($_GET['action'])
{

    case 'save':

        $id_anggota = $_POST['id_anggota'];
        $nama = $_POST['nama'];
        $alamat = $_POST['alamat'];
        $no_hp = $_POST['no_hp'];
        $email = $_POST['email'];
        $tgl_lahir = $_POST['tgl_lahir'];
        $tgl_daftar = $_POST['tgl_daftar'];

        $query = $db->add_ang($id_anggota,$nama,$alamat,$no_hp,$email, $tgl_lahir, $tgl_daftar);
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

        $id_anggota = $_POST['id_anggota'];
        $nama = $_POST['nama'];
        $alamat = $_POST['alamat'];
        $no_hp = $_POST['no_hp'];
        $email = $_POST['email'];
        $tgl_lahir = $_POST['tgl_lahir'];
        $tgl_daftar = $_POST['tgl_daftar'];
      
        $query = $db->update_ang($id_anggota,$nama,$alamat,$no_hp,$email, $tgl_lahir, $tgl_daftar);
       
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

        $id_anggota = $_POST['id_anggota'];
        $query = $db->del_ang($id_anggota);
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
