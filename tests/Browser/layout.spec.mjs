import { test, expect } from '@playwright/test';
import { readFileSync } from 'node:fs';

const { domains } = JSON.parse(readFileSync('content/domains.json', 'utf8'));
const course = '/kennis/wiskunde/cursus/wat-is-een-getal';

test('Navigatie past in alle cursussen, ook met zoekfocus', async ({ page }) => {
    for (const { id } of domains) {
        expect((await page.goto('/kennis/' + id)).ok()).toBeTruthy();
        await page.evaluate(() => document.fonts.ready);
        for (const width of [1024, 1280, 1366, 1536]) {
            await page.setViewportSize({ width, height: 800 });
            const search = page.locator('header #site-search:visible, header a[title="Zoeken"]:visible').first();
            await search.focus();
            const last = page.locator('body > header nav a:visible').last();
            const box = await last.boundingBox();
            expect.soft(box.x + box.width, id + ' ' + width).toBeLessThanOrEqual((await search.boundingBox()).x);
        }
    }
});

test('Toetsenbord, menu en korte schermen', async ({ page }) => {
    await page.goto('/kennis/natuurkunde-en-chemie');
    await page.keyboard.press('Tab');
    await expect(page.getByText('Naar de inhoud')).toBeFocused();
    await page.keyboard.press('Enter');
    await expect(page.locator('#main')).toBeFocused();
    for (const [width, label] of [[1280, 'Meer'], [390, 'Menu']]) {
        await page.setViewportSize({ width, height: 844 });
        const button = page.getByRole('button', { name: label, exact: true });
        await button.click();
        await expect(button).toHaveAttribute('aria-expanded', 'true');
        const link = page.locator('header a:visible').filter({ hasText: 'Instellingen' }).last();
        await link.scrollIntoViewIfNeeded();
        await expect(link).toBeInViewport();
        if (width === 390) {
            const before = await page.evaluate(() => window.scrollY);
            await link.hover();
            await page.mouse.wheel(0, 900);
            await expect(link).toBeInViewport();
            expect(await page.evaluate(() => window.scrollY)).toBe(before);
        }
        await link.focus();
        await page.keyboard.press('Escape');
        await expect(button).toHaveAttribute('aria-expanded', 'false');
        await expect(button).toBeFocused();
    }
});

test('Geen horizontale paginascroll op 320 px', async ({page}) => {
    await page.setViewportSize({width: 320, height: 640});
    for (const url of ['/', course + '/les/introductie', course + '/toets', '/tijdlijn']) {
        expect((await page.goto(url)).ok()).toBeTruthy();
        await page.evaluate(() => document.fonts.ready);
        expect.soft(await page.evaluate(() => document.documentElement.scrollWidth), url).toBe(320);
    }
});

test('Concept blijft bewaard, lege vragen geven een waarschuwing en dubbele inzending wordt geweigerd', async ({page, context}) => {
    const url = course + '/toets';
    await page.goto(url);
    const second = await context.newPage();
    await second.goto(url);
    const field = page.locator('.exercise input[type=text]').first();
    await field.fill('12');
    await page.reload();
    await expect(field).toHaveValue('12');
    await expect(page.getByRole('status').filter({hasText:'teruggezet'})).toBeVisible();
    await page.getByText('Toets inleveren').click();
    const warning = page.getByRole('dialog', { name: 'Nog niet alles beantwoord' });
    await expect(warning).toHaveAccessibleDescription(/geen antwoord gegeven bij vragen .*tellen als fout/);
    await expect(warning.getByRole('button', { name: 'Terug naar de toets' })).toBeFocused();
    await page.keyboard.press('Enter');
    await expect(page.locator('dialog')).not.toBeVisible();
    await page.getByText('Toets inleveren').click();
    await page.getByText('Toch inleveren').click();
    await expect(page.getByText('Jouw score')).toBeVisible();
    await expect(page.locator('[data-submitted]')).toHaveCount(1);
    expect(await page.evaluate(() => Object.keys(localStorage).some(k => k.startsWith('toets:')))).toBeFalsy();
    await second.getByText('Toets inleveren').click();
    const response = second.waitForResponse(r => r.request().method() === 'POST');
    await second.getByText('Toch inleveren').click();
    expect((await response).status()).toBe(409);
});

