<?php
class Forms {

    private function submit_button($text) {
        echo "<button type='submit' class='btn btn-primary'>$text</button>";
    }

    public function signup() {
        ?>
        <h2>Sign Up Form</h2>
        <form action='form.php' method='post'>
            <div class="mb-3">
                <label for="signupName" class="form-label">Name</label>
                <input type="text" class="form-control" name="name" id="signupName" required>
            </div>
            <div class="mb-3">
                <label for="signupEmail" class="form-label">Email address</label>
                <input type="email" class="form-control" name="email" id="signupEmail" required>
            </div>
            <div class="mb-3">
                <label for="signupPassword" class="form-label">Password</label>
                <input type="password" class="form-control" name="password" id="signupPassword" required>
            </div>
            <?php $this->submit_button('Sign Up'); ?>
            <p>Already a member? <a href='signin.php'>Login here</a></p>
        </form>
        <?php
    }

    public function signin() {
        ?>
        <h2>Sign In Form</h2>
        <form action='form.php' method='post'>
            <div class="mb-3">
                <label for="signinEmail" class="form-label">Email address</label>
                <input type="email" class="form-control" name="email" id="signinEmail" required>
            </div>
            <div class="mb-3">
                <label for="signinPassword" class="form-label">Password</label>
                <input type="password" class="form-control" name="password" id="signinPassword" required>
            </div>
            <?php $this->submit_button('Sign In'); ?>
            <p>Don’t have an account? <a href='signup.php'>Sign up here</a></p>
        </form>
        <?php
    }
}
?>
