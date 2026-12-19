// Locks the macro formulas in mmpt-macros/assets/app.js.
// These tests run the app's own functions (not copies), so any change to
// the math, the activity factors' effect, or the rounding will fail here.
// Run with: node --test tests/
const test = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const vm = require('node:vm');

const APP_JS = path.join(__dirname, '..', 'mmpt-macros', 'assets', 'app.js');

// A forgiving fake DOM: every element accepts any property or method call.
function makeElement() {
  const store = { value: '', textContent: '', innerHTML: '', style: {}, dataset: {} };
  const target = function () {};
  return new Proxy(target, {
    get(_t, prop) {
      if (prop in store) return store[prop];
      if (prop === 'classList') return { add() {}, remove() {}, toggle() {}, contains() { return false; } };
      if (prop === Symbol.toPrimitive) return () => '';
      return makeElement();
    },
    set(_t, prop, val) { store[prop] = val; return true; },
    apply() { return makeElement(); },
  });
}

function loadApp() {
  const elements = {};
  const document = {
    getElementById(id) { return elements[id] || (elements[id] = makeElement()); },
    querySelector() { return makeElement(); },
    querySelectorAll() { return []; },
    addEventListener() {},
    createElement() { return makeElement(); },
    activeElement: null,
  };
  const window = { scrollTo() {}, addEventListener() {}, location: { search: '' } };
  const ctx = vm.createContext({
    document, window, console, setTimeout, clearTimeout,
    navigator: {}, alert() {}, fetch: async () => ({ ok: false, json: async () => ({}) }),
    URLSearchParams, event: { target: makeElement() },
  });
  vm.runInContext(fs.readFileSync(APP_JS, 'utf8'), ctx, { filename: 'app.js' });
  const run = (code) => vm.runInContext(code, ctx);
  const setInput = (id, v) => { document.getElementById(id).value = String(v); };
  return { run, setInput };
}

test('imperial: female, 30, 5\'6", 140 lb, moderate (1.55), lose (-500)', () => {
  const app = loadApp();
  app.run("setUnits('imperial'); selectSex('female');");
  app.setInput('input-age', 30);
  app.setInput('input-feet', 5);
  app.setInput('input-inches', 6);
  app.setInput('input-weight', 140);
  app.run('checkStep1()');
  assert.equal(app.run('calcState.heightCm'), 66 * 2.54);
  assert.equal(app.run('calcState.weightKg'), 140 * 0.453592);

  app.run('selectActivity(1.55, document.getElementById("x"))');
  app.run('selectGoal(-500, document.getElementById("y"))');
  app.run('showResults()');
  assert.equal(app.run('calcState.bmr'), (10 * 140 * 0.453592) + (6.25 * 66 * 2.54) - (5 * 30) - 161);
  assert.equal(app.run('calcState.tdee'), 2126);
  assert.equal(app.run('calcState.targetCal'), 1626);

  app.run('acceptResults()');
  assert.deepEqual(JSON.parse(app.run('JSON.stringify(macroState)')), {
    totalCal: 1626,
    protein: { pct: 23, grams: 93 },
    carbs: { pct: 50, grams: 203 },
    fats: { pct: 27, grams: 49 },
  });
});

test('metric: male, 40, 180 cm, 80 kg, very active (1.725), gain (+500)', () => {
  const app = loadApp();
  app.run("setUnits('metric'); selectSex('male');");
  app.setInput('input-age', 40);
  app.setInput('input-cm', 180);
  app.setInput('input-weight', 80);
  app.run('checkStep1()');
  app.run('selectActivity(1.725, document.getElementById("x"))');
  app.run('selectGoal(500, document.getElementById("y"))');
  app.run('showResults()');
  assert.equal(app.run('calcState.bmr'), 1730);
  assert.equal(app.run('calcState.tdee'), 2984);
  assert.equal(app.run('calcState.targetCal'), 3484);

  app.run('acceptResults()');
  assert.deepEqual(JSON.parse(app.run('JSON.stringify(macroState)')), {
    totalCal: 3484,
    protein: { pct: 23, grams: 200 },
    carbs: { pct: 50, grams: 436 },
    fats: { pct: 27, grams: 105 },
  });
});

test('maintenance (0) for every activity factor in the template', () => {
  const expected = { 1.2: 2009, 1.375: 2301, 1.55: 2594, 1.725: 2887, 1.9: 3180 };
  for (const [factor, tdee] of Object.entries(expected)) {
    const app = loadApp();
    app.run("setUnits('metric'); selectSex('male');");
    app.setInput('input-age', 25);
    app.setInput('input-cm', 175);
    app.setInput('input-weight', 70);
    app.run('checkStep1()');
    app.run(`selectActivity(${factor}, document.getElementById("x"))`);
    app.run('selectGoal(0, document.getElementById("y"))');
    app.run('showResults()');
    assert.equal(app.run('calcState.bmr'), 1673.75);
    assert.equal(app.run('calcState.tdee'), tdee, `factor ${factor}`);
    assert.equal(app.run('calcState.targetCal'), tdee, `factor ${factor}`);
  }
});

test('editing percent recalculates grams (4 kcal/g protein and carbs, 9 kcal/g fat)', () => {
  const app = loadApp();
  app.run('macroState.totalCal = 2000;');
  app.setInput('pct-protein', 30);
  app.run("onPctChange('protein')");
  app.setInput('pct-fats', 30);
  app.run("onPctChange('fats')");
  assert.equal(app.run('macroState.protein.grams'), 150);
  assert.equal(app.run('macroState.fats.grams'), 67);
});

test('editing grams recalculates percent', () => {
  const app = loadApp();
  app.run('macroState.totalCal = 2000;');
  app.setInput('gram-fats', 60);
  app.run("onGramChange('fats')");
  app.setInput('gram-carbs', 210);
  app.run("onGramChange('carbs')");
  assert.equal(app.run('macroState.fats.pct'), 27);
  assert.equal(app.run('macroState.carbs.pct'), 42);
});
