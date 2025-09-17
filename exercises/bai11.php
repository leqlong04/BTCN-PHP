<?php 
include '../includes/header.php';
?>
<link rel="stylesheet" href="../css/bai11.css">

<div class="container">
    <?php include '../includes/sidebar_exercises.php'; ?>
    
    <div class="main-content">
        <div class="exercise-content active">
            <div class="exercise-title">Bài tập 11: Form Login/Signup</div>

            <div class="auth-wrapper auth11">
                <div class="social-login">
                    <div class="fb-bar"><span class="icon">f</span>Login with Facebook</div>
                </div>

                <div class="forms-grid">
                    <div class="login-card">
                        <h3 class="section-title">Login</h3>
                        <div class="input-group">
                            <label>Username</label>
                            <input type="text" placeholder="" />
                        </div>
                        <div class="input-group">
                            <label>Password</label>
                            <input type="password" placeholder="" />
                        </div>
                        <div class="checkbox-row">
                            <label><input type="checkbox" /> Remember Me</label>
                        </div>
                        <button class="btn-gray" type="button">Log In</button>
                    </div>

                    <div class="signup-card">
                        <h3 class="section-title">Signup for New Account?</h3>
                        <div class="input-group">
                            <label>User Name</label>
                            <input type="text" />
                        </div>
                        <div class="input-group">
                            <label>User Email *</label>
                            <input type="email" />
                        </div>
                        <div class="row-2">
                            <div class="input-group">
                                <label>Select Title</label>
                                <select>
                                    <option>Mr.</option>
                                    <option>Ms.</option>
                                    <option>Mrs.</option>
                                    <option>Dr.</option>
                                </select>
                            </div>
                            <div class="input-group">
                                <label>Full name<p class="muted"> * BLOCK letters</p></label>
                                <input type="text" />
                            </div>
                        </div>

                        <h4 class="company-heading">Company detail</h4>
                        <p class="muted">Provide detail about your company</p>
                        <div class="input-group">
                            <label>Company name</label>
                            <input type="text" />
                        </div>
                        <div class="checkbox-row">
                            <label class="muted"><input type="checkbox" /> I am agree with registration</label>
                        </div>
                        <button class="btn-gray" type="button">Register</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>


