<?php
// includes/footer.php
?>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <!-- DataTables JS -->
  <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
  <!-- Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js" integrity="sha512-GxN5M56a47HcqDfZsL/1CfaFQlgiu2EE3r62F9YyHPZm1OZ9+owuTZJ2OEPW+f5Rlc+duiA/lVD6I5QWw4wYGQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
  <script src="/project_cv/assets/js/main.js"></script>
  <script>
    // Initialize DataTables
    $(document).ready(function(){
      $('.datatable').DataTable();

      // global delete handler using SweetAlert2
      $(document).on('click', '.delete-btn', function(e){
        e.preventDefault();
        const href = $(this).data('href');
        Swal.fire({
          title: 'Are you sure?',
          text: 'This action cannot be undone',
          icon: 'warning',
          showCancelButton: true,
          confirmButtonText: 'Yes, delete'
        }).then((res)=>{
          if(res.isConfirmed) window.location = href;
        });
      });
      AOS.init({duration: 900, once: true});
    });
  </script>
</body>
</html>
