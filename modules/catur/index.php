<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Catur</title>
<script src="https://cdnjs.cloudflare.com/ajax/libs/chess.js/0.10.3/chess.min.js"></script>

<style>
:root {
  --page: #e9eef2;
  --light: #dce6ed;
  --dark: #7893aa;
  --ink: #17212b;
  --blue: #294b68;
  --line: #c5ced6;
}

* { box-sizing: border-box; }

body {
  margin: 0;
  padding: 28px 16px 40px;
  background: var(--page);
  color: var(--ink);
  font-family: Georgia, "Times New Roman", serif;
}

.app {
  width: min(100%, 574px);
  margin: 0 auto;
}

h1 {
  margin: 0 0 12px;
  font-size: 29px;
}

.controls {
  display: flex;
  gap: 8px;
  flex-wrap: wrap;
  margin-bottom: 8px;
}

select, button {
  min-height: 38px;
  padding: 7px 11px;
  border: 1px solid var(--line);
  border-radius: 7px;
  background: #fff;
  color: var(--ink);
  font: 16px Georgia, "Times New Roman", serif;
}

select {
  flex: 1 1 220px;
  min-width: 0;
}

#difficulty {
  flex: 0 1 95px;
}

button { cursor: pointer; }

button.primary {
  color: #fff;
  background: var(--blue);
  border-color: var(--blue);
}

button:disabled {
  opacity: .45;
  cursor: not-allowed;
}

h2 {
  font-size: 20px;
  margin: 9px 0 7px;
}

.board {
  display: grid;
  grid-template-columns: repeat(8, 1fr);
  width: 100%;
  aspect-ratio: 1;
  overflow: hidden;
  border: 2px solid #9aabba;
  border-radius: 7px;
  box-shadow: 0 1px 3px #00000018;
}

.square {
  position: relative;
  display: grid;
  place-items: center;
  border: 0;
  border-radius: 0;
  min-width: 0;
  min-height: 0;
  padding: 0;
  aspect-ratio: 1;
  font-family: "Segoe UI Symbol", "Noto Sans Symbols 2", "DejaVu Sans", serif;
  line-height: 1;
  user-select: none;
}

.square.light { background: var(--light); }
.square.dark { background: var(--dark); }

.square.selected {
  box-shadow: inset 0 0 0 5px #facc15;
}

