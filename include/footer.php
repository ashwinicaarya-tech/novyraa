<?php
/**
 * Footer - Common Footer & Login Modal
 * Includes footer, login/signup forms, and JavaScript files
 */
?>
<!-- ======================== LOGIN OFFCANVAS ======================== -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="lofc">
    <div class="offcanvas-header">
        <div class="d-flex align-items-center gap-2">
            <div class="logo-i" style="width:30px;height:30px;font-size:.8rem"><i class="fa-solid fa-layer-group"></i></div>
            <h5 class="offcanvas-title mb-0">Novyraa</h5>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" style="filter:invert(1)"></button>
    </div>
    <div class="offcanvas-body p-4">
        <div class="tab-switch"><button class="tab-sw-btn on" id="tabLogin" onclick="swTab('login')">Log In</button><button class="tab-sw-btn" id="tabSignup" onclick="swTab('signup')">Sign Up</button></div>
        <!-- Login -->
        <div id="fLogin">
            <div id="loginErr" class="err-msg"><i class="fa-solid fa-circle-exclamation me-1"></i><span id="loginErrMsg">Invalid email or password.</span></div>
            <label class="olbl"><i class="fa-regular fa-envelope me-1"></i>Email address</label>
            <input class="oinp" type="email" id="loginEmail" placeholder="you@company.com">
            <label class="olbl"><i class="fa-solid fa-lock me-1"></i>Password</label>
            <input class="oinp" type="password" id="loginPass" placeholder="********">
            <div class="text-end mb-3" style="margin-top:-8px"><a href="#" style="font-size:.8rem;color:var(--pur)">Forgot password?</a></div>
            <button class="bgrd btn w-100 py-3 fw-semibold fs-6" id="loginBtn" onclick="doLogin()">Log In <i class="fa-solid fa-arrow-right ms-1 fa-sm"></i></button>
            <div class="odiv">or continue with</div>
            <button class="oauth" onclick="quickLogin('google')"><i class="fa-brands fa-google me-2"></i>Continue with Google</button>
            <button class="oauth" onclick="quickLogin('github')"><i class="fa-brands fa-github me-2"></i>Continue with GitHub</button>
            <p class="text-center mt-4" style="font-size:.82rem;color:var(--tx3)">Don't have an account? <a href="#" style="color:var(--pur)" onclick="swTab('signup');return false">Sign up free</a></p>
        </div>
        <!-- Sign Up -->
        <div id="fSignup" style="display:none">
            <div id="signupErr" class="err-msg"><i class="fa-solid fa-circle-exclamation me-1"></i><span id="signupErrMsg">Please fill all fields.</span></div>
            <label class="olbl"><i class="fa-regular fa-user me-1"></i>Full name</label>
            <input class="oinp" type="text" id="signupName" placeholder="Jane Smith">
            <label class="olbl"><i class="fa-regular fa-envelope me-1"></i>Work email</label>
            <input class="oinp" type="email" id="signupEmail" placeholder="you@company.com">
            <label class="olbl"><i class="fa-solid fa-lock me-1"></i>Password</label>
            <input class="oinp" type="password" id="signupPass" placeholder="Min. 8 characters">
            <button class="bgrd btn w-100 py-3 fw-semibold fs-6" id="signupBtn" onclick="doSignup()">Create Free Account <i class="fa-solid fa-arrow-right ms-1 fa-sm"></i></button>
            <div class="odiv">or sign up with</div>
            <button class="oauth" onclick="quickLogin('google')"><i class="fa-brands fa-google me-2"></i>Continue with Google</button>
            <button class="oauth" onclick="quickLogin('github')"><i class="fa-brands fa-github me-2"></i>Continue with GitHub</button>
            <p class="text-center mt-3" style="font-size:.76rem;color:var(--tx3)">By signing up, you agree to our <a href="#" style="color:var(--pur)">Terms</a> &amp; <a href="#" style="color:var(--pur)">Privacy Policy</a></p>
        </div>
    </div>
</div>

<!-- FOOTER -->
<footer id="foot">
    <div class="container">
        <div class="row g-5 mb-5">
            <div class="col-lg-4">
                <a class="d-flex align-items-center gap-2 mb-3" href="index.php" style="font-size:1.15rem;font-weight:700;color:var(--tx)">
                    <div class="logo-i"><i class="fa-solid fa-layer-group"></i></div>
                    Novyraa
                </a>
                <p style="font-size:.875rem;color:var(--tx3);line-height:1.65;max-width:280px">The most powerful AI automation platform for modern teams.</p>
                <div class="d-flex gap-2 mt-3"><input class="nli" type="email" placeholder="your@email.com" style="max-width:200px"><button class="bgrd btn px-3 py-2" style="font-size:.85rem;white-space:nowrap">Subscribe</button></div>
            </div>
            <div class="col-6 col-md-2 fcol">
                <h5>Product</h5>
                <a href="features.php">Features</a><a href="pricing.php">Pricing</a><a href="#">Changelog</a><a href="#">Status</a>
            </div>
            <div class="col-6 col-md-2 fcol">
                <h5>Resources</h5>
                <a href="how-it-works.php">How It Works</a><a href="features.php">Features</a><a href="#">API Reference</a><a href="#">Blog</a><a href="#">Community</a>
            </div>
            <div class="col-6 col-md-2 fcol">
                <h5>Company</h5>
                <a href="about.php">About</a><a href="#">Careers</a><a href="#">Press</a><a href="#">Privacy</a><a href="#">Terms</a>
            </div>
        </div>
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 pt-4" style="border-top:1px solid var(--bd)">
            <p style="font-size:.8rem;color:var(--tx3);margin:0">© 2025 Novyraa, Inc. All rights reserved by <a target="_blank" class="text-primary fw-bold" href="https://bestwpware.com/">Bestwpware</a> <br> Distributed by <a target="_blank" class="text-primary fw-bold" href="https://themewagon.com">ThemeWagon</a> </p>
            <div class="d-flex gap-2"><a href="#" class="sico"><i class="fa-brands fa-x-twitter"></i></a><a href="#" class="sico"><i class="fa-brands fa-github"></i></a><a href="#" class="sico"><i class="fa-brands fa-linkedin-in"></i></a><a href="#" class="sico"><i class="fa-brands fa-discord"></i></a></div>
        </div>
    </div>
</footer>
</div>
<!-- /landing -->

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- jQuery (required by Magnific Popup) -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<!-- AOS JS -->
<script src="js/aos.js"></script>
<!-- Swiper JS -->
<script src="js/swiper-bundle.min.js"></script>
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<!-- Magnific Popup -->
<script src="js/jquery.magnific-popup.min.js"></script>
<!-- Main JS -->
<script src="js/main.js"></script>
</body>
</html>
