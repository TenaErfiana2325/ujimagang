</div> <footer class="main-footer">
    <strong>Copyright &copy; 2026 dr. Tena Erfiana.</strong>
  </footer>
</div> <script src="plugins/jquery/jquery.min.js"></script>
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="plugins/datatables/jquery.dataTables.min.js"></script>
<script src="plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="dist/js/adminlte.min.js"></script>

<script>
  $(function () {
    $("#tabelTamu").DataTable({
      "responsive": true, 
      "autoWidth": false,
      "ordering": true // Aktifkan fitur sorting otomatis kolom
    });
  });
</script>
</body>
</html>