.square.last {
  background-image: linear-gradient(#facc1540, #facc1540);
}

.square .piece {
  font-size: clamp(27px, 7vw, 49px);
  z-index: 1;
  transform: translateY(-1px);
}

.piece.white {
  color: #fff;
  text-shadow:
    -1px -1px 0 #27323b,
    1px -1px 0 #27323b,
    -1px 1px 0 #27323b,
    1px 1px 0 #27323b,
    0 2px 2px #0008;
}

.piece.black {
  color: #111820;
  text-shadow: 0 1px 1px #0003;
}

.coord {
  position: absolute;
  z-index: 2;
  left: 4px;
  top: 3px;
  font: 11px Arial, sans-serif;
  color: #3f4d58;
}

.file {
  position: absolute;
  right: 4px;
  bottom: 2px;
  font: 11px Arial, sans-serif;
  color: #3f4d58;
}

.dot {
  position: absolute;
  width: 23%;
  aspect-ratio: 1;
  border-radius: 50%;
  background: #1b5e35a8;
  z-index: 0;
}

.capture-mark {
  position: absolute;
  inset: 5%;
  border: 5px solid #1b5e3577;
  border-radius: 50%;
  z-index: 0;
}

.hint {
  margin: 8px 0 10px;
  color: #56616b;
  font-size: 15px;
}

.status {
  min-height: 42px;
  padding: 10px 12px;
  border: 1px solid var(--line);
  border-radius: 7px;
  background: #fff;
  font-size: 16px;
  line-height: 1.35;
}

.moves {
  margin-top: 10px;
  padding: 10px 12px;
  min-height: 42px;
  max-height: 125px;
  overflow-y: auto;
  border: 1px solid var(--line);
  border-radius: 7px;
  background: #ffffffa8;
  color: #394550;
  font-size: 14px;
  line-height: 1.6;
}

.moves:empty::before {
  content: "Riwayat langkah akan muncul di sini.";
  color: #77828b;
}

@media (max-width: 430px) {
  body { padding: 18px 10px 28px; }
  h1 { font-size: 26px; }
  select, button { font-size: 14px; }
  .square .piece {
    font-size: clamp(25px, 8vw, 40px);
  }
}
</style>
</head>

<body>

<main class="app">

  <h1>Catur</h1>

  <div class="controls">
    <select id="mode">
      <option value="white">Kamu Putih, lawan komputer</option>
      <option value="black">Kamu Hitam, lawan komputer</option>
      <option value="two">Dua pemain (lokal)</option>
    </select>

    <select id="difficulty">
      <option value="easy">Mudah</option>
      <option value="medium" selected>Sedang</option>
      <option value="hard">Sulit</option>
    </select>
  </div>

  <div class="controls">
    <button class="primary" id="newGame">Permainan baru</button>
    <button id="undo">Batalkan</button>
    <button id="rotate">Putar papan</button>
  </div>

  <h2 id="turn">Giliran Putih</h2>

  <div class="board" id="board"></div>

  <p class="hint" id="hint">
    Klik bidak, lalu klik petak tujuan.
  </p>

  <div class="status" id="status">
    Langkah: belum ada.
  </div>

  <div class="moves" id="moves"></div>

</main>

<script>
const game = new Chess();

const boardEl = document.getElementById('board');
const turnEl = document.getElementById('turn');
const statusEl = document.getElementById('status');
const hintEl = document.getElementById('hint');
const movesEl = document.getElementById('moves');
const modeEl = document.getElementById('mode');
const difficultyEl = document.getElementById('difficulty');

const symbols = {
  w: {
    k: '♔',
    q: '♕',
    r: '♖',
    b: '♗',
    n: '♘',
    p: '♙'
  },
  b: {
    k: '♚',
    q: '♛',
    r: '♜',
    b: '♝',
    n: '♞',
    p: '♟︎'
  }
};

let selected = null;
let legalTargets = [];
let flipped = false;
let lastMove = null;

function isComputerTurn() {
  return modeEl.value !== 'two' &&
    (
      (modeEl.value === 'white' && game.turn() === 'b') ||
      (modeEl.value === 'black' && game.turn() === 'w')
    );
}

function render() {
  boardEl.innerHTML = '';

  const files = flipped ? 'hgfedcba' : 'abcdefgh';
  const ranks = flipped ? '12345678' : '87654321';

  for (const rank of ranks) {
    for (const file of files) {

      const square = file + rank;
      const piece = game.get(square);

      const fileIndex = 'abcdefgh'.indexOf(file);
      const rankIndex = 8 - Number(rank);

      const button = document.createElement('button');

      button.type = 'button';
      button.className =
        'square ' +
        ((fileIndex + rankIndex) % 2 ? 'dark' : 'light');

      button.setAttribute(
        'aria-label',
        square + (piece ? ', ' + piece.color + ' ' + piece.type : '')
      );

      if (
        lastMove &&
        (square === lastMove.from || square === lastMove.to)
      ) {
        button.classList.add('last');
      }

      if (selected === square) {
        button.classList.add('selected');
      }

      if (flipped ? file === 'h' : file === 'a') {
        const coord = document.createElement('span');
        coord.className = 'coord';
        coord.textContent = rank;
        button.appendChild(coord);
      }

      if (rank === '1') {
        const coord = document.createElement('span');
        coord.className = 'file';
        coord.textContent = file;
        button.appendChild(coord);
      }

      if (legalTargets.includes(square)) {
        const marker = document.createElement('span');

        marker.className = piece
          ? 'capture-mark'
          : 'dot';

        button.appendChild(marker);
      }

      if (piece) {
        const span = document.createElement('span');

        span.className =
          'piece ' +
          (piece.color === 'w' ? 'white' : 'black');

        span.textContent = symbols[piece.color][piece.type];

        button.appendChild(span);
      }

      button.addEventListener('click', () => {
        onSquareClick(square);
      });

      boardEl.appendChild(button);
    }
  }

  const turnName =
    game.turn() === 'w' ? 'Putih' : 'Hitam';

  turnEl.textContent = 'Giliran ' + turnName;

  const history = game.history();

  movesEl.textContent = history.map((move, i) =>
    (i % 2 === 0
      ? (Math.floor(i / 2) + 1) + '. '
      : '') + move
  ).join('   ');

  if (game.game_over()) {

    if (game.in_checkmate()) {
      statusEl.textContent =
        'Skakmat! ' +
        (game.turn() === 'w' ? 'Hitam' : 'Putih') +
        ' menang.';
    }

    else if (game.in_stalemate()) {
      statusEl.textContent = 'Remis — stalemate.';
    }

    else if (game.in_threefold_repetition()) {
      statusEl.textContent =
        'Remis — pengulangan posisi tiga kali.';
    }

    else if (game.insufficient_material()) {
      statusEl.textContent =
        'Remis — materi tidak cukup.';
    }

    else {
      statusEl.textContent = 'Permainan berakhir remis.';
    }

    hintEl.textContent =
      'Permainan selesai. Tekan “Permainan baru” untuk bermain lagi.';

  } else {

    statusEl.textContent = history.length
      ? 'Langkah terakhir: ' + history[history.length - 1]
      : 'Langkah: belum ada.';

    hintEl.textContent = isComputerTurn()
      ? 'Komputer sedang berpikir…'
      : 'Klik bidak, lalu klik petak tujuan.';

    if (game.in_check()) {
      statusEl.textContent += ' — Skak!';
    }
  }

  document.getElementById('undo').disabled =
    history.length === 0;
}

function onSquareClick(square) {

  if (game.game_over() || isComputerTurn()) return;

  const piece = game.get(square);

  if (selected && legalTargets.includes(square)) {
    makeMove(selected, square);
    return;
  }

  if (piece && piece.color === game.turn()) {

    selected = square;

    legalTargets = game.moves({
      square,
      verbose: true
    }).map(m => m.to);

  } else {

    selected = null;
    legalTargets = [];

  }

  render();
}

function makeMove(from, to) {

  const movingPiece = game.get(from);

  let promotion;

  if (
    movingPiece &&
    movingPiece.type === 'p' &&
    (to[1] === '1' || to[1] === '8')
  ) {

    const choice = prompt(
      'Promosi pion menjadi apa? (q = Ratu, r = Benteng, b = Gajah, n = Kuda)',
      'q'
    );

    promotion = ['q', 'r', 'b', 'n'].includes(
      (choice || 'q').toLowerCase()
    )
      ? choice.toLowerCase()
      : 'q';
  }

  const move = game.move({
    from,
    to,
    promotion: promotion || 'q'
  });

  selected = null;
  legalTargets = [];

  if (move) {

    lastMove = move;

    render();

    if (!game.game_over() && isComputerTurn()) {
      setTimeout(computerMove, 450);
    }
  }
}

function computerMove() {

  if (game.game_over() || !isComputerTurn()) return;

  const moves = game.moves({ verbose: true });

  if (!moves.length) return;

  const level = difficultyEl.value;

  const pieceValue = {
    p: 10,
    n: 30,
    b: 32,
    r: 50,
    q: 90,
    k: 900
  };

  const scored = moves.map(move => {

    let score = Math.random() *
      (level === 'easy' ? 35 :
       level === 'medium' ? 16 : 6);

    if (move.captured) {
      score += pieceValue[move.captured] *
        (level === 'easy' ? 0.45 : 1);
    }

    if (move.flags.includes('c')) {
      score += 12;
    }

    if (move.san.includes('+')) {
      score += 18;
    }

    if (move.san.includes('#')) {
      score += 10000;
    }

    return { move, score };

  }).sort((a, b) => b.score - a.score);

  const chosen = level === 'easy'
    ? moves[Math.floor(Math.random() * moves.length)]
    : scored[0].move;

  const result = game.move(chosen);

  if (result) {
    lastMove = result;
  }

  render();
}

document.getElementById('newGame')
.addEventListener('click', () => {

  game.reset();

  selected = null;
  legalTargets = [];
  lastMove = null;

  flipped = modeEl.value === 'black';

  render();

  if (isComputerTurn()) {
    setTimeout(computerMove, 350);
  }

});

document.getElementById('undo')
.addEventListener('click', () => {

  if (!game.history().length) return;

  game.undo();

  if (
    modeEl.value !== 'two' &&
    game.history().length &&
    isComputerTurn()
  ) {
    game.undo();
  }

  selected = null;
  legalTargets = [];

  const history = game.history({ verbose: true });

  lastMove = history.length
    ? history[history.length - 1]
    : null;

  render();

});

document.getElementById('rotate')
.addEventListener('click', () => {

  flipped = !flipped;
  render();

});

modeEl.addEventListener('change', () => {

  game.reset();

  selected = null;
  legalTargets = [];
  lastMove = null;

  flipped = modeEl.value === 'black';

  render();

  if (isComputerTurn()) {
    setTimeout(computerMove, 350);
  }

});

render();
</script>

</body>
</html>