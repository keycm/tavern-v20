<div id="signInUpModal" class="modal">
    <div class="modal-content" style="background-color: #ffffff !important;">
        <span class="close-button">&times;</span>

        <div id="signInPanel" class="modal-panel active">
            <div class="modal-form-container">
                <h2 class="modal-title">Sign In</h2>
                <form id="signInForm" class="modal-form">
                    <div class="form-group" style="text-align: left;">
                        <label for="loginUsernameEmail">Username or Email</label>
                        <input type="text" id="loginUsernameEmail" name="username_email" placeholder="Enter your username or email" required>
                    </div>
                    <div class="form-group" style="text-align: left;">
                        <label for="loginPassword">Password</label>
                        <input type="password" id="loginPassword" name="password" placeholder="Enter your password" required>
                    </div>
                    <div class="form-options">
                        <a href="#" id="forgotPasswordLink">Forgot Password?</a>
                    </div>
                    <button type="submit" class="btn btn-primary modal-btn">Sign In</button>
                </form>
                <p class="modal-bottom-text">Don't have an account? <a href="#" class="switch-to-register">Register here</a></p>
            </div>
        </div>

        <div id="registerPanel" class="modal-panel">
            <div class="modal-form-container">
                <h2 class="modal-title">Register</h2>
                <form id="registerForm" class="modal-form">
                    <div class="form-group" style="text-align: left;">
                        <label for="registerName">Username</label>
                        <input type="text" id="registerName" name="username" placeholder="Enter your username" required>
                    </div>
                    <div class="form-group" style="text-align: left;">
                        <label for="registerEmail">Email Address</label>
                        <input type="email" id="registerEmail" name="email" placeholder="Enter your email address" required>
                        <div id="gmail-error-message" class="email-error-message">Only @gmail.com addresses are allowed.</div>
                    </div>
                    <div class="form-group" style="text-align: left;">
                        <label for="registerPassword">Password</label>
                        <input type="password" id="registerPassword" name="password" placeholder="Create a password" required>
                        <div id="password-validation-rules">
                            <p class="validation-rule-container">
                                <span id="length" class="validation-rule invalid">6+ characters</span>,
                                <span id="capital" class="validation-rule invalid">1 uppercase</span>,
                                <span id="special" class="validation-rule invalid">1 special</span>
                            </p>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary modal-btn">Register</button>
                </form>
                <p class="modal-bottom-text">Already have an account? <a href="#" class="switch-to-signin">Sign In here</a></p>
            </div>
        </div>
    </div>
</div>

<div id="otpModal" class="modal">
    <div class="modal-content">
        <span class="close-button">&times;</span>
        <div class="modal-form-container">
            <h2 class="modal-title">Enter Verification Code</h2>
            <form id="otpForm" class="modal-form">
                <input type="hidden" id="otpEmail" name="email">
                <div class="form-group" style="text-align: left;">
                    <label for="otp">A 6-digit code has been sent to your email.</label>
                    <input type="text" id="otp" name="otp" placeholder="Enter code" required>
                </div>
                <button type="submit" class="btn btn-primary modal-btn">Verify</button>
            </form>
        </div>
    </div>
</div>

<div id="forgotPasswordModal" class="modal">
    <div class="modal-content">
        <span class="close-button">&times;</span>
        <div class="modal-form-container">
            <h2 class="modal-title">Reset Password</h2>
            <form id="forgotPasswordForm" class="modal-form">
                <div class="form-group" style="text-align: left;">
                    <label for="forgotEmail">Enter your email to receive a reset code.</label>
                    <input type="email" id="forgotEmail" name="email" placeholder="Your email address" required>
                </div>
                <button type="submit" class="btn btn-primary modal-btn">Send Reset Code</button>
            </form>
        </div>
    </div>
</div>

<div id="resetOtpModal" class="modal">
    <div class="modal-content">
        <span class="close-button">&times;</span>
        <div class="modal-form-container">
            <h2 class="modal-title">Enter Reset Code</h2>
            <form id="resetOtpForm" class="modal-form">
                <input type="hidden" id="resetOtpEmail" name="email">
                <div class="form-group" style="text-align: left;">
                    <label for="resetOtp">A 6-digit code has been sent to your email.</label>
                    <input type="text" id="resetOtp" name="otp" placeholder="Enter code" required>
                </div>
                <button type="submit" class="btn btn-primary modal-btn">Verify Code</button>
            </form>
        </div>
    </div>
</div>

<div id="setNewPasswordModal" class="modal">
    <div class="modal-content">
        <span class="close-button">&times;</span>
        <div class="modal-form-container">
            <h2 class="modal-title">Set New Password</h2>
            <form id="setNewPasswordForm" class="modal-form">
                <input type="hidden" id="setNewPasswordEmail" name="email">
                <div class="form-group" style="text-align: left;">
                    <label for="newPassword">New Password</label>
                    <input type="password" id="newPassword" name="password" required>
                </div>
                <div class="form-group" style="text-align: left;">
                    <label for="newPasswordConfirm">Confirm New Password</label>
                    <input type="password" id="newPasswordConfirm" name="password_confirm" required>
                </div>
                <button type="submit" class="btn btn-primary modal-btn">Save New Password</button>
            </form>
        </div>
    </div>
</div>

<div id="alertModal" class="modal">
    <div class="modal-content">
        <span class="close-button">&times;</span>
        <div class="modal-form-container">
             <h2 id="alertModalTitle" class="modal-title"></h2>
             <p id="alertModalMessage" style="margin-bottom: 25px;"></p>
             <button id="alertModalOk" class="btn btn-primary">OK</button>
        </div>
    </div>
</div>

<style>
/* --- General Modal Styles --- */
.modal-form-container { padding: 35px 30px; }
.modal-title { text-align: center; margin-bottom: 25px; }
.modal-form { width: 100%; }
.modal-bottom-text { text-align: center; margin-top: 20px; font-size: 0.9em; }
.form-options { text-align: left; margin-bottom: 15px; }
#forgotPasswordLink { font-size: 0.9em; color: #007bff; text-decoration: none; }
#forgotPasswordLink:hover { text-decoration: underline; }

/* Alert Modal Specific Styles */
#alertModal .modal-content { max-width: 400px; text-align: center; }
#alertModal .modal-form-container { padding: 10px 30px 30px 30px; }
#alertModal #alertModalOk { width: auto; min-width: 120px; }

