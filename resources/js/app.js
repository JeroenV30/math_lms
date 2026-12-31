import { setupReference } from './reference';
import { quiz, quizOrder, clearSubmitted } from './quiz';
import { watchLesson } from './lesson-visit';
import Alpine from 'alpinejs';
import katex from 'katex';
import { postJson, renderMath } from './course';
import exercise from './exercises/exercise';
import { numberLine, tally } from './visualisations/counting';
import { babylonian, placeValue, roman } from './visualisations/numeral-systems';
import { areaModel, columnArithmetic, egyptianMultiplication, sharing, sieve, unitLadder } from './visualisations/arithmetic';
import { fraction, percentGrid, ratioTable } from './visualisations/fractions';
import { angle, pythagoras, shapeArea } from './visualisations/geometry';
import { powers, stats } from './visualisations/data';
import { coordinateGrid, functionPlot } from './visualisations/plot';
import { dice, normalDistribution, regression, sampling } from './visualisations/statistics';
import { rightTriangle } from './visualisations/right-triangle';
import { boxplot } from './visualisations/boxplot';
import { unitCircle } from './visualisations/unit-circle';
import { moonPhases } from './visualisations/moon-phases';
import { rateComparison } from './visualisations/rate-comparison';
import { positionControl } from './visualisations/position-control';
import { cartCollision } from './visualisations/cart-collision';
import { ionisation } from './visualisations/ionisation';
import { phComparison } from './visualisations/ph-comparison';
import { resistorNetwork } from './visualisations/resistor-network';
import { standingWave } from './visualisations/standing-wave';
import { lightClock } from './visualisations/light-clock';
import { seafloor } from './visualisations/seafloor';
import { climateWindow } from './visualisations/climate-window';
import { seismicMap } from './visualisations/seismic-map';
import { orbitSectors } from './visualisations/orbit-sectors';
import { stellarRadius } from './visualisations/stellar-radius';
import { distanceScale } from './visualisations/distance-scale';
import { sampleCount } from './visualisations/sample-count';
import { genotypeFrequency } from './visualisations/genotype-frequency';
import { thermostat } from './visualisations/thermostat';
import { woodCarbon } from './visualisations/wood-carbon';
import { groupRates } from './visualisations/group-rates';
import { speciesDiversity } from './visualisations/species-diversity';
import { lorenzCurve } from './visualisations/lorenz-curve';
import { districtSeats } from './visualisations/district-seats';
import { groupComposition } from './visualisations/group-composition';
import { marketShift } from './visualisations/market-shift';
import { responseBounds } from './visualisations/response-bounds';
import { soundPairs } from './visualisations/sound-pairs';
import { revision } from './visualisations/revision';
import { binaryEntropy } from './visualisations/binary-entropy';
import { inferenceTable } from './visualisations/inference-table';
import { ruleTest } from './visualisations/rule-test';
import { distribution } from './visualisations/distribution';
import { causalRoutes } from './visualisations/causal-routes';
import { heatEngine } from './visualisations/heat-engine';
import { byteView } from './visualisations/byte-view';
import { searchSteps } from './visualisations/search-steps';
import { pulseGroups } from './visualisations/pulse-groups';
import { voiceEntries } from './visualisations/voice-entries';
import { swingTiming } from './visualisations/swing-timing';
import { stageView } from './visualisations/stage-view';
import { cityBlock } from './visualisations/city-block';
import { readingOrder } from './visualisations/reading-order';
import { fullAdder } from './visualisations/full-adder';
import { thresholdTable } from './visualisations/threshold-table';
import { supplyGap } from './visualisations/supply-gap';
import { tapeSteps } from './visualisations/tape-steps';
import { reader, voiceSettings } from './speech/reader';
import { musicLauncher, musicPlayer } from './music/player';
import { setupCodeExamples } from './code-examples';
import { setupMap } from './knowledge-map';
import { setupFigureViewer } from './figure-viewer';

Alpine.data('quiz', quiz);
Alpine.data('quizOrder', quizOrder);
clearSubmitted();
setupMap(document.querySelector('[data-map]'));
watchLesson(document.querySelector('[data-visit]'));
Alpine.data('exercise', exercise);
Alpine.data('lessonNote', () => ({
    saved: false,
    busy: false,
    dirty: false,
    message: '',
    async save(form) {
        if (this.busy) return;
        const data = Object.fromEntries(new FormData(form));
        this.busy = true;
        try {
            const result = await postJson(form.action, data);
            if (!result.saved) throw new Error();
            this.dirty = false;
            this.saved = Boolean(data.bookmarked || data.body.trim());
            this.message = this.saved ? 'Opgeslagen.' : 'Uit je verzameling verwijderd.';
        } catch {
            this.message = 'Opslaan is mislukt. Je tekst staat nog in het veld. Probeer het opnieuw.';
        } finally {
            this.busy = false;
        }
    },
}));

