<?php
include "../db.php";
$db=new db;

switch ($_GET['action'])
{

    case 'save':

        $id_pinjam = $_POST['id_pinjam'];
        $tgl_pinjam = $_POST['tgl_pinjam'];
        $lama_pinjam = $_POST['lama_pinjam'];
        $nominal_denda = $_POST['nominal_denda'];
        $id_anggota = $_POST['id_anggota'];
        $id_denda = $_POST['id_denda'];
        $id_user = $_POST['id_user'];

        $query = $db->add_peminjam($id_pinjam,$tgl_pinjam,$lama_pinjam,$nominal_denda,$id_anggota,$id_denda,$id_user);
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

        $id_pinjam = $_POST['id_pinjam'];
        $tgl_pinjam = $_POST['tgl_pinjam'];
        $lama_pinjam = $_POST['lama_pinjam'];
        $nominal_denda = $_POST['nominal_denda'];
        $id_anggota = $_POST['id_anggota'];
        $id_denda = $_POST['id_denda'];
        $id_user = $_POST['id_user'];
      
        $query = $db->update_peminjam($id_pinjam,$tgl_pinjam,$lama_pinjam,$nominal_denda,$id_anggota,$id_denda,$id_user);
       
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

        $id_pinjam = $_POST['id_pinjam'];
        $query = $db->del_peminjam($id_pinjam);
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
