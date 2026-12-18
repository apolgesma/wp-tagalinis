// Static server for the dist/ preview, configured like a typical production host:
// brotli/gzip compression and cache headers. Usage: node scripts/serve.mjs [port]
import { createServer } from 'node:http';
import { readFile } from 'node:fs/promises';
import { join, extname, resolve, dirname } from 'node:path';
import { fileURLToPath } from 'node:url';
import { brotliCompressSync, gzipSync, constants } from 'node:zlib';

const dist = resolve(dirname(fileURLToPath(import.meta.url)), '../../dist');
const port = +(process.argv[2] || 4173);
const types = { '.html': 'text/html; charset=utf-8', '.css': 'text/css', '.js': 'text/javascript', '.json': 'application/json', '.woff2': 'font/woff2', '.txt': 'text/plain', '.png': 'image/png', '.svg': 'image/svg+xml' };
const compressible = new Set(['.html', '.css', '.js', '.json', '.txt', '.svg']);

function send(req, res, status, file, body) {
	const ext = extname(file);
	const headers = {
		'Content-Type': types[ext] || 'application/octet-stream',
		'X-Content-Type-Options': 'nosniff',
		'Cache-Control': ext === '.html' ? 'no-cache' : ext === '.woff2' ? 'public, max-age=31536000, immutable' : 'public, max-age=86400',
	};
	const accept = req.headers['accept-encoding'] || '';
	if (compressible.has(ext)) {
		headers.Vary = 'Accept-Encoding';
		if (/\bbr\b/.test(accept)) {
			headers['Content-Encoding'] = 'br';
			body = brotliCompressSync(body, { params: { [constants.BROTLI_PARAM_QUALITY]: 11 } });
		} else if (/\bgzip\b/.test(accept)) {
			headers['Content-Encoding'] = 'gzip';
			body = gzipSync(body, { level: 9 });
		}
	}
	res.writeHead(status, headers).end(body);
}

createServer(async (req, res) => {
	let p = decodeURIComponent(new URL(req.url, 'http://x').pathname);
	if (p.endsWith('/')) p += 'index.html';
	const file = resolve(join(dist, p));
	if (!file.startsWith(dist)) return res.writeHead(403).end();
	try {
		send(req, res, 200, file, await readFile(file));
	} catch {
		const nf = join(dist, '404.html');
		send(req, res, 404, nf, await readFile(nf));
	}
}).listen(port, '127.0.0.1', () => console.log(`dist on http://127.0.0.1:${port}/`));
