#!/usr/bin/env node
// parse-lighthouse.js — parse laporan Lighthouse JSON
// Usage: node parse-lighthouse.js laporan-lighthouse.json

const fs = require('fs');

const file = process.argv[2] || './laporan-lighthouse.json';
const report = JSON.parse(fs.readFileSync(file, 'utf8'));

const emojiFor = (s) =>
  s == null ? '⚪' : s >= 0.9 ? '🟢' : s >= 0.5 ? '🟠' : '🔴';

// ── 1. Skor per kategori ────────────────────────────────────────
console.log('\n=== SKOR KATEGORI ===');
const cats = report.categories || {};
for (const cat of Object.values(cats)) {
  const pct = cat.score == null ? 'N/A' : (cat.score * 100).toFixed(0);
  console.log(`${emojiFor(cat.score)} ${cat.title.padEnd(30)} ${pct}`);
}

// ── 2. Metrik performa ──────────────────────────────────────────
console.log('\n=== METRIK PERFORMA ===');
const perfIds = [
  'first-contentful-paint', 'largest-contentful-paint',
  'total-blocking-time', 'cumulative-layout-shift',
  'speed-index', 'interactive',
];
for (const id of perfIds) {
  const a = report.audits[id];
  if (!a) continue;
  const s = a.score == null ? 'N/A' : (a.score * 100).toFixed(0);
  console.log(
    `${(a.title || id).padEnd(35)} ${(a.displayValue || '—').padEnd(10)} skor ${s}`
  );
}

// ── 3. Audit yang gagal, dikelompokkan per kategori ─────────────
const failures = {};
for (const [catKey, cat] of Object.entries(cats)) {
  for (const ref of cat.auditRefs || []) {
    const a = report.audits[ref.id];
    if (!a) continue;
    // skip yang bukan kegagalan
    if (a.score === null) continue;
    if (a.score >= 1) continue;
    if (['informative', 'notApplicable', 'manual'].includes(a.scoreDisplayMode)) continue;

    (failures[catKey] ||= []).push({
      id: a.id,
      title: a.title,
      score: a.score,
      displayValue: a.displayValue,
      description: a.description,
      // ambil contoh item pertama saja untuk konteks AI
      examples: (Array.isArray(a.details?.items) ? a.details.items : []).slice(0, 3),
    });
  }
}

console.log('\n=== AUDIT GAGAL ===');
for (const [cat, list] of Object.entries(failures)) {
  if (!list.length) continue;
  console.log(`\n--- ${cat.toUpperCase()} ---`);
  for (const f of list) {
    console.log(
      `❌ [${f.score.toFixed(2)}] ${f.title}` +
      (f.displayValue ? ` — ${f.displayValue}` : '')
    );
    for (const ex of f.examples) {
      const line =
        ex.url ||
        ex.node?.snippet ||
        ex.node?.selector ||
        ex.selector ||
        (typeof ex === 'string' ? ex : JSON.stringify(ex).slice(0, 140));
      console.log(`   • ${line}`);
    }
  }
}

// ── 4. Ringkasan compact JSON untuk diberikan ke AI ─────────────
const summaryForAI = {
  url: report.finalDisplayedUrl || report.requestedUrl,
  fetchTime: report.fetchTime,
  formFactor: report.configSettings?.formFactor || 'unknown',
  scores: Object.fromEntries(
    Object.entries(cats).map(([k, v]) => [k, v.score])
  ),
  metrics: Object.fromEntries(
    perfIds
      .map((id) => {
        const a = report.audits[id];
        if (!a) return null;
        return [id, {
          displayValue: a.displayValue,
          numericValue: a.numericValue,
          numericUnit: a.numericUnit,
          score: a.score,
        }];
      })
      .filter(Boolean)
  ),
  failures: Object.fromEntries(
    Object.entries(failures).map(([cat, list]) => [
      cat,
      list.map((f) => ({
        id: f.id,
        title: f.title,
        score: f.score,
        displayValue: f.displayValue,
        // contoh 1 elemen cukup — hemat token
        example: f.examples[0] || null,
      })),
    ])
  ),
};

fs.writeFileSync('lighthouse-summary.json', JSON.stringify(summaryForAI, null, 2));
console.log('\n✅ Ringkasan untuk AI  →  lighthouse-summary.json');