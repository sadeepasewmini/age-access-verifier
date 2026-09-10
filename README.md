# Age Access Verifier 🛡️

[![WordPress](https://img.shields.io/badge/WordPress-5.8%2B-blue.svg)](https://wordpress.org)
[![PHP](https://img.shields.io/badge/PHP-7.4%2B-purple.svg)](https://php.net)
[![License: GPL v2+](https://img.shields.io/badge/License-GPL%20v2%2B-green.svg)](https://www.gnu.org/licenses/gpl-2.0.html)
[![WooCommerce](https://img.shields.io/badge/WooCommerce-Compatible-96588a.svg)](https://woocommerce.com)

> A secure, modern, and server-side age comparison and gatekeeper plugin for WordPress and WooCommerce with cryptographically signed verification tokens and customizable popup modal.

---

## 📖 Overview

**Age Access Verifier** provides a secure, elegant, and flexible age-gate solution for WordPress and WooCommerce. Unlike basic JavaScript-only age checkers that can easily be bypassed via browser developer tools or ad-blockers, **Age Access Verifier calculates visitor age server-side in PHP** using exact Date of Birth (DOB) and site timezone, cryptographically signing verification tokens with HMAC SHA-256 cookies.

Whether you run an online vape shop, brewery, winery, gaming site, or age-restricted content portal, this plugin guarantees compliance without hurting user experience.

---

## ✨ Key Features

- 🔒 **Exact Server-Side Age Verification**: Accurately computes exact age from submitted Date of Birth, precisely handling leap years and timezone offsets.
- 🛡️ **Cryptographically Signed Cookies**: Uses HMAC SHA-256 tokens tied to WordPress secret salts to prevent cookie forgery, spoofing, or tampering.
- 🎯 **Flexible Verification Modes**:
  - **Sitewide Protection**: Protect all pages and posts across your entire site.
  - **Specific Pages**: Protect selected pages, posts, or custom post types.
  - **WooCommerce Only**: Protect store workflows while leaving informational pages open.
- 🛒 **Deep WooCommerce Integration**: Granular toggles to protect Shop, Single Products, Cart, Checkout, or My Account pages.
- 🎨 **Modern & Customizable UI**:
  - Beautiful responsive modal with glassmorphism backdrop blur and smooth transitions.
  - Choose between a 3-field dropdown selector (`DD / MM / YYYY`) or a native HTML5 date picker.
  - Custom branding: Add your logo, adjust overlay opacity, card backgrounds, accent colors, and typography.
- 🚫 **Strict Access Denied Screen**: Clear and polite block screen displaying the visitor's calculated age and the required age.
- 💬 **Dynamic Message Placeholders**: Customize warning and acceptance messages using tags like `%AGE%`, `%MIN_AGE%`, and `%SITE_NAME%`.
- 🔌 **Shortcode Support**: Embed an inline age gate anywhere using `[aav_verification]`.
- ⚖️ **GDPR & Privacy Compliant**: Full integration with WordPress core privacy tools (Privacy Policy guide, Personal Data Exporter, and Personal Data Eraser).
- 🧩 **Developer Friendly**: Easily override frontend templates by copying them into your active child theme (`your-theme/age-access-verifier/`).

---

## 🚀 Installation

### Option 1: Via WordPress Admin
1. Download the latest `.zip` release of `age-access-verifier`.
2. In your WordPress admin dashboard, navigate to **Plugins > Add New > Upload Plugin**.
3. Choose the `.zip` file and click **Install Now**.
4. Click **Activate Plugin**.

### Option 2: Manual Installation via FTP
1. Extract the `age-access-verifier` folder.
2. Upload the `age-access-verifier` directory to your server's `/wp-content/plugins/` directory.
3. Activate the plugin through the **Plugins** menu in WordPress.

---

## ⚙️ Configuration

Once activated, go to **Settings > Age Access Verifier** in your WordPress dashboard:

1. **General Settings**:
   - Enable/disable verification.
   - Set the required minimum age (e.g. `18`, `21`).
   - Choose verification mode (`Sitewide`, `Specific Pages`, or `WooCommerce Only`).
   - Set cookie expiration duration (e.g., remember for `30` days or session-only).
   - Configure optional admin bypass for testing.
2. **Appearance**:
   - Customize modal title, subtitle, button label, and input format.
   - Upload custom logo and adjust colors (overlay, modal card, accent button).
3. **Messages**:
   - Customize acceptance and access denied notices with dynamic placeholders (`%AGE%`, `%MIN_AGE%`, `%SITE_NAME%`).
4. **WooCommerce Protection**:
   - Toggle protection for Shop archive, Product pages, Cart, and Checkout.

---

## 💻 Shortcode Usage

To place an age gate directly inside a specific page, post, or builder (Elementor, Block Editor, Divi):

```text
[aav_verification]
```

---

## 🛠️ Theme Template Overrides

To customize the popup modal or denied screen markup without modifying plugin core files:

1. Create a directory named `age-access-verifier` inside your active theme or child theme:
   ```
   wp-content/themes/your-active-theme/age-access-verifier/
   ```
2. Copy any template file from `plugins/age-access-verifier/templates/`:
   - `modal.php` - The verification popup dialog.
   - `access-denied.php` - The blocked screen template.
3. Edit the copied files in your theme. The plugin will automatically prioritize your theme's templates!

---

## 🔒 Security Architecture

- **Server-Side Validation**: Date calculations are performed on the server with PHP `DateTimeImmutable`.
- **HMAC SHA-256 Tokens**: Verification cookies include a cryptographic signature generated using WordPress secret salts (`AUTH_KEY`, `SECURE_AUTH_KEY`). Tampered or forged cookies are immediately rejected.
- **CSRF & Nonce Protection**: All verification requests and admin settings submissions are guarded with WordPress nonces.
- **Sanitization & Escaping**: All user inputs are strictly sanitized and cast, and all template outputs are escaped with `esc_html()`, `esc_attr()`, and `esc_url()`.

---

## 📋 Requirements

- **WordPress**: 5.8 or higher
- **PHP**: 7.4 or higher (fully compatible with PHP 8.0, 8.1, 8.2, 8.3)
- **WooCommerce**: 5.0+ (optional, for store protection)

---

## 📄 License

This project is licensed under the **GNU General Public License v2.0 or later** - see the [LICENSE](LICENSE) file for details.

---

## 🤝 Contributing

Contributions, issues, and feature requests are welcome! Feel free to check the [issues page](../../issues).
