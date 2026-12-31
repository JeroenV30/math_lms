import { test, expect } from '@playwright/test';
import { readFileSync } from 'node:fs';

const { domains } = JSON.parse(readFileSync('content/domains.json', 'utf8'));
const course = '/kennis/wiskunde/cursus/wat-is-een-getal';

test('Navigatie past in alle cursussen, ook met zoekfocus', async ({ page }) => {
    for (const { id } of domains) {
        expect((await page.goto('/kennis/' + id)).ok()).toBeTruthy();
        await page.evaluate(() => document.fonts.ready);
        for (const width of [320, 390, 1024, 1280, 1536]) {
            await page.setViewportSize({ width, height: 800 });
            const header = page.locator('.site-row');
            const courseNav = page.locator('.course-row');
            if (width >= 1024) {
                await header.getByRole('searchbox').focus();
                expect.soft(await courseNav.evaluate(el => el.scrollWidth - el.clientWidth), id + ' ' + width).toBe(0);
            } else {
                await expect(header.getByRole('button', { name: 'Menu' })).toBeVisible();
                await expect(courseNav.locator('.course-name')).toBeInViewport();
            }
            expect.soft(await header.evaluate(el => el.scrollWidth - el.clientWidth), id + ' ' + width).toBe(0);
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
    for (const url of ['/', '/kaart', '/toepassingen', '/tijdlijn', '/mijn-leerhuis', '/instellingen', '/zoeken?q=breuk',
        '/kennis/wiskunde', '/kennis/wiskunde/cursus', course, course + '/les/introductie', course + '/toets',
        ...['oefenen', 'herhalen', 'voortgang', 'tijdlijn', 'personen', 'formules', 'begrippen'].map(path => '/kennis/wiskunde/' + path)]) {
        expect((await page.goto(url)).ok()).toBeTruthy();
        await page.evaluate(() => document.fonts.ready);
        expect.soft(await page.evaluate(() => document.documentElement.scrollWidth), url).toBe(320);
        if (url.endsWith('/formules')) {
            const titles = page.locator('article[data-entry] h3');
            await expect(titles.first()).toBeVisible();
            for (const size of [16, 18]) {
                await page.evaluate(px => { document.documentElement.style.fontSize = px + 'px'; }, size);
                const overflow = await titles.evaluateAll(nodes => nodes
                    .filter(el => el.scrollWidth > el.clientWidth + 1)
                    .map(el => el.textContent));
                expect.soft(overflow, 'Formulenamen bij ' + size + ' px').toEqual([]);
            }
        }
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
    await page.setViewportSize({ width: 320, height: 640 });
    expect(await page.evaluate(() => document.documentElement.scrollWidth)).toBe(320);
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

test('Wisselen en naslag werken met het toetsenbord', async ({page}) => {
    await page.setViewportSize({width: 390, height: 720});
    await page.goto('/kennis/wiskunde');
    for (const name of ['Wiskunde', 'Naslag']) {
        const button = page.locator('.course-nav').getByRole('button', { name });
        await button.focus();
        await page.keyboard.press('Enter');
        await expect(button).toHaveAttribute('aria-expanded', 'true');
        await expect(page.locator('.nav-panel:visible')).toBeVisible();
        await page.keyboard.press('Tab');
        await expect(page.locator('.nav-panel a:focus')).toBeInViewport();
        await page.keyboard.press('Escape');
        await expect(button).toBeFocused();
        await expect(button).toHaveAttribute('aria-expanded', 'false');
    }
});

test('De kaart opent de geselecteerde gebeurtenis en heeft één vaklink per rij', async ({page}) => {
    await page.goto('/kaart');
    await expect(page.locator('.map-subject')).toHaveCount(10);
    await expect(page.locator('.map-lane a')).toHaveCount(0);
    const lane = page.locator('.map-lane').first();
    await lane.hover({ position: {x: 2, y: 10} });
    const tip = page.locator('.map-tip');
    await expect(tip).toContainText('Lebombo');
    const target = await tip.getAttribute('href');
    await lane.click({ position: {x: 2, y: 10} });
    await expect(page).toHaveURL(target);
    await expect(page.locator('li:target')).toBeInViewport();
});

test('Mobiele les bevat lessen en paragraaflinks direct onder de titel', async ({page}) => {
    await page.setViewportSize({width: 320, height: 640});
    await page.goto(course + '/les/hoeveelheid-en-tellen');
    const menu = page.locator('.lesson-mobile');
    await menu.locator('summary').click();
    await expect(menu.locator('[aria-current]')).toContainText('Hoeveelheid en tellen');
    const link = menu.locator('.lesson-contents a').last();
    await link.click();
    await expect(page.locator(':target')).toBeInViewport();
});

test('Op een telefoon toont de eerste tik een link naar de kerf', async ({ browser, baseURL }) => {
    const page = await browser.newPage({ baseURL, hasTouch: true, viewport: { width: 390, height: 844 } });
    await page.goto('/kaart');
    const lane = page.locator('.map-lane').first();
    await lane.tap({position: {x: 2, y: 10}});
    const link = page.locator('.map-tip');
    await expect(link).toContainText('Lebombo');
    await expect(link).toBeVisible();
    await link.tap();
    await expect(page.locator('li:target')).toBeInViewport();
    await page.close();
});

test('De namen onder de kaart overlappen niet', async ({page}) => {
    await page.goto('/kaart');
    await page.evaluate(() => document.fonts.ready);
    for (const width of [1200, 1280, 1440]) {
        await page.setViewportSize({width, height: 900});
        const names = await page.locator('.map-thread b:visible').evaluateAll(labels =>
            labels.map(label => label.getBoundingClientRect()).sort((a,b) => a.left - b.left));
        expect(names).toHaveLength(3);
        expect(names[1].right).toBeLessThan(names[2].left);
    }
});

test('Naslag filtert, springt naar een groep en combineert domeinen', async ({page}) => {
    await page.setViewportSize({width: 320, height: 700});
    for (const path of ['begrippen', 'formules', 'oefenen', 'tijdlijn', 'personen']) {
        await page.goto('/kennis/wiskunde/' + path);
        const search = page.locator('[data-filter] input');
        const entries = page.locator('[data-entry]:visible');
        const count = await entries.count();
        expect(count).toBeGreaterThan(1);
        await search.fill('zzzzonbekend');
        await expect(entries).toHaveCount(0);
        await expect(page.locator('[data-filter] [role=status]')).toContainText('Geen resultaten');
        await search.press('Escape');
        await expect(entries).toHaveCount(count);
        if (path !== 'personen') {
            await page.locator('[data-jump]').selectOption({index: 2});
            const heading = page.locator('[data-group] h2').nth(1);
            await expect(heading).toBeFocused();
            await expect(heading).toBeInViewport();
            const top = await heading.evaluate(el => el.getBoundingClientRect().top);
            expect(top).toBeGreaterThanOrEqual(await page.locator('[data-filter]').evaluate(el => el.getBoundingClientRect().bottom));
            await expect(page.locator('[data-filter]')).toBeInViewport();
        }
    }
    await page.goto('/tijdlijn');
    await page.locator('[data-subject]').selectOption('wiskunde');
    await expect(page.locator('[data-entry]:visible:not([data-domains~="wiskunde"])')).toHaveCount(0);
    await expect(page.locator('[data-entry]:visible').first()).toBeVisible();
    await page.locator('[data-choices] summary').click();
    await page.locator('[data-choices] input[value="geschiedenis"]').check();
    await expect(page.locator('[data-subject]')).toHaveValue('custom');
    await expect(page.locator('[data-entry][data-domains~="geschiedenis"]:visible').first()).toBeVisible();
});

test('Op een telefoon schuift alleen het diagram en blijft vergroten beschikbaar', async ({browser, baseURL}) => {
    const page = await browser.newPage({baseURL, viewport: {width: 320, height: 700}, hasTouch: true, colorScheme: 'dark'});
    await page.goto(course + '/les/hoeveelheid-en-tellen');
    const scroll = page.locator('.figure-scroll').first();
    const button = scroll.locator('..');
    // De illustratie wordt pas geladen wanneer je dit deel van de les bereikt.
    await button.scrollIntoViewIfNeeded();
    await expect(scroll).toBeVisible();
    await expect(scroll.locator('img')).toHaveCSS('padding-left', '0px');
    await expect(scroll.locator('img')).toHaveCSS('background-color', 'rgb(255, 255, 255)');
    await button.focus();
    await button.press('ArrowRight');
    await expect.poll(() => scroll.evaluate(el => el.scrollLeft)).toBeGreaterThan(0);
    expect(await page.evaluate(() => document.documentElement.scrollWidth)).toBe(320);
    await button.press('Enter');
    const viewer = page.getByRole('dialog', {name: 'Vergrote afbeelding'});
    await viewer.getByText('Zoom 2×').click();
    await expect(viewer.locator('img')).toBeVisible();
    await page.keyboard.press('Escape');
    await expect(viewer).toHaveCount(0);
    await expect(button).toBeFocused();
    await page.close();
});
