// Checks that web/ was rebuilt after the plugin changed, so the standalone
// web app never drifts from the WordPress plugin. Fix a failure with: npm run build
const test = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const os = require('node:os');
const path = require('node:path');
const { execFileSync } = require('node:child_process');

const ROOT = path.join(__dirname, '..');

function tree(dir, base = dir) {
  return fs.readdirSync(dir, { withFileTypes: true }).flatMap((e) => {
    const full = path.join(dir, e.name);
    return e.isDirectory() ? tree(full, base) : [path.relative(base, full)];
  }).sort();
}

test('web/ matches a fresh build of the plugin', () => {
  const tmp = fs.mkdtempSync(path.join(os.tmpdir(), 'web-build-'));
  execFileSync(process.execPath, [path.join(ROOT, 'scripts', 'build-web.js')], {
    env: { ...process.env, WEB_OUT: tmp }, stdio: 'ignore',
  });
  const committed = path.join(ROOT, 'web');
  assert.deepEqual(tree(committed), tree(tmp), 'file list differs: run npm run build');
  for (const f of tree(tmp)) {
    assert.ok(fs.readFileSync(path.join(tmp, f)).equals(fs.readFileSync(path.join(committed, f))), `${f} is out of date: run npm run build`);
  }
  fs.rmSync(tmp, { recursive: true, force: true });
});

test('the web app uses the plugin\'s app.js byte for byte (formulas untouched)', () => {
  for (const f of ['app.js', 'app-chef.js']) {
    assert.ok(
      fs.readFileSync(path.join(ROOT, 'web', 'assets', f)).equals(fs.readFileSync(path.join(ROOT, 'mmpt-macros', 'assets', f))),
      `${f} differs from the plugin`
    );
  }
});