test('Na een goed antwoord krijgt de feedback focus en kun je de les hervatten', async ({page}) => {
    await page.goto(course + '/les/hoeveelheid-en-tellen');
    const card = page.locator('[id^="ex-01-001-"]').first();
    await card.locator('input[type=text]').first().fill('45');
    await card.locator('input[type=text]').first().press('Enter');
    await expect(card.locator('.feedback-correct')).toBeFocused();
    await page.goto('/');
    await expect(page.getByRole('link', {name: /Verder met/})).toHaveAttribute('href', /hoeveelheid-en-tellen$/);
    await expect(page.getByText('Vandaag leren')).toBeVisible();
});

test('De drie proefmodules en een hersteld concept met een volgordevraag', async ({page, context}) => {
    await page.goto('/kennis/biologie/cursus/de-cel/toets');
    await expect(page.locator('#q-01-T16')).toHaveAttribute('inputmode', 'decimal');
    await expect(page.locator('#q-01-T16')).toHaveAccessibleDescription(/nm$/);
    const subsidy = '/kennis/economie/cursus/het-nederlandse-subsidielandschap';
    await page.goto(subsidy + '/les/wie-verstrekt-wat');
    const input = page.locator('section[id^="ex-04-013-"] input[type=text]');
    await expect(input).toHaveAccessibleDescription(/Hoe heet het Europese kaderprogramma/);
    await input.fill('Onbekend programma');
    await input.press('Enter');
    const card = page.locator('section[id^="ex-04-013-"]');
    await expect(card.locator('.feedback-incorrect')).toBeVisible();
    await card.getByRole('button', { name: 'Toon oplossing' }).click();
    await expect(card.locator('.solution').getByText('Horizon Europe', {exact:true})).toBeVisible();
    await input.fill('Horizon Europa');
    await input.press('Enter');
    await expect(page.locator('.feedback-correct')).toBeFocused();
    await page.goto(subsidy + '/toets');
    await expect(page.locator('#q-04-T11')).toBeVisible();

    await page.goto('/kennis/geschiedenis/cursus/de-griekse-wereld/toets');
    await expect(page.locator('#q-06-T16')).toHaveAccessibleDescription(/zelfstandige gemeenschap/);
    await expect(page.locator('fieldset').first()).toHaveAccessibleDescription(/.+/);
    await page.locator('#q-06-T16').fill('polis');
    const order = page.locator('[data-order]').first();
    const first = order.locator('.order-text').first();
    const before = await first.innerText();
    await order.getByRole('button', {name: /Omlaag/}).first().click();
    await expect(first).not.toHaveText(before);
    await expect(page.getByText('2', {exact:true}).and(page.locator('[x-text=answered]'))).toBeVisible();
    await context.clearCookies();
    await page.reload();
    await expect(first).not.toHaveText(before);
    await expect(page.locator('#q-06-T16')).toHaveValue('polis');
    await page.getByText('Wis antwoorden').click();
    await expect(first).toHaveText(before);
    await expect(page.locator('#q-06-T16')).toHaveValue('');
    await expect(page.locator('[x-text=answered]')).toHaveText('0');
});

test('Alleen zichtbare tijd telt mee voor een lesbezoek', async ({page}) => {
    await page.clock.install();
    const visits = [];
    await page.route('**/bezocht', async route => {
        visits.push(route.request().url());
        await route.fulfill({ status: 204 });
    });
    await page.goto(course + '/les/introductie');
    await page.clock.fastForward(8000);
    const visibility = hidden => page.evaluate(value => {
        Object.defineProperty(document, 'hidden', { configurable: true, value });
        Object.defineProperty(document, 'visibilityState', { configurable: true, value: value ? 'hidden' : 'visible' });
        document.dispatchEvent(new Event('visibilitychange'));
    }, hidden);
    await visibility(true);
    await page.clock.fastForward(30000);
    await visibility(false);
    await page.clock.fastForward(5000);
    expect(visits).toHaveLength(0);
    await page.clock.fastForward(8000);
    await expect.poll(() => visits.length).toBe(1);
    await visibility(true);
    await visibility(false);
    await page.clock.fastForward(30000);
    expect(visits).toHaveLength(1);
});
