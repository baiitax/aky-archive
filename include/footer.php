<footer id="footer" class="footer">

  <div class="footer-content">
    <div class="container-fluid p-0">
      <div class="row g-0">
        <div class="col-lg-5 p-3 footer-column-image" style="background-image: url('assets/img/archive/SSA.jpeg');">
          <!-- This column will have the background image -->
        </div>
        <div class="col-lg-7 footer-column-info d-flex align-items-center">
          <div class="footer-info-container p-5">
            <h3>Powered By</h3>
            <h3>ABDULLAHI I. IBRAHIM</h3>
            <h3>SSA DIGITAL MEDIA</h3>

            <p>
              Kano State Government House <br>
              Kano, Nigeria<br><br>
            </p>
              <strong>Phone:</strong> +234 8067482255<br>
              <strong>Email:</strong> info@akyarchive.com

              <div class="social-links d-flex mt-4">
              <a href="https://x.com/babarh_" class="twitter"><i class="bi bi-twitter"></i></a>
              <a href="https://www.facebook.com/babarh_" class="facebook"><i class="bi bi-facebook"></i></a>
              <a href="https://www.instagram.com/babarh_" class="instagram"><i class="bi bi-instagram"></i></a>
            </div>
          </div>
            
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="footer-legal">
    <div class="container">
      <div class="copyright">
        &copy; Copyright <strong><span>AKY Archive 2025</span></strong>. All Rights Reserved
      </div>
      <div class="credits">
        Designed by <a href="https://x.com/itx_baiita">Mujahhid Y Baita</a>
      </div>
    </div>
  </div>

</footer><!-- End Footer -->

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  
<style>

.main-carousel .carousel-item {
    height: 70vh;
    background-size: cover;
    background-position: center;
}
.main-carousel .carousel-caption {
    background: rgba(15, 81, 17, 0.62);
    padding: 20px;
    border-radius: 10px;
}

/* Governor's Archive Section */
.governor-archive .governor-archive-card {
    position: relative;
    height: 200px;
    border-radius: 8px;
    overflow: hidden;
    background-size: cover;
    background-position: center;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    transition: transform 0.3s;
}
.governor-archive .governor-archive-card:hover {
    transform: scale(1.05);
}
.governor-archive .governor-archive-card-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.6);
    display: flex;
    align-items: center;
    justify-content: center;
}
.governor-archive .governor-archive-card h3 {
    color: #fff;
    font-size: 24px;
    font-weight: 700;
    margin: 0;
}

/*--------------------------------------------------------------
# Footer
--------------------------------------------------------------*/
.footer {
    font-size: 14px;
    background-color: #006837;
    color: #ffffffff
}

