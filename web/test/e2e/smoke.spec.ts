import { test, expect } from "@playwright/test";

test('server is healthy', async ({ request }) => {
   const response = await request.get('/health');
   expect(response.status()).toBe(200);
});

test('button works', async ({ page }) => {
   await page.goto('/health');

   const button = page.getByRole('button', { name: 'Click me' });
   await button.click();
   await expect(page.getByRole('button')).toHaveText('Clicked!');
});
