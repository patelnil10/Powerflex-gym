        </div> <!-- End of Page Content (#content) -->
    </div> <!-- End of d-flex -->

    <!-- jQuery & Bootstrap 5 JS -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    
    <script>
        $(document).ready(function() {
            // Initialize all datatables
            $('.datatable').DataTable({
                "pageLength": 10,
                "ordering": true,
                "language": {
                    "search": "_INPUT_",
                    "searchPlaceholder": "Search records..."
                }
            });
        });
    </script>
</body>
</html>
