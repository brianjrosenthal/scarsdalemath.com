// Shared page behaviors: top-bar popup menus, auto-submit search forms,
// confirm buttons, and auth-page focus.

// Popup menus (Admin dropdown, profile menu) — toggle button + panel pairs.
function setupPopupMenus() {
  var pairs = [
    ['adminToggle', 'adminMenu'],
    ['profileToggle', 'profileMenu'],
  ];

  var menus = [];

  pairs.forEach(function (pair) {
    var btn = document.getElementById(pair[0]);
    var menu = document.getElementById(pair[1]);
    if (!btn || !menu) return;
    menus.push({ btn: btn, menu: menu });

    btn.addEventListener('click', function (e) {
      e.preventDefault();
      var willOpen = menu.classList.contains('hidden');
      closeAllMenus();
      if (willOpen) {
        menu.classList.remove('hidden');
        menu.setAttribute('aria-hidden', 'false');
        btn.setAttribute('aria-expanded', 'true');
      }
    });
  });

  function closeAllMenus() {
    menus.forEach(function (m) {
      m.menu.classList.add('hidden');
      m.menu.setAttribute('aria-hidden', 'true');
      m.btn.setAttribute('aria-expanded', 'false');
    });
  }

  document.addEventListener('click', function (e) {
    var inside = menus.some(function (m) {
      return m.btn.contains(e.target) || m.menu.contains(e.target);
    });
    if (!inside) closeAllMenus();
  });

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') closeAllMenus();
  });
}

// Auto-submit forms with debouncing (opt in with data-auto-submit)
function setupAutoSubmit() {
  var forms = document.querySelectorAll('form[data-auto-submit]');

  forms.forEach(function (form) {
    var inputs = form.querySelectorAll('input, select');
    var timeout;

    inputs.forEach(function (input) {
      input.addEventListener('input', function () {
        clearTimeout(timeout);
        timeout = setTimeout(function () {
          if (typeof form.requestSubmit === 'function') {
            form.requestSubmit();
          } else {
            form.submit();
          }
        }, 600);
      });
    });
  });
}

// Confirm buttons/links (opt in with data-confirm="message")
function setupConfirmButtons() {
  var buttons = document.querySelectorAll('[data-confirm]');
  buttons.forEach(function (button) {
    button.addEventListener('click', function (e) {
      var message = this.getAttribute('data-confirm') || 'Are you sure?';
      if (!confirm(message)) {
        e.preventDefault();
      }
    });
  });
}

// Dialogs: a button with data-open-dialog="id" opens that <dialog>; one with data-close-dialog inside it shuts it.
function setupDialogs() {
  document.querySelectorAll('[data-open-dialog]').forEach(function (button) {
    button.addEventListener('click', function () {
      var dialog = document.getElementById(button.getAttribute('data-open-dialog'));
      if (dialog && dialog.showModal) { dialog.showModal(); }
    });
  });
  document.querySelectorAll('dialog [data-close-dialog]').forEach(function (button) {
    button.addEventListener('click', function () { button.closest('dialog').close(); });
  });
}

// Ajax forms (opt in with data-ajax-form): posted without leaving the page to an endpoint that answers
// {"ok": true} or {"ok": false, "error": "..."}. Done, the page is drawn again; refused, the reason is shown
// in the form's [data-ajax-error], or in an alert when it has none.
function setupAjaxForms() {
  document.querySelectorAll('form[data-ajax-form]').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var box = form.querySelector('[data-ajax-error]');
      var say = function (message) {
        if (box) { box.textContent = message; box.hidden = false; } else { alert(message); }
      };
      fetch(form.getAttribute('action'), { method: 'POST', body: new FormData(form), credentials: 'same-origin' })
        .then(function (r) { return r.json(); })
        .then(function (answer) {
          if (answer && answer.ok) { window.location.reload(); } else { say((answer && answer.error) || 'That did not work. Try again.'); }
        })
        .catch(function () { say('That did not work. Check your connection and try again.'); });
    });
  });
}

