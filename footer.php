<footer style="background-color: #f8f8f8; padding: 20px; text-align: center; border-top: 1px solid #e7e7e7; margin-top: 40px;">
    <p>&copy; 2024 Grand Horizon Hotel. All rights reserved.</p>
</footer>
<?php
// footer.php
?>
    </div> <!-- Close flex container from header.php -->

    <script>
        // Common JS functions
        document.querySelectorAll('.rounded-lg').forEach((card) => {
            card.addEventListener('mouseenter', () => {
                card.style.transform = 'translateY(-5px)';
            });
            card.addEventListener('mouseleave', () => {
                card.style.transform = '';
            });
        });

        // Smooth scrolling for navigation
        document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth',
                });
            });
        });

        // Toggle sidebar
        document.getElementById('toggleSidebar').addEventListener('click', function () {
            document.querySelector('.sidebar').classList.toggle('sidebar-collapsed');
            document.querySelector('.content-area').classList.toggle('content-expanded');

            const icon = this.querySelector('i');
            if (icon.classList.contains('fa-chevron-left')) {
                icon.classList.remove('fa-chevron-left');
                icon.classList.add('fa-chevron-right');
                this.querySelector('.sidebar-text').textContent = 'Expand';
            } else {
                icon.classList.remove('fa-chevron-right');
                icon.classList.add('fa-chevron-left');
                this.querySelector('.sidebar-text').textContent = 'Collapse';
            }
        });

        // Remove localStorage event listener and onload update for profileUpdated to rely on server-side data
        // window.addEventListener('storage', function(event) { ... });
        // document.addEventListener('DOMContentLoaded', function() { ... });
    </script>
</body>
</html>
