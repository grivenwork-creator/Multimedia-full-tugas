<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
  <title>Teka-Teki Silang 25×25</title>

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,700;9..144,800&family=IBM+Plex+Mono:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />

  <style>
    :root {
      --bg: #f4f5fb;
      --dot: #e2e5f0;
      --surface: #ffffff;
      --surface-alt: #f0f1fa;
      --fg: #20233a;
      --mut: #777b96;
      --line: #dfe2ef;
      --line-soft: #e8eaf3;
      --cell: #ffffff;
      --cell-shadow: 0 2px 0 #e1e4ef;
      --acc: #6c63ff;
      --acc-2: #26a6a1;
      --acc-fg: #ffffff;
      --hl: #eeedff;
      --hl-border: #aaa5ff;
      --sel: #6c63ff;
      --sel-border: #5148e5;
      --sel-fg: #ffffff;
      --bad: #e05270;
      --bad-bg: #fff0f3;
      --ok: #36a783;
      --ok-done: #239b78;
      --ok-bg: #e4f8f0;
      --card-shadow: 0 8px 24px rgba(43, 48, 91, .07);
      --s: 34px;
    }

    @media (prefers-color-scheme: dark) {
      :root:not([data-theme="light"]) {
        --bg: #111321;
        --dot: #20243a;
        --surface: #1a1e30;
        --surface-alt: #242941;
        --fg: #f2f3ff;
        --mut: #a2a7c2;
        --line: #343a56;
        --line-soft: #2c324b;
        --cell: #22273d;
        --cell-shadow: 0 2px 0 #111321;
        --acc: #8982ff;
        --acc-2: #54c9c1;
        --acc-fg: #111321;
        --hl: #302e55;
        --hl-border: #8982ff;
        --sel: #7770f5;
        --sel-border: #aaa5ff;
        --sel-fg: #ffffff;
        --bad: #ff829b;
        --bad-bg: #432737;
        --ok: #54c9a0;
        --ok-done: #54c9a0;
        --ok-bg: #203c39;
        --card-shadow: 0 8px 24px rgba(0, 0, 0, .18);
      }
    }

    :root[data-theme="dark"] {
      --bg: #111321;
      --dot: #20243a;
      --surface: #1a1e30;
      --surface-alt: #242941;
      --fg: #f2f3ff;
      --mut: #a2a7c2;
      --line: #343a56;
      --line-soft: #2c324b;
      --cell: #22273d;
      --cell-shadow: 0 2px 0 #111321;
      --acc: #8982ff;
      --acc-2: #54c9c1;
      --acc-fg: #111321;
      --hl: #302e55;
      --hl-border: #8982ff;
      --sel: #7770f5;
      --sel-border: #aaa5ff;
      --sel-fg: #ffffff;
      --bad: #ff829b;
      --bad-bg: #432737;
      --ok: #54c9a0;
      --ok-done: #54c9a0;
      --ok-bg: #203c39;
      --card-shadow: 0 8px 24px rgba(0, 0, 0, .18);
    }

    * { box-sizing: border-box; }

    html {
      scroll-padding-top: env(safe-area-inset-top, 0px);
    }

    body {
      margin: 0;
      min-height: 100vh;
      padding: 30px 22px 48px;
      background-color: var(--bg);
      background-image: radial-gradient(var(--dot) 1px, transparent 1px);
      background-size: 22px 22px;
      color: var(--fg);
      font-family: "Plus Jakarta Sans", system-ui, -apple-system, sans-serif;
    }

    .wrap {
      max-width: 1380px;
      margin: 0 auto;
    }

    header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
      flex-wrap: wrap;
      margin-bottom: 22px;
      padding: 22px 24px;
      background: var(--surface);
      border: 1px solid var(--line);
      border-radius: 18px;
      box-shadow: var(--card-shadow);
    }

    h1 {
      font-family: "Plus Jakarta Sans", sans-serif;
      font-size: clamp(1.55rem, 3vw, 2.25rem);
      font-weight: 800;
      margin: 0;
      line-height: 1.1;
      letter-spacing: -0.055em;
    }

    h1 span {
      color: var(--acc);
      font-style: normal;
    }

    .sub {
      margin-top: 9px;
      font-size: .9rem;
      color: var(--mut);
      font-weight: 500;
    }

    .prog {
      display: flex;
      align-items: center;
      gap: 10px;
      min-width: 250px;
      background: var(--surface);
      border: 1px solid var(--line);
      box-shadow: none;
      padding: 12px 15px;
      border-radius: 12px;
    }

    .bar {
      flex: 1;
      height: 9px;
      background: var(--surface-alt);
      border: 0;
      border-radius: 99px;
      overflow: hidden;
    }

    .bar i {
      display: block;
      height: 100%;
      width: 0;
      background: var(--acc);
      border-radius: 99px;
      transition: width .35s ease;
    }

    #pct {
      font-family: "IBM Plex Mono", monospace;
      font-size: .85rem;
      font-weight: 700;
      min-width: 40px;
      text-align: right;
      color: var(--acc);
    }

    .tools {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 10px;
      margin-bottom: 18px;
    }

    button {
      font-family: "Plus Jakarta Sans", sans-serif;
      font-size: .82rem;
      font-weight: 700;
      border: 1px solid var(--line);
      background: var(--surface);
      color: var(--fg);
      padding: 10px 16px;
      border-radius: 10px;
      box-shadow: 0 3px 0 var(--line);
      cursor: pointer;
      transition: transform .08s ease, box-shadow .08s ease, background-color .15s ease;
    }

    button:hover {
      background: var(--surface-alt);
      transform: translateY(-1px);
      box-shadow: 0 4px 0 var(--line);
    }

    button:active {
      transform: translateY(2px);
      box-shadow: none;
    }

    button.p {
      background: var(--acc);
      color: #fff;
      border-color: var(--acc);
      box-shadow: 0 3px 0 #5148e5;
    }

    button.p:hover { background: #5d54f0; }

    #zo, #zi {
      font-family: "IBM Plex Mono", monospace;
      padding: 10px 14px;
    }

    .sp { flex: 1; }

    #status {
      border: 1px solid var(--line);
      border-left: 5px solid var(--acc-2);
      border-radius: 12px;
      box-shadow: var(--card-shadow);
      padding: 14px 18px;
      margin-bottom: 20px;
      background: var(--surface);
      min-height: 52px;
      display: flex;
      align-items: center;
      gap: 12px;
      font-size: .94rem;
      font-weight: 500;
    }

    #status.win {
      background: var(--ok-done);
      color: #fff;
      border-color: var(--line);
      border-left-color: var(--line);
      font-weight: 700;
    }

    #status b.tag {
      font-family: "IBM Plex Mono", monospace;
      background: var(--acc);
      color: #fff;
      border-radius: 6px;
      padding: 5px 9px;
      font-size: .75rem;
      font-weight: 700;
      letter-spacing: .03em;
      text-transform: uppercase;
      white-space: nowrap;
    }

    .main {
      display: grid;
      grid-template-columns: minmax(0, 1fr) 350px;
      gap: 20px;
      align-items: start;
    }

    .card {
      background: var(--surface);
      border: 1px solid var(--line);
      border-radius: 16px;
      box-shadow: var(--card-shadow);
    }

    #gw {
      overflow: auto;
      max-height: 78vh;
      padding: 20px;
      -webkit-overflow-scrolling: touch;
      scrollbar-color: var(--mut) var(--surface-alt);
    }

    #g {
      display: grid;
      width: max-content;
      gap: 4px;
      margin: 0 auto;
    }

    .c {
      width: var(--s);
      height: var(--s);
      position: relative;
      border-radius: 6px;
    }

    .f {
      background: var(--cell);
      border: 1px solid #cdd2e2;
      box-shadow: 0 2px 0 #e2e5ef;
      border-radius: 6px;
      cursor: pointer;
      transition: background-color .12s ease, border-color .12s ease, transform .12s ease;
    }

    .f:hover { background: var(--surface-alt); }

    .f i {
      position: absolute;
      top: 2px;
      left: 4px;
      font-family: "IBM Plex Mono", monospace;
      font-size: calc(var(--s) * .23);
      line-height: 1;
      font-style: normal;
      color: #858aa5;
      font-weight: 700;
      pointer-events: none;
    }

    .f b {
      position: absolute;
      inset: 0;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: "IBM Plex Mono", monospace;
      font-size: calc(var(--s) * .5);
      font-weight: 700;
      padding-top: 3px;
      pointer-events: none;
    }

    .f.h {
      background: var(--hl);
      border-color: var(--hl-border);
    }

    .f.s {
      background: var(--sel);
      border-color: var(--sel-border);
      color: var(--sel-fg);
      box-shadow: 0 3px 0 var(--sel-border);
      transform: translateY(-1px);
      z-index: 2;
    }

    .f.s i {
      color: var(--sel-fg);
      opacity: .85;
    }

    .f.x {
      background: var(--bad-bg);
      border-color: var(--bad);
    }

    .f.x b { color: var(--bad); }

    .f.ok {
      background: var(--ok-bg);
      border-color: var(--ok-done);
    }

    .f.ok b { color: var(--ok-done); }

    .side {
      display: grid;
      gap: 18px;
    }

    .clues { padding: 18px; }

    .clues h2 {
      font-family: "Plus Jakarta Sans", sans-serif;
      font-size: .76rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: .08em;
      color: var(--mut);
      background: var(--surface-alt);
      border: 1px solid var(--line-soft);
      border-radius: 8px;
      padding: 10px 12px;
      margin: 0 0 12px;
    }

    ol {
      margin: 0;
      padding: 0;
      list-style: none;
      max-height: 32vh;
      overflow-y: auto;
      font-size: .84rem;
    }

    li {
      padding: 9px 10px;
      border-radius: 8px;
      cursor: pointer;
      line-height: 1.38;
      border-left: 3px solid transparent;
      transition: background-color .12s ease;
    }

    li:hover { background: var(--surface-alt); }

    li b {
      font-family: "IBM Plex Mono", monospace;
      display: inline-block;
      min-width: 2.1em;
      color: var(--acc);
    }

    li.on {
      background: var(--hl);
      border-left-color: var(--acc);
      font-weight: 600;
    }

    li.d {
      color: var(--ok-done);
      text-decoration: line-through;
      opacity: .75;
    }

    li.d b { color: var(--ok-done); }

    #k {
      position: fixed;
      left: 0;
      top: 0;
      width: 1px;
      height: 1px;
      opacity: 0;
      border: 0;
      padding: 0;
    }

    @media (max-width: 880px) {
      body { padding: 16px 12px 30px; }
      header { padding: 18px; align-items: flex-start; }
      .prog { width: 100%; min-width: 0; }
      .main { grid-template-columns: 1fr; }
      #gw { max-height: 65vh; padding: 12px; }
      .side { grid-template-columns: 1fr 1fr; }
      .clues { padding: 12px; }
      ol { max-height: 34vh; }
    }

    @media (max-width: 560px) {
      :root { --s: 27px; }
      .side { grid-template-columns: 1fr; }
      .tools button { padding: 9px 11px; }
      #status { align-items: flex-start; flex-wrap: wrap; }
    }
  </style>