// Copy buttons (opt in with data-copy-from="id of an input")
function setupCopyButtons() {
  document.querySelectorAll('[data-copy-from]').forEach(function (button) {
    button.addEventListener('click', function () {
      var input = document.getElementById(button.getAttribute('data-copy-from'));
      if (!input) return;
      input.select();
      var done = function () {
        var label = button.textContent;
        button.textContent = 'Copied!';
        setTimeout(function () { button.textContent = label; }, 1600);
      };
      if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(input.value).then(done, function () { document.execCommand('copy'); done(); });
      } else {
        document.execCommand('copy');
        done();
      }
    });
  });
}

document.addEventListener('DOMContentLoaded', function () {
  setupCopyButtons();
  setupPopupMenus();
  setupAutoSubmit();
  setupConfirmButtons();
  setupDialogs();
  setupAjaxForms();

  // Focus first input on auth pages
  if (document.body.classList.contains('auth')) {
    var firstInput = document.querySelector('input[type="email"], input[type="text"]');
    if (firstInput) {
      firstInput.focus();
    }
  }
});

// ---- Fireworks ---------------------------------------------------------
// celebrate() fills the window with a few seconds of fireworks, drawn on a
// canvas laid over the page. Used when an answer is right and when a trophy
// is won. Readers who have asked their device for less motion get a quiet
// burst of stars that does not move instead.
// Before a round is started by someone who is not signed in (the game's box has data-guest="1", LightningUI::guestAttrs()):
// say that nothing will be saved, with a big button to sign in and a small one to go on anyway. Asked every time a
// round starts. `proceed` starts the round.
function loggedOutGate(root, proceed) {
  if (!root || root.getAttribute('data-guest') !== '1') { proceed(); return; }
  var old = document.querySelector('.guest-gate');
  if (old) old.remove();
  var gate = document.createElement('div');
  gate.className = 'guest-gate';
  gate.setAttribute('role', 'dialog');
  gate.setAttribute('aria-modal', 'true');
  gate.setAttribute('aria-labelledby', 'guest-gate-words');
  var box = document.createElement('div');
  box.className = 'guest-gate-box';
  var words = document.createElement('p');
  words.id = 'guest-gate-words';
  words.className = 'guest-gate-words';
  words.textContent = 'You are logged out and your work will not be saved.';
  var login = document.createElement('a');
  login.className = 'big-button guest-gate-login';
  login.href = root.getAttribute('data-login-url') || '/login.php';
  login.textContent = 'Log in';
  var on = document.createElement('button');
  on.type = 'button';
  on.className = 'guest-gate-continue';
  on.textContent = 'continue logged out';
  on.addEventListener('click', function () { gate.remove(); proceed(); });
  box.appendChild(words);
  box.appendChild(login);
  box.appendChild(on);
  gate.appendChild(box);
  document.body.appendChild(gate);
  login.focus();
}

