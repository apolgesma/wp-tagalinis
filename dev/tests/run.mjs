// Full QA run: php -l on every theme PHP file, static build + verification, then the
// browser suites against WordPress and against the static preview.
// Usage: npm test   (needs Laragon serving http://tagalinis.test/)
import { execFileSync, spawn } from 'node:child_process';
import { readdirSync, statSync } from 'node:fs';
import { join, resolve, dirname } from 'node:path';
import { fileURLToPath } from 'node:url';

const dev = resolve(dirname(fileURLToPath(import.meta.url)), '..');
const theme = resolve(dev, '../wp-content/themes/tagalinis');
const walk = (d) => readdirSync(d).flatMap((f) => (statSync(join(d, f)).isDirectory() ? walk(join(d, f)) : [join(d, f)]));
const run = (cmd, args) => execFileSync(cmd, args, { cwd: dev, stdio: 'inherit' });

const php = [...walk(theme), join(dev, 'static/render.php'), join(dev, 'mu-plugins/tagalinis-dev-mail-log.php')].filter((f) => f.endsWith('.php'));
for (const f of php) execFileSync('php', ['-l', f], { stdio: 'pipe' });
console.log(`php -l: ${php.length} files OK`);

run('node', ['scripts/build.mjs']);
const server = spawn('node', ['scripts/serve.mjs', '4173'], { cwd: dev, stdio: 'ignore' });
let failed = false;
try {
	for (const [file, args] of [
		['tests/story.mjs', []], ['tests/sections.mjs', []], ['tests/pages.mjs', []],
		['tests/story.mjs', ['http://127.0.0.1:4173/']], ['tests/sections.mjs', ['http://127.0.0.1:4173/', '--static']], ['tests/pages.mjs', ['http://127.0.0.1:4173/']],
	]) {
		console.log(`\n== ${file} ${args.join(' ')}`);
		try {
			run('node', [file, ...args]);
		} catch {
			failed = true;
		}
	}
} finally {
	server.kill();
}
process.exit(failed ? 1 : 0);
