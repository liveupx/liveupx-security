<?php
/**
 * Blocked access template
 *
 * @package Liveupx_Security
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Get the CSS URL using WordPress function.
$blocked_css_url = esc_url( XSEC_PLUGIN_URL . 'assets/css/blocked.css?ver=' . XSEC_VERSION );
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php esc_html_e( 'Access Denied', 'liveupx-security' ); ?></title>
    <link rel="stylesheet" href="<?php echo $blocked_css_url; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Already escaped above. ?>" />
</head>
<body>
    <div class="container">
        <div class="icon">🛡️</div>
        <h1><?php esc_html_e( 'Access Denied', 'liveupx-security' ); ?></h1>
        <p><?php esc_html_e( 'Your IP address has been blocked due to suspicious activity. If you believe this is an error, please contact the site administrator.', 'liveupx-security' ); ?></p>
        <div class="footer"><?php esc_html_e( 'Protected by Liveupx Security', 'liveupx-security' ); ?></div>
    </div>
</body>
</html>
