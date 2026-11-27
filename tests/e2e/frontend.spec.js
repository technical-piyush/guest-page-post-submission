const { test, expect } = require('@playwright/test');
const { loginAsAdmin } = require('./helpers/wp');

/**
 * Frontend shortcode / guest submission tests.
 */
test.describe('Frontend guest submission @frontend', () => {
  test('logged-out user sees login message on Add new post page', async ({ page }) => {
    await page.goto('/add-new-post/');
    await expect(page.locator('body')).toContainText(/Please Login to Add New Posts/i);
    await expect(page.locator('#gpps-post-page')).toHaveCount(0);
  });

  test('Post Listings page renders listing container', async ({ page }) => {
    await page.goto('/post-listings/');
    await expect(page.locator('.gpps-posts-listing-container, .gpps-container')).toBeVisible();
    // Empty state or list is acceptable
    const emptyOrList = page.locator('.gpps-posts-listing');
    await expect(emptyOrList).toBeVisible();
  });

  test('logged-in user sees guest post form', async ({ page }) => {
    await loginAsAdmin(page);
    await page.goto('/add-new-post/');
    await expect(page.locator('#gpps-post-page')).toBeVisible();
    await expect(page.locator('input[name="guest-post-pagepost_title"]')).toBeVisible();
    await expect(page.locator('#gpps_posts_image')).toBeVisible();
    await expect(page.locator('input[name="guest-post-pageform_subimitted"]')).toBeVisible();
  });

  test('logged-in user can submit a guest post via AJAX', async ({ page }) => {
    await loginAsAdmin(page);
    await page.goto('/add-new-post/');

    const title = `E2E Guest Post ${Date.now()}`;
    await page.fill('input[name="guest-post-pagepost_title"]', title);

    // TinyMCE / wp_editor may be present; try content field if visible as textarea
    const contentFrame = page.frameLocator('#guest-post-pagepost_content_ifr');
    const contentBody = contentFrame.locator('body');
    if (await contentBody.count().then((c) => c > 0).catch(() => false)) {
      await contentBody.click();
      await contentBody.fill('Automated Playwright submission content.');
    } else {
      const textarea = page.locator('#guest-post-pagepost_content');
      if (await textarea.isVisible().catch(() => false)) {
        await textarea.fill('Automated Playwright submission content.');
      }
    }

    // Intercept AJAX response
    const responsePromise = page.waitForResponse(
      (res) => res.url().includes('admin-ajax.php') && res.request().method() === 'POST',
      { timeout: 30_000 }
    );

    await page.click('input[name="guest-post-pageform_subimitted"]');

    const response = await responsePromise;
    expect(response.ok()).toBeTruthy();

    // Success UI or response body
    const success = page.locator('.gpps-success-message');
    await expect(success).toBeVisible({ timeout: 15_000 });
    await expect(success).toContainText(/Post Added Successfully|Successfully/i);
  });

  test('submitted pending post appears in Post Listings', async ({ page }) => {
    await loginAsAdmin(page);

    // Create via form
    await page.goto('/add-new-post/');
    const title = `Listing Check ${Date.now()}`;
    await page.fill('input[name="guest-post-pagepost_title"]', title);

    const responsePromise = page.waitForResponse(
      (res) => res.url().includes('admin-ajax.php') && res.request().method() === 'POST',
      { timeout: 30_000 }
    );
    await page.click('input[name="guest-post-pageform_subimitted"]');
    await responsePromise;
    await expect(page.locator('.gpps-success-message')).toContainText(/Successfully/i);

    // Listing should show the post (status any includes pending)
    await page.goto('/post-listings/');
    await expect(page.locator('.gpps-posts-listing')).toContainText(title);
    await expect(page.locator('.gpps-posts-listing')).toContainText(/pending/i);
  });

  test('plugin public assets load on shortcode pages', async ({ page }) => {
    await page.goto('/post-listings/');
    const css = page.locator('link[href*="guest-post-page-submission-public"]');
    await expect(css.first()).toHaveAttribute('href', /guest-post-page-submission-public\.css/);
  });
});
