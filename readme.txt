=== Age Access Verifier ===
Contributors: ageaccessverifier
Tags: age verification, age gate, 18+, woocommerce age verification, dob verifier
Requires at least: 5.8
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A secure, modern, and server-side age comparison & gatekeeper plugin for WordPress and WooCommerce.

== Description ==

**Age Access Verifier** provides a secure, elegant, and flexible age gate for WordPress and WooCommerce. Unlike basic JavaScript-only age checkers that can easily be bypassed, Age Access Verifier calculates visitor age server-side in PHP using the user's Date of Birth (DOB) and site timezone, cryptographically signing verification tokens with HMAC cookies.

### Key Features

* **Exact Server-Side Age Calculation**: Accurately computes exact age from submitted Date of Birth, handling leap years and timezone offsets.
* **Cryptographically Signed Cookies**: Uses HMAC SHA-256 tokens to prevent cookie forgery and tampering.
* **Customizable Age Requirement**: Set any minimum age (e.g., 18, 21, 25).
* **Rich Popup Modal**: Beautiful, responsive modal dialog with glassmorphism backdrop blur and smooth transitions.
* **Strict Block & Denied Screen**: Underage visitors receive an informative block message displaying their calculated age and the required age.
* **WooCommerce Compatibility**: Granular protection for Shop, Single Products, Cart, Checkout, and My Account pages.
* **Shortcode Support**: Embed an inline age gate anywhere using `[aav_verification]`.
* **Privacy & GDPR Compliance**: Full integration with WordPress Core Privacy Tools (Privacy Policy Guide, Personal Data Exporter, and Personal Data Eraser).
* **Developer Friendly**: Easily override frontend templates via your active WordPress theme.

== Installation ==

1. Upload the `age-access-verifier` folder to your `/wp-content/plugins/` directory, or install directly via the WordPress Plugins menu.
2. Activate the plugin through the 'Plugins' menu in WordPress.
3. Navigate to **Settings > Age Access Verifier** to configure minimum age, modal styles, messages, and WooCommerce protection.

== Frequently Asked Questions ==

= Does this plugin work without WooCommerce? =
Yes! The plugin works seamlessly on standard WordPress websites (pages, posts, custom post types), as well as WooCommerce online stores.

= Can visitors bypass the age gate with developer tools? =
No. Age calculations and page protection happen server-side in PHP before content is served. Verification cookies are signed using your WordPress cryptographic salts.

= Can I customize the blocked message? =
Yes! In the plugin settings, you can use dynamic tags such as `%AGE%`, `%MIN_AGE%`, and `%SITE_NAME%` to customize messages.

= How do I override templates in my theme? =
Copy any file from the `templates/` directory into a folder named `age-access-verifier/` in your child theme or active theme.

== Screenshots ==

1. Age verification popup modal on desktop.
2. Underage access denied screen.
3. Comprehensive Admin Settings dashboard.

== Changelog ==

= 1.0.0 =
* Initial public release.