function celebrate() {
  var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var canvas = document.createElement('canvas');
  canvas.className = 'fireworks';
  canvas.setAttribute('aria-hidden', 'true');
  document.body.appendChild(canvas);
  var ctx = canvas.getContext('2d');
  var ratio = Math.min(window.devicePixelRatio || 1, 2);
  var w, h;
  function size() {
    w = window.innerWidth; h = window.innerHeight;
    canvas.width = w * ratio; canvas.height = h * ratio;
    ctx.setTransform(ratio, 0, 0, ratio, 0, 0);
  }
  size();
  var colours = ['#ff5e7e', '#ffd166', '#4db6ff', '#7bdc6b', '#c86bff', '#ff9a3c', '#ffffff'];
  var pick = function (list) { return list[Math.floor(Math.random() * list.length)]; };

  if (reduce) {
    for (var i = 0; i < 40; i++) {
      ctx.fillStyle = pick(colours);
      ctx.font = (14 + Math.random() * 26) + 'px serif';
      ctx.fillText('✦', Math.random() * w, Math.random() * h);
    }
    setTimeout(function () { canvas.remove(); }, 2200);
    return;
  }

  var sparks = [];
  function burst(x, y) {
    var colour = pick(colours), second = pick(colours);
    var count = 70 + Math.floor(Math.random() * 40);
    for (var i = 0; i < count; i++) {
      var angle = Math.random() * Math.PI * 2;
      var speed = 1.5 + Math.random() * 5.5;
      sparks.push({
        x: x, y: y, vx: Math.cos(angle) * speed, vy: Math.sin(angle) * speed,
        life: 1, fade: 0.008 + Math.random() * 0.014,
        colour: Math.random() < 0.7 ? colour : second, size: 1.6 + Math.random() * 2.2
      });
    }
  }
  var launches = 0;
  var timer = setInterval(function () {
    burst(w * (0.15 + Math.random() * 0.7), h * (0.12 + Math.random() * 0.45));
    if (++launches >= 9) clearInterval(timer);
  }, 280);
  burst(w / 2, h * 0.3);

  var started = Date.now();
  window.addEventListener('resize', size);
  (function frame() {
    ctx.clearRect(0, 0, w, h);
    for (var i = sparks.length - 1; i >= 0; i--) {
      var s = sparks[i];
      s.x += s.vx; s.y += s.vy;
      s.vy += 0.06;                 // gravity
      s.vx *= 0.985; s.vy *= 0.985; // air
      s.life -= s.fade;
      if (s.life <= 0) { sparks.splice(i, 1); continue; }
      ctx.globalAlpha = Math.max(s.life, 0);
      ctx.fillStyle = s.colour;
      ctx.beginPath();
      ctx.arc(s.x, s.y, s.size, 0, Math.PI * 2);
      ctx.fill();
    }
    ctx.globalAlpha = 1;
    if (sparks.length > 0 || Date.now() - started < 3200) {
      requestAnimationFrame(frame);
    } else {
      window.removeEventListener('resize', size);
      canvas.remove();
    }
  })();
}

// ---- The "Your answer" box on a puzzle (SiteUI::answerBoxHtml) -----------
// Posts the answer to /answer_eval.php without leaving the page, shows the
// verdict, and celebrates a right answer and any trophies it won.
function setupAnswerForms() {
  document.querySelectorAll('form[data-answer-form]').forEach(function (form) {
    var box = form.closest('.answer-box');
    var verdict = box.querySelector('[data-answer-verdict]');
    var button = form.querySelector('button[type="submit"]');

    form.addEventListener('submit', function (e) {
      e.preventDefault();
      button.disabled = true;
      verdict.className = 'answer-verdict';
      verdict.textContent = 'Checking…';
      fetch(form.action, {
        method: 'POST',
        credentials: 'same-origin',
        headers: { 'Accept': 'application/json' },
        body: new URLSearchParams(new FormData(form))
      }).then(function (r) {
        return r.json();
      }).then(function (reply) {
        verdict.textContent = reply.message || '';
        if (!reply.ok || !reply.correct) {
          verdict.classList.add('wrong');
          // Shake the box so a wrong answer is felt, not just read.
          box.classList.remove('shake');
          void box.offsetWidth;
          box.classList.add('shake');
          form.querySelector('input[name="answer"]').select();
          return;
        }
        verdict.classList.add('right');
        box.classList.add('solved');
        var solvers = box.querySelector('[data-answer-solvers]');
        if (solvers && reply.solvers) solvers.textContent = reply.solvers;
        var solution = document.querySelector('[data-answer-solution]');
        if (solution && typeof reply.solution_html === 'string' && solution.innerHTML === '') solution.innerHTML = reply.solution_html;
        var next = box.querySelector('[data-answer-next]');
        if (next && typeof reply.next_html === 'string' && next.innerHTML === '') next.innerHTML = reply.next_html;
        var explanations = box.querySelector('[data-answer-explanations]');
        if (explanations && typeof reply.explanations_html === 'string') explanations.innerHTML = reply.explanations_html;
        if (reply.trophies && reply.trophies.length) showTrophies(reply.trophies, box);
        celebrate();
      }).catch(function () {
        verdict.classList.add('wrong');
        verdict.textContent = 'That did not go through. Check your connection and try again.';
      }).finally(function () {
        button.disabled = false;
      });
    });
  });
}

