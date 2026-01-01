/**
 * Login Page JavaScript
 * School Uniform Inventory Management System
 */

document.addEventListener('DOMContentLoaded', function() {
    // Toggle password visibility
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');
    
    if (togglePassword && passwordInput) {
        togglePassword.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            // Toggle icon
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });
    }
    
    // Refresh captcha
    const refreshCaptcha = document.getElementById('refreshCaptcha');
    const captchaQuestion = document.getElementById('captchaQuestion');
    const captchaAnswer = document.getElementById('captcha_answer');
    const captchaValue = document.querySelector('input[name="captcha_value"]');
    
    if (refreshCaptcha && captchaQuestion && captchaAnswer && captchaValue) {
        refreshCaptcha.addEventListener('click', function() {
            const num1 = Math.floor(Math.random() * 90) + 10; // 10-99
            const num2 = Math.floor(Math.random() * 9) + 1;   // 1-9
            const sum = num1 + num2;
            
            captchaQuestion.textContent = num1 + ' + ' + num2 + ' =';
            captchaValue.value = sum;
            captchaAnswer.value = '';
            captchaAnswer.style.borderColor = '';
            
            // Clear feedback if exists
            const feedback = document.getElementById('captchaFeedback');
            if (feedback) {
                feedback.textContent = '';
                feedback.className = 'captcha-feedback';
            }
            
            captchaAnswer.focus();
        });
    }
    
    // Captcha validation with visual feedback
    if (captchaAnswer && captchaValue) {
        const captchaFeedback = document.getElementById('captchaFeedback');
        
        captchaAnswer.addEventListener('input', function() {
            const answer = parseInt(this.value);
            const correct = parseInt(captchaValue.value);
            
            if (this.value === '') {
                // Empty - no feedback
                if (captchaFeedback) {
                    captchaFeedback.textContent = '';
                    captchaFeedback.className = 'captcha-feedback';
                }
                this.style.borderColor = '';
            } else if (answer === correct) {
                // Correct - green
                if (captchaFeedback) {
                    captchaFeedback.textContent = '✓ Correct';
                    captchaFeedback.className = 'captcha-feedback captcha-correct';
                }
                this.style.borderColor = '#28A745';
            } else {
                // Incorrect - red
                if (captchaFeedback) {
                    captchaFeedback.textContent = '✗ Incorrect';
                    captchaFeedback.className = 'captcha-feedback captcha-incorrect';
                }
                this.style.borderColor = '#DC3545';
            }
        });
    }
    
    // Form validation
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            const username = document.getElementById('username').value.trim();
            const password = document.getElementById('password').value;
            const captcha = document.getElementById('captcha_answer').value;
            const captchaValue = document.querySelector('input[name="captcha_value"]').value;
            
            if (!username || !password || !captcha) {
                e.preventDefault();
                alert('Please fill in all required fields.');
                return false;
            }
            
            // Validate captcha before submit
            if (parseInt(captcha) !== parseInt(captchaValue)) {
                e.preventDefault();
                alert('Please enter the correct captcha answer.');
                return false;
            }
        });
    }
});

