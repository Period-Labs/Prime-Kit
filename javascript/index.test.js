import {test} from 'node:test';
import assert from 'node:assert/strict';
import fs from 'node:fs';
import {isEmpty, whenEmpty, composeSettings} from './index.js';

const read = name => JSON.parse(fs.readFileSync(new URL(`../cases/${name}.json`, import.meta.url), 'utf8'));
// Object.is-style comparison through JSON keeps "__proto__" visible as an ordinary key; key order does not matter.
const plain = v => v === null || typeof v !== 'object' ? JSON.stringify(v)
  : Array.isArray(v) ? `[${v.map(plain)}]` : `{${Object.keys(v).sort().map(k => `${JSON.stringify(k)}:${plain(v[k])}`)}}`;
const same = (a, b) => assert.equal(plain(a), plain(b));
const empty = read('empty'), settings = read('settings');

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
  assert.throws(() => composeSettings(c.defaults, ...c.layers), e => e instanceof TypeError && e.message.includes(c.key ? `"${c.key}"` : 'named keys')));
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
const nest = (n, key = 'a') => n === 1 ? {x: 1} : {[key]: nest(n - 1, key)};
test('settings: long keys are read, and an error names the whole path', () => {
  const key = 'k'.repeat(1000), long = nest(512, key);
  same(composeSettings({}, long), long);
  assert.throws(() => composeSettings(nest(3, key), {[key]: {[key]: 1}}), e => e.message.endsWith(`at "${key}.${key}".`));
});
test('settings: 512 levels are read, one more is an error', () => {
  same(composeSettings({}, nest(512)), nest(512));
  assert.throws(() => composeSettings({}, nest(513)), e => e instanceof TypeError && e.message.includes('512'));
  assert.throws(() => composeSettings(nest(600), nest(600)), TypeError);
});
test('JavaScript only: a key named __proto__ cannot reach the prototype', () => {
  const r = composeSettings({}, JSON.parse('{"__proto__": {"isAdmin": true}, "a": {"__proto__": {"isAdmin": true}}}'));
  assert.equal(r.isAdmin, undefined);
  assert.equal(r.a.isAdmin, undefined);
  assert.equal({}.isAdmin, undefined);
});
