// The Puzzle Game: plays a level inside [data-puzzle-game] (PuzzleGameUI).
//
//   Start      -> POST /puzzlegame_start_eval.php  -> the first puzzle's words
//   an answer  -> POST /puzzlegame_answer_eval.php -> right or wrong, and the
//                 next puzzle; the answer itself only once the tries are used up
//
// Nothing here knows an answer: the server checks every one, and times the
// level itself. The clock on the page is only for show.
// lightningTimeLabel(), celebrate() and showTrophies() are not needed to play:
// each is used only if the page has it.

function puzzleGameTimeLabel(ms) {
  var tenths = Math.floor((Math.max(0, ms) + 50) / 100);
  var seconds = Math.floor(tenths / 10);
  if (seconds < 60) return seconds + '.' + (tenths % 10) + ' s';
  return Math.floor(seconds / 60) + ':' + ('0' + (seconds % 60)).slice(-2) + '.' + (tenths % 10);
}

function setupPuzzleGame(root) {
  var intro = root.querySelector('[data-pg-intro]');
  var play = root.querySelector('[data-pg-play]');
  var resultBox = root.querySelector('[data-pg-result]');
  var introError = root.querySelector('[data-pg-error]');
  var startButton = root.querySelector('[data-pg-start]');
  var card = root.querySelector('[data-pg-card]');
  var promptEl = root.querySelector('[data-pg-prompt]');
  var figureEl = root.querySelector('[data-pg-figure]');        // the drawing that goes with some geometry problems
  var answerRow = root.querySelector('[data-pg-answer-row]');
  var input = root.querySelector('[data-pg-input]');
  var answerButton = answerRow.querySelector('button');
  var feedback = root.querySelector('[data-pg-feedback]');
  var choicesEl = root.querySelector('[data-pg-choices]');      // five answers to pick from, when the puzzle has them
  var keysEl = root.querySelector('[data-pg-keys]');            // keys for π, √, θ and the like, when the answer is typed as mathematics
  var nextRow = root.querySelector('[data-pg-next-row]');
  var nextButton = root.querySelector('[data-pg-next]');
  var countEl = root.querySelector('[data-pg-count]');
  var clockEl = root.querySelector('[data-pg-clock]');
  var penaltySeconds = parseInt(root.getAttribute('data-penalty'), 10);
  var penaltyMs = (isNaN(penaltySeconds) ? 60 : penaltySeconds) * 1000;       // 0 (first grade): a wrong answer costs nothing but the time it took
  var young = root.getAttribute('data-young') === '1';     // first grade: answers shown without their letters, and a button that reads the puzzle aloud
  var speakButton = root.querySelector('[data-pg-speak]');
  var canSpeak = !!(speakButton && window.speechSynthesis && window.SpeechSynthesisUtterance);
  var goal = parseInt(root.getAttribute('data-goal'), 10) || 5;
  // What a wrong answer has just added, as the server says it ("added_ms": less for the first miss at a puzzle).
  function penaltyWords(reply) {
    var ms = typeof reply.added_ms === 'number' ? reply.added_ms : penaltyMs;
    return ms === 0 ? '' : ' +' + (ms === 60000 ? '1 minute' : (ms / 1000) + ' seconds') + '.';
  }

  // "Hide the time": the clock out of sight while playing. The time is still kept, and the result shows it. Remembered on this device.
  var timeToggle = root.querySelector('[data-pg-time-toggle]');
  var timeHidden = false;
  try { timeHidden = window.localStorage.getItem('pgHideTime') === '1'; } catch (e) { /* no storage: it just is not remembered */ }
  function drawTimeToggle() {
    clockEl.hidden = timeHidden;
    if (timeToggle) {
      timeToggle.textContent = timeHidden ? 'Show the time' : 'Hide the time';
      timeToggle.setAttribute('aria-pressed', timeHidden ? 'true' : 'false');
    }
  }
  if (timeToggle) {
    timeToggle.addEventListener('click', function () {
      timeHidden = !timeHidden;
      try { window.localStorage.setItem('pgHideTime', timeHidden ? '1' : '0'); } catch (e) { /* as above */ }
      drawTimeToggle();
    });
  }
  drawTimeToggle();

  var round = null;       // {token, right, wrong, startedAt, ticker, waiting (the puzzle to show after "Next puzzle"), busy}

  function show(which) {
    intro.hidden = which !== 'intro';
    play.hidden = which !== 'play';
    resultBox.hidden = which !== 'result';
  }

  function post(url, fields) {
    var body = new URLSearchParams();
    body.append('csrf', root.getAttribute('data-csrf'));
    Object.keys(fields).forEach(function (name) { body.append(name, fields[name]); });
    return fetch(url, { method: 'POST', credentials: 'same-origin', headers: { 'Accept': 'application/json' }, body: body })
      .then(function (r) { return r.json(); });
  }

  function friendly(error, fallback) {
    return error && error.message && !/JSON|fetch|Network/i.test(error.message) ? error.message : fallback;
  }

  function drawClock() {
    if (round) clockEl.textContent = puzzleGameTimeLabel(Date.now() - round.startedAt + round.penaltyMs);
  }

  function drawCount() {
    countEl.textContent = 'Solved ' + round.right + ' of ' + goal;
  }

  function say(text, kind) {
    feedback.textContent = text;
    feedback.className = 'lt-feedback' + (kind ? ' ' + kind : '');
  }

  // puzzle: {prompt, figure?: an SVG, choices?: [five answers as shown], tries}
  function showPuzzle(puzzle, keepFeedback) {
    promptEl.textContent = puzzle.prompt;
    if (speakButton) {
      speakButton.hidden = !canSpeak;
      if (canSpeak) window.speechSynthesis.cancel();
    }
    if (figureEl) {
      // the drawing is SVG built on the server from the problem's numbers (AmcFigures), nothing a person typed
      figureEl.hidden = !puzzle.figure;
      figureEl.querySelector('[data-pg-figure-drawing]').innerHTML = puzzle.figure || '';
      var note = figureEl.querySelector('[data-pg-figure-note]');     // "A sketch: not drawn to scale": not said of a chart, which is exact
      if (note) note.hidden = !!puzzle.exact;
    }
    if (!keepFeedback) say('', '');
    nextRow.hidden = true;
    var choices = puzzle.choices || null;
    round.choosing = !!choices;
    answerRow.hidden = !!choices;
    if (choicesEl) {
      choicesEl.hidden = !choices;
      choicesEl.innerHTML = '';
      (choices || []).forEach(function (text, i) {
        var letter = String.fromCharCode(65 + i);
        var button = document.createElement('button');
        button.type = 'button';
        if (young && puzzle.choice_figures && puzzle.choice_figures[i]) {
          // a picture for an answer: SVG built on the server (FirstGradeFigures), nothing a person typed
          button.innerHTML = puzzle.choice_figures[i];
          button.setAttribute('aria-label', text);
        } else if (young) {
          button.appendChild(document.createTextNode(text));
        } else {
          var tag = document.createElement('small');
          tag.textContent = '(' + letter + ')';
          button.appendChild(tag);
          button.appendChild(document.createTextNode(' ' + text));
        }
        button.addEventListener('click', function () { answer(letter); });
        choicesEl.appendChild(button);
      });
    }
    if (choicesEl) {
      // long answers (a general solution, an equation) go one to a line
      var longest = 0;
      (choices || []).forEach(function (text) { longest = Math.max(longest, text.length); });
      choicesEl.classList.toggle('pg-choices-long', longest > 14);
    }
    // an answer typed as mathematics: a wider box, and keys that put in the signs a keyboard lacks
    var keys = !choices && puzzle.keys ? puzzle.keys : null;
    round.hint = puzzle.hint || '';
    input.classList.toggle('pg-math', !!keys);
    input.placeholder = keys ? round.hint : '';
    if (keysEl) {
      keysEl.hidden = !keys || !keys.length;
      keysEl.innerHTML = '';
      (keys || []).forEach(function (key) {
        var button = document.createElement('button');
        button.type = 'button';
        button.textContent = key.replace(/\($/, '');
        button.addEventListener('click', function () {
          var from = input.selectionStart == null ? input.value.length : input.selectionStart;
          var to = input.selectionEnd == null ? from : input.selectionEnd;
          input.value = input.value.slice(0, from) + key + input.value.slice(to);
          input.focus();
          input.setSelectionRange(from + key.length, from + key.length);
        });
        keysEl.appendChild(button);
      });
    }
    if (!choices) {
      input.value = '';
      input.focus();
    }
    drawCount();
    drawClock();
  }
  function lockChoices(locked) {
    if (!choicesEl) return;
    Array.prototype.forEach.call(choicesEl.children, function (button) { button.disabled = locked; });
  }

  function endRound() {
    if (round && round.ticker) clearInterval(round.ticker);
    round = null;
  }

  var gatePassed = false;

  function start() {
    // Nobody signed in: ask first, every time (main.js). "continue logged out" comes back here.
    if (!gatePassed && typeof loggedOutGate === 'function' && root.getAttribute('data-guest') === '1') {
      loggedOutGate(root, function () { gatePassed = true; start(); });
      return;
    }
    gatePassed = false;
    introError.textContent = '';
    startButton.disabled = true;
    post(root.getAttribute('data-start-url'), { skill: root.getAttribute('data-skill') }).then(function (reply) {
      if (!reply.ok) throw new Error(reply.message || 'That did not work. Please try again.');
      endRound();
      round = { token: reply.token, right: 0, wrong: 0, penaltyMs: 0, startedAt: Date.now(), ticker: null, waiting: null, busy: false, choosing: false };
      round.ticker = setInterval(drawClock, 100);
      show('play');
      showPuzzle(reply, false);
    }).catch(function (error) {
      show('intro');
      introError.textContent = friendly(error, 'That did not go through. Check your connection and try again.');
    }).finally(function () {
      startButton.disabled = false;
    });
  }

  // picked: the letter of the answer chosen, on a puzzle with choices; otherwise what is in the box is sent
  function answer(picked) {
    if (!round || round.busy || round.waiting !== null) return;
    var given = round.choosing ? (picked || '') : input.value.trim();
    if (given === '') { if (!round.choosing) input.focus(); return; }
    round.busy = true;
    answerButton.disabled = true;
    lockChoices(true);
    post(root.getAttribute('data-answer-url'), { token: round.token, answer: given, base: root.getAttribute('data-base') || '' }).then(function (reply) {
      if (!reply.ok) throw new Error(reply.message || 'That did not work.');
      if (window.contestStrip) window.contestStrip(reply.contest_strip);     // a team competition's scores, in the header
      round.right = reply.right;
      round.wrong = reply.wrong;
      round.penaltyMs = typeof reply.penalty_ms === 'number' ? reply.penalty_ms : reply.wrong * penaltyMs;
      if (reply.status === 'unread') {
        say(round.choosing ? 'Choose one of the answers.' : (round.hint ? 'That could not be read. Type it ' + round.hint + '.' : 'Type a number, like 12, 4.5 or 3/4.'), 'wrong');
        if (!round.choosing) input.select();
      } else if (reply.status === 'wrong') {
        say('Not that.' + penaltyWords(reply) + ' ' + (reply.tries_left === 1 ? 'One try left.' : reply.tries_left + ' tries left.'), 'wrong');
        card.classList.remove('shake');
        void card.offsetWidth;
        card.classList.add('shake');
        input.value = '';
        input.focus();
      } else if (reply.status === 'out') {
        // Out of tries: the answer, and a button to go on to the puzzle that takes this one's place.
        say('Not that.' + penaltyWords(reply) + ' The answer was ' + reply.answer + '.', 'wrong');
        round.waiting = reply;
        answerRow.hidden = true;
        if (keysEl) keysEl.hidden = true;
        if (choicesEl) choicesEl.hidden = true;
        nextRow.hidden = false;
        nextButton.focus();
      } else if (reply.status === 'right') {
        showPuzzle(reply, false);
        say('Correct!', 'right');
      } else if (reply.status === 'done') {
        endRound();
        resultBox.innerHTML = reply.result_html;
        show('result');
        if (reply.trophies && reply.trophies.length && typeof showTrophies === 'function') showTrophies(reply.trophies, resultBox.firstChild);
        var best = !!(reply.is_best || (reply.trophies && reply.trophies.length));
        if (typeof levelParty === 'function') {
          levelParty({ best: best });    // the level is finished: the ice cream party (icecream.js), fireworks and all
        } else if (best && typeof celebrate === 'function') {
          celebrate();
        }
        var again = resultBox.querySelector('[data-pg-again]');
        if (again) again.focus();
        return;
      }
      drawCount();
      drawClock();
    }).catch(function (error) {
      // The round cannot go on (it ran out, or the connection dropped for good): back to the start.
      var message = friendly(error, 'Your answer could not be sent. Check your connection and try again.');
      if (error && error.message && !/JSON|fetch|Network/i.test(error.message)) {
        endRound();
        show('intro');
        introError.textContent = message;
      } else {
        say(message, 'wrong');
      }
    }).finally(function () {
      if (round) round.busy = false;
      answerButton.disabled = false;
      lockChoices(false);
    });
  }

  if (speakButton) {
    speakButton.addEventListener('click', function () {
      if (!canSpeak) return;
      window.speechSynthesis.cancel();
      // the signs a puzzle is written with, said as words
      var words = promptEl.textContent.replace(/\u2212/g, ' minus ').replace(/\+/g, ' plus ').replace(/=/g, ' equals ')
        .replace(/\u25cf/g, ' circle ').replace(/\u25a0/g, ' square ').replace(/\u25b2/g, ' triangle ').replace(/\u2605/g, ' star ').replace(/\u25c6/g, ' diamond ');
      var saying = new window.SpeechSynthesisUtterance(words);
      saying.rate = 0.85;
      window.speechSynthesis.speak(saying);
    });
  }
  startButton.addEventListener('click', start);
  card.addEventListener('submit', function (e) {
    e.preventDefault();
    answer();
  });
  nextButton.addEventListener('click', function () {
    if (!round || round.waiting === null) return;
    var next = round.waiting;
    round.waiting = null;
    showPuzzle(next, false);
  });
  root.querySelector('[data-pg-quit]').addEventListener('click', function () {
    endRound();
    show('intro');
  });
  resultBox.addEventListener('click', function (e) {
    if (e.target.closest('[data-pg-again]')) start();
  });
  show('intro');
}

document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('[data-puzzle-game]').forEach(setupPuzzleGame);
});
