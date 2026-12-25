import {test} from 'node:test';
import assert from 'node:assert/strict';
import fs from 'node:fs';
import {isEmpty, whenEmpty, composeSettings, fillTemplate} from './index.js';

const read = name => JSON.parse(fs.readFileSync(new URL(`../cases/${name}.json`, import.meta.url), 'utf8'));
// Object.is-style comparison through JSON keeps "__proto__" visible as an ordinary key; key order does not matter.
const plain = v => v === null || typeof v !== 'object' ? JSON.stringify(v)
  : Array.isArray(v) ? `[${v.map(plain)}]` : `{${Object.keys(v).sort().map(k => `${JSON.stringify(k)}:${plain(v[k])}`)}}`;
// PHP cannot tell [] from {}, so the shared cases do not either.
const same = (a, b) => assert.equal(plain(a).replaceAll('{}', '[]'), plain(b).replaceAll('{}', '[]'));
const empty = read('empty'), settings = read('settings'), template = read('template');

for (const {value, empty: expected} of empty.cases) test(`empty: ${JSON.stringify(value)}`, () => {
  assert.equal(isEmpty(value), expected);
  assert.equal(whenEmpty(value, 'other'), expected ? 'other' : value);
});
for (const c of settings.cases) test(`settings: ${c.name}`, () => {
  const before = JSON.stringify(c);
  same(composeSettings(c.defaults, ...c.layers), c.result);
  assert.equal(JSON.stringify(c), before, 'the inputs are not modified');
});
for (const c of settings.errors) test(`settings error: ${c.name}`, () =>
  assert.throws(() => composeSettings(c.defaults, ...c.layers), e => e instanceof TypeError && (!c.key || e.message.includes(`"${c.key}"`))));
test('settings: grouping does not matter', () => {
  const s = settings.grouping.settings;
  for (const a of s) for (const b of s) for (const c of s)
    same(composeSettings(composeSettings(a, b), c), composeSettings(a, composeSettings(b, c)));
});
test('JavaScript only: undefined is nothing; dates and maps are values', () => {
  assert.equal(isEmpty(undefined), true);
  assert.equal(isEmpty(new Date()), false);
  assert.equal(isEmpty(new Map()), false);
  same(composeSettings({a: 1}, {a: undefined}), {a: 1});
  const day = new Date(0);
  assert.equal(composeSettings({d: new Date(1)}, {d: day}).d, day);
  assert.throws(() => composeSettings({d: {x: 1}}, {d: day}), TypeError);
});
test('JavaScript only: a key named __proto__ cannot reach the prototype', () => {
  const r = composeSettings({}, JSON.parse('{"__proto__": {"isAdmin": true}, "a": {"__proto__": {"isAdmin": true}}}'));
  assert.equal(r.isAdmin, undefined);
  assert.equal(r.a.isAdmin, undefined);
  assert.equal({}.isAdmin, undefined);
});
for (const c of template.cases) test(`template: ${c.name}`, () => assert.equal(fillTemplate(c.text, c.values), c.result));
for (const c of template.errors) test(`template error: ${c.name}`, () =>
  assert.throws(() => fillTemplate(c.text, c.values), e => e instanceof TypeError && e.message.includes(`"${c.key}"`)));
test('JavaScript only: undefined is missing, NaN is refused, a BigInt is a number', () => {
  assert.throws(() => fillTemplate('{{a}}', {a: undefined}), TypeError);
  assert.throws(() => fillTemplate('{{a}}', {a: NaN}), TypeError);
  assert.equal(fillTemplate('{{a}}', {a: 12345678901234567890n}), '12345678901234567890');
});
