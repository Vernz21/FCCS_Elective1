<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

<style>

    /* ORIGINAL BACKGROUND */
    .bg {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100vh;
        background-image: url('{{ asset('images/default.png') }}');
        background-size: cover;
        background-position: center;
        z-index: -2;
    }

    /* COLLAGE LOGIN BACKGROUND */
    .login-bg {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100vh;
        background-image: url('{{ asset('images/bglogin.png') }}');
        background-size: cover;
        background-position: center;
        opacity: 0;
        z-index: -1;
        pointer-events: none;
        animation: fadeInBG 1.5s ease-in-out forwards;
    }

    @keyframes fadeInBG {
        0% {
            opacity: 0;
            transform: scale(1.05);
        }
        100% {
            opacity: 0.27;
            transform: scale(1);
        }
    }

    /* MODAL BACKGROUND */
    .modal {
        display: none;
        position: fixed;
        z-index: 9999;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        backdrop-filter: blur(4px);
        background: rgba(0,0,0,0.4);
    }

    /* MODAL BOX */
    .modal-content {
        background: #fff;
        width: 50%;
        padding: 25px;
        margin: 6% auto;
        border-radius: 12px;
        animation: popIn 0.25s ease-out;
        max-height: 70vh;
        overflow-y: auto;
    }

    /* MODAL ANIMATION */
    @keyframes popIn {
        0% {
            transform: scale(0.85);
            opacity: 0;
        }
        100% {
            transform: scale(1);
            opacity: 1;
        }
    }

    /* CLOSE BUTTON */
    .close {
        float: right;
        font-size: 28px;
        cursor: pointer;
        font-weight: bold;
    }

    .close:hover {
        color: red;
    }

    /* TERMS LINKS */
    .terms a {
        cursor: pointer;
        color: #0077cc;
        text-decoration: underline;
    }

</style>

</head>

<body>

    <div class="login-bg"></div>
    <div class="bg"></div>

    @if (session('error'))
        <p style="color:red; text-align:center;">{{ session('error') }}</p>
    @endif

    <img src='../images/logo2.png' class="login-logo2">

    <div class="login-container">
        <img src='../images/logo1.png' class="login-logo1">

        <div class="login-card">
            <h2>Sign In</h2>

            <form action="{{ route('login.post') }}" method="POST">
                @csrf

                <input type="email" name="email" placeholder="Email:" class="input-field" required>
                <input type="password" name="password" placeholder="Password:" class="input-field" required>

                <button type="submit" class="login-btn">Log In</button>
            </form>

            <p class="terms">
                By clicking continue, you agree to our 
                <a onclick="openModal('termsModal')">Terms of Service</a> and 
                <a onclick="openModal('privacyModal')">Privacy Policy</a>
            </p>
        </div>
    </div>


<!-- TERMS OF SERVICE MODAL -->
<div id="termsModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal('termsModal')">&times;</span>
        <h2>Terms of Service</h2>
        <p><strong>Welcome to the First City Crescent School (FCCS) Information System.</strong><br>
        By accessing or using this system, you agree to the following terms:</p>

        <p><strong>1. Authorized Use Only</strong><br>
        This system is intended for use by enrolled students, faculty, staff, and authorized school personnel. Any unauthorized access or misuse is strictly prohibited.</p>

        <p><strong>2. Accuracy of Information</strong><br>
        Users are responsible for providing accurate and up-to-date information. Any falsified or misleading data may result in restricted access or disciplinary action.</p>

        <p><strong>3. Account Security</strong><br>
        You are responsible for maintaining the confidentiality of your login credentials. Do not share your account or password with anyone.</p>

        <p><strong>4. System Activity Monitoring</strong><br>
        FCCS reserves the right to monitor system activity to ensure system integrity, security, and compliance with school policies.</p>

        <p><strong>5. Prohibited Actions</strong><br>
        Users may NOT:<br>
        • Attempt to hack, modify, or disrupt the system<br>
        • Access information not assigned to them<br>
        • Upload harmful files or malicious code<br>
        • Use the system for non-school-related activities</p>

        <p><strong>6. Changes to the System</strong><br>
        FCCS may update or improve this platform at any time without notice.</p>

        <p><strong>7. Acceptance of Terms</strong><br>
        By continuing to use this system, you acknowledge that you have read, understood, and agreed to these Terms of Service.</p>
    </div>
</div>

<!-- PRIVACY POLICY MODAL -->
<div id="privacyModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal('privacyModal')">&times;</span>
        <h2>Privacy Policy</h2>

        <p>The First City Crescent School (FCCS) is committed to protecting your personal information. This Privacy Policy explains how your data is collected, used, and safeguarded.</p>

        <p><strong>1. Information We Collect</strong><br>
        The system may collect:<br>
        • Student and personnel profile information<br>
        • Login details<br>
        • System activity logs<br>
        • Uploaded documents for academic or administrative use</p>

        <p><strong>2. How We Use Your Information</strong><br>
        Your data is used to:<br>
        • Verify your identity<br>
        • Provide access to school services<br>
        • Maintain accurate academic and administrative records<br>
        • Improve campus systems and user experience</p>

        <p><strong>3. Data Protection</strong><br>
        FCCS implements reasonable security measures to prevent unauthorized access, alteration, or loss of your information.</p>

        <p><strong>4. Who Has Access</strong><br>
        Only authorized FCCS administrators and faculty may access your information for official purposes.</p>

        <p><strong>5. Data Sharing</strong><br>
        Your information will not be sold, traded, or shared with outside parties except when required by law or with your consent.</p>

        <p><strong>6. User Rights</strong><br>
        You may request correction of inaccurate information or inquire about how your data is being used by contacting the FCCS Administration Office.</p>

        <p><strong>7. Policy Updates</strong><br>
        This Privacy Policy may be updated periodically. Continued use of the system signifies acceptance of the revised policy.</p>
    </div>
</div>


<!-- MODAL SCRIPT -->
<script>
function openModal(id) {
    document.getElementById(id).style.display = "block";
}

function closeModal(id) {
    document.getElementById(id).style.display = "none";
}

window.onclick = function(event) {
    let terms = document.getElementById("termsModal");
    let privacy = document.getElementById("privacyModal");

    if (event.target === terms) terms.style.display = "none";
    if (event.target === privacy) privacy.style.display = "none";
}
</script>

</body>
</html>
