/// <reference types="bun" />
/// <reference types="node" />

import { defineConfig, devices } from '@playwright/test';

const baseURL = process.env.BASE_URL;
if (!baseURL)
   throw new Error('BASE_URL is not set');   // loud: never silently test the wrong host

export default defineConfig({
   testDir: './test/e2e',
   outputDir: './dist/e2e/results',          // traces, screenshots of failures

   fullyParallel: true,
   forbidOnly: !!process.env.CI,              // a stray test.only fails CI
   retries: process.env.CI ? 1 : 0,

   reporter: [
      ['list'],
      ['html', {
         outputFolder: './dist/e2e/report',
         open: 'never'
      }],
   ],

   use: {
      baseURL: process.env.BASE_URL,
      trace: 'retain-on-failure',
      screenshot: 'only-on-failure',
   },

   projects: [
      {
         name: 'chromium',
         use: {
            ...devices['Desktop Chrome'],
            launchOptions: {
               args: !!process.env.WAYLAND_DISPLAY
                  ? ['--ozone-platform=wayland']
                  : []
            }
         }
      },
      {
         name: 'firefox',
         use: { ...devices['Desktop Firefox'] }
      },
      {
         name: 'webkit',
         use: { ...devices['Desktop Safari'] }
      },
   ],
});
