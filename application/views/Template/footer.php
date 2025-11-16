 <!-- Footer -->
 <footer class="sticky-footer bg-white">
     <div class="container my-auto">
         <div class="copyright text-center my-auto">
             <span>Copyright &copy; Excellent Corporation</span>
         </div>
     </div>
 </footer>
 <!-- End of Footer -->

 </div>
 <!-- End of Content Wrapper -->

 </div>
 <!-- End of Page Wrapper -->

 <!-- Scroll to Top Button-->
 <a class="scroll-to-top rounded" href="#page-top">
     <i class="fas fa-angle-up"></i>
 </a>

 <!-- Logout Modal-->
 <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
     <div class="modal-dialog" role="document">
         <div class="modal-content">
             <div class="modal-header">
                 <h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
                 <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                     <span aria-hidden="true">×</span>
                 </button>
             </div>
             <div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
             <div class="modal-footer">
                 <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                 <a class="btn btn-primary" href="login.html">Logout</a>
             </div>
         </div>
     </div>
 </div>

 <!-- Bootstrap core JavaScript-->
 <script src="<?= base_url('assets/vendor/jquery/jquery.min.js') ?>"></script>
 <script src="<?= base_url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>

 <!-- Core plugin JavaScript-->
 <script src="<?= base_url('assets/vendor/jquery-easing/jquery.easing.min.js') ?>"></script>

 <!-- Custom scripts for all pages-->
 <script src="<?= base_url('assets/js/sb-admin-2.min.js') ?>"></script>

 <!-- Page level plugins -->
 <script src="<?= base_url('assets/vendor/datatables/jquery.dataTables.min.js') ?>"></script>
 <script src="<?= base_url('assets/vendor/datatables/dataTables.bootstrap4.min.js') ?>"></script>

 <!-- Page level custom scripts -->
 <script src="<?= base_url('assets/js/demo/datatables-demo.js') ?>"></script>
 <!-- Sweetalert -->
 <script src="<?= base_url('assets'); ?>/sweetalert/sweetalert2.all.min.js"></script>
   
<!-- ✅ AUTO-LOCK SCRIPT - TARUH DI SINI, SETELAH JQUERY -->
    <script src="<?= base_url('assets/js/auto-lock.js') ?>"></script>
 </body>

 </html>

 <!-- Sweet Alert Function -->
 <script>
     const flashData = $('.flash-data').data('flashdata');
     const flashGagal = $('.flash-gagal').data('flashdata');

     const Toast = Swal.mixin({
         toast: true,
         position: "top-end",
         showConfirmButton: false,
         timer: 3000,
         timerProgressBar: true,
         didOpen: (toast) => {
             toast.onmouseenter = Swal.stopTimer;
             toast.onmouseleave = Swal.resumeTimer;
         }
     });

     if (flashData) {
         Toast.fire({
             icon: "success",
             title: "Berhasil " + flashData
         });
     }
     if (flashGagal) {
         Toast.fire({
             icon: "error",
             title: flashGagal
         });
     }

     // Tombol hapus
     $('.tombol-hapus').on('click', function(e) {
         e.preventDefault();
         const href = $(this).attr('href');

         Swal.fire({
             title: 'Apakah Anda yakin?',
             text: "Data akan dihapus!",
             icon: 'warning',
             showCancelButton: true,
             confirmButtonColor: '#3085d6',
             cancelButtonColor: '#d33',
             confirmButtonText: 'Ya, Hapus Datanya!'
         }).then((result) => {
             if (result.isConfirmed) {
                 document.location.href = href;
             }
         });
     });

     // Tombol batal
     $('.tombol-batal').on('click', function(e) {
         e.preventDefault();
         const href = $(this).attr('href');

         Swal.fire({
             title: 'Apakah Anda yakin?',
             text: "Akan Melakukan Pembatalan!",
             icon: 'warning',
             showCancelButton: true,
             confirmButtonColor: '#3085d6',
             cancelButtonColor: '#d33',
             confirmButtonText: 'Ya, Batalkan!'
         }).then((result) => {
             if (result.isConfirmed) {
                 document.location.href = href;
             }
         });
     });

     // Tombol submit
     $('.tombol-submit').on('click', function(e) {
         e.preventDefault();

         Swal.fire({
             title: 'Apakah Anda yakin?',
             text: "Data Sudah Sesuai?",
             icon: 'warning',
             showCancelButton: true,
             confirmButtonColor: '#3085d6',
             cancelButtonColor: '#d33',
             confirmButtonText: 'Ya, Input Datanya!'
         }).then((result) => {
             if (result.isConfirmed) {
                 $(this).closest('form').submit();
             }
         });
     });
 </script>