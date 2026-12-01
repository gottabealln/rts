    </main>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
<script>
(function () {
  var sidebar = document.getElementById('rtsSidebar');
  var backdrop = document.getElementById('rtsSidebarBackdrop');
  function setOpen(open) {
    if (sidebar) sidebar.classList.toggle('is-open', open);
    if (backdrop) backdrop.classList.toggle('is-open', open);
  }
  document.getElementById('sidebarToggle')?.addEventListener('click', function () { setOpen(true); });
  document.getElementById('sidebarClose')?.addEventListener('click', function () { setOpen(false); });
  backdrop?.addEventListener('click', function () { setOpen(false); });
})();
</script>
</body>
</html>
