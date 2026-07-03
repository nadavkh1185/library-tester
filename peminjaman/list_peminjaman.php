<div class="container-fluid">

                    <!-- Page Heading -->
                    <h1 class="h3 mb-2 text-gray-800">Peminjaman</h1>
                    

                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Data Peminjaman</h6>
                        </div>
                        
                        <div class="card-body">
                        <button class="btn btn-info btn-user" id="addPeminjam" style="margin-bottom: 30px;">Tambah</button>
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>ID Pinjam</th>
                                            <th>Tanggal Pinjam</th>
                                            <th>Lama Pinjam</th>
                                            <th>Nominal Denda</th>
                                            <th>ID Anggota</th>
                                            <th>ID Denda</th>
                                            <th>ID User</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                    <?php
   include "../db.php";
   $db=new db;
   $peminjam=$db->get_allPeminjam();
   $no=1;
   
   while ($result=$peminjam->fetch_array()) {
    ?>
            <tr>
                <td>
                    <?php echo $no++; ?>
                </td>
                <td>
                    <?php echo $result['id_pinjam']; ?>
                </td>
                <td>
                    <?php echo $result['tgl_pinjam']; ?>
                </td>
                <td>
                    <?php echo $result['lama_pinjam']; ?>
                </td>
                <td>
                    <?php echo $result['nominal_denda']; ?>
                </td>
                <td>
                    <?php echo $result['id_anggota']; ?>
                </td>
                <td>
                    <?php echo $result['id_denda']; ?>
                </td>
                <td>
                    <?php echo $result['id_user']; ?>
                </td>
               
                <td>
                    <button class="btn btn-success btn-user" id="editPeminjam" value="<?php echo $result['id_pinjam']; ?>">Edit</button>
                    <button class="btn btn-danger btn-user" id="deletePeminjam" value="<?php echo $result['id_pinjam']; ?>">Delete</button>
                </td>
            </tr>
            <?php
   }
  ?>
                                      
                                       
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>

                 <!-- Page level plugins -->
    <script src="asset/vendor/datatables/jquery.dataTables.min.js"></script>
    <script src="asset/vendor/datatables/dataTables.bootstrap4.min.js"></script>

    <!-- Page level custom scripts -->
    <script src="asset/js/demo/datatables-demo.js"></script>
    <script>
        $(document).ready(function(){  

            $("#addPeminjam").click(function(){
                $.ajax({
                    url: 'peminjaman/add_peminjaman.php',
                    type: 'get',
                    success: function(data) {
                        $('#contentData').html(data);
                    }
                });
        
            });  

        });
        </script>

   