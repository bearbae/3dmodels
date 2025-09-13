<?php
/* Template Name: Custom Login */
get_header();

if (is_user_logged_in()) {
    wp_redirect(home_url());
    exit;
}

if ($_POST && isset($_POST['log'])) {
    $creds = array(
        'user_login'    => sanitize_text_field($_POST['log']),
        'user_password' => $_POST['pwd'],
        'remember'      => isset($_POST['rememberme'])
    );
    $user = wp_signon($creds, false);
    if (!is_wp_error($user)) {
        wp_redirect(home_url());
        exit;
    } else {
        echo '<p style="color:red;">Sai tên đăng nhập hoặc mật khẩu!</p>';
    }
}
?>
<div class="login-form">
    <h2>Đăng nhập</h2>
    <form method="post">
        <label>Tên đăng nhập</label>
        <input type="text" name="log" required />

        <label>Mật khẩu</label>
        <input type="password" name="pwd" required />

        <label>
            <input type="checkbox" name="rememberme" /> Ghi nhớ đăng nhập
        </label>

        <button type="submit">Đăng nhập</button>
    </form>
</div>
<?php get_footer(); ?>