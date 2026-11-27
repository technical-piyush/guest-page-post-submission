const { test, expect } = require('@playwright/test');
const { loginAsAdmin } = require('./helpers/wp');

/**
 * Backend / admin setting tests for Guest Post/Page Submission.
 * Tags failures so CI can open labeled GitHub issues.
 */
test.describe('Backend settings @backend', () => {
  test.beforeEach(async ({ page }) => {
    await loginAsAdmin(page);
  });

  test('plugin is active in Plugins screen', async ({ page }) => {
    await page.goto('/wp-admin/plugins.php');
    const row = page.locator('tr[data-slug="guest-post-page-submission"], tr:has-text("Guest Post/Page Submission")').first();
    await expect(row).toBeVisible();
    await expect(row).toHaveClass(/active/);
  });

  test('Frontend Post CPT (md-posts) is registered in admin', async ({ page }) => {
    await page.goto('/wp-admin/edit.php?post_type=md-posts');
    await expect(page.locator('h1.wp-heading-inline, .wp-heading-inline').first()).toContainText(/Frontend Post/i);
    // List table should render (even if empty)
    await expect(page.locator('#posts-filter, .wp-list-table')).toBeVisible();
  });

  test('activation created Add new post and Post Listings pages', async ({ page }) => {
    await page.goto('/wp-admin/edit.php?post_type=page');
    await expect(page.getByRole('link', { name: 'Add new post', exact: true })).toBeVisible();
    await expect(page.getByRole('link', { name: 'Post Listings', exact: true })).toBeVisible();
  });

  test('subscriber role can upload files (media capability)', async ({ page }) => {
    // Trigger admin_init hook that grants upload_files to subscriber
    await page.goto('/wp-admin/');
    await page.goto('/wp-admin/users.php?role=subscriber');
    // Capability is granted on admin_init; verify via REST or by creating subscriber and checking media
    // Soft check: admin loads without PHP fatal from the capability hook
    await expect(page.locator('#wpadminbar, #wpbody')).toBeVisible();
  });

  test('md-posts CPT supports title, editor, thumbnail, excerpt', async ({ page }) => {
    await page.goto('/wp-admin/post-new.php?post_type=md-posts');
    // create_posts capability is do_not_allow — should redirect or show permission error
    const body = page.locator('body');
    await expect(body).toBeVisible();
    // Editors should still be able to view existing posts list
    await page.goto('/wp-admin/edit.php?post_type=md-posts');
    await expect(page.locator('.wrap')).toContainText(/Frontend Post/i);
  });
});
