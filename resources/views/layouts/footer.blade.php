<footer class="footer">
    <div class="footer-container">
        <!-- Brand & Social -->
        <div class="footer-brand">
            <a href="{{ url('/') }}" class="footer-logo">
                <img src="{{ asset('images/logoB.jpeg') }}" alt="CAPITAL TAXPLUS Logo">
                <span class="footer-brand-name">CAPITAL TAXPLUS</span>
            </a>
            <p>Your trusted partner in smart tax planning and financial growth.</p>
            <div class="footer-social">
                <a href="https://www.facebook.com/profile.php?id=61556642542120&mibextid=ZbWKwL" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                <a href="https://x.com/capitaltaxplus?t=Kc6_1TNaw6DYo-oj6Gkr6A&s=09" target="_blank" rel="noopener noreferrer" aria-label="Twitter"><i class="bi bi-twitter-x"></i></a>
                <a href="https://www.instagram.com/capitaltaxplus?utm_source=qr&igsh=a3JxdHEwaHljaXZj" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                <a href="https://www.linkedin.com/in/capital-taxplus-8ba06a2b4?utm_source=share&utm_campaign=share_via&utm_content=profile&utm_medium=android_app" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
                <a href="https://www.youtube.com/@CapitalTaxplus" target="_blank" rel="noopener noreferrer" aria-label="Youtube"><i class="bi bi-youtube"></i></a>
                <a href="https://www.threads.net/@capitaltaxplus" target="_blank" rel="noopener noreferrer" aria-label="Threads"><i class="bi bi-threads"></i></a>
                <a href="https://whatsapp.com/channel/0029VaOoAotDDmFdYmtTa01m" target="_blank" rel="noopener noreferrer" aria-label="Whatsapp"><i class="bi bi-whatsapp"></i></a>
                <a href="https://t.me/+9MkrZI8jip1jYmNl" target="_blank" rel="noopener noreferrer" aria-label="Telegram"><i class="bi bi-telegram"></i></a>
            </div>
        </div>

        <div class="footer-links">
            <!-- Navigation -->
            <div class="footer-section">
                <h4>Company</h4>
                <ul>
                    <li><a href="{{ url('/') }}">Home</a></li>
                    <li><a href="{{ url('/about') }}">About Us</a></li>
                    <li><a href="{{ url('/services') }}">Services</a></li>
                    <li><a href="{{ url('/contact') }}">Contact Us</a></li>
                </ul>
            </div>

            <!-- Contact -->
            <div class="footer-section">
                <h4>Contact Us</h4>
                <ul>
                    <!-- <li>
                        <i class="bi bi-envelope-fill"></i>
                        <a href="mailto:info@capitaltaxplus.com">info@capitaltaxplus.com</a>
                    </li> -->
                    <li>
                        <i class="bi bi-envelope-fill"></i>
                        <a href="mailto:support@capitaltaxplus.com">support@capitaltaxplus.com</a>
                    </li>
                    <li>
                        <i class="bi bi-telephone-fill"></i>
                        <a href="tel:+918926130200">+91 8926130200</a>
                    </li>
                </ul>
            </div>

            <!-- Location -->
            <div class="footer-section">
                <h4>Our Locations</h4>
                <ul class="location-list">
                    <li>
                        <i class="bi bi-geo-alt-fill text-primary"></i>
                        <span>
                            <strong>HEAD OFFICE (Konark)</strong><br>
                            Ward No 02, Plot No 658, Junei, near Mallikai Temple, Konark, Odisha 752111
                        </span>
                    </li>
                    <!-- <li class="mt-3">
                        <i class="bi bi-diagram-2-fill text-primary"></i>
                        <span>
                            <strong>BRANCH (Bhubaneswar)</strong><br>
                            Delta Square, Plot No 2456, Axis Bank Building, High School Rd, near Govt, Satabdi Nagar, Delta Colony, Bhubaneswar, Odisha 751003
                        </span>
                    </li>
                    <li class="mt-3">
                        <i class="bi bi-diagram-2-fill text-primary"></i>
                        <span>
                            <strong>BRANCH (Puri)</strong><br>
                            Plot No 27, in front of Kadalibari U.P School, Gopal Nagar, Charinala, Puri, Odisha 752002
                        </span>
                    </li> -->
                </ul>
            </div>
        </div>
    </div>
    
    <div class="footer-divider"></div>

    <div class="footer-bottom-container">
        <div class="footer-copyright">
            <p>&copy; {{ date('Y') }} Capital Taxplus. All rights reserved.</p>
        </div>
        <div class="footer-legal">
            <a href="{{ url('/terms') }}" target="_blank" rel="noopener noreferrer">Terms of Use</a>
            <a href="{{ url('/privacy-policy') }}" target="_blank" rel="noopener noreferrer">Privacy Policy</a>
            <!-- <a href="{{ url('/refund-policy') }}">Refund Policy</a>
            <a href="{{ url('/cookies-policy') }}">Cookies Policy</a> -->
            <a href="{{ route('user.faq') }}">FAQ's</a>
        </div>
    </div>
</footer>