/// <reference types="bun" />
/// <reference types="node" />

/**
 * resources build pipeline
 * ------------------------
 * Builds css, ts and others into static assets for the browser, and write a
 * manifest that is used to map source paths to hashed files.
 *
 *    ./static  =>  ./dist/static/**
 *              +   ./dist/static/static.manifest.json
 *
 *    css/staff.css        => css/staff-x4j2av4s.css
 *    static/img/logo.png  => static/img/logo-k3j9x2a1.png
 *
 * non .ts & .css files are hashed and copied as-is; it never goes through the bundler.
 * Images and fonts imported from CSS/TS are emitted by Bun under media/.
 *
 * for .ts and .css each file is considered a entrypoint, except for files in components/
 *    eg: ./static/ts/components/button.ts - NOT a entrypoint
 *        ./static/css/customer.css - IS a entrypoint
 *
 * Usage:
 *    bun run build.config.ts          production
 *    bun run build.config.ts --dev    development (readable, source maps)
 */

import { Dirent, watch } from 'fs';
import { mkdir, readdir, rename, rm } from 'fs/promises';
import { relative, resolve, sep } from 'path';
import { parseArgs } from 'util';

const { values: args } = parseArgs({
   args: Bun.argv.slice(2),
   options: {
      dev: {
         type: 'boolean',
         default: false
      },
      outdir: {
         type: 'string',
         default: './dist/static/'
      },
   },
});

const DEV = args.dev;
const SRC_DIR = resolve(import.meta.dir, './static/');
const OUT_DIR = resolve(import.meta.dir, args.outdir);

type EntryPoint = [path: string, dirent: Dirent<string>];
type ManifestEntry = [path: string, hashed: string];
type BuildArtifact = { manifest: ManifestEntry[], produced: Set<string> };

const log = (msg: string) => console.log(`static: ${msg}`);
const err = (msg: string) => console.error(`static: ${msg}`);

/**
 * List all files in a directory
 * Ignores any components/ subdirectory
 */
async function listFiles(dir: string): Promise<EntryPoint[]> {
   const inComponents = (e: Dirent<string>) => relative(SRC_DIR, e.parentPath)
      .split(sep)
      .includes('components');

   const isIgnored = (name: string) => /^tsconfig.*\.json$/.test(name)
      || name.startsWith('.')    // .gitkeep, .DS_Store, .eslintrc, .foo.swp
      || name.startsWith('#')    // emacs autosave
      || name.endsWith('~')      // backup files
      || name === '4913'         // vim write probe
      || name.endsWith('.d.ts')
      || /\.(test|spec)\.ts$/.test(name)
      || /\.(swp|swx|md)$/.test(name);

   const dirents = (await readdir(dir, { recursive: true, withFileTypes: true }))
      .filter(d => d.isFile() && !(inComponents(d) || isIgnored(d.name)))
      .map(d => [resolve(d.parentPath, d.name), d] as EntryPoint);

   return dirents;
}

/**
 * Hashes and copies remaining non .css & .ts into dist/static/, adding each file to the manifest.
 * Returns the paths written (or already present with the same hash).
 */
async function buildRemainder(entries: EntryPoint[]): Promise<BuildArtifact> {
   const manifest: ManifestEntry[] = [];
   const produced = new Set<string>();
   for (const [path, dirent] of entries) {
      if (!dirent.isFile())
         continue;

      const srcrel = relative(SRC_DIR, path);
      const bytes = await Bun.file(path).bytes();
      const hash = Bun.hash(bytes).toString(36).slice(0, 8);
      const outrel = srcrel.replace(/(\.[^./]+)?$/, `-${hash}$1`);
      const out = resolve(OUT_DIR, outrel);

      if (!(await Bun.file(out).exists()))
         await Bun.write(out, bytes);

      manifest.push([srcrel, outrel]);
      produced.add(out);
   }
   return { manifest, produced };
}

