<?php
/**
 * College CRM - Public Site Footer
 */
require_once __DIR__ . '/../config/constants.php';
?>
  <!-- Footer -->
  <footer class="college-footer">
    <div class="container">
      <div class="row g-4">
        <!-- Col 1: About -->
        <div class="col-lg-4 col-md-6">
          <div class="d-flex align-items-center gap-2 mb-3">
            <div class="college-logo-icon" style="width: 36px; height: 36px; font-size: 1.1rem;">
              <i class="fas fa-graduation-cap"></i>
            </div>
            <h5 class="m-0 text-white"><?= e(COLLEGE_NAME) ?></h5>
          </div>
          <p class="text-secondary-subtle" style="font-size: 0.9rem; line-height: 1.6;">
            A premier government higher education institution committed to academic excellence, innovative scientific research, skill empowerment, and holistic value-based student growth.
          </p>
          <div class="d-flex gap-2 mt-3">
            <a href="#" class="btn btn-sm btn-outline-secondary rounded-circle" style="width: 34px; height: 34px; display: inline-flex; align-items: center; justify-content: center;"><i class="fab fa-facebook-f text-white"></i></a>
            <a href="#" class="btn btn-sm btn-outline-secondary rounded-circle" style="width: 34px; height: 34px; display: inline-flex; align-items: center; justify-content: center;"><i class="fab fa-twitter text-white"></i></a>
            <a href="#" class="btn btn-sm btn-outline-secondary rounded-circle" style="width: 34px; height: 34px; display: inline-flex; align-items: center; justify-content: center;"><i class="fab fa-linkedin-in text-white"></i></a>
            <a href="#" class="btn btn-sm btn-outline-secondary rounded-circle" style="width: 34px; height: 34px; display: inline-flex; align-items: center; justify-content: center;"><i class="fab fa-youtube text-white"></i></a>
          </div>
        </div>

        <!-- Col 2: Quick Links -->
        <div class="col-lg-2 col-md-6">
          <h5>Quick Links</h5>
          <ul class="footer-links">
            <li><a href="index.php"><i class="fas fa-chevron-right text-warning" style="font-size: 0.7rem;"></i> Home</a></li>
            <li><a href="notices.php"><i class="fas fa-chevron-right text-warning" style="font-size: 0.7rem;"></i> Circulars & Notices</a></li>
            <li><a href="view_books.php"><i class="fas fa-chevron-right text-warning" style="font-size: 0.7rem;"></i> Library Catalog</a></li>
            <li><a href="lecture.php"><i class="fas fa-chevron-right text-warning" style="font-size: 0.7rem;"></i> Seminars & Events</a></li>
            <li><a href="registration.php"><i class="fas fa-chevron-right text-warning" style="font-size: 0.7rem;"></i> Online Admissions</a></li>
            <li><a href="login.php"><i class="fas fa-chevron-right text-warning" style="font-size: 0.7rem;"></i> Portal Login</a></li>
          </ul>
        </div>

        <!-- Col 3: Academic Departments -->
        <div class="col-lg-3 col-md-6">
          <h5>Departments</h5>
          <ul class="footer-links">
            <li><a href="index.php#departments"><i class="fas fa-laptop-code text-warning" style="font-size: 0.75rem;"></i> Computer Science</a></li>
            <li><a href="index.php#departments"><i class="fas fa-calculator text-warning" style="font-size: 0.75rem;"></i> Mathematics</a></li>
            <li><a href="index.php#departments"><i class="fas fa-chart-line text-warning" style="font-size: 0.75rem;"></i> Commerce & Accounts</a></li>
            <li><a href="index.php#departments"><i class="fas fa-atom text-warning" style="font-size: 0.75rem;"></i> Physics & Electronics</a></li>
            <li><a href="index.php#departments"><i class="fas fa-book-open text-warning" style="font-size: 0.75rem;"></i> English Literature</a></li>
            <li><a href="index.php#departments"><i class="fas fa-briefcase text-warning" style="font-size: 0.75rem;"></i> Business Administration</a></li>
          </ul>
        </div>

        <!-- Col 4: Contact Info -->
        <div class="col-lg-3 col-md-6">
          <h5>Campus Contact</h5>
          <div class="d-flex flex-column gap-2 text-secondary-subtle" style="font-size: 0.9rem;">
            <div class="d-flex gap-2">
              <i class="fas fa-map-marker-alt text-warning mt-1"></i>
              <span>Main Campus Road, Karambakkudi, Pudukkottai District, Tamil Nadu 622302</span>
            </div>
            <div class="d-flex gap-2">
              <i class="fas fa-phone-alt text-warning mt-1"></i>
              <span>+91 4371 220 123 / 220 124</span>
            </div>
            <div class="d-flex gap-2">
              <i class="fas fa-envelope text-warning mt-1"></i>
              <span>principal@collegecrm.edu</span>
            </div>
            <div class="d-flex gap-2">
              <i class="fas fa-clock text-warning mt-1"></i>
              <span>Mon – Sat: 9:00 AM – 5:00 PM</span>
            </div>
          </div>
        </div>
      </div>

      <div class="footer-bottom">
        <div>
          &copy; <?= date('Y') ?> <strong><?= e(COLLEGE_NAME) ?></strong>. All Rights Reserved.
        </div>
        <div class="d-flex gap-3">
          <a href="#" class="text-secondary-subtle text-decoration-none">Privacy Policy</a>
          <span>|</span>
          <a href="#" class="text-secondary-subtle text-decoration-none">Terms of Service</a>
          <span>|</span>
          <a href="login.php" class="text-warning text-decoration-none fw-semibold">Staff & Student Login</a>
        </div>
      </div>
    </div>
  </footer>

  <!-- Bootstrap 5 JS Bundle with Popper -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <!-- Custom Application JS -->
  <script src="assets/js/main.js?v=<?= APP_VERSION ?>"></script>
</body>
</html>