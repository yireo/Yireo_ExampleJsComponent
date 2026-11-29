import {test, expect, Page, Response} from '@playwright/test';

export const HYVA_THEME = 'Hyva/default-csp';
export const LUMA_THEME = 'Magento/luma';

export const MESSAGE = 'Yes, the JS component is loaded!';
export const COMPONENT = 'Yireo_ExampleJsComponent/js/example';

const token = () => process.env.TEST_TOKEN;

/**
 * The Loki_FunctionalTests configure endpoint resets the theme to Magento/luma when `theme` is missing,
 * so the theme is passed with every call.
 */
export async function configureTheme(page: Page, theme: string) {
    const response = await page.request.post('/loki_functional_tests/index/configure?token=' + token(), {
        form: {
            config: JSON.stringify({theme, config: {}}),
        },
    });

    const body = await response.text();
    let data: any;
    try {
        data = JSON.parse(body);
    } catch (error) {
        throw new Error(`Configure endpoint returned no JSON (status ${response.status()}): ${body.slice(0, 500)}`);
    }

    if (data.error) {
        throw new Error('Configure error: ' + data.error);
    }

    const themeErrors: string[] = data.result?.theme?.errors ?? [];
    test.skip(themeErrors.some(error => error.includes('not found')), `Theme "${theme}" is not installed`);
    expect(themeErrors, 'Configure theme errors').toEqual([]);
}

/**
 * Open a page with a unique query string, so it never comes from the full page cache
 */
export async function openPage(page: Page, path: string): Promise<Response> {
    const response = await page.goto(path + '?example_js_component=' + Date.now());
    expect(response, `Response of ${path}`).not.toBeNull();
    expect(response!.status()).toBe(200);
    return response!;
}

export function collectConsoleMessages(page: Page): string[] {
    const messages: string[] = [];
    page.on('console', message => messages.push(message.text()));
    return messages;
}

export function collectPageErrors(page: Page): string[] {
    const errors: string[] = [];
    page.on('pageerror', error => errors.push(error.message));
    return errors;
}

export async function expectMessageLoggedOnce(messages: string[]) {
    await expect.poll(() => messages.filter(message => message === MESSAGE).length, 'Console message of JS component')
        .toBeGreaterThan(0);
    expect(messages.filter(message => message === MESSAGE).length, 'Console message logged once').toBe(1);
}

/**
 * Record CSP violations of inline scripts during the next navigation
 */
export async function collectCspViolations(page: Page) {
    await page.addInitScript(() => {
        const violations: string[] = [];
        (window as any).exampleJsComponentViolations = violations;
        document.addEventListener('securitypolicyviolation', event => {
            violations.push(event.target instanceof HTMLScriptElement ? event.target.textContent ?? '' : event.sample);
        });
    });
}

export async function getCspViolations(page: Page): Promise<string[]> {
    return page.evaluate(() => (window as any).exampleJsComponentViolations ?? []);
}

export {test, expect};
