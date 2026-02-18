<!-- resources/views/layouts/welcome-footer.blade.php -->
<footer class="welcome-footer">
    <div class="footer-container">
        <!-- Main Footer Content - Pink Background -->
        <div class="footer-main">
            <!-- Left Side - Logo + Vertical Line + Paragraph -->
            <div class="footer-left">
                <div class="logo-paragraph-wrapper">
                    <!-- Logo -->
                    <div class="footer-logo-wrapper">
                        <img src="{{ asset('acfi.png') }}" alt="ACFI Logo" class="footer-logo-img">
                    </div>
                    
                    <!-- Vertical Line -->
                    <div class="vertical-line"></div>
                    
                    <!-- Paragraph -->
                    <div class="footer-paragraph-wrapper">
                        <p class="footer-paragraph">
                            Arriesgado College Foundation, Inc. is a private, non-stock, non-profit educational institution 
                            in Tagum City, Davao del Norte, Philippines, committed to providing accessible, quality education 
                            across multiple levels. It was founded in 1989 by spouses Vicente C. Arriesgado, Sr. and Maria Clara A. 
                            Arriesgado, MD with the mission of serving students—especially those less fortunate—by offering 
                            affordable tuition and strong academic support.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Right Side - Contact Information with Icons -->
            <div class="footer-right">
                <div class="contact-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <span>Bonifacio St., Magugpo Poblacion,<br>Tagum City, Davao del Norte, Philippines</span>
                </div>
                <div class="contact-item">
                    <i class="fas fa-envelope"></i>
                    <a href="mailto:support@acfi.edu.ph">support@acfi.edu.ph</a>
                </div>
                <div class="contact-item">
                    <i class="fas fa-phone-alt"></i>
                    <a href="tel:+63842161234">(084) 216-1234</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Copyright Section - Full Width White Background -->
    <div class="copyright-fullwidth">
        <div class="copyright-container">
            <div class="copyright-text">
                Copyright © 2026. <strong>ACFI – Arriesgado College Foundation, Inc.</strong> All Rights Reserved
            </div>
            <div class="legal-links">
                <a href="#">Terms and Conditions</a>
                <span class="separator">|</span>
                <a href="#">Privacy Policy</a>
            </div>
        </div>
    </div>
</footer>

<style>
    /* Welcome Footer Styles - Pink Background (#ff1894) */
    .welcome-footer {
        background: #ff1894;
        color: white;
        margin-top: 50px;
        padding: 50px 0 0;
        font-family: 'Poppins', sans-serif;
    }

    .footer-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 30px;
    }

    /* Main Footer Content - Flex Layout */
    .footer-main {
        display: flex;
        justify-content: space-between;
        gap: 60px;
        margin-bottom: 40px;
    }

    /* Left Side - Logo + Vertical Line + Paragraph */
    .footer-left {
        flex: 1.5;
    }

    .logo-paragraph-wrapper {
        display: flex;
        align-items: flex-start;
        gap: 25px;
    }

    /* Logo Styles */
    .footer-logo-wrapper {
        flex-shrink: 0;
    }

    .footer-logo-img {
        width: 100px;
        height: auto;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        transition: transform 0.3s ease;
    }

    .footer-logo-img:hover {
        transform: scale(1.05);
    }

    /* Vertical Line */
    .vertical-line {
        width: 3px;
        height: auto;
        align-self: stretch;
        background: linear-gradient(180deg, rgba(255,255,255,0.2) 0%, rgba(255,255,255,1) 50%, rgba(255,255,255,0.2) 100%);
        border-radius: 3px;
        flex-shrink: 0;
    }

    /* Paragraph Wrapper */
    .footer-paragraph-wrapper {
        flex: 1;
    }

    .footer-paragraph {
        color: white;
        font-size: 17px;
        line-height: 1.8;
        margin: 0;
        text-align: left;
        opacity: 0.95;
        font-weight: 400;
    }

    /* Right Side - Contact Information */
    .footer-right {
        flex: 0.8;
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .contact-item {
        display: flex;
        align-items: flex-start;
        gap: 15px;
        color: white;
        font-size: 16px;
        line-height: 1.6;
    }

    .contact-item i {
        font-size: 22px;
        color: white;
        min-width: 28px;
        margin-top: 2px;
    }

    .contact-item a {
        color: white;
        text-decoration: none;
        transition: opacity 0.3s ease;
        font-size: 16px;
    }

    .contact-item a:hover {
        opacity: 0.9;
        text-decoration: underline;
    }

    .contact-item span {
        flex: 1;
        font-size: 16px;
    }

    /* Copyright Section */
    .copyright-fullwidth {
        background: white;
        width: 100%;
        margin-top: 30px;
        padding: 25px 0;
        box-shadow: 0 -5px 20px rgba(0, 0, 0, 0.1);
    }

    .copyright-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 30px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
    }

    .copyright-text {
        color: #212529;
        font-size: 16px;
        font-weight: 400;
    }

    .copyright-text strong {
        color: #ff1894;
        font-weight: 700;
        font-size: 16px;
    }

    .legal-links {
        display: flex;
        gap: 15px;
        align-items: center;
    }

    .legal-links a {
        color: #212529;
        text-decoration: none;
        font-size: 15px;
        transition: color 0.3s ease;
        font-weight: 500;
    }

    .legal-links a:hover {
        color: #ff1894;
    }

    .separator {
        color: #ddd;
        font-size: 16px;
        font-weight: 300;
    }

    /* Responsive Design */
    @media (max-width: 1200px) {
        .logo-paragraph-wrapper {
            gap: 20px;
        }
        
        .footer-logo-img {
            width: 85px;
        }
    }

    @media (max-width: 992px) {
        .footer-main {
            flex-direction: column;
            gap: 35px;
        }

        .footer-left, .footer-right {
            width: 100%;
        }

        .logo-paragraph-wrapper {
            gap: 20px;
        }

        .footer-logo-img {
            width: 80px;
        }

        .footer-paragraph {
            font-size: 16px;
        }
    }

    @media (max-width: 768px) {
        .logo-paragraph-wrapper {
            flex-direction: column;
            align-items: center;
            gap: 15px;
        }

        .vertical-line {
            width: 80%;
            height: 3px;
            align-self: center;
            background: linear-gradient(90deg, rgba(255,255,255,0.2) 0%, rgba(255,255,255,1) 50%, rgba(255,255,255,0.2) 100%);
        }

        .footer-logo-img {
            width: 100px;
        }

        .footer-paragraph {
            font-size: 15px;
            text-align: center;
        }

        .contact-item {
            font-size: 15px;
            justify-content: center;
        }

        .copyright-container {
            flex-direction: column;
            text-align: center;
            gap: 15px;
        }

        .legal-links {
            justify-content: center;
            flex-wrap: wrap;
        }
    }
</style>