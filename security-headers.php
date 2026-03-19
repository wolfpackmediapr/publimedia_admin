<?php
/**
 * Security Headers Configuration
 * 
 * This file adds modern security headers to protect against common web vulnerabilities.
 * Include this file at the top of all public-facing pages after session_start().
 * 
 * Usage:
 *   require_once('security-headers.php');
 * 
 * @package PubliMedia Admin
 * @version 1.0.0
 * @since 2026-03-19
 */

// Prevent direct access
if (!defined('SECURITY_HEADERS_LOADED')) {
    define('SECURITY_HEADERS_LOADED', true);

    // Content Security Policy - Prevents XSS attacks
    // Note: This is a lenient policy for legacy apps. Tighten as you modernize.
    header("Content-Security-Policy: default-src 'self' 'unsafe-inline' 'unsafe-eval'; img-src 'self' data: https:; font-src 'self' data:;");
    
    // X-Frame-Options - Prevents clickjacking attacks
    header("X-Frame-Options: SAMEORIGIN");
    
    // X-Content-Type-Options - Prevents MIME type sniffing
    header("X-Content-Type-Options: nosniff");
    
    // Referrer-Policy - Controls referrer information
    header("Referrer-Policy: strict-origin-when-cross-origin");
    
    // Permissions-Policy - Controls browser features (formerly Feature-Policy)
    header("Permissions-Policy: geolocation=(), microphone=(), camera=()");
    
    // X-XSS-Protection - Legacy XSS protection (mostly superseded by CSP)
    // Keep for older browser support
    header("X-XSS-Protection: 1; mode=block");
    
    // Strict-Transport-Security (HSTS) - Forces HTTPS
    // Uncomment when HTTPS is fully deployed
    // header("Strict-Transport-Security: max-age=31536000; includeSubDomains");
    
    // Additional security measures
    
    // Prevent caching of sensitive pages (already present in some files, but enforce globally)
    header("Cache-Control: private, no-store, no-cache, must-revalidate");
    header("Pragma: no-cache");
    
    // Set secure cookie parameters if session is active
    if (session_status() === PHP_SESSION_ACTIVE) {
        // Configure session cookie security
        ini_set('session.cookie_httponly', 1);  // Prevents JavaScript access to session cookie
        ini_set('session.cookie_secure', 0);     // Set to 1 when HTTPS is enabled
        ini_set('session.cookie_samesite', 'Strict');  // Prevents CSRF attacks
        ini_set('session.use_strict_mode', 1);   // Rejects uninitialized session IDs
    }
}

/**
 * IMPLEMENTATION GUIDE
 * ====================
 * 
 * Step 1: Add to existing pages
 * ------------------------------
 * After session_start() and before any output, add:
 * 
 *   <?php
 *   session_start();
 *   require_once('security-headers.php');  // Add this line
 *   ?>
 * 
 * Step 2: Prioritize high-traffic pages
 * ---------------------------------------
 * Start with:
 *   - login.php
 *   - index.php / home.php
 *   - All *list.php pages
 *   - All *view.php pages
 * 
 * Step 3: Test thoroughly
 * -----------------------
 * After adding to a page, verify:
 *   - Page loads correctly
 *   - Styles and scripts work
 *   - Forms submit properly
 *   - AJAX calls function
 * 
 * Step 4: Adjust CSP if needed
 * ----------------------------
 * If inline styles/scripts break, you have two options:
 *   a) Add specific nonces to your inline scripts
 *   b) Gradually migrate inline code to external files
 * 
 * Step 5: Enable HSTS (when ready)
 * ---------------------------------
 * Once HTTPS is fully deployed and tested:
 *   1. Uncomment the HSTS header above
 *   2. Change session.cookie_secure to 1
 *   3. Test all pages over HTTPS
 *   4. Monitor for any mixed content warnings
 * 
 * TESTING CHECKLIST
 * =================
 * [ ] Login functionality works
 * [ ] Navigation doesn't break
 * [ ] Reports generate correctly
 * [ ] File uploads work (if applicable)
 * [ ] Dropdown/autocomplete features function
 * [ ] Charts and graphs render
 * [ ] No console errors in browser dev tools
 * 
 * SECURITY MONITORING
 * ===================
 * After deployment, use browser dev tools to verify headers:
 *   1. Open Network tab
 *   2. Load a page
 *   3. Click the request
 *   4. Check Response Headers section
 *   5. Confirm all security headers are present
 * 
 * Online tools for validation:
 *   - https://securityheaders.com/
 *   - https://observatory.mozilla.org/
 */
