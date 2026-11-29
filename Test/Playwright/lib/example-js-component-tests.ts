import {
    test,
    expect,
    configureTheme,
    openPage,
    collectConsoleMessages,
    collectPageErrors,
    expectMessageLoggedOnce,
    collectCspViolations,
    getCspViolations,
    LUMA_THEME,
    MESSAGE,
    COMPONENT,
} from './example-js-component';

/**
 * Shared test cases for Luma and Hyva, so both themes are covered with the very same assertions
 */
export function defineExampleJsComponentTests(theme: string) {
    test('logs the message to the console on the homepage', async function ({page}) {
        await configureTheme(page, theme);
        const messages = collectConsoleMessages(page);
        const errors = collectPageErrors(page);

        await openPage(page, '/');

        await expectMessageLoggedOnce(messages);
        expect(errors, 'Page errors').toEqual([]);
    });

    test('logs the message to the console on other pages', async function ({page}) {
        await configureTheme(page, theme);
        const messages = collectConsoleMessages(page);

        await openPage(page, '/customer/account/login/');

        await expectMessageLoggedOnce(messages);
    });

    test('does not trigger CSP violations', async function ({page}) {
        await configureTheme(page, theme);
        await collectCspViolations(page);
        const messages = collectConsoleMessages(page);

        await openPage(page, '/');
        await expectMessageLoggedOnce(messages);

        const violations = await getCspViolations(page);
        expect(violations.filter(violation => violation.includes(MESSAGE)), 'CSP violations').toEqual([]);
    });

    if (theme === LUMA_THEME) {
        test('renders the x-magento-init script and loads the RequireJS component', async function ({page}) {
            await configureTheme(page, theme);
            const componentResponse = page.waitForResponse(response => response.url().includes(COMPONENT + '.js'));

            const response = await openPage(page, '/');

            const html = await response.text();
            const matches = Array.from(html.matchAll(/<script type="text\/x-magento-init">([^<]*)<\/script>/g))
                .map(match => JSON.parse(match[1]))
                .filter(json => json['*']?.[COMPONENT]);
            expect(matches).toEqual([{'*': {[COMPONENT]: {message: MESSAGE}}}]);

            expect((await componentResponse).status()).toBe(200);
        });
    } else {
        test('renders no x-magento-init script', async function ({page}) {
            await configureTheme(page, theme);

            const response = await openPage(page, '/');

            const html = await response.text();
            expect(html).not.toContain(COMPONENT);
            expect(html).toContain(`console.log(${JSON.stringify(MESSAGE)})`);
        });
    }
}
