
  <!-- Dropdown Script -->
  <script>
    const btn = document.getElementById('profileBtn');
    const dropdown = document.getElementById('dropdown');

    btn.addEventListener('click', () => {
      dropdown.classList.toggle('hidden');
    });

    // Optional: Hide dropdown when clicking outside
    document.addEventListener('click', function(event) {
      if (!btn.contains(event.target) && !dropdown.contains(event.target)) {
        dropdown.classList.add('hidden');
      }
    });
  </script>
</body>
</html>