async function buildTsCss(entries: EntryPoint[]): Promise<BuildArtifact | null> {
   const result = await Bun.build({
      root: SRC_DIR,
      entrypoints: [...entries].map(([path]) => path),
      outdir: OUT_DIR,
      target: 'browser',
      format: 'esm',
      splitting: true,
      minify: !DEV,
      sourcemap: DEV ? 'external' : 'none',
      naming: {
         entry: '[dir]/[name]-[hash].[ext]',
         chunk: '[dir]/chunks/[hash].[ext]',                          // a shared chunk's name is just whichever entry Bun saw first
         asset: '[dir]/media/[name]-[hash].[ext]',
      },
      loader: {
         '.png': 'file', '.jpg': 'file', '.jpeg': 'file', '.webp': 'file',
         '.gif': 'file', '.svg': 'file', '.ico': 'file', '.woff2': 'file',
         '.txt': 'text',
      },
      publicPath: '/static/',
      metafile: true,
      drop: DEV ? [] : ['console', 'debugger'],
      throw: false,
   });

   if (!result.success) {
      for (const msg of result.logs)
         err(String(msg));
      return null;
   }

   const entryPaths = new Set(entries.map(([p]) => p));
   const manifest: ManifestEntry[] = [];
   for (const [file, output] of Object.entries(result.metafile!.outputs)) {
      if (!output.entryPoint)
         continue;

      const path = resolve(process.cwd(), output.entryPoint);
      if (entryPaths.has(path))
         manifest.push([relative(SRC_DIR, path), file.replace(/^\.\//, '')]);
   }

   const produced = new Set(result.outputs.map(o => o.path));
   return { manifest, produced };
}

async function buildManifest(...manifests: ManifestEntry[][]): Promise<string> {
   const data = JSON.stringify(Object.fromEntries(manifests.flatMap(s => [...s])));
   const out = resolve(OUT_DIR, 'static.manifest.json');
   const tmp = `${out}.tmp`;

   await mkdir(OUT_DIR, { recursive: true });
   await Bun.write(tmp, data);
   await rename(tmp, out);
   return out;
}

async function build(): Promise<Set<string> | null> {
   const start = performance.now();

   const bundle: EntryPoint[] = [];
   const copy: EntryPoint[] = [];

   for (const item of await listFiles(SRC_DIR)) {
      const [path] = item;
      if (path.endsWith('.ts') || path.endsWith('.css'))
         bundle.push(item);
      else
         copy.push(item);
   }

   const [bundled, copied] = await Promise.all([
      buildTsCss(bundle),
      buildRemainder(copy)
   ])

   if (!bundled) {
      err('build FAILED (errors above), keeping previous output');
      return null;
   }

   const manifest = await buildManifest(bundled.manifest, copied.manifest);

   const produced = new Set([manifest, ...bundled.produced, ...copied.produced]);
   const duration = Math.round(performance.now() - start);
   log(`built ${bundle.length} bundled + ${copy.length} copied → ${produced.size} files in ${duration} ms`);

   return produced;
}

/**
 * Deletes every file under OUT_DIR that isn't in keep.
 */
async function prune(keep: Set<string>): Promise<void> {
   const dirents = await readdir(OUT_DIR, { recursive: true, withFileTypes: true });
   const stale = dirents
      .filter(d => d.isFile())
      .map(d => resolve(d.parentPath, d.name))
      .filter(file => !keep.has(file));

   await Promise.all(stale.map(file => rm(file, { force: true })));
   if (stale.length > 0)
      log(`pruned ${stale.length} stale file(s)`);
}

/**
 * Runs `task` with at most one execution in flight.
 * Calls during a run are coalesced into exactly one trailing run.
 */
function coalesced(task: () => Promise<void>): () => void {
   let inflight: Promise<void> | null = null;
   let dirty = false;

   async function loop(): Promise<void> {
      do {
         dirty = false;
         await task();
      } while (dirty);
   }

   return () => {
      if (inflight) {
         dirty = true;
         return;
      }
      inflight = loop()
         .catch(e => console.error(e))
         .finally(() => { inflight = null; });
   };
}

async function watchBuild(): Promise<void> {
   let building = false;
   let pending = false;
   let prev = new Set<string>();

   const rebuild = coalesced(async () => {
      const next = await build();
      if (!next)
         return; // failed: keep serving last good output
      await prune(new Set([...prev, ...next]));
      prev = next;
   });

   let timer: Timer | undefined;
   watch(SRC_DIR, { recursive: true }, (event, file) => {
      log(`${event}: ${file ?? '(unknown)'}`);
      clearTimeout(timer);
      timer = setTimeout(rebuild, 50);
   });

   rebuild();
   log(`Watching ${SRC_DIR} for changes…`);
}

if (DEV) {
   await watchBuild();
} else {
   const produced = await build();
   if (!produced)
      process.exit(1);
   await prune(produced);
   log('production build complete');
}
