<!-- Footer -->
<div class="footer">
    <div class="container">
        <div class="row">
            <div class="col-md-6 text-md-start text-center mb-3 mb-md-0">
                <i class="fas fa-copyright"></i> 2024 Hệ thống quản lý nhân sự | Design with <i class="fas fa-heart text-danger"></i> by HR Team
            </div>
            <div class="col-md-6 text-md-end text-center">
                <a href="#" class="text-decoration-none text-muted me-3"><i class="fab fa-facebook"></i></a>
                <a href="#" class="text-decoration-none text-muted me-3"><i class="fab fa-twitter"></i></a>
                <a href="#" class="text-decoration-none text-muted"><i class="fab fa-linkedin"></i></a>
            </div>
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    // Initialize AOS
    AOS.init({
        duration: 1000,
        once: true
    });
    
    // Add smooth scrolling
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            document.querySelector(this.getAttribute('href')).scrollIntoView({
                behavior: 'smooth'
            });
        });
    });
    
    // Add active class to current nav item
    const currentLocation = window.location.pathname;
    const navLinks = document.querySelectorAll('.nav-link');
    navLinks.forEach(link => {
        if(link.getAttribute('href') === currentLocation) {
            link.classList.add('active');
        }
    });
</script>
</body>
</html>