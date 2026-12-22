import { test, expect } from '@playwright/test';

test('server is healthy', async ({ request }) => {
   const response = await request.get('/health');
   expect(response.status()).toBe(200);
});

test('demo page works', async ({ page }) => {
  await page.goto('/demo');
  await expect(page.getByRole('button')).toContainText('Click me');
  await page.getByRole('button', { name: 'Click me' }).click();
  await expect(page.getByRole('button')).toContainText('Clicked!');
});