Alpine.data('tally', tally);
Alpine.data('numberLine', numberLine);
Alpine.data('placeValue', placeValue);
Alpine.data('babylonian', babylonian);
Alpine.data('roman', roman);
Alpine.data('columnArithmetic', columnArithmetic);
Alpine.data('areaModel', areaModel);
Alpine.data('egyptianMultiplication', egyptianMultiplication);
Alpine.data('sharing', sharing);
Alpine.data('sieve', sieve);
Alpine.data('unitLadder', unitLadder);
Alpine.data('fraction', fraction);
Alpine.data('percentGrid', percentGrid);
Alpine.data('ratioTable', ratioTable);
Alpine.data('angle', angle);
Alpine.data('shapeArea', shapeArea);
Alpine.data('pythagoras', pythagoras);
Alpine.data('stats', stats);
Alpine.data('powers', powers);
Alpine.data('functionPlot', functionPlot);
Alpine.data('coordinateGrid', coordinateGrid);
Alpine.data('normalDistribution', normalDistribution);
Alpine.data('regression', regression);
Alpine.data('sampling', sampling);
Alpine.data('dice', dice);
Alpine.data('rightTriangle', rightTriangle);
Alpine.data('boxplot', boxplot);
Alpine.data('unitCircle', unitCircle);
Alpine.data('moonPhases', moonPhases);
Alpine.data('rateComparison', rateComparison);
Alpine.data('positionControl', positionControl);
Alpine.data('cartCollision', cartCollision);
Alpine.data('ionisation', ionisation);
Alpine.data('phComparison', phComparison);
Alpine.data('resistorNetwork', resistorNetwork);
Alpine.data('standingWave', standingWave);
Alpine.data('lightClock', lightClock);
Alpine.data('seafloor', seafloor);
Alpine.data('climateWindow', climateWindow);
Alpine.data('seismicMap', seismicMap);
Alpine.data('orbitSectors', orbitSectors);
Alpine.data('stellarRadius', stellarRadius);
Alpine.data('distanceScale', distanceScale);
Alpine.data('sampleCount', sampleCount);
Alpine.data('genotypeFrequency', genotypeFrequency);
Alpine.data('thermostat', thermostat);
Alpine.data('woodCarbon', woodCarbon);
Alpine.data('groupRates', groupRates);
Alpine.data('speciesDiversity', speciesDiversity);
Alpine.data('lorenzCurve', lorenzCurve);
Alpine.data('districtSeats', districtSeats);
Alpine.data('groupComposition', groupComposition);
Alpine.data('marketShift', marketShift);
Alpine.data('responseBounds', responseBounds);
Alpine.data('soundPairs', soundPairs);
Alpine.data('revision', revision);
Alpine.data('binaryEntropy', binaryEntropy);
Alpine.data('inferenceTable', inferenceTable);
Alpine.data('ruleTest', ruleTest);
Alpine.data('distribution', distribution);
Alpine.data('causalRoutes', causalRoutes);
Alpine.data('heatEngine', heatEngine);
Alpine.data('byteView', byteView);
Alpine.data('searchSteps', searchSteps);
Alpine.data('pulseGroups', pulseGroups);
Alpine.data('voiceEntries', voiceEntries);
Alpine.data('swingTiming', swingTiming);
Alpine.data('stageView', stageView);
Alpine.data('cityBlock', cityBlock);
Alpine.data('readingOrder', readingOrder);
Alpine.data('fullAdder', fullAdder);
Alpine.data('thresholdTable', thresholdTable);
Alpine.data('supplyGap', supplyGap);
Alpine.data('tapeSteps', tapeSteps);

Alpine.data('reader', reader);
Alpine.data('voiceSettings', voiceSettings);
Alpine.data('musicPlayer', musicPlayer);
Alpine.data('musicLauncher', musicLauncher);

/**
 * x-katex="expressie": render een reactieve formule, bijv. in een visualisatie.
 */
Alpine.directive('katex', (el, { expression }, { evaluateLater, effect }) => {
    const evaluate = evaluateLater(expression);

    effect(() => {
        evaluate((value) => {
            katex.render(String(value ?? ''), el, {
                displayMode: el.hasAttribute('data-display'),
                throwOnError: false,
                strict: 'ignore',
            });
        });
    });
});

/**
 * Thema toepassen: opgeslagen keuze ('light'/'dark'), anders de systeeminstelling.
 */
window.applyTheme = () => {
    let saved = null;
    try { saved = localStorage.getItem('theme'); } catch (e) { /* geen opslag beschikbaar */ }
    const dark = saved ? saved === 'dark' : window.matchMedia('(prefers-color-scheme: dark)').matches;
    document.documentElement.dataset.theme = dark ? 'dark' : 'light';
};

// Volg de systeeminstelling zolang er geen eigen keuze is opgeslagen.
window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => window.applyTheme());

window.Alpine = Alpine;
window.renderMath = renderMath;

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        renderMath();
        setupCodeExamples();
        setupFigureViewer();
    });
} else {
    renderMath();
    setupCodeExamples();
    setupFigureViewer();
}

setupReference(document.querySelector('[data-reference]'));
Alpine.start();
