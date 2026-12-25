<footer id="contact" class="footer">

  <!-- Main footer -->
  <div class="footer-main">
    <div class="container">

      <!-- Top Brand Row: 3 cols -->
      <div class="row gy-4 mb-4 pb-4 footer-brand-row-wrap">

        <!-- Col 1: Logo + Desc -->
        <div class="col-lg-4 col-md-12">
          <a href="/" class="footer-brand d-inline-block mb-3">
            <img src="{{ asset('assets/img/casht/casht_logo.webp') }}?v={{ filemtime(public_path('assets/img/casht/casht_logo.webp')) }}" alt="CASHT Logo" />
          </a>
          <p class="footer-desc mb-0">
            CASHT is an industry-integrated education system connecting professional education
            with real skills, workplace competence, and global career opportunities.
          </p>
        </div>

        <!-- Col 2: Contact Info -->
        <div class="col-lg-4 col-md-6">
          <h4 class="footer-heading">Contact Us</h4>
          <ul class="footer-contact-list">
            <li>
              <i class="bi bi-envelope-fill"></i>
              <a href="mailto:info@casht.edu.pk">info@casht.edu.pk</a>
            </li>
            <li>
              <i class="bi bi-telephone-fill"></i>
              <a href="tel:+92518747555">(+92) 51-8747555</a>
            </li>
            <li>
              <i class="bi bi-whatsapp"></i>
              <a href="https://wa.me/923000729710" target="_blank">(+92) 300-0729710</a>
            </li>
            <li>
              <i class="bi bi-geo-alt-fill"></i>
              <a href="https://maps.app.goo.gl/5WZCuNRdHAY2KkHU6" target="_blank" rel="noopener noreferrer">
                B-85, Satellite Town <br>
                Rawalpindi 46300 <br>
                Pakistan
              </a>
            </li>
          </ul>
        </div>

        <!-- Col 3: Social Media -->
        <div class="col-lg-4 col-md-6">
          <h4 class="footer-heading">Follow Us</h4>
          <p class="footer-social-desc">Stay connected with CASHT on social media for <br>updates and
            opportunities.</p>
          <div class="footer-social-icons">
            <a href="https://www.facebook.com/cashtrwp" target="_blank" class="footer-social-btn" aria-label="Facebook">
              <i class="bi bi-facebook"></i>
              <span>Facebook</span>
            </a>
            <a href="https://www.instagram.com/cashtrwp/" target="_blank" class="footer-social-btn"
              aria-label="Instagram">
              <i class="bi bi-instagram"></i>
              <span>Instagram</span>
            </a>
            <a href="https://www.linkedin.com/company/cashtrwp" target="_blank" class="footer-social-btn"
              aria-label="LinkedIn">
              <i class="bi bi-linkedin"></i>
              <span>LinkedIn</span>
            </a>
            <a href="https://www.youtube.com/channel/UCgGhJB_zRq68m39OnNpbr_Q" target="_blank" class="footer-social-btn"
              aria-label="YouTube">
              <i class="bi bi-youtube"></i>
              <span>YouTube</span>
            </a>

          </div>
        </div>

      </div>

      <!-- Divider -->
      <!-- <div class="footer-brand-divider mb-4"></div> -->

      <!-- Links Row: 4 columns -->
      <div class="row gy-4" style="display:none;">

        <!-- Col 1: About CASHT -->
        <div class="col-lg-3 col-md-6">
          <h4 class="footer-heading">About CASHT</h4>
          <ul class="footer-links">
            <li><a href="/about"><i class="bi bi-chevron-right"></i> About CASHT</a></li>
            <li><a href="/about/vision"><i class="bi bi-chevron-right"></i> Vision &amp; Mission</a></li>
            <li><a href="/about/leadership"><i class="bi bi-chevron-right"></i> Leadership</a></li>
            <li><a href="/about/legal"><i class="bi bi-chevron-right"></i> Legal Status</a></li>
            <li><a href="/about/recognition"><i class="bi bi-chevron-right"></i> Academic Recognition</a></li>
          </ul>
        </div>

        <!-- Col 2: Schools & Institutes -->
        <div class="col-lg-3 col-md-6">
          <h4 class="footer-heading">Schools &amp; Institutes</h4>
          <ul class="footer-links">
            <li><a href="https://ciht.casht.edu.pk/"><i class="bi bi-chevron-right"></i> Institute of Health &amp;
                Technology</a></li>
            <li><a href="https://csmt.casht.edu.pk/"><i class="bi bi-chevron-right"></i> School of Medical
                Technologies</a></li>
            <li><a href="https://csl.casht.edu.pk/"><i class="bi bi-chevron-right"></i> School of Languages</a></li>
            <li><a href="https://css.casht.edu.pk/"><i class="bi bi-chevron-right"></i> School of Skills</a></li>
            <li><a href="#"><i class="bi bi-chevron-right"></i> Institute of Research &amp;
                Innovation</a></li>
            <li><a href="#"><i class="bi bi-chevron-right"></i> International Career Exchange</a>
            </li>
          </ul>
        </div>

        <!-- Col 3: Programs -->
        <div class="col-lg-3 col-md-6">
          <h4 class="footer-heading">Programs</h4>
          <ul class="footer-links">
            <li><a href="/programs/academic"><i class="bi bi-chevron-right"></i> Academic Programs</a></li>
            <li><a href="/programs/language"><i class="bi bi-chevron-right"></i> Language Programs</a></li>
            <li><a href="/programs/skills"><i class="bi bi-chevron-right"></i> Skills &amp; Certifications</a></li>
            <li><a href="/programs/global"><i class="bi bi-chevron-right"></i> Global Pathways</a></li>
          </ul>
        </div>

        <!-- Col 4: Connect -->
        <div class="col-lg-3 col-md-6">
          <h4 class="footer-heading">Connect</h4>
          <ul class="footer-links">
            <li><a href="/contact"><i class="bi bi-chevron-right"></i> Contact</a></li>
            <li><a href="/careers"><i class="bi bi-chevron-right"></i> Careers</a></li>
            <li><a href="/community"><i class="bi bi-chevron-right"></i> Community</a></li>
            <li><a href="/downloads"><i class="bi bi-chevron-right"></i> Downloads</a></li>
          </ul>
        </div>

      </div>
    </div>
  </div>

  <!-- Bottom bar -->
  <div class="footer-bottom">
    <div class="container d-flex flex-wrap align-items-center justify-content-between gap-2">
      <p class="mb-0">© 2017 - {{ date('Y') }} <strong>CASHT</strong>. All rights reserved.</p>
      <div class="footer-bottom__links">
        <a href="{{ url('/page/impressum') }}">Impressum</a>
        <span>·</span>
        <a href="{{ url('/page/disclaimer') }}">Disclaimer</a>
        <span>·</span>

        <a href="{{ url('/page/privacy') }}">Privacy Policy</a>
        <span>·</span>
        <a href="{{ url('/page/terms') }}">Terms of Use</a>
      </div>
    </div>
  </div>

</footer>