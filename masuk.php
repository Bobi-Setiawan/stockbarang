<?php
require 'function.php';
require 'cek.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Stock Barang</title>

    <!-- Bootstrap CSS -->
    <link href="css/styles.css" rel="stylesheet" />
    <link href="https://cdn.datatables.net/1.10.20/css/dataTables.bootstrap4.min.css" rel="stylesheet" crossorigin="anonymous" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/js/all.min.js" crossorigin="anonymous"></script>

    <style>
        body {
            background-color: #1e1e1e;
            min-height: 100vh;
        }
        h1.mt-4 {
            color: #fff;
            font-weight: bold;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.6);
        }
        .zoomable {
            width: 80px;
            max-width: 100%;
        }
        .zoomable:hover {
            transform: scale(2.5);
            transition: 0.3s ease;
        }

        /* DataTables pagination */
        .dataTables_paginate {
            display: flex;
            flex-wrap: wrap;
            justify-content: flex-end;
            padding: 10px 0;
        }
        .dataTables_paginate .paginate_button {
            background-color: #343a40;
            color: #fff !important;
            border: 1px solid #dee2e6;
            padding: 6px 12px;
            margin: 3px;
            border-radius: 5px;
            font-size: 0.9rem;
            cursor: pointer;
        }
        .dataTables_paginate .paginate_button:hover {
            background-color: #007bff;
            color: #fff !important;
        }
        .dataTables_paginate .paginate_button.active {
            background-color: #007bff;
            color: #fff !important;
        }
        .dataTables_info {
            font-size: 0.85rem;
            color: #fff;
            padding-left: 10px;
        }

        /* Card view untuk HP */
        @media (max-width: 767px) {
            table thead {
                display: none;
            }
            table tbody tr {
                display: block;
                margin-bottom: 15px;
                border: 1px solid #444;
                border-radius: 8px;
                background: #2c2c2c;
                padding: 10px;
            }
            table tbody tr td {
                display: flex;
                justify-content: space-between;
                padding: 6px 10px;
                font-size: 0.9rem;
            }
            table tbody tr td::before {
                content: attr(data-label);
                font-weight: bold;
                margin-right: 8px;
                color: #aaa;
            }
        }
    </style>
</head>
<body class="sb-nav-fixed">

    <!-- NAVBAR -->
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
        <a class="navbar-brand" href="index.php">Toko Bangunan STW 
            <i class="fas fa-dolly ml-2"></i>
        </a>
        <button class="navbar-toggler d-md-none" type="button" data-toggle="collapse" data-target="#sidenavAccordion">
            <span class="navbar-toggler-icon"></span>
        </button>
    </nav>

    <div id="layoutSidenav">
        <!-- SIDEBAR -->
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-dark collapse d-md-block" id="sidenavAccordion">
                <div class="sb-sidenav-menu">
                    <div class="nav">
                        <a class="nav-link" href="index.php"><i class="fas fa-archive"></i> Stock Barang</a>
                        <a class="nav-link" href="masuk.php"><i class="fas fa-download"></i> Barang Masuk</a>
                        <a class="nav-link" href="keluar.php"><i class="fas fa-upload"></i> Barang Keluar</a>
                        <a class="nav-link" href="logout.php"><i class="fas fa-user-circle"></i> Logout</a>
                    </div>
                </div>
                <div class="sb-sidenav-footer">
                    <div class="small">Logged in as:</div>
                    bobi@gmail.com
                </div>
            </nav>
        </div>

        <!-- CONTENT -->
        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid">
                    <h1 class="mt-4">Stock Barang</h1>
                    <div class="card mb-4">
                        <div class="card-header">
                            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#myModal">Tambah Barang</button>
                            <a href="exportmasuk.php" class="btn btn-info">Export Data</a>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped" id="dataTable" width="100%">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Gambar</th>
                                            <th>Nama Barang</th>
                                            <th>Deskripsi</th>
                                            <th>Stock</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $ambilsemuadatastock = mysqli_query($conn,"select * from stock");
                                        $i = 1;
                                        while($data=mysqli_fetch_array($ambilsemuadatastock)){
                                            $namabarang = $data['namabarang'];
                                            $deskripsi = $data['deskripsi'];
                                            $stock = $data['stock'];
                                            $idb = $data['idbarang'];

                                            $gambar = $data['image'];
                                            if($gambar==null){
                                                $img = 'No Photo';
                                            } else {
                                                $img = '<img src="images/'.$gambar.'" class="zoomable">';
                                            }
                                        ?>
                                        <tr>
                                            <td data-label="No"><?=$i++;?></td>
                                            <td data-label="Gambar"><?=$img;?></td>
                                            <td data-label="Nama Barang"><?=$namabarang;?></td>
                                            <td data-label="Deskripsi"><?=$deskripsi;?></td>
                                            <td data-label="Stock"><?=$stock;?></td>
                                            <td data-label="Aksi">
                                                <button class="btn btn-warning btn-sm">Edit</button>
                                                <button class="btn btn-danger btn-sm">Delete</button>
                                            </td>
                                        </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- JS -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.20/js/dataTables.bootstrap4.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#dataTable').DataTable({
                responsive: true
            });
        });
    </script>
</body>
</html>
