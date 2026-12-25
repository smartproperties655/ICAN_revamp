<footer id="contact" class="footer">
    <div class="container footer-top">
        <div class="row gy-5">

            <!-- Column 1 — About CASHT -->
            <div class="col-lg-3 col-md-6 footer-about">
                <a href="{{ url('/') }}" class="d-flex align-items-center mb-3">
                    <img src="{{ asset('assets/img/csl-logo.webp') }}" class="footer_logo" alt="CASHT Logo">
                </a>
                <p class="footer-desc">
                    CASHT is an industry-integrated education system connecting professional education with real skills,
                    workplace competence, and global career opportunities.
                </p>
                <div class="social-links d-flex mt-4 gap-2">
                    <a href="https://facebook.com" target="_blank" aria-label="Facebook"><i
                            class="bi bi-facebook"></i></a>
                    <a href="https://instagram.com" target="_blank" aria-label="Instagram"><i
                            class="bi bi-instagram"></i></a>
                    <a href="https://linkedin.com" target="_blank" aria-label="LinkedIn"><i
                            class="bi bi-linkedin"></i></a>
                    <a href="https://youtube.com" target="_blank" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
                    <a href="https://wa.me/xxxxxxxxxx" target="_blank" aria-label="WhatsApp"><i
                            class="bi bi-whatsapp"></i></a>
                </div>
            </div>

            <!-- Column 2 — Schools & Institutes -->
            <div class="col-lg-3 col-md-6 footer-links">
                <h4>Schools &amp; Institutes</h4>
                <ul>
                    <li><a href="https://ciht.casht.edu.pk/">Institute of Health &amp; Technology</a></li>
                    <li><a href="https://csmt.casht.edu.pk/">School of Medical Technologies</a></li>
                    <li><a href="https://csl.casht.edu.pk/">School of Languages</a></li>
                    <li><a href="https://css.casht.edu.pk/">School of Skills</a></li>
                    <li><a href="#">Institute of Research &amp; Innovation</a></li>
                    <li><a href="#">International Career Exchange</a></li>
                </ul>
            </div>

            <!-- Column 3 — Programs -->
            <div class="col-lg-3 col-md-6 footer-links">
                <h4>Programs</h4>
                <ul>
                    <li><a href="{{ url('/programs/academic') }}">Academic Programs</a></li>
                    <li><a href="{{ url('/programs/language') }}">Language Programs</a></li>
                    <li><a href="{{ url('/programs/skills') }}">Skills &amp; Certifications</a></li>
                    <li><a href="{{ url('/programs/global') }}">Global Pathways</a></li>
                </ul>

                <h4 class="mt-4">About CASHT</h4>
                <ul>
                    <li><a href="{{ url('/about') }}">About CASHT</a></li>
                    <li><a href="{{ url('/about/vision') }}">Vision &amp; Mission</a></li>
                    <li><a href="{{ url('/about/leadership') }}">Leadership</a></li>
                    <li><a href="{{ url('/about/legal') }}">Legal Status</a></li>
                    <li><a href="{{ url('/about/recognition') }}">Academic Recognition</a></li>
                </ul>
            </div>

            <!-- Column 4 — Connect -->
            <div class="col-lg-3 col-md-6 footer-links">
                <h4>Connect</h4>
                <ul>
                    <li><a href="{{ url('/contact') }}">Contact</a></li>
                    <li><a href="{{ url('/careers') }}">Careers</a></li>
                    <li><a href="{{ url('/community') }}">Community</a></li>
                    <li><a href="{{ url('/downloads') }}">Downloads</a></li>
                </ul>

                <div class="footer-contact mt-4">
                    <p class="mb-2">
                        <i class="bi bi-envelope-fill me-2"></i>
                        <a href="mailto:info@casht.edu.pk" class="footer-link">info@casht.edu.pk</a>
                    </p>
                    <p class="mb-1">
                        <i class="bi bi-telephone-fill me-2"></i>
                        <a href="tel:+92518747555" class="footer-link">(+92) 51-8747555</a>
                    </p>
                    <p class="mb-2">
                        <i class="bi bi-phone-fill me-2"></i>
                        <a href="tel:+923000729710" class="footer-link">(+92) 300-0729710</a>
                    </p>
                    <p>
                        <i class="bi bi-geo-alt-fill me-2"></i>
                        85، B-Block, Satellite Town, Rawalpindi
                    </p>
                    <a href="https://maps.app.goo.gl/5WZCuNRdHAY2KkHU6" target="_blank"
                        class="btn btn-sm btn-outline-light mt-1 footer-link">
                        <i class="bi bi-map me-1"></i> View on Map
                    </a>
                </div>
            </div>

        </div>
    </div>

    <!-- Footer Bottom -->
    <div class="container copyright text-center mt-5 pt-3 border-top border-secondary">
        <p class="mb-0">
            <strong class="sitename">CASHT Education System</strong> &nbsp;|&nbsp;
            © {{ date('Y') }} CASHT. All rights reserved.
        </p>
    </div>
</footer>