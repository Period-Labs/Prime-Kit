// Shared operations: see docs/shared-operations-spec.md and cases/.

const isPlainObject = v => {
  if (v === null || typeof v !== 'object') return false;
  const p = Object.getPrototypeOf(v);
  return p === null || p === Object.prototype;
};

/** Is there nothing here? Zero, false and a space are something. */
export const isEmpty = value =>
  value === null || value === undefined || value === '' ||
  (Array.isArray(value) && value.length === 0) ||
  (isPlainObject(value) && Object.keys(value).length === 0);

/** Uses the replacement when there is nothing here. */
export const whenEmpty = (value, replacement) => isEmpty(value) ? replacement : value;

/** Overwrites the defaults only with the values that are written. Later layers win. */
export function composeSettings(defaults, ...layers) {
  for (const settings of [defaults, ...layers]) {
    if (!isPlainObject(settings) && !(Array.isArray(settings) && settings.length === 0)) {
      throw new TypeError('Settings must have named keys, but something else was given.');
    }
  }
  return layers.reduce((base, layer) => write(base, layer, ''), {...defaults});
}

function write(base, layer, path) {
  // A Map keeps keys such as "__proto__" ordinary.
  const result = new Map(Object.entries(base));
  for (const [key, value] of Object.entries(layer)) {
    if (value === null || value === undefined) continue;
    const current = result.get(key) ?? null;
    const from = kind(current), to = kind(value), here = path + key;

    if (current === null) result.set(key, to === 'settings' ? write({}, value, here + '.') : value);
    else if (from === 'settings' && to === 'nothing') continue;
    else if (to === 'settings' && (from === 'settings' || from === 'nothing')) result.set(key, write(current, value, here + '.'));
    else if (from === to || (from === 'nothing' && to === 'list') || (from === 'list' && to === 'nothing')) result.set(key, value);
    else throw new TypeError(`Cannot write a ${to} over a ${from} at "${here}".`);
  }
  return Object.fromEntries(result);
}

// Empty lists and empty settings are both "nothing", so that every language agrees.
function kind(value) {
  if (Array.isArray(value)) return value.length === 0 ? 'nothing' : 'list';
  if (isPlainObject(value)) return Object.keys(value).length === 0 ? 'nothing' : 'settings';
  return 'value';
}

/** Fills each {{name}} in the text with the given value. Changes nothing else, and does not escape HTML. */
export const fillTemplate = (text, values) => text.replace(/\{\{([^{}]*)\}\}/g, (_, hole) => {
  const name = hole.replace(/^[ \t\r\n]+|[ \t\r\n]+$/g, '');
  const value = Object.hasOwn(values, name) ? values[name] : null;
  if (value === null || value === undefined) throw new TypeError(`No value for "${name}".`);
  if (typeof value === 'string') return value;
  if (typeof value === 'bigint') return String(value);
  if (Number.isFinite(value)) return plain(String(value));
  throw new TypeError(`The value for "${name}" must be text or a number.`);
});

// Writes a number without an exponent: "1e-7" becomes "0.0000001".
function plain(number) {
  const [, sign, int, frac = '', exp = '0'] = /^(-?)(\d+)(?:\.(\d+))?(?:e([+-]?\d+))?$/.exec(number);
  let digits = int + frac, point = int.length + Number(exp);
  if (point <= 0) {
    digits = '0'.repeat(1 - point) + digits;
    point = 1;
  }
  digits = digits.padEnd(point, '0');
  const whole = digits.slice(0, point).replace(/^0+/, '') || '0', fraction = digits.slice(point).replace(/0+$/, '');
  const result = fraction ? `${whole}.${fraction}` : whole;
  return result === '0' ? '0' : sign + result;
}
