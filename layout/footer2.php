<!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

    <!-- asset plugin datatables -->
    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>

    <!-- load fontawesome with cdn css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <!-- load ckeditor cdn full -->
    <script src="https://cdn.ckeditor.com/4.19.0/full/ckeditor.js"></script>
    
    <!-- load ckfinder main script lokal agar integrasi filebrowser aktif -->
    <script src="assets/ckfinder/ckfinder.js"></script>

    <!-- Inisialisasi CKEditor & Integrasi CKFinder -->
    <script>
        var editor = CKEDITOR.replace('alamat', {
            height: '400px'
        });
        CKFinder.setupCKEditor(editor, 'assets/ckfinder/');
    </script>

    <!-- Inisialisasi DataTables -->
    <script>
        $(document).ready(function() {
            $('#table').DataTable();
        });
    </script>

    <!-- CSS untuk menyembunyikan peringatan versi tidak aman -->
    <style>
        .cke_notification_warning {
            display: none !important;
        }
    </style>
  </body>
</html>