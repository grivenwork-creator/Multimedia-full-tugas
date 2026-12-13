<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Tetris Saku</title>
<link href="https://fonts.googleapis.com/css2?family=Bungee&family=Silkscreen:wght@400;700&display=swap" rel="stylesheet">
<style>
:root { --body: #2b4bff; --body-dk: #1b2fb3; --bezel: #e9e4ff; --screen: #14123a; --ink: #f3efff; --yellow: #ffd23f; --pink: #ff5d8f; }
* { box-sizing: border-box; margin: 0; padding: 0; }
body { min-height: 100vh; display: grid; place-items: center; padding: 10px; background: #f6c6d8; font-family: "Silkscreen", monospace; color: var(--ink); }
.console { width: min(100%, 380px); background: var(--body); padding: 18px 16px 22px; border-radius: 22px 22px 70px 22px; box-shadow: inset -6px -8px 0 var(--body-dk), inset 4px 4px 0 #5a75ff, 0 22px 0 -8px #00000022; }
h1 { font-family: "Bungee", sans-serif; font-weight: 400; font-size: 1.5rem; color: var(--yellow); text-align: center; margin-bottom: 12px; text-shadow: 2px 2px 0 var(--body-dk); letter-spacing: .02em; }
.screen { display: flex; justify-content: center; gap: 12px; background: var(--screen); border: 12px solid var(--bezel); border-radius: 12px; padding: 10px; box-shadow: inset 0 0 0 2px #000a; }
.board { position: relative; align-self: start; border: 2px solid #4b46a8; line-height: 0; background: repeating-linear-gradient(0deg, transparent 0 19px, #ffffff0d 19px 20px), repeating-linear-gradient(90deg, transparent 0 19px, #ffffff0d 19px 20px); }
#game { width: min(200px, 48vw); height: auto; }
#overlay { position: absolute; inset: 0; background: #14123af0; display: flex; flex-direction: column; justify-content: center; align-items: center; gap: 16px; text-align: center; line-height: 1.6; font-size: .9rem; font-weight: 700; padding: 8px; }
#overlay[hidden] { display: none; }
aside { width: 80px; font-size: .6rem; line-height: 1.8; text-align: center; color: #b9b3ff; }
aside b { display: block; font-size: .85rem; color: var(--ink); margin-bottom: 10px; }
#next { width: 80px; background: #ffffff0d; border-radius: 6px; margin-bottom: 8px; }
button { font: inherit; cursor: pointer; border: 0; touch-action: none; user-select: none; }
button:focus-visible { outline: 3px solid #fff; outline-offset: 2px; }
#overlay button { background: var(--yellow); color: var(--screen); padding: 10px 14px; font-size: .75rem; font-weight: 700; border-radius: 6px; box-shadow: 0 4px 0 #b08900; }
.pads { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; margin-top: 20px; }
.pads button { height: 56px; border-radius: 50%; background: var(--yellow); color: var(--screen); box-shadow: 0 5px 0 #b08900; font-size: 1.1rem; }
.pads button[data-a="rotate"] { background: var(--pink); color: #fff; box-shadow: 0 5px 0 #b0305c; }
.pads button:active { transform: translateY(4px); box-shadow: 0 1px 0 #0004; }
.pads .wide { grid-column: span 2; height: 40px; border-radius: 20px; background: var(--bezel); color: var(--body-dk); box-shadow: 0 4px 0 #9d96d6; font-size: .65rem; font-weight: 700; }
@media (prefers-reduced-motion: reduce) { * { transition: none !important; } }
</style>
</head>
<body>
<main class="console">
  <h1>TETRIS SAKU</h1>
  <div class="screen">
    <div class="board">
      <canvas id="game" width="200" height="400"></canvas>
      <div id="overlay">
        <p id="msg">SIAP?</p>
        <button id="startBtn">MULAI</button>
      </div>
    </div>
    <aside>
      NEXT<canvas id="next" width="80" height="80"></canvas>
      SKOR<b id="score">0</b>
      REKOR<b id="best">0</b>
      LEVEL<b id="level">1</b>
      BARIS<b id="lines">0</b>
    </aside>
  </div>
  <div class="pads">
    <button data-a="left">◀</button>
    <button data-a="rotate">↻</button>
    <button data-a="down">▼</button>
    <button data-a="right">▶</button>
    <button class="wide" data-a="drop">JATUHKAN</button>
    <button class="wide" data-a="pause">JEDA (P)</button>
  </div>
</main>

<script>
const $ = id => document.getElementById(id);
const ctx = $('game').getContext('2d');
const nctx = $('next').getContext('2d');
const SHAPES = [
  [[1,1,1,1]], [[1,1],[1,1]], [[0,1,0],[1,1,1]], [[0,1,1],[1,1,0]],
  [[1,1,0],[0,1,1]], [[1,0,0],[1,1,1]], [[0,0,1],[1,1,1]]
];
const COLORS = ['#3fe0ff', '#ffd23f', '#c77dff', '#5dffa0', '#ff5d8f', '#6f8cff', '#ff9a3c'];
let board, piece, next, bag, score, lines, level, acc, last, raf, flash;
let state = 'idle', best = 0;
try { best = Number(localStorage.getItem('tetris_saku')) || 0; } catch (e) {}
$('best').textContent = best;

function take() {
  if (!bag.length) {
    bag = [...SHAPES];
    for (let i = bag.length - 1; i > 0; i--) {
      const j = Math.floor(Math.random() * (i + 1));
      [bag[i], bag[j]] = [bag[j], bag[i]];
    }
  }
  const m = bag.pop();
  return { m, i: SHAPES.indexOf(m), x: 5 - Math.ceil(m[0].length / 2), y: 0 };
}

const fits = (m, x, y) => m.every((row, r) => row.every((v, c) =>
  !v || (x + c >= 0 && x + c < 10 && y + r < 20 && !(board[y + r] && board[y + r][x + c]))));

function block(g, x, y, s, ghost, i) {
  const col = COLORS[i];
  if (ghost) {
    g.strokeStyle = col + '99';
    g.lineWidth = 2;
    g.strokeRect(x + 2, y + 2, s - 4, s - 4);
    return;
  }
  g.fillStyle = col;
  g.fillRect(x + 1, y + 1, s - 2, s - 2);
  g.fillStyle = '#ffffff55';
  g.fillRect(x + 1, y + 1, s - 2, 3);
  g.fillRect(x + 1, y + 1, 3, s - 2);
  g.fillStyle = '#00000044';
  g.fillRect(x + 1, y + s - 4, s - 2, 3);
  g.fillRect(x + s - 4, y + 1, 3, s - 2);
}

function shape(g, m, x, y, s, ghost, i) {
  m.forEach((row, r) => row.forEach((v, c) => v && block(g, x + c * s, y + r * s, s, ghost, i)));
}

function draw() {
  ctx.clearRect(0, 0, 200, 400);
  board.forEach((row, r) => row.forEach((v, c) => v && block(ctx, c * 20, r * 20, 20, false, v - 1)));
  ctx.fillStyle = '#ffffff';
  flash.forEach(r => ctx.fillRect(0, r * 20, 200, 20));
  if (!piece) return;
  let gy = piece.y;
  while (fits(piece.m, piece.x, gy + 1)) gy++;
  shape(ctx, piece.m, piece.x * 20, gy * 20, 20, true, piece.i);
  shape(ctx, piece.m, piece.x * 20, piece.y * 20, 20, false, piece.i);
}

function hud() {
  if (score > best) {
    best = score;
    try { localStorage.setItem('tetris_saku', best); } catch (e) {}
  }
  $('score').textContent = score;
  $('best').textContent = best;
  $('level').textContent = level;
  $('lines').textContent = lines;
}

function spawn() {
  piece = next;
  next = take();
  nctx.clearRect(0, 0, 80, 80);
  shape(nctx, next.m, (80 - next.m[0].length * 18) / 2, (80 - next.m.length * 18) / 2, 18, false, next.i);
  if (!fits(piece.m, piece.x, piece.y)) over();
}

function overlay(text, button) {
  $('msg').textContent = text;
  $('startBtn').textContent = button;
  $('overlay').hidden = false;
}

function over() {
  state = 'over';
  overlay('GAME OVER', 'ULANGI');
}

function lock() {
  piece.m.forEach((row, r) => row.forEach((v, c) => {
    if (v) board[piece.y + r][piece.x + c] = piece.i + 1;
  }));
  flash = board.map((row, i) => row.every(Boolean) ? i : -1).filter(i => i >= 0);
  acc = 0;
  if (flash.length) piece = null;
  else spawn();
}

function clearLines() {
  const n = flash.length;
  board = board.filter((_, i) => !flash.includes(i));
  while (board.length < 20) board.unshift(Array(10).fill(0));
  score += [0, 100, 300, 500, 800][n] * level;
  lines += n;
  level = Math.floor(lines / 10) + 1;
  flash = [];
  acc = 0;
  hud();
  spawn();
}

function down(points) {
  if (fits(piece.m, piece.x, piece.y + 1)) {
    piece.y++;
    score += points;
    acc = 0;
    hud();
    return true;
  }
  lock();
  return false;
}

function act(a) {
  if (a === 'pause') return state === 'pause' ? resume() : pause();
  if (state !== 'play' || !piece) return;
  if (a === 'left' || a === 'right') {
    const x = piece.x + (a === 'left' ? -1 : 1);
    if (fits(piece.m, x, piece.y)) piece.x = x;
  } else if (a === 'rotate') {
    const m = piece.m[0].map((_, c) => piece.m.map(row => row[c]).reverse());
    const k = [0, -1, 1, -2, 2].find(k => fits(m, piece.x + k, piece.y));
    if (k !== undefined) { piece.m = m; piece.x += k; }
  } else if (a === 'down') {
    down(1);
  } else if (a === 'drop') {
    while (fits(piece.m, piece.x, piece.y + 1)) { piece.y++; score += 2; }
    hud();
    lock();
  }
  draw();
}

function loop(t) {
  if (state !== 'play') return;
  acc += t - last;
  last = t;
  if (flash.length) {
    if (acc > 180) clearLines();
  } else if (acc > Math.max(100, 1000 - (level - 1) * 80)) {
    down(0);
    acc = 0;
  }
  draw();
  raf = requestAnimationFrame(loop);
}

function resume() {
  state = 'play';
  $('overlay').hidden = true;
  $('startBtn').blur();
  cancelAnimationFrame(raf);
  last = performance.now();
  raf = requestAnimationFrame(loop);
}

function start() {
  board = Array.from({ length: 20 }, () => Array(10).fill(0));
  bag = [];
  flash = [];
  score = lines = acc = 0;
  level = 1;
  next = take();
  hud();
  resume();
  spawn();
  draw();
}

function pause() {
  if (state !== 'play') return;
  state = 'pause';
  overlay('JEDA', 'LANJUT');
}

const go = () => state === 'pause' ? resume() : start();
$('startBtn').onclick = go;

const KEYS = { ArrowLeft: 'left', ArrowRight: 'right', ArrowUp: 'rotate', ArrowDown: 'down', Space: 'drop', KeyP: 'pause' };
addEventListener('keydown', e => {
  if (e.ctrlKey || e.metaKey || e.altKey) return;
  const a = KEYS[e.code];
  if (!a && e.code !== 'Enter') return;
  e.preventDefault();
  if (e.repeat && !['left', 'right', 'down'].includes(a)) return;
  if (state !== 'play' && (e.code === 'Enter' || e.code === 'Space')) go();
  else if (a) act(a);
});

document.querySelectorAll('[data-a]').forEach(b => {
  let wait, rep;
  const stop = () => { clearTimeout(wait); clearInterval(rep); };
  b.addEventListener('pointerdown', () => {
    stop();
    const a = b.dataset.a;
    act(a);
    if (['left', 'right', 'down'].includes(a))
      wait = setTimeout(() => rep = setInterval(() => act(a), 80), 220);
  });
  ['pointerup', 'pointerleave', 'pointercancel'].forEach(n => b.addEventListener(n, stop));
});

document.addEventListener('visibilitychange', () => { if (document.hidden) pause(); });
</script>
</body>
</html>