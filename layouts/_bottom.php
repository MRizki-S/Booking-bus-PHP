</div>
  </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
  // Toggle Sidebar
  const toggleButton = document.getElementById('menu-toggle');
  const wrapper = document.getElementById('wrapper');
  
  toggleButton.addEventListener('click', () => {
    wrapper.classList.toggle('toggled');
  });

  // Set Active Menu
  function setActive(element) {
    document.querySelectorAll('.list-group-item').forEach(item => {
      item.classList.remove('active');
    });
    element.classList.add('active');
  }
</script>


<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php if (isset($_SESSION['status'])): ?>
<script>
  Swal.fire({
    icon: '<?= $_SESSION['status']['type']; ?>', // success | error | warning
    title: '<?= $_SESSION['status']['type'] === 'success' ? 'Berhasil!' : 'Oops...'; ?>',
    text: '<?= $_SESSION['status']['message']; ?>',
    showConfirmButton: false,
    timer: 2500
  });
</script>
<?php unset($_SESSION['status']); endif; ?>

</body>
</html>