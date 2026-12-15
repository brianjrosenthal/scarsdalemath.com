// Lightning arithmetic: runs a round inside [data-lightning] on the /lightning/
// page (LightningUI::playHtml).
//
//   Start   -> POST /lightning_start_eval.php  -> ten problems, each with a
//              salted hash of its answer (never the answer itself)
//   answer  -> hashed here and compared, so right/wrong shows at once
//   the end -> POST /lightning_finish_eval.php with every answer given; the
//              server checks them again and works out the official time
//
// The clock on the page is only for show: the server times the round itself.
// celebrate() and showTrophies() come from main.js, levelParty() from icecream.js.

// ---- SHA-256 of a string, as hex. Written out here (not crypto.subtle) so
// ---- it also works on a page that is not served over https.
function lightningSha256(text) {
  function rightRotate(value, amount) { return (value >>> amount) | (value << (32 - amount)); }
  var k = lightningSha256.k;
  if (!k) {
    // The round constants: the fractional parts of the cube roots of the first 64 primes.
    k = lightningSha256.k = [];
    var isComposite = {};
    for (var candidate = 2; k.length < 64; candidate++) {
      if (!isComposite[candidate]) {
        for (var multiple = candidate * candidate; multiple < 313; multiple += candidate) isComposite[multiple] = true;
        k.push((Math.pow(candidate, 1 / 3) * 4294967296) | 0);
      }
    }
  }
  var hash = [0x6a09e667, 0xbb67ae85, 0x3c6ef372, 0xa54ff53a, 0x510e527f, 0x9b05688c, 0x1f83d9ab, 0x5be0cd19];

  var bytes = [];
  var utf8 = unescape(encodeURIComponent(text));
  for (var i = 0; i < utf8.length; i++) bytes.push(utf8.charCodeAt(i));
  var bitLength = bytes.length * 8;
  bytes.push(0x80);
  while (bytes.length % 64 !== 56) bytes.push(0);
  for (var shift = 56; shift >= 0; shift -= 8) bytes.push(shift >= 32 ? 0 : (bitLength >>> shift) & 0xff);

  for (var offset = 0; offset < bytes.length; offset += 64) {
    var w = [];
    for (var t = 0; t < 64; t++) {
      if (t < 16) {
        w[t] = (bytes[offset + t * 4] << 24) | (bytes[offset + t * 4 + 1] << 16) | (bytes[offset + t * 4 + 2] << 8) | bytes[offset + t * 4 + 3];
      } else {
        var s0 = rightRotate(w[t - 15], 7) ^ rightRotate(w[t - 15], 18) ^ (w[t - 15] >>> 3);
        var s1 = rightRotate(w[t - 2], 17) ^ rightRotate(w[t - 2], 19) ^ (w[t - 2] >>> 10);
        w[t] = (w[t - 16] + s0 + w[t - 7] + s1) | 0;
      }
    }
    var a = hash[0], b = hash[1], c = hash[2], d = hash[3], e = hash[4], f = hash[5], g = hash[6], h = hash[7];
    for (var round = 0; round < 64; round++) {
      var S1 = rightRotate(e, 6) ^ rightRotate(e, 11) ^ rightRotate(e, 25);
      var ch = (e & f) ^ (~e & g);
      var temp1 = (h + S1 + ch + k[round] + w[round]) | 0;
      var S0 = rightRotate(a, 2) ^ rightRotate(a, 13) ^ rightRotate(a, 22);
      var maj = (a & b) ^ (a & c) ^ (b & c);
      var temp2 = (S0 + maj) | 0;
      h = g; g = f; f = e; e = (d + temp1) | 0; d = c; c = b; b = a; a = (temp1 + temp2) | 0;
    }
    hash[0] = (hash[0] + a) | 0; hash[1] = (hash[1] + b) | 0; hash[2] = (hash[2] + c) | 0; hash[3] = (hash[3] + d) | 0;
    hash[4] = (hash[4] + e) | 0; hash[5] = (hash[5] + f) | 0; hash[6] = (hash[6] + g) | 0; hash[7] = (hash[7] + h) | 0;
  }
  return hash.map(function (word) { return ('00000000' + (word >>> 0).toString(16)).slice(-8); }).join('');
}

// A typed number in the one agreed form: no commas or spaces, no leading or
// trailing zeros, a 0 before a bare point. '' when it is not a number.
// Exactly what LightningSkills::normalizeNumber does.
function lightningNormalizeNumber(raw) {
  var s = String(raw).replace(/[\s,]/g, '').replace(/\u2212/g, '-');
  var sign = '';                                 // a number below zero (algebra): the sign is put back at the end, except on a zero
  if (s.charAt(0) === '-') { sign = '-'; s = s.slice(1); }
  var f = /^(\d{1,9})\/(\d{1,9})$/.exec(s);     // a fraction: "3/4", in lowest terms (so 6/8 and 75/100 are 3/4 too)
  if (f) {
    var n = parseInt(f[1], 10), d = parseInt(f[2], 10), a = n, b = d, t;
    if (d === 0) return '';
    while (b !== 0) { t = a % b; a = b; b = t; }
    return (n === 0 ? '' : sign) + (n / a) + '/' + (d / a);
  }
  var m = /^(\d*)(?:\.(\d*))?$/.exec(s);
  if (s.length > 30 || !m) return '';
  var whole = m[1], frac = m[2] || '';
  if (whole === '' && frac === '') return '';
  whole = whole.replace(/^0+/, '');
  frac = frac.replace(/0+$/, '');
  var number = (whole === '' ? '0' : whole) + (frac === '' ? '' : '.' + frac);
  return (number === '0' ? '' : sign) + number;
}

// What a typed expression is worth, in thousandths, rounded: "2+sqrt(3)",
// "√3 + 2" and "3.732" all give "3732". '' when it cannot be read. Step for
// step what LightningSkills::normalizeValue does, so both get the same number.
function lightningNormalizeValue(raw) {
  var s = String(raw).replace(/[\s,]/g, '').toLowerCase()
    .replace(/\u2212/g, '-').replace(/[\u00d7\u00b7]/g, '*').replace(/\u00f7/g, '/').replace(/sqrt|\u221a/g, 'r');
  if (s === '' || s.length > 40 || !/^[0-9.+\-*\/()r]+$/.test(s)) return '';
  var at = 0;

  function sum(depth) {                          // term (('+' | '-') term)*
    var value = product(depth);
    while (value !== null && at < s.length && (s[at] === '+' || s[at] === '-')) {
      var minus = s[at] === '-';
      at++;
      var next = product(depth);
      if (next === null) return null;
      value = minus ? value - next : value + next;
    }
    return value;
  }
  function product(depth) {                      // factor (('*' | '/') factor | a bracket or a root straight after)*
    var value = factor(depth);
    while (value !== null && at < s.length) {
      var c = s[at], next;
      if (c === '*' || c === '/') {
        at++;
        next = factor(depth);
        if (next === null || (c === '/' && next === 0)) return null;
        value = c === '/' ? value / next : value * next;
      } else if (c === '(' || c === 'r') {
        next = factor(depth);
        if (next === null) return null;
        value *= next;
      } else {
        break;
      }
    }
    return value;
  }
  function factor(depth) {                       // a number, a bracket, a root, or one of those with a sign in front
    if (depth > 12 || at >= s.length) return null;
    var c = s[at], value;
    if (c === '-' || c === '+') {
      at++;
      value = factor(depth + 1);
      return value === null ? null : (c === '-' ? -value : value);
    }
    if (c === '(') {
      at++;
      value = sum(depth + 1);
      if (value === null || at >= s.length || s[at] !== ')') return null;
      at++;
      return value;
    }
    if (c === 'r') {
      at++;
      value = factor(depth + 1);
      return value === null || value < 0 ? null : Math.sqrt(value);
    }
    var m = /^(?:\d+(?:\.\d*)?|\.\d+)/.exec(s.slice(at));
    if (!m) return null;
    at += m[0].length;
    return parseFloat(m[0]);
  }

  var value = sum(0);
  if (value === null || at !== s.length || !isFinite(value) || Math.abs(value) > 1e9) return '';
  return String(Math.floor(value * 1000 + 0.5) + 0);     // + 0: no "-0"
}

// "23.4 s", or "1:05.2" from a minute up. As LightningUI::timeLabel.
function lightningTimeLabel(ms) {
  var tenths = Math.floor((Math.max(0, ms) + 50) / 100);
  var seconds = Math.floor(tenths / 10);
  if (seconds < 60) return seconds + '.' + (tenths % 10) + ' s';
  return Math.floor(seconds / 60) + ':' + ('0' + (seconds % 60)).slice(-2) + '.' + (tenths % 10);
}

function setupLightning(root) {
  var pick = root.querySelector('[data-lt-pick]');
  var play = root.querySelector('[data-lt-play]');
  var resultBox = root.querySelector('[data-lt-result]');
  var pickError = root.querySelector('[data-lt-pick-error]');
  var learnLink = root.querySelector('[data-lt-learn]');
  var startButton = pick.querySelector('button[type="submit"]');
  var card = root.querySelector('[data-lt-card]');
  var promptEl = root.querySelector('[data-lt-prompt]');
  var tilesEl = root.querySelector('[data-lt-tiles]');
  var input = root.querySelector('[data-lt-input]');
  var rootKey = root.querySelector('[data-lt-root]');       // a "√" to press, on problems answered with a square root
  var feedback = root.querySelector('[data-lt-feedback]');
  var countEl = root.querySelector('[data-lt-count]');
  var clockEl = root.querySelector('[data-lt-clock]');
  var penaltySeconds = parseInt(root.getAttribute('data-penalty'), 10);
  var penaltyMs = (isNaN(penaltySeconds) ? 5 : penaltySeconds) * 1000;        // 0: a wrong answer costs nothing but the time it took

  var round = null;       // {token, salt, problems, index, attempts, wrong, startedAt, ticker}
  var lastSkills = [];    // what the last round was played with, for "Go again"

  // The skills of the round under way are kept for this tab, so that
  // reloading the page in the middle of a round, or on its result, starts
  // that round afresh (new problems, clock back to zero) and does not drop
  // back to choosing. Stopping a round forgets them.
  var ROUND_KEY = 'lightning-round-skills';
  function rememberRound(skills) {
    try {
      if (skills) sessionStorage.setItem(ROUND_KEY, skills.join(','));
      else sessionStorage.removeItem(ROUND_KEY);
    } catch (e) { /* storage turned off: a reload just goes back to choosing */ }
  }
  function roundToRestart() {
    try {
      var kept = sessionStorage.getItem(ROUND_KEY);
      var nav = window.performance && performance.getEntriesByType ? performance.getEntriesByType('navigation')[0] : null;
      if (kept && nav && nav.type === 'reload') return kept.split(',');
      sessionStorage.removeItem(ROUND_KEY);       // came back some other way: nothing is under way
    } catch (e) { /* as above */ }
    return null;
  }

  function boxes() { return Array.prototype.slice.call(pick.querySelectorAll('input[name="skills[]"]')); }
  function tickedSkills() { return boxes().filter(function (b) { return b.checked; }).map(function (b) { return b.value; }); }

  function show(which) {
    pick.hidden = which !== 'pick';
    play.hidden = which !== 'play';
    resultBox.hidden = which !== 'result';
  }

  // With exactly one skill ticked, offer the page that teaches it.
  function updateLearnLink() {
    var ticked = boxes().filter(function (b) { return b.checked; });
    var url = ticked.length === 1 ? ticked[0].closest('li').getAttribute('data-learn-url') : null;   // none for plain facts
    if (url) {
      learnLink.href = url;
      learnLink.hidden = false;
    } else {
      learnLink.hidden = true;
    }
  }

  function post(url, fields) {
    var body = new URLSearchParams();
    body.append('csrf', root.getAttribute('data-csrf'));
    Object.keys(fields).forEach(function (name) {
      [].concat(fields[name]).forEach(function (value) { body.append(name, value); });
    });
    return fetch(url, { method: 'POST', credentials: 'same-origin', headers: { 'Accept': 'application/json' }, body: body })
      .then(function (r) { return r.json(); });
  }

  // ---- starting -----------------------------------------------------------

  var gatePassed = false;

  function start(skills) {
    pickError.textContent = '';
    if (skills.length === 0) {
      pickError.textContent = 'Choose Beginning, Medium, Hard, a category or a skill first.';
      show('pick');
      return;
    }
    // Nobody signed in: ask first, every time (main.js). "continue logged out" comes back here.
    if (!gatePassed && root.getAttribute('data-guest') === '1') {
      if (typeof loggedOutGate !== 'function') {
        // A round that starts as the page loads, before main.js has: ask once it is there.
        if (document.readyState === 'loading') { document.addEventListener('DOMContentLoaded', function () { start(skills); }); return; }
      } else {
        loggedOutGate(root, function () { gatePassed = true; start(skills); });
        return;
      }
    }
    gatePassed = false;
    lastSkills = skills;
    startButton.disabled = true;
    post(root.getAttribute('data-start-url'), { 'skills[]': skills }).then(function (reply) {
      if (!reply.ok) throw new Error(reply.message || 'That did not work. Please try again.');
      round = { token: reply.token, salt: reply.salt, problems: reply.problems, index: 0, attempts: [], wrong: 0, startedAt: Date.now(), ticker: null };
      rememberRound(skills);
      show('play');
      round.ticker = setInterval(drawClock, 100);
      showProblem();
    }).catch(function (error) {
      show('pick');
      pickError.textContent = error && error.message && !/JSON|fetch|Network/i.test(error.message)
        ? error.message : 'That did not go through. Check your connection and try again.';
    }).finally(function () {
      startButton.disabled = false;
    });
  }

  function drawClock() {
    if (round) clockEl.textContent = lightningTimeLabel(Date.now() - round.startedAt + round.wrong * penaltyMs);
  }

  // ---- one problem --------------------------------------------------------

  function showProblem() {
    var problem = round.problems[round.index];
    countEl.textContent = (round.index + 1) + ' of ' + round.problems.length;
    feedback.textContent = '';
    feedback.className = 'lt-feedback';
    drawClock();
    if (problem.type === 'pick') {
      promptEl.textContent = problem.prompt;
      promptEl.classList.add('lt-prompt-words');
      tilesEl.innerHTML = '';
      problem.choices.forEach(function (choice, i) {
        var tile = document.createElement('button');
        tile.type = 'button';
        tile.className = 'lt-tile';
        tile.setAttribute('aria-pressed', 'false');
        tile.innerHTML = '<small>' + (i + 1) + '</small>';
        tile.appendChild(document.createTextNode(choice));
        tile.addEventListener('click', function () {
          tile.setAttribute('aria-pressed', tile.getAttribute('aria-pressed') === 'true' ? 'false' : 'true');
        });
        tilesEl.appendChild(tile);
      });
      tilesEl.hidden = false;
      input.hidden = true;
      if (rootKey) rootKey.hidden = true;
    } else {
      // "47 × 100 =", but no "=" after words or a question: "3/4 as a decimal", "What is the number?"
      promptEl.textContent = problem.prompt + (/[a-z?]$/i.test(problem.prompt) || problem.prompt.indexOf('=') !== -1 ? '' : ' =');
      // The number pad has no "/" and no minus sign: anything but a plain number (problem.input says) gets the full keyboard.
      input.setAttribute('inputmode', problem.input ? 'text' : 'decimal');
      input.placeholder = problem.input === 'fraction' ? 'like 3/4' : (problem.input === 'sqrt' ? 'like 2+sqrt(3)' : '');
      input.classList.toggle('lt-wide', problem.input === 'sqrt');
      if (rootKey) rootKey.hidden = problem.input !== 'sqrt';
      // "Digit root of 86,420" is too long for the big size; of a problem with several lines (algebra), the longest counts
      promptEl.classList.toggle('lt-prompt-words', Math.max.apply(null, problem.prompt.split('\n').map(function (line) { return line.length; })) > 14);
      tilesEl.hidden = true;
      input.hidden = false;
      input.value = '';
      input.focus();
    }
  }

  // What has been typed or ticked, in the form the answer was hashed in. '' = nothing yet.
  function currentAnswer(problem) {
    if (problem.type !== 'pick') return input.value.trim() === '' ? '' : input.value;
    var ticked = [];
    Array.prototype.forEach.call(tilesEl.children, function (tile, i) {
      if (tile.getAttribute('aria-pressed') === 'true') ticked.push(i + 1);
    });
    return ticked.join(',');
  }

  function answer() {
    if (!round) return;
    var problem = round.problems[round.index];
    var given = currentAnswer(problem);
    if (given === '') {
      if (problem.type !== 'pick') input.focus();
      return;                                         // nothing to check yet
    }
    var normalized = problem.type === 'pick' ? given
      : (problem.type === 'value' ? lightningNormalizeValue(given) : lightningNormalizeNumber(given));
    round.attempts.push({ i: round.index, a: given });
    if (normalized !== '' && lightningSha256(round.salt + ':' + round.index + ':' + normalized) === problem.hash) {
      round.index++;
      if (round.index >= round.problems.length) {
        finish();
      } else {
        showProblem();
      }
      return;
    }
    round.wrong++;
    feedback.textContent = penaltyMs > 0 ? 'Not that. +' + (penaltyMs / 1000) + ' seconds. Try again!' : 'Not that. Try again!';
    feedback.className = 'lt-feedback wrong';
    card.classList.remove('shake');
    void card.offsetWidth;
    card.classList.add('shake');
    drawClock();
    if (problem.type !== 'pick') {
      input.value = '';
      input.focus();
    }
  }

  // ---- finishing ----------------------------------------------------------

  function endRound() {
    if (round && round.ticker) clearInterval(round.ticker);
    round = null;
    rememberRound(null);
  }

  function finish() {
    var finished = round;
    clearInterval(finished.ticker);
    round = null;                                 // the skills stay remembered: a reload on the result plays them again
    resultBox.innerHTML = '<p class="lt-result-label">Checking your time…</p>';
    show('result');
    post(root.getAttribute('data-finish-url'), {
      token: finished.token,
      attempts: JSON.stringify(finished.attempts),
      base: root.getAttribute('data-base') || '',
      mode: root.getAttribute('data-mode') || ''      // 'game' on a level of the game: other buttons in the result
    }).then(function (reply) {
      if (!reply.ok) throw new Error(reply.message || 'This round could not be saved.');
      if (window.contestStrip) window.contestStrip(reply.contest_strip);     // a team competition's scores, in the header
      resultBox.innerHTML = reply.result_html;
      if (reply.trophies && reply.trophies.length && typeof showTrophies === 'function') showTrophies(reply.trophies, resultBox.firstChild);
      var best = !!(reply.is_best || (reply.trophies && reply.trophies.length));
      if (typeof levelParty === 'function' && (root.getAttribute('data-mode') || '') !== '') {
        levelParty({ best: best });      // a level of a game is finished: the ice cream party (icecream.js), fireworks and all
      } else if (best && typeof celebrate === 'function') {
        celebrate();                     // a practice round: fireworks for a best time or a trophy, as before
      }
      var again = resultBox.querySelector('[data-lt-again]');
      if (again) again.focus();
    }).catch(function (error) {
      resultBox.innerHTML = '';
      var message = document.createElement('p');
      message.className = 'lt-error';
      message.textContent = error && error.message && !/JSON|fetch|Network/i.test(error.message)
        ? error.message : 'Your time could not be sent. Check your connection.';
      var again = document.createElement('p');
      again.className = 'lt-start-row';
      again.innerHTML = '<button type="button" class="big-button" data-lt-again>Go again</button>';
      resultBox.appendChild(message);
      resultBox.appendChild(again);
    });
  }

  // ---- wiring -------------------------------------------------------------

  pick.addEventListener('submit', function (e) {
    e.preventDefault();
    start(tickedSkills());
  });
  // The choice: a group's button ticks exactly its skills (pressing it again
  // clears them); ticking skills by hand is a choice too. Whatever is ticked
  // is what Start plays, and the line above Start says what that is.
  var groupButtons = Array.prototype.slice.call(pick.querySelectorAll('[data-lt-group]'));
  var chosenEl = pick.querySelector('[data-lt-chosen]');
  var clearButton = pick.querySelector('[data-lt-clear]');

  function updateChoice() {
    var tickedBoxes = boxes().filter(function (b) { return b.checked; });
    var ticked = tickedSkills().sort().join(',');
    var matched = null;
    groupButtons.forEach(function (button) {
      var same = ticked !== '' && button.getAttribute('data-lt-group').split(',').sort().join(',') === ticked;
      button.setAttribute('aria-pressed', same ? 'true' : 'false');
      if (same && !matched) matched = button;
    });
    var practice = 'practice. Your best time is kept.';
    if (tickedBoxes.length === 0) {
      chosenEl.textContent = 'Nothing chosen yet.';
    } else if (matched && matched.hasAttribute('data-board')) {
      chosenEl.textContent = matched.getAttribute('data-title') + ': counts for the ' + matched.getAttribute('data-board') + ' leaderboard.';
    } else if (matched) {
      chosenEl.textContent = matched.getAttribute('data-title') + ': ' + practice;
    } else if (tickedBoxes.length === 1) {
      chosenEl.textContent = tickedBoxes[0].closest('li').querySelector('.lt-skill-name').textContent + ': ' + practice;
    } else {
      chosenEl.textContent = tickedBoxes.length + ' skills: ' + practice;
    }
    clearButton.hidden = tickedBoxes.length === 0;
    updateLearnLink();
  }

  pick.addEventListener('change', updateChoice);
  pick.addEventListener('click', function (e) {
    var button = e.target.closest ? e.target.closest('[data-lt-group],[data-lt-clear]') : null;
    if (!button) { return; }
    var wanted = button.hasAttribute('data-lt-group') && button.getAttribute('aria-pressed') !== 'true'
      ? button.getAttribute('data-lt-group').split(',') : [];
    boxes().forEach(function (b) { b.checked = wanted.indexOf(b.value) !== -1; });
    pickError.textContent = '';
    updateChoice();
  });

  card.addEventListener('submit', function (e) {
    e.preventDefault();
    answer();
  });
  if (rootKey) {
    rootKey.addEventListener('click', function () {
      var from = input.selectionStart == null ? input.value.length : input.selectionStart;
      var to = input.selectionEnd == null ? from : input.selectionEnd;
      input.value = input.value.slice(0, from) + '\u221a' + input.value.slice(to);
      input.focus();
      input.setSelectionRange(from + 1, from + 1);
    });
  }
  // On a grid of numbers, 1 to 4 tick the tiles and Enter answers.
  document.addEventListener('keydown', function (e) {
    if (!round || play.hidden || round.problems[round.index].type !== 'pick' || e.metaKey || e.ctrlKey || e.altKey) return;
    var tile = /^[1-9]$/.test(e.key) ? tilesEl.children[parseInt(e.key, 10) - 1] : null;
    if (tile) {
      e.preventDefault();
      tile.click();
    } else if (e.key === 'Enter' && !(e.target && e.target.closest && e.target.closest('button:not(.lt-tile)'))) {
      // Also when a tile has the focus: Enter answers, it does not untick the tile.
      e.preventDefault();
      answer();
    }
  });

  root.querySelector('[data-lt-quit]').addEventListener('click', function () {
    endRound();
    show('pick');
  });
  resultBox.addEventListener('click', function (e) {
    if (e.target.closest('[data-lt-again]')) start(lastSkills.length ? lastSkills : tickedSkills());
  });

  var restart = roundToRestart();
  if (restart) {
    boxes().forEach(function (b) { b.checked = restart.indexOf(b.value) !== -1; });
  }
  updateChoice();
  show('pick');
  if (restart && tickedSkills().length) start(tickedSkills());
}

document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('[data-lightning]').forEach(setupLightning);
});
