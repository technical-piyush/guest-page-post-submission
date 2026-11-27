/**
 * WordPress helpers for Playwright E2E tests.
 * Default wp-env credentials: admin / password
 */

const ADMIN_USER = process.env.WP_ADMIN_USER || 'admin';
const ADMIN_PASS = process.env.WP_ADMIN_PASS || 'password';

/**
 * Log in to WordPress admin via wp-login.php.
 * @param {import('@playwright/test').Page} page
 * @param {{ username?: string, password?: string }} [creds]
 */
async function loginAsAdmin(page, creds = {}) {
  const username = creds.username || ADMIN_USER;
  const password = creds.password || ADMIN_PASS;

  await page.goto('/wp-login.php');
  await page.fill('#user_login', username);
  await page.fill('#user_pass', password);
  await page.click('#wp-submit');
  await page.waitForURL(/wp-admin/);
}

/**
 * Create a subscriber user via WP admin (Users → Add New) if missing.
 * Falls back silently if user already exists.
 * @param {import('@playwright/test').Page} page
 * @param {{ username: string, email: string, password: string }} user
 */
async function ensureSubscriberUser(page, user) {
  await page.goto('/wp-admin/user-new.php');
  await page.fill('#user_login', user.username);
  await page.fill('#email', user.email);
  await page.fill('#pass1', user.password);
  // Weak password confirmation if prompted
  const confirmWeak = page.locator('.pw-weak');
  if (await confirmWeak.isVisible().catch(() => false)) {
    await page.check('#pw_weak');
  }
  await page.selectOption('#role', 'subscriber');
  await page.click('#createusersub');
  // Either success or "already exists" is fine
  await page.waitForLoadState('networkidle');
}

module.exports = {
  ADMIN_USER,
  ADMIN_PASS,
  loginAsAdmin,
  ensureSubscriberUser,
};
