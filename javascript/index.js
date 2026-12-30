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
  return layers.reduce((base, layer) => write(base, layer, null), {...defaults});
}

function write(base, layer, path, level = 1) {
  if (level > 512) throw new TypeError('Settings are nested more than 512 levels deep.');
  // A Map keeps keys such as "__proto__" ordinary.
  const result = new Map(Object.entries(base));
  for (const [key, value] of Object.entries(layer)) {
    if (value === null || value === undefined) continue;
    const current = result.get(key) ?? null;
    const from = kind(current), to = kind(value), here = {path, key};

    if (current === null) result.set(key, to === 'settings' ? write({}, value, here, level + 1) : value);
    else if (to === 'nothing' && from !== 'value') { if (from === 'list') result.set(key, []); }
    else if (to === 'settings' && (from === 'settings' || from === 'nothing')) result.set(key, write(current, value, here, level + 1));
    else if (from === to || (from === 'nothing' && to === 'list')) result.set(key, value);
    else throw new TypeError(`Cannot write a ${to} over a ${from} at "${name(here)}".`);
  }
  return Object.fromEntries(result);
}

// The path is linked and becomes text only for an error, so that long keys are not copied at every level.
function name(path) {
  const keys = [];
  for (let at = path; at; at = at.path) keys.unshift(at.key);
  return keys.join('.');
}

// An empty list and empty settings are both "nothing": it takes the kind of the value it meets.
function kind(value) {
  if (Array.isArray(value)) return value.length === 0 ? 'nothing' : 'list';
  if (isPlainObject(value)) return Object.keys(value).length === 0 ? 'nothing' : 'settings';
  return 'value';
}
