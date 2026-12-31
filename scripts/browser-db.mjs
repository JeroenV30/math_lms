import { mkdirSync, writeFileSync } from 'node:fs';
import { resolve } from 'node:path';

const directory = resolve('storage/framework/testing');
const path = resolve(directory, 'browser.sqlite');
if (process.env.DB_DATABASE !== path || process.env.DB_URL) throw new Error('Gebruik de aparte testdatabase.');
mkdirSync(directory, { recursive: true });
writeFileSync(path, '');