.footer .footer-content {
    padding: 0;
    border-top: 1px solid var(--border-color, #9ea59eff);
}

.footer .footer-column-image {
    background-size: cover;
    background-position: center;
    min-height: 300px;
    border-radius: 0;
    
}

.footer .footer-column-info {
    background: #006837;
}

.footer .footer-info-container {
    padding: 30px;
}

.footer .footer-column-info h3 {
    font-size: 28px;
    font-weight: 700;
    color: #ffffffff;
    margin-bottom: 15px;
}

.footer .footer-column-info p {
    margin-bottom: 20px;
    line-height: 1.6;
}

.footer .social-links a {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    border: 1px solid var(--accent-color, #007bff);
    font-size: 16px;
    color: var(--accent-color, #007bff);
    margin-right: 10px;
    transition: 0.3s;
}

.footer .social-links a:hover {
    color: var(--contrast-color, #fff);
    background: var(--accent-color, #007bff);
}

.footer .footer-legal {
    padding: 10px 0;
    background: #fff;
    color: #000;
}

.footer .copyright {
    text-align: center;
}

.footer .credits {
    padding-top: 4px;
    text-align: center;
    font-size: 13px;
}

/*--------------------------------------------------------------
# Archive Section
--------------------------------------------------------------*/
.archive .archive-filters {
  padding: 0;
  margin: 0 auto 25px auto;
  list-style: none;
  text-align: center;
  background: var(--surface-color);
  border-radius: 50px;
  padding: 2px 15px;
  box-shadow: 0 2px 15px rgba(0, 0, 0, 0.08);
}

.archive .archive-filters li {
  cursor: pointer;
  display: inline-block;
  padding: 10px 15px;
  font-size: 14px;
  font-weight: 600;
  line-height: 1;
  text-transform: uppercase;
  color: var(--default-color);
  margin: 0 3px;
  transition: all 0.3s ease-in-out;
}

.archive .archive-filters li:hover,
.archive .archive-filters li.filter-active {
  color: var(--accent-color);
}

.archive .archive-item {
  margin-bottom: 30px;
}

.archive .archive-wrap {
  transition: 0.3s;
  position: relative;
  overflow: hidden;
  z-index: 1;
  background: rgba(0, 0, 0, 0.6);
  border-radius: 8px;
}

.archive .archive-wrap::before {
  content: "";
  background: rgba(0, 0, 0, 0.6);
  position: absolute;
  left: 30px;
  right: 30px;
  top: 30px;
  bottom: 30px;
  transition: all 0.3s;
  z-index: 2;
  opacity: 0;
}

.archive .archive-wrap img {
  transition: 0.3s;
  width: 100%;
  height: 250px;
  object-fit: cover;
}

.archive .archive-wrap .archive-info {
  opacity: 0;
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  text-align: center;
  z-index: 3;
  transition: all 0.3s;
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
}

.archive .archive-wrap .archive-info h4 {
  font-size: 20px;
  color: #fff;
  font-weight: 600;
}

.archive .archive-wrap .archive-info h4 a {
  color: #fff;
}

.archive .archive-wrap .archive-info p {
  color: #fff;
  font-size: 14px;
  text-transform: uppercase;
  padding: 0;
  margin: 0;
}

.archive .archive-wrap .archive-info div {
  margin-top: 20px;
}

.archive .archive-wrap .archive-info div a {
  color: #fff;
  margin: 0 5px;
  width: 36px;
  height: 36px;
  background-color: rgba(0, 0, 0, 0.4);
  border-radius: 50px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  transition: 0.3s;
}

.archive .archive-wrap .archive-info div a:hover {
  background-color: var(--accent-color);
}

.archive .archive-wrap:hover::before {
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  opacity: 1;
}

.archive .archive-wrap:hover .archive-info {
  opacity: 1;
}

.archive .archive-wrap:hover img {
  transform: scale(1.1);
}

.btn-get-started {
    font-family: var(--heading-font);
    font-weight: 500;
    font-size: 16px;
    letter-spacing: 1px;
    display: inline-block;
    padding: 12px 32px;
    border-radius: 8px;
    transition: 0.5s;
    margin-top: 20px;
    color: var(--contrast-color);
    background: var(--accent-color);
}

/* Upcoming Routine Section */
.upcoming-routine {
    padding: 60px 0;
}
.routine-day-group .routine-date-header {
    font-size: 22px;
    font-weight: 700;
    color: var(--default-color);
    padding-bottom: 10px;
    margin-bottom: 20px;
    border-bottom: 2px solid var(--accent-color);
}
.timeline-container-homepage {
    position: relative;
}
.timeline-container-homepage::before {
    content: '';
    position: absolute;
    top: 5px;
    left: 15px;
    height: calc(100% - 10px);
    width: 3px;
    background: #e9ecef;
    border-radius: 2px;
}
.timeline-item-homepage {
    padding-left: 50px;
    padding-bottom: 20px;
    position: relative;
}
.timeline-item-homepage::before {
    content: '';
    position: absolute;
    left: 15px;
    transform: translateX(-50%);
    top: 5px;
    width: 15px;
    height: 15px;
    border-radius: 50%;
    background: #fff;
    border: 3px solid var(--accent-color);
    z-index: 1;
}
.timeline-item-time-homepage {
    font-weight: bold;
    color: #555;
    margin-bottom: 5px;
}
.timeline-item-content-homepage h4 {
    font-size: 18px;
    font-weight: 600;
    margin-bottom: 5px;
}
.timeline-item-content-homepage .location {
    font-size: 14px;
    color: #6c757d;
    margin-bottom: 0;
}
</style>



<!-- Vendor JS Files -->

<script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
<script src="assets/vendor/php-email-form/validate.js"></script>
<script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
<script src="assets/vendor/fullcalendar/core-4.3.1/main.js"></script>
<script src="assets/vendor/echarts/echarts.js"></script>
<script src="assets/vendor/bootstrap/js/bootstrap.bundle.js"></script>
<script src="assets/vendor/tinymce/tinymce.min.js"></script>
  <!-- Vendor JS Files -->
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
  <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>

  <!-- Main JS File -->
  <script src="assets/js/main.js"></script>

</body>

</html>