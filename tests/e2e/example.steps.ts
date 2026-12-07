import { expect } from '@playwright/test';
import { createBdd } from 'playwright-bdd';

const { Given, Then } = createBdd();

Given('I open the home page', async ({ page }) => {
  await page.goto('/');
});

Then('I should see the landing page', async ({ page }) => {
  await expect(page).toHaveURL(/\/?/);
  await expect(page.locator('body')).toBeVisible();
});
