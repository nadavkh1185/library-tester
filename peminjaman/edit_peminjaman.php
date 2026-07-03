<div class="container-fluid">

                    <!-- Page Heading -->
                    <h1 class="h3 mb-2 text-gray-800">Edit Peminjaman</h1>
                    <p class="mb-4">DataTables is a third party plugin that is used to generate the demo table below.
                        For more information about DataTables, please visit the <a target="_blank"
                            href="https://datatables.net">official DataTables documentation</a>.</p>

                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Form Peminjaman</h6>
                        </div>
                        
                        <div class="card-body">
                        
                            <div class="table-responsive">

                            <?php
                            include "../db.php";
                            $id_pinjam=$_GET['id_pinjam'];
                            $db=new db;

                            $peminjam=$db->get_PeminjamById($id_pinjam);
                            $result=$peminjam->fetch_array();
                            ?>
                            <form method="POST" id="formEditPeminjam">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">ID Pinjam</label>
                                    <input type="number" class="form-control" name="id_pinjam" value="<?php echo $result['id_pinjam']; ?>">   
                                </div>
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Tanggal Pinjam</label>
                                    <input type="text" class="form-control" name="tgl_pinjam" value="<?php echo $result['tgl_pinjam']; ?>">
                                   
                                </div>
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Lama Pinjam</label>
                                    <input type="text" class="form-control" name="lama_pinjam" value="<?php echo $result['lama_pinjam']; ?>">
                                   
                                </div>
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Nominal Denda</label>
                                    <input type="number" class="form-control" name="nominal_denda" value="<?php echo $result['nominal_denda']; ?>">
                                   
                                </div>
                                <div class="form-group">
                                    <label for="exampleInputEmail1">ID Anggota</label>
                                    <input type="number" class="form-control" name="id_anggota" value="<?php echo $result['id_anggota']; ?>">
                                   
                                </div>
                                <div class="form-group">
                                    <label for="exampleInputEmail1">ID Denda</label>
                                    <input type="number" class="form-control" name="id_denda" value="<?php echo $result['id_denda']; ?>">
                                   
                                </div>
                                <div class="form-group">
                                    <label for="exampleInputEmail1">ID User</label>
                                    <input type="number" class="form-control" name="id_user" value="<?php echo $result['id_user']; ?>">
                                   
                                </div>
                               
                                <button type="submit" class="btn btn-primary" >Simpan</button>
                                </form>
                                
                            </div>
                        </div>
                    </div>

                </div>

                 <!-- Page level plugins -->
    <script src="asset/vendor/datatables/jquery.dataTables.min.js"></script>
    <script src="asset/vendor/datatables/dataTables.bootstrap4.min.js"></script>

    <!-- Page level custom scripts -->
    <script src="asset/js/demo/datatables-demo.js"></script>
    

   