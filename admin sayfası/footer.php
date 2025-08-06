<?php
// --- FILE: admin/footer.php ---
// ADMIN PANELİ FOOTER DOSYASI
// Bu dosyanın içeriğini aşağıdakilerle değiştirin.
?>
        </main>
    </div> <!-- Ana içerik kapanışı -->
</div> <!-- Ana div kapanışı -->

<!-- Admin paneli mobil menü için script -->
<script>
    const btn = document.getElementById('admin-menu-button');
    const sidebar = document.getElementById('admin-sidebar');

    btn.addEventListener('click', () => {
        sidebar.classList.toggle('-translate-x-full');
    });
</script>

</body>
</html>