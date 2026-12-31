import { test, expect } from '@playwright/test';
import AxeBuilder from '@axe-core/playwright';

const course = '/kennis/wiskunde/cursus/wat-is-een-getal';
for (const colorScheme of ['light', 'dark']) {
    test('Toegankelijkheid ' + colorScheme, async ({page}) => {
        test.setTimeout(240000);
        await page.emulateMedia({ colorScheme });
        await page.goto(course + '/toets');
        await page.getByText('Toets inleveren').click();
        await page.getByText('Toch inleveren').click();
        await expect(page.getByText('Jouw score')).toBeVisible();
        const result = page.url();
        for (const url of ['/', '/toepassingen', '/kaart', '/tijdlijn', '/zoeken?q=breuk', '/kennis/wiskunde', '/kennis/wiskunde/cursus',
            course + '/les/introductie', course + '/toets', result, '/kennis/wiskunde/voortgang', '/instellingen', '/dev/widgets', '/mijn-leerhuis']) {
            expect((await page.goto(url)).ok(), url).toBeTruthy();
            await page.evaluate(() => document.fonts.ready);
            // De kaart ook met een geopende toelichting en gedempte rijen.
            if (url === '/kaart') await page.getByLabel('Denker').selectOption('leibniz');
            const { violations } = await new AxeBuilder({page}).withTags(['wcag2a','wcag2aa','wcag21a','wcag21aa','wcag22aa']).analyze();
            const problems = violations.map(v => [v.id, v.nodes.length, v.nodes.slice(0, 12).map(node => node.target), v.nodes[0].failureSummary]);
            expect.soft(problems, colorScheme + ' ' + url).toEqual([]);
        }
    });
}