/* Email & Password Validation Styles */
.email-error-message { display: none; color: #e74c3c; font-size: 0.85em; margin-top: 5px; font-weight: 500; }
#password-validation-rules { margin-top: 8px; font-size: 0.85em; }
.validation-rule-container { color: #777; }
.validation-rule { transition: color 0.3s; }
.validation-rule.invalid { color: #e74c3c; }
.validation-rule.valid { color: #2ecc71; }

/* --- Loading Animation Styles --- */
.btn-loading { position: relative; color: transparent !important; cursor: wait; pointer-events: none; }
.btn-loading::after {
    content: ''; position: absolute; left: 50%; top: 50%; width: 20px; height: 20px;
    margin-left: -10px; margin-top: -10px; border: 3px solid rgba(255, 255, 255, 0.5);
    border-top-color: #ffffff; border-radius: 50%; animation: spin 0.8s linear infinite;
}
@keyframes spin { to { transform: rotate(360deg); } }
</style>

<script>
document.addEventListener('DOMContentLoaded', () => {
    // --- MODAL HANDLING ---
    const signInUpModal = document.getElementById("signInUpModal");
    const otpModal = document.getElementById('otpModal');
    const forgotPasswordModal = document.getElementById('forgotPasswordModal');
    const resetOtpModal = document.getElementById('resetOtpModal');
    const setNewPasswordModal = document.getElementById('setNewPasswordModal');
    const alertModal = document.getElementById('alertModal');
    const openModalBtns = document.querySelectorAll(".signin-button");
    const signInPanel = document.getElementById("signInPanel");
    const registerPanel = document.getElementById("registerPanel");
    const switchToRegisterLinks = document.querySelectorAll(".switch-to-register");
    const switchToSignInLink = document.querySelector(".switch-to-signin");
    const forgotPasswordLink = document.getElementById('forgotPasswordLink');

    function closeModal(modal) { if (modal) modal.style.display = 'none'; }

    document.querySelectorAll('.modal .close-button').forEach(btn => {
        btn.addEventListener('click', (e) => closeModal(e.target.closest('.modal')));
    });

    if (openModalBtns.length > 0 && signInUpModal) {
        openModalBtns.forEach(btn => {
            btn.onclick = function() {
                signInUpModal.style.display = "flex";
                if (signInPanel) signInPanel.classList.add("active");
                if (registerPanel) registerPanel.classList.remove("active");
            };
        });
    }

    if(switchToRegisterLinks) {
        switchToRegisterLinks.forEach(link => {
            link.onclick = (e) => { e.preventDefault(); signInPanel.classList.remove("active"); registerPanel.classList.add("active"); };
        });
    }

    if(switchToSignInLink){
        switchToSignInLink.onclick = (e) => { e.preventDefault(); registerPanel.classList.remove("active"); signInPanel.classList.add("active"); };
    }

    if (forgotPasswordLink) {
        forgotPasswordLink.addEventListener('click', (e) => {
            e.preventDefault();
            closeModal(signInUpModal);
            forgotPasswordModal.style.display = 'flex';
        });
    }

    const alertModalTitle = document.getElementById('alertModalTitle');
    const alertModalMessage = document.getElementById('alertModalMessage');
    const alertModalOk = document.getElementById('alertModalOk');
    function showAlert(title, message) {
        alertModalTitle.textContent = title;
        alertModalMessage.textContent = message;
        alertModal.style.display = 'flex';
    }
    if (alertModalOk) alertModalOk.onclick = () => closeModal(alertModal);

    // --- FORM SUBMISSIONS ---
    const registerForm = document.getElementById('registerForm');
    if (registerForm) { /* ... Register form logic ... */ }

    const signInForm = document.getElementById('signInForm');
    if (signInForm) { /* ... Sign in form logic ... */ }

    const otpForm = document.getElementById('otpForm');
    if (otpForm) { /* ... OTP form logic ... */ }

    // --- NEW PASSWORD RESET FLOW ---
    const forgotPasswordForm = document.getElementById('forgotPasswordForm');
    const resetOtpForm = document.getElementById('resetOtpForm');
    const setNewPasswordForm = document.getElementById('setNewPasswordForm');

    // Step 1: Handle "Forgot Password" email submission
    if (forgotPasswordForm) {
        forgotPasswordForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const submitBtn = forgotPasswordForm.querySelector('button[type="submit"]');
            submitBtn.classList.add('btn-loading');
            
            const formData = new FormData(forgotPasswordForm);
            const userEmail = formData.get('email');

            try {
                const response = await fetch('forgot_password.php', { method: 'POST', body: formData });
                const data = await response.json();
                
                // ** THIS IS THE FIX **
                if (data.success) {
                    // On success, close the current modal and open the OTP modal
                    closeModal(forgotPasswordModal);
                    document.getElementById('resetOtpEmail').value = userEmail; // Pass email to the next form
                    resetOtpModal.style.display = 'flex';
                } else {
                    // Only show an alert if there was an error
                    showAlert('Error', data.message);
                }
            } catch (error) {
                console.error('Forgot password error:', error);
                showAlert('Error', 'An unexpected network error occurred.');
            } finally {
                submitBtn.classList.remove('btn-loading');
            }
        });
    }

    // Step 2: Handle OTP verification
    if (resetOtpForm) {
        resetOtpForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const submitBtn = resetOtpForm.querySelector('button[type="submit"]');
            submitBtn.classList.add('btn-loading');

            const formData = new FormData(resetOtpForm);
            const userEmail = formData.get('email');

            try {
                const response = await fetch('verify_reset_otp.php', { method: 'POST', body: formData });
                const data = await response.json();

                if (data.success) {
                    closeModal(resetOtpModal);
                    document.getElementById('setNewPasswordEmail').value = userEmail; // Pass email to the final form
                    setNewPasswordModal.style.display = 'flex';
                } else {
                    showAlert('Verification Failed', data.message);
                }
            } catch (error) {
                console.error('Reset OTP error:', error);
            } finally {
                submitBtn.classList.remove('btn-loading');
            }
        });
    }

    // Step 3: Handle new password submission
    if (setNewPasswordForm) {
        setNewPasswordForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const submitBtn = setNewPasswordForm.querySelector('button[type="submit"]');
            submitBtn.classList.add('btn-loading');
            
            const formData = new FormData(setNewPasswordForm);

            try {
                const response = await fetch('update_password.php', { method: 'POST', body: formData });
                const data = await response.json();

                closeModal(setNewPasswordModal);
                showAlert(data.success ? 'Success!' : 'Error', data.message);

            } catch (error) {
                console.error('Update password error:', error);
            } finally {
                submitBtn.classList.remove('btn-loading');
            }
        });
    }

    // --- REAL-TIME PASSWORD VALIDATION ---
    // (Password validation logic is here, unchanged)
});
</script>