// A banner for trophies just won, built the way SiteUI::newTrophiesHtml does.
function showTrophies(trophies, before) {
  var banner = document.createElement('div');
  banner.className = 'trophy-banner';
  banner.setAttribute('role', 'status');
  var title = document.createElement('p');
  title.className = 'trophy-banner-title';
  title.textContent = trophies.length === 1 ? 'You won a trophy!' : 'You won ' + trophies.length + ' trophies!';
  var list = document.createElement('ul');
  list.className = 'trophy-shelf';
  trophies.forEach(function (t) {
    var item = document.createElement('li');
    item.className = 'trophy won';
    item.innerHTML = t.icon_svg;                 // drawn by the server (SiteUI::trophyIconSvg)
    var name = document.createElement('b');
    name.textContent = t.title;
    var how = document.createElement('span');
    how.textContent = t.how;
    item.appendChild(name);
    item.appendChild(how);
    list.appendChild(item);
  });
  banner.appendChild(title);
  banner.appendChild(list);
  before.parentNode.insertBefore(banner, before);
}

document.addEventListener('DOMContentLoaded', function () {
  setupAnswerForms();
  // A page that arrives with something to celebrate: a trophy won on the way
  // here, or a right answer sent without JavaScript's help.
  if (document.querySelector('[data-celebrate]') || /[?&]answer=right\b/.test(window.location.search)) {
    celebrate();
  }
});

// The header's "Practice" menu (a <details>): close it on a click anywhere else, and on Escape.
document.addEventListener('click', function (e) {
  document.querySelectorAll('details.nav-menu[open]').forEach(function (menu) {
    if (!menu.contains(e.target)) menu.removeAttribute('open');
  });
});
document.addEventListener('keydown', function (e) {
  if (e.key === 'Escape') document.querySelectorAll('details.nav-menu[open]').forEach(function (menu) { menu.removeAttribute('open'); });
});

// User picker (ApplicationUI::userPickerHtml): a box to find one person by
// typing part of their name. It asks the server as you type, lists the
// matches under the box, and puts the chosen person's id in the hidden field
// beside it. Arrow keys move through the list, Enter chooses, Escape closes.
document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('[data-user-picker]').forEach(function (picker) {
    var text = picker.querySelector('.user-picker-text');
    var hidden = picker.querySelector('input[type="hidden"]');
    var list = picker.querySelector('.user-picker-list');
    var url = picker.getAttribute('data-url');
    var required = picker.hasAttribute('data-required');
    var chosenName = hidden.value ? text.value : '';      // the name that goes with the id in the hidden field
    var people = [], active = -1, timer = null, asked = 0;

    function validity() {
      text.setCustomValidity(required && !hidden.value ? 'Choose someone from the list.' : '');
    }
    function close() {
      list.hidden = true;
      active = -1;
      text.setAttribute('aria-expanded', 'false');
    }
    function highlight(index) {
      active = index;
      Array.prototype.forEach.call(list.children, function (item, i) {
        item.classList.toggle('active', i === index);
        item.setAttribute('aria-selected', i === index ? 'true' : 'false');
      });
    }
    function choose(person) {
      hidden.value = person.id;
      text.value = person.name;
      chosenName = person.name;
      validity();
      close();
      if (picker.hasAttribute('data-submit') && text.form) text.form.submit();
    }
    function draw(note) {
      list.innerHTML = '';
      people.forEach(function (person, i) {
        var item = document.createElement('li');
        item.setAttribute('role', 'option');
        var name = document.createElement('b');
        name.textContent = person.name;
        item.appendChild(name);
        if (person.detail) {
          var detail = document.createElement('small');
          detail.textContent = person.detail;
          item.appendChild(detail);
        }
        // mousedown, not click: it comes before the box loses the focus and the list closes
        item.addEventListener('mousedown', function (e) { e.preventDefault(); choose(person); });
        item.addEventListener('mousemove', function () { highlight(i); });
        list.appendChild(item);
      });
      if (people.length === 0) {
        var none = document.createElement('li');
        none.className = 'empty';
        none.textContent = note || 'Nobody by that name.';
        list.appendChild(none);
      }
      list.hidden = false;
      text.setAttribute('aria-expanded', 'true');
      highlight(people.length ? 0 : -1);
    }
    function search() {
      var mine = ++asked;
      fetch(url + (url.indexOf('?') === -1 ? '?' : '&') + 'q=' + encodeURIComponent(text.value.trim()),
            { credentials: 'same-origin', headers: { 'Accept': 'application/json' } })
        .then(function (r) { return r.json(); })
        .then(function (reply) {
          if (mine !== asked) return;                     // an answer to something typed earlier
          people = reply.ok ? reply.people : [];
          draw(reply.ok ? '' : (reply.message || 'The search did not work.'));
        })
        .catch(function () {
          if (mine !== asked) return;
          people = [];
          draw('The search did not work. Check your connection.');
        });
    }

    text.addEventListener('input', function () {
      // Typing over a chosen name un-chooses it: the id must never be for a name that is no longer shown.
      if (hidden.value && text.value !== chosenName) {
        hidden.value = '';
        validity();
      }
      clearTimeout(timer);
      timer = setTimeout(search, 150);
      // An optional box that sends its form at once (a filter) does so when it is emptied, too.
      if (text.value.trim() === '' && !required && picker.hasAttribute('data-submit') && text.form) text.form.submit();
    });
    text.addEventListener('focus', function () {
      text.select();
      search();
    });
    text.addEventListener('blur', function () {
      close();
      // Left with half a name typed: back to whoever is chosen, or empty.
      if (hidden.value) text.value = chosenName;
      else if (required) text.value = '';
    });
    text.addEventListener('keydown', function (e) {
      if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
        e.preventDefault();
        if (list.hidden) { search(); return; }
        if (people.length) highlight((active + (e.key === 'ArrowDown' ? 1 : people.length - 1)) % people.length);
      } else if (e.key === 'Enter') {
        if (!list.hidden && active >= 0 && people[active]) {
          e.preventDefault();                             // choose; do not send the form yet
          choose(people[active]);
        }
      } else if (e.key === 'Escape') {
        close();
      }
    });
    validity();
  });
});


// Clocks that count down: <span data-countdown="seconds left">9:58</span>. One timer for the page looks for
// them each second, so one put in later (by an AJAX answer) counts down too.
(function () {
  function clock(seconds) {
    var h = Math.floor(seconds / 3600), m = Math.floor((seconds % 3600) / 60), s = seconds % 60;
    return (h > 0 ? h + ':' + (m < 10 ? '0' : '') + m : m) + ':' + (s < 10 ? '0' : '') + s;
  }
  setInterval(function () {
    document.querySelectorAll('[data-countdown]').forEach(function (el) {
      if (!el._deadline) { el._deadline = Date.now() + parseInt(el.getAttribute('data-countdown'), 10) * 1000; }
      var left = Math.max(0, Math.round((el._deadline - Date.now()) / 1000));
      el.textContent = clock(left);
      if (left === 0 && !el._done) { el._done = true; if (window.refreshContestStrip) { window.refreshContestStrip(); } }
    });
  }, 1000);
})();

// The header's team competition row (TeamContestUI::stripSlotHtml): each team's points and the time left.
// A game hands the row it gets back with every answer to contestStrip(); while a row is showing it is also
// asked for again every 20 seconds, and once more when its time runs out.
(function () {
  var slot = document.querySelector('[data-contest-strip]');
  if (!slot) { return; }
  window.contestStrip = function (html) {
    if (typeof html === 'string' && html !== slot.innerHTML) { slot.innerHTML = html; }
  };
  window.refreshContestStrip = function () {
    fetch(slot.getAttribute('data-url'), { credentials: 'same-origin', headers: { 'Accept': 'application/json' } })
      .then(function (r) { return r.json(); })
      .then(function (answer) { if (answer && answer.ok) { window.contestStrip(answer.html); } })
      .catch(function () {});
  };
  setInterval(function () {
    if (slot.innerHTML !== '' && !document.hidden) { window.refreshContestStrip(); }
  }, 20000);
})();
