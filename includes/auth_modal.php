<?php
$authError = $_SESSION['auth_error'] ?? '';
$authSuccess = $_SESSION['auth_success'] ?? '';
$authOpenTab = $_SESSION['open_auth_modal'] ?? '';
$authRedirect = $_SESSION['auth_redirect'] ?? '';
unset($_SESSION['auth_error'], $_SESSION['auth_success'], $_SESSION['open_auth_modal'], $_SESSION['auth_redirect']);

$defaultRedirect = basename($_SERVER['PHP_SELF']);
if (!empty($_SERVER['QUERY_STRING'])) {
    $defaultRedirect .= '?' . $_SERVER['QUERY_STRING'];
}
$formRedirect = $authRedirect !== '' ? $authRedirect : $defaultRedirect;
?>
<div class="auth-modal-overlay<?php echo $authOpenTab !== '' ? ' is-open' : ''; ?>" id="authModalOverlay" data-initial-tab="<?php echo htmlspecialchars($authOpenTab ?: 'login', ENT_QUOTES, 'UTF-8'); ?>">
    <div class="auth-modal" role="dialog" aria-modal="true" aria-labelledby="authModalTitle">
        <button type="button" class="auth-modal-close" id="closeAuthModal" aria-label="Close">
            <i class="fas fa-times"></i>
        </button>

        <div class="auth-modal-head">
            <div class="auth-brand-icon">
                <i class="fas fa-mountain"></i>
            </div>
            <h2 id="authModalTitle">Welcome to AdventureTrails</h2>
            <p id="authModalSubtitle">Sign in or create an account to continue booking your trek</p>
        </div>

        <?php if ($authError !== ''): ?>
            <div class="auth-alert auth-alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <span><?php echo htmlspecialchars($authError, ENT_QUOTES, 'UTF-8'); ?></span>
            </div>
        <?php endif; ?>

        <?php if ($authSuccess !== ''): ?>
            <div class="auth-alert auth-alert-success">
                <i class="fas fa-check-circle"></i>
                <span><?php echo htmlspecialchars($authSuccess, ENT_QUOTES, 'UTF-8'); ?></span>
            </div>
        <?php endif; ?>

        <form action="login.php" method="post" class="auth-form<?php echo $authOpenTab !== 'register' ? ' is-active' : ''; ?>" id="authLoginForm">
            <input type="hidden" name="redirect" class="auth-redirect-input" value="<?php echo htmlspecialchars($formRedirect, ENT_QUOTES, 'UTF-8'); ?>">

            <label for="loginEmail">Email Address</label>
            <input type="email" id="loginEmail" name="email" placeholder="you@example.com" required>

            <label for="loginPassword">Password</label>
            <input type="password" id="loginPassword" name="password" placeholder="Enter your password" required>

            <button type="submit" class="auth-submit-btn">Login</button>
            <p class="auth-switch-hint">Don't have an account? <button type="button" class="auth-inline-switch" data-auth-tab="register">Create Account</button></p>
        </form>

        <form action="register.php" method="post" class="auth-form<?php echo $authOpenTab === 'register' ? ' is-active' : ''; ?>" id="authRegisterForm">
            <input type="hidden" name="redirect" class="auth-redirect-input" value="<?php echo htmlspecialchars($formRedirect, ENT_QUOTES, 'UTF-8'); ?>">

            <label for="regName">Full Name</label>
            <input type="text" id="regName" name="name" placeholder="Your full name" required>

            <label for="regEmail">Email Address</label>
            <input type="email" id="regEmail" name="email" placeholder="you@example.com" required>

            <label for="regPassword">Password</label>
            <input type="password" id="regPassword" name="password" placeholder="At least 6 characters" minlength="6" required>

            <label for="regConfirmPassword">Confirm Password</label>
            <input type="password" id="regConfirmPassword" name="confirm_password" placeholder="Re-enter your password" minlength="6" required>

            <button type="submit" class="auth-submit-btn">Create Account</button>
            <p class="auth-switch-hint">Already have an account? <button type="button" class="auth-inline-switch" data-auth-tab="login">Login</button></p>
        </form>
    </div>
</div>