</head>


<body>
  <div class="wrap">
    <header>
      <div>
        <h1>Teka-Teki <span>Silang</span> 25×25</h1>
        <div class="sub">
          Ketuk kotak untuk mulai, ketuk lagi untuk ganti arah.
        </div>
      </div>

      <div class="prog">
        <div class="bar"><i id="pb"></i></div>
        <span id="pct">0%</span>
      </div>
    </header>

    <div class="tools">
      <button class="p" id="nb">Game Baru</button>
      <button id="cb">Periksa</button>
      <button id="hb">Bantu 1 Huruf</button>
      <button id="rb">Tampilkan Jawaban</button>
      <span class="sp"></span>
      <button id="zo" title="Perkecil">−</button>
      <button id="zi" title="Perbesar">+</button>
      <button id="tb" title="Ganti tema">Tema</button>
    </div>

    <div id="status"></div>

    <div class="main">
      <div class="card" id="gw">
        <div id="g"></div>
      </div>

      <div class="side">
        <div class="card clues">
          <h2>Mendatar →</h2>
          <ol id="ac"></ol>
        </div>

        <div class="card clues">
          <h2>Menurun ↓</h2>
          <ol id="dn"></ol>
        </div>
      </div>
    </div>

    <input
      id="k"
      autocapitalize="characters"
      autocomplete="off"
      autocorrect="off"
      spellcheck="false"
    />
  </div>

  <script>
    const RAW = `BUKU|Lembaran kertas berjilid untuk dibaca
KUCING|Hewan peliharaan yang mengeong
GARUDA|Lambang negara Indonesia
MERAH|Warna bagian atas bendera
PUTIH|Warna bagian bawah bendera
JAKARTA|Kota tempat Monas berdiri
MONAS|Tugu kebanggaan ibu kota
BATIK|Kain bermotif warisan budaya
HADIAH|Pemberian untuk pemenang
PERMEN|Makanan manis berukuran kecil
COKLAT|Makanan manis dari kakao
KAKAO|Biji bahan coklat
JAM|Penunjuk waktu
WAKTU|Detik, menit, dan jam
TAHUN|Dua belas bulan
PETA|Gambar denah wilayah
KOMPAS|Penunjuk arah utara
UTARA|Arah atas pada peta
SELATAN|Arah berlawanan dengan utara
TIMUR|Arah matahari terbit
BARAT|Arah matahari terbenam
SEKOLAH|Tempat murid belajar
GURU|Pengajar di sekolah
MURID|Peserta didik
PENSIL|Alat tulis yang bisa dihapus
MEJA|Perabot tempat menaruh buku
KURSI|Tempat duduk
SAWAH|Ladang tempat menanam padi
PETANI|Orang yang bercocok tanam
NELAYAN|Orang yang mencari ikan di laut
LAUT|Perairan luas dan asin
GUNUNG|Dataran tinggi menjulang
SUNGAI|Aliran air menuju laut
HUTAN|Lahan luas penuh pepohonan
HARIMAU|Kucing besar bergaris loreng
GAJAH|Hewan berbelalai panjang
BURUNG|Hewan yang bisa terbang
IKAN|Hewan yang hidup di air
KELINCI|Hewan bertelinga panjang
KERBAU|Hewan pembajak sawah
ANGKLUNG|Alat musik bambu dari Jawa Barat
WAYANG|Boneka kulit pertunjukan tradisional
GAMELAN|Perangkat musik tradisional Jawa
RENDANG|Masakan daging khas Minang
SATE|Daging tusuk yang dibakar
NASI|Makanan pokok dari beras
TEMPE|Makanan fermentasi dari kedelai
TAHU|Makanan olahan dari sari kedelai
PISANG|Buah berkulit kuning
MANGGA|Buah harum berbiji besar
JERUK|Buah asam kaya vitamin C
APEL|Buah bulat merah atau hijau
DURIAN|Raja buah berkulit duri
SEMANGKA|Buah besar berdaging merah dan berair
BANDUNG|Kota kembang di Jawa Barat
SURABAYA|Kota Pahlawan
MEDAN|Ibu kota Sumatera Utara
SUMATERA|Pulau terbesar kedua di Indonesia
KALIMANTAN|Pulau tempat ibu kota baru Nusantara
SULAWESI|Pulau berbentuk huruf K
PAPUA|Provinsi paling timur Indonesia
JAWA|Pulau terpadat di Indonesia
KOMPUTER|Mesin pengolah data
INTERNET|Jaringan global penghubung dunia maya
TELEPON|Alat untuk berbicara jarak jauh
SEPEDA|Kendaraan roda dua yang dikayuh
MOTOR|Kendaraan roda dua bermesin
MOBIL|Kendaraan roda empat
KERETA|Kendaraan yang berjalan di atas rel
PESAWAT|Kendaraan yang terbang di udara
KAPAL|Kendaraan pengarung samudra
RUMAH|Tempat tinggal
DAPUR|Ruangan untuk memasak
JENDELA|Bukaan pada dinding tempat cahaya masuk
PINTU|Jalan keluar masuk ruangan
HUJAN|Air yang jatuh dari awan
PELANGI|Lengkung tujuh warna setelah hujan
MATAHARI|Bintang pusat tata surya
BULAN|Satelit alami bumi
BINTANG|Titik bercahaya di langit malam
LANGIT|Hamparan di atas bumi
AWAN|Gumpalan uap air di angkasa
DOKTER|Orang yang mengobati pasien`;

    const B = RAW.split("\n").map((l) => l.split("|"));

    const N = 25;
    const $ = (id) => document.getElementById(id);

    let W,
      L,
      U,
      E,
      Nb,
      act,
      dir = 0,
      cur = { r: 0, c: 0 },
      chk = false,
      lis = [];

    const shuffle = (a) => {
      for (let i = a.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        [a[i], a[j]] = [a[j], a[i]];
      }
      return a;
    };

    const inb = (r, c) =>
      r >= 0 && c >= 0 && r < N && c < N;

    /* ---------- generator ---------- */

    function can(g, w, r, c, d) {
      const dr = d ? 1 : 0,
        dc = d ? 0 : 1,
        n = w.length;

      const er = r + dr * n,
        ec = c + dc * n;

      if (
        !inb(r, c) ||
        !inb(r + dr * (n - 1), c + dc * (n - 1))
      ) return 0;

      if (inb(r - dr, c - dc) && g[r - dr][c - dc])
        return 0;

      if (inb(er, ec) && g[er][ec]) return 0;

      let x = 0;

      for (let i = 0; i < n; i++) {
        const a = r + dr * i,
          b = c + dc * i,
          k = g[a][b];

        if (k) {
          if (k.ch !== w[i]) return 0;
          if (d ? k.v : k.h) return 0;
          x++;
        } else {
          if (inb(a + dc, b + dr) && g[a + dc][b + dr])
            return 0;

          if (inb(a - dc, b - dr) && g[a - dc][b - dr])
            return 0;
        }
      }

      return x;
    }

    function put(g, w, r, c, d) {
      for (let i = 0; i < w.length; i++) {
        const a = r + (d ? i : 0),
          b = c + (d ? 0 : i);

        const k = g[a][b] || (g[a][b] = { ch: w[i] });

        if (d) k.v = 1;
        else k.h = 1;
      }
    }

    function gen() {
      const g = Array.from(
        { length: N },
        () => Array(N).fill(null)
      );

      const ws = [];
      const pool = shuffle(B.slice());
      const f = pool.find((p) => p[0].length >= 7);

      const r0 = 12,
        c0 = (N - f[0].length) >> 1;

      put(g, f[0], r0, c0, 0);

      ws.push({
        w: f[0],
        cl: f[1],
        r: r0,
        c: c0,
        d: 0
      });

      const used = new Set([f[0]]);

      for (let p = 0; p < 3; p++) {
        for (const [w, cl] of pool) {
          if (used.has(w)) continue;

          const cs = [];

          for (let r = 0; r < N; r++) {
            for (let c = 0; c < N; c++) {
              const k = g[r][c];

              if (!k) continue;

              for (let i = 0; i < w.length; i++) {
                if (w[i] === k.ch) {
                  if (k.h && !k.v) {
                    const rr = r - i;

                    if (can(g, w, rr, c, 1))
                      cs.push([rr, c, 1]);
                  }

                  if (k.v && !k.h) {
                    const cc = c - i;

                    if (can(g, w, r, cc, 0))
                      cs.push([r, cc, 0]);
                  }
                }
              }
            }
          }

          if (cs.length) {
            const [r, c, d] =
              cs[Math.floor(Math.random() * cs.length)];

            put(g, w, r, c, d);

            ws.push({ w, cl, r, c, d });
            used.add(w);
          }
        }
      }

      return ws;
    }

        /* ---------- build / render ---------- */

    function build() {
      W = gen();
      W.sort((a, b) => a.r - b.r || a.c - b.c);

      L = Array.from(
        { length: N },
        () => Array(N).fill("")
      );

      U = L.map((r) => r.slice());
      Nb = L.map((r) => r.slice());

      let n = 0;

      for (const w of W) {
        w.cells = [...w.w].map((ch, i) => {
          const r = w.r + w.d * i,
            c = w.c + (1 - w.d) * i;

          L[r][c] = ch;

          return [r, c];
        });

        if (!Nb[w.r][w.c])
          Nb[w.r][w.c] = ++n;

        w.n = Nb[w.r][w.c];
      }

      const g = $("g");

      g.innerHTML = "";
      g.style.gridTemplateColumns =
        `repeat(${N},var(--s))`;

      E = [];

      for (let r = 0; r < N; r++) {
        E.push([]);

        for (let c = 0; c < N; c++) {
          const d = document.createElement("div");

          d.className = "c";

          if (L[r][c]) {
            d.className = "c f";

            d.innerHTML =
              `<i>${Nb[r][c] || ""}</i><b></b>`;

            d.onclick = () => sel(r, c, 1);
          }

          g.appendChild(d);
          E[r].push(d);
        }
      }

      lis = [];

      for (const [id, dd] of [
        ["ac", 0],
        ["dn", 1],
      ]) {
        const ol = $(id);

        ol.innerHTML = "";

        for (const w of W.filter((x) => x.d === dd)) {
          const li = document.createElement("li");

          li.innerHTML =
            `<b>${w.n}.</b>${w.cl} (${w.w.length})`;

          li.onclick = () => {
            dir = w.d;
            sel(w.r, w.c, 0);
          };

          w.li = li;
          ol.appendChild(li);
        }
      }

      chk = false;
      act = W[0];

      sel(W[0].r, W[0].c, 1, true);
    }

    function sel(r, c, tg, nofocus) {
      const ws = W.filter((w) =>
        w.cells.some((x) => x[0] === r && x[1] === c)
      );

      if (!ws.length) return;

      if (
        tg &&
        cur.r === r &&
        cur.c === c &&
        ws.length > 1
      ) {
        dir = 1 - dir;
      }

      act = ws.find((w) => w.d === dir) || ws[0];

      dir = act.d;
      cur = { r, c };

      draw();

      E[r][c].scrollIntoView({
        block: "nearest",
        inline: "nearest"
      });

      if (!nofocus)
        $("k").focus({ preventScroll: true });
    }

    function draw() {
      let ok = 0,
        tot = 0;

      const hl = new Set(
        act.cells.map((x) => x[0] * N + x[1])
      );

      for (let r = 0; r < N; r++) {
        for (let c = 0; c < N; c++) {
          if (!L[r][c]) continue;

          tot++;

          const e = E[r][c];

          if (U[r][c] === L[r][c]) ok++;

          e.querySelector("b").textContent = U[r][c];

          e.classList.toggle(
            "h",
            hl.has(r * N + c)
          );

          e.classList.toggle(
            "s",
            cur.r === r && cur.c === c
          );

          e.classList.toggle(
            "x",
            chk && !!U[r][c] && U[r][c] !== L[r][c]
          );

          e.classList.toggle(
            "ok",
            chk && U[r][c] === L[r][c]
          );
        }
      }

      for (const w of W) {
        w.li.classList.toggle("on", w === act);

        w.li.classList.toggle(
          "d",
          w.cells.every(
            (x) => U[x[0]][x[1]] === L[x[0]][x[1]]
          )
        );
      }

      act.li.scrollIntoView({
        block: "nearest"
      });

      const pct = Math.round((ok / tot) * 100);

      $("pb").style.width = pct + "%";
      $("pct").textContent = pct + "%";

      const st = $("st") || $("status");

      st.classList.toggle("win", ok === tot);

      st.innerHTML =
        ok === tot
          ? "🎉 Selamat, teka-teki selesai!"
          : `<b class="tag">${act.n} ${
              act.d ? "Menurun" : "Mendatar"
            }</b><span>${act.cl} (${act.w.length} huruf)</span>`;
    }

    /* ---------- input ---------- */

    function typ(ch) {
      U[cur.r][cur.c] = ch;

      const i = act.cells.findIndex(
        (x) => x[0] === cur.r && x[1] === cur.c
      );

      if (i < act.cells.length - 1) {
        const n = act.cells[i + 1];

        cur = {
          r: n[0],
          c: n[1]
        };
      }

      draw();
    }

    function mv(dr, dc) {
      let r = cur.r + dr,
        c = cur.c + dc;

      while (inb(r, c)) {
        if (L[r][c]) {
          dir = dr ? 1 : 0;
          sel(r, c, 0);
          return;
        }

        r += dr;
        c += dc;
      }
    }

    const k = $("k");

    k.addEventListener("keydown", (e) => {
      const m = {
        ArrowUp: [-1, 0],
        ArrowDown: [1, 0],
        ArrowLeft: [0, -1],
        ArrowRight: [0, 1],
      }[e.key];

      if (m) {
        e.preventDefault();
        mv(...m);

      } else if (e.key === "Backspace") {
        e.preventDefault();

        if (U[cur.r][cur.c]) {
          U[cur.r][cur.c] = "";
          draw();

        } else {
          const i = act.cells.findIndex(
            (x) => x[0] === cur.r && x[1] === cur.c
          );

          if (i > 0) {
            const n = act.cells[i - 1];

            cur = {
              r: n[0],
              c: n[1]
            };

            U[n[0]][n[1]] = "";
            draw();
          }
        }

      } else if (e.key === "Tab" || e.key === " ") {
        e.preventDefault();
        sel(cur.r, cur.c, 1);

      } else if (/^[a-zA-Z]$/.test(e.key)) {
        e.preventDefault();
        typ(e.key.toUpperCase());
      }
    });

    k.addEventListener("input", () => {
      const v = k.value.replace(/[^a-zA-Z]/g, "");

      k.value = "";

      if (v)
        typ(v.slice(-1).toUpperCase());
    });

    /* ---------- buttons ---------- */

    // Game baru
    $("nb").onclick = build;

    // Periksa jawaban
    $("cb").onclick = () => {
      chk = !chk;
      draw();
    };

    // Bantu satu huruf
    $("hb").onclick = () => {
      U[cur.r][cur.c] = L[cur.r][cur.c];
      draw();
    };

    // Tampilkan semua jawaban
    $("rb").onclick = () => {
      U = L.map((r) => r.slice());
      draw();
    };

    // Zoom grid
    let size = 34;

    const zoom = (d) => {
      size = Math.min(48, Math.max(18, size + d));

      document.documentElement.style.setProperty(
        "--s",
        size + "px"
      );
    };

    $("zi").onclick = () => zoom(2);
    $("zo").onclick = () => zoom(-2);

    // Ganti tema
    $("tb").onclick = () => {
      const d = document.documentElement;

      const cs =
        d.dataset.theme ||
        (matchMedia("(prefers-color-scheme:dark)").matches
          ? "dark"
          : "light");

      d.dataset.theme =
        cs === "dark" ? "light" : "dark";
    };

    // Jalankan permainan pertama kali
    build();
  </script>
</body>
</html>