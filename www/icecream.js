// The party at the end of a level (lightning.js and puzzlegame.js call
// levelParty() when a level's round is finished): for about five seconds,
// ice cream. One scene picked at random, laid over the page:
//
//   drop       scoops fall from the sky onto a cone, one by one, and a cherry lands on top
//   sides      scoops fly in from the left and the right, and the tower wobbles
//   bounce     one big scoop bounces across the window and lands on the cone
//   truck      an ice cream truck rolls by, trailing balloons
//   truckstop  the truck pulls up, scoops pop onto the cone on its roof, and it drives off
//   party      an ice cream party: bunting, a table where sundaes pop up, a dragon and a unicorn hopping, confetti
//
// with a few words of congratulation on top, often balloons going up, and
// fireworks (celebrate(), in main.js) to finish most of them. Nothing here can be clicked: a click,
// a tap or a key anywhere ends it at once and does what it would have done
// anyway, so someone in a hurry is not held up. Everything is drawn here as
// SVG and moved by the "ic-" animations in site.css. Someone who has asked
// their device for less motion gets the cone and the words, standing still.
(function () {
  var FLAVOURS = ['#ff8fab', '#9be3c0', '#8a5a3c', '#fff1c9', '#8fa8ff', '#ffe066', '#b8d977', '#ffb37a'];
  var BALLOONS = ['#ff5e7e', '#ffd166', '#4db6ff', '#7bdc6b', '#c86bff', '#ff9a3c'];
  var MESSAGES = [
    'Sweet!', 'Scoop-er job!', 'Cool as ice cream!', 'You are on a roll!', 'Sundae best!',
    'Double scoop of smart!', 'Sprinkle-tastic!', 'Cherry on top!', 'That was a treat!',
    'Nicely done!', 'Level done!', 'Way to go!', 'So cool!', 'Extra sprinkles for you!'
  ];
  var BEST_MESSAGES = ['A new best! Sweet!', 'Your fastest scoop yet!', 'A new best: extra sprinkles!', 'New record! Cherry on top!'];
  var SCENES = ['drop', 'sides', 'bounce', 'truck', 'truckstop', 'party'];
  var LENGTH_MS = 5200;
  // The scenes that always end in fireworks, and when (ms in): as the cherry lands, as the last scoop pops, as the
  // sundaes arrive. The others have them now and then, from the start; a best time always has them.
  var FIREWORKS_AT = { drop: 2300, bounce: 2500, truckstop: 2500, party: 1500 };

  var count = 0;          // for ids inside the SVGs, which must not repeat on a page
  var ending = null;      // ends the party now showing, if there is one
  var lastScene = '';

  function pick(list) { return list[Math.floor(Math.random() * list.length)]; }
  function some(list, n) {
    var left = list.slice(), out = [];
    while (out.length < n && left.length) { out.push(left.splice(Math.floor(Math.random() * left.length), 1)[0]); }
    return out;
  }

  // ---- the drawings ---------------------------------------------------------

  function coneSvg() {
    var id = 'ic-waffle-' + (++count);
    return '<svg class="ic-cone" viewBox="0 0 120 170" width="120" height="170" aria-hidden="true">'
      + '<defs><pattern id="' + id + '" width="14" height="14" patternUnits="userSpaceOnUse" patternTransform="rotate(35)">'
      + '<rect width="14" height="14" fill="#e9b872"/><path d="M0 0H14M0 0V14" stroke="#c98f45" stroke-width="2.5"/></pattern></defs>'
      + '<path d="M8 8 L112 8 L60 166 Z" fill="url(#' + id + ')" stroke="#b97f3a" stroke-width="3" stroke-linejoin="round"/>'
      + '<rect x="2" y="1" width="116" height="16" rx="8" fill="#f0c98a" stroke="#b97f3a" stroke-width="3"/></svg>';
  }

  function scoopSvg(colour) {
    return '<svg viewBox="0 0 130 100" width="130" height="100" aria-hidden="true">'
      + '<path d="M12 64 A53 53 0 0 1 118 64 Q124 66 122 76 Q118 88 106 82 Q98 96 84 86 Q74 98 62 86 Q50 98 40 86 Q28 96 22 82 Q8 88 6 76 Q4 66 12 64 Z"'
      + ' fill="' + colour + '" stroke="rgba(0,0,0,.18)" stroke-width="2.5"/>'
      + '<ellipse cx="44" cy="34" rx="15" ry="8" fill="#fff" opacity=".45" transform="rotate(-30 44 34)"/></svg>';
  }

  function cherrySvg() {
    return '<svg viewBox="0 0 40 56" width="40" height="56" aria-hidden="true">'
      + '<path d="M20 30 Q22 12 34 4" fill="none" stroke="#3d7a2a" stroke-width="3" stroke-linecap="round"/>'
      + '<circle cx="19" cy="40" r="14" fill="#e3263f" stroke="rgba(0,0,0,.2)" stroke-width="2"/>'
      + '<ellipse cx="14" cy="35" rx="4" ry="2.5" fill="#fff" opacity=".6" transform="rotate(-30 14 35)"/></svg>';
  }

  function balloonSvg(colour) {
    return '<svg viewBox="0 0 60 140" width="60" height="140" aria-hidden="true">'
      + '<path d="M30 73 q-8 16 0 32 q8 16 0 32" fill="none" stroke="#8a8a8a" stroke-width="1.5"/>'
      + '<ellipse cx="30" cy="36" rx="26" ry="32" fill="' + colour + '" stroke="rgba(0,0,0,.15)" stroke-width="2"/>'
      + '<path d="M25 67 L35 67 L30 74 Z" fill="' + colour + '"/>'
      + '<ellipse cx="20" cy="24" rx="6" ry="10" fill="#fff" opacity=".4" transform="rotate(-20 20 24)"/></svg>';
  }

  // The truck drives to the right, so its cab is on the right and its balloons are tied on at the back.
  function truckSvg() {
    var roof = some(FLAVOURS, 3), tied = some(BALLOONS, 3), awning = '';
    for (var i = 0; i < 6; i++) {
      awning += '<path d="M' + (64 + i * 20) + ' 84 h20 v10 a10 10 0 0 1 -20 0 z" fill="' + (i % 2 ? '#fff' : '#ff8fab') + '" stroke="rgba(0,0,0,.15)" stroke-width="1.5"/>';
    }
    var wheel = function (x) {
      return '<g class="ic-wheel" transform="translate(' + x + ' 184)"><g class="ic-wheel-turn">'
        + '<circle r="25" fill="#2b2b33"/><circle r="12" fill="#d9dce3"/>'
        + '<path d="M0 -12V12M-12 0H12M-8.5 -8.5L8.5 8.5M-8.5 8.5L8.5 -8.5" stroke="#8d93a1" stroke-width="2.5"/></g></g>';
    };
    return '<svg viewBox="0 -70 350 290" width="350" height="290" aria-hidden="true">'
      // balloons tied to the back
      + '<g class="ic-tied">'
      + '<path d="M36 96 L8 -10 M36 96 L40 -34 M36 96 L74 -6" fill="none" stroke="#8a8a8a" stroke-width="1.5"/>'
      + '<ellipse cx="6" cy="-32" rx="19" ry="23" fill="' + tied[0] + '"/><ellipse cx="40" cy="-52" rx="19" ry="23" fill="' + tied[1] + '"/>'
      + '<ellipse cx="78" cy="-28" rx="19" ry="23" fill="' + tied[2] + '"/></g>'
      // the body, and the cab at the front
      + '<rect x="30" y="80" width="232" height="100" rx="14" fill="#fff6e5" stroke="#17372b" stroke-width="3"/>'
      + '<path d="M260 100 h38 q22 0 28 24 l8 26 v30 h-74 z" fill="#fff6e5" stroke="#17372b" stroke-width="3" stroke-linejoin="round"/>'
      + '<path d="M270 110 h28 q13 0 17 15 l4 15 h-49 z" fill="#bfe6ff" stroke="#17372b" stroke-width="2"/>'
      + '<rect x="31.5" y="146" width="229" height="24" fill="#ff8fab"/>'
      + '<text x="146" y="164" text-anchor="middle" font-family="DM Sans, system-ui, sans-serif" font-weight="700" font-size="17" fill="#fff" letter-spacing="2">ICE CREAM</text>'
      + '<circle cx="330" cy="156" r="6" fill="#ffd166" stroke="#17372b" stroke-width="2"/>'
      // the window, with someone smiling in it
      + '<rect x="66" y="96" width="116" height="42" rx="6" fill="#bfe6ff" stroke="#17372b" stroke-width="2"/>'
      + '<circle cx="124" cy="124" r="14" fill="#ffd9a8"/><path d="M110 118 a14 12 0 0 1 28 0 z" fill="#fff" stroke="#17372b" stroke-width="1.5"/>'
      + '<circle cx="119" cy="124" r="1.8" fill="#17372b"/><circle cx="129" cy="124" r="1.8" fill="#17372b"/>'
      + '<path d="M118 129 q6 6 12 0" fill="none" stroke="#17372b" stroke-width="1.8" stroke-linecap="round"/>'
      + awning
      // the cone on the roof, and its three scoops
      + '<path d="M136 46 L176 46 L156 82 Z" fill="#e9b872" stroke="#b97f3a" stroke-width="2.5" stroke-linejoin="round"/>'
      + '<circle class="ic-roof-scoop" cx="156" cy="34" r="22" fill="' + roof[0] + '" stroke="rgba(0,0,0,.18)" stroke-width="2"/>'
      + '<circle class="ic-roof-scoop" cx="156" cy="6" r="18" fill="' + roof[1] + '" stroke="rgba(0,0,0,.18)" stroke-width="2"/>'
      + '<circle class="ic-roof-scoop" cx="156" cy="-17" r="14" fill="' + roof[2] + '" stroke="rgba(0,0,0,.18)" stroke-width="2"/>'
      + '<circle class="ic-roof-scoop" cx="156" cy="-35" r="6" fill="#e3263f"/>'
      + wheel(92) + wheel(268) + '</svg>';
  }

  function sundaeSvg() {
    var c = some(FLAVOURS, 3);
    return '<svg viewBox="0 0 90 150" width="90" height="150" aria-hidden="true">'
      + '<rect x="58" y="4" width="9" height="52" rx="3" fill="#e9b872" stroke="#b97f3a" stroke-width="1.5" transform="rotate(24 62 30)"/>'
      + '<path d="M45 22 Q47 8 56 3" fill="none" stroke="#3d7a2a" stroke-width="2.5" stroke-linecap="round"/><circle cx="44" cy="24" r="9" fill="#e3263f"/>'
      + '<circle cx="45" cy="46" r="21" fill="' + c[0] + '" stroke="rgba(0,0,0,.18)" stroke-width="2"/>'
      + '<circle cx="29" cy="64" r="20" fill="' + c[1] + '" stroke="rgba(0,0,0,.18)" stroke-width="2"/>'
      + '<circle cx="61" cy="64" r="20" fill="' + c[2] + '" stroke="rgba(0,0,0,.18)" stroke-width="2"/>'
      + '<path d="M10 70 h70 q0 36 -28 40 v22 h16 q4 0 4 5 v3 h-54 v-3 q0 -5 4 -5 h16 v-22 q-28 -4 -28 -40 z" fill="#dff3ff" fill-opacity=".88" stroke="#7fb6d6" stroke-width="2.5" stroke-linejoin="round"/>'
      + '<path d="M20 78 q2 20 14 26" fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round" opacity=".8"/></svg>';
  }

  function tableSvg() {
    var stripes = '', scallops = '';
    for (var i = 0; i < 13; i++) {
      if (i % 2) { stripes += '<rect x="' + (i * 40) + '" y="34" width="40" height="130" fill="#fff" opacity=".55"/>'; }
      scallops += '<circle cx="' + (20 + i * 40) + '" cy="36" r="20" fill="' + (i % 2 ? '#ffd166' : '#9be3c0') + '" stroke="rgba(0,0,0,.12)" stroke-width="2"/>';
    }
    return '<svg viewBox="0 0 520 160" width="520" height="160" aria-hidden="true">'
      + '<rect x="0" y="30" width="520" height="134" fill="#ff8fab"/>' + stripes + scallops
      + '<rect x="-6" y="14" width="532" height="22" rx="11" fill="#fff6e5" stroke="#17372b" stroke-width="3"/></svg>';
  }

  function buntingSvg() {
    var flags = '';
    for (var i = 0; i < 11; i++) {
      var x = 20 + i * 96, y = 46 - Math.pow((i - 5) / 5, 2) * 30;      // strung in a shallow curve
      flags += '<path d="M' + x + ' ' + y.toFixed(0) + ' h64 l-32 62 z" fill="' + BALLOONS[i % BALLOONS.length] + '" stroke="rgba(0,0,0,.15)" stroke-width="2" stroke-linejoin="round"/>';
    }
    return '<svg viewBox="0 0 1100 130" preserveAspectRatio="none" aria-hidden="true">'
      + '<path d="M0 12 Q550 80 1100 12" fill="none" stroke="#8a8a8a" stroke-width="3"/>' + flags + '</svg>';
  }

  // ---- putting a scene together -----------------------------------------------

  function el(className, html, style) {
    var node = document.createElement('div');
    node.className = className;
    if (html) { node.innerHTML = html; }
    if (style) { node.setAttribute('style', style); }
    return node;
  }

  // A cone with n scoops and a cherry, each placed where it ends up; `how` says how scoop i gets there.
  function tower(n, how) {
    var box = el('ic-tower');
    var inner = el('ic-tower-inner');
    box.appendChild(inner);
    inner.appendChild(el('ic-piece ic-cone-piece', coneSvg(), 'bottom:0'));
    var flavours = some(FLAVOURS, n);
    for (var i = 0; i < n; i++) {
      var arrive = how(i);
      inner.appendChild(el('ic-piece ' + arrive.cls, scoopSvg(flavours[i]), 'bottom:' + (128 + 56 * i) + 'px;animation-delay:' + arrive.delay + 'ms'));
    }
    var cherry = how(n);
    inner.appendChild(el('ic-piece ic-cherry ' + cherry.cls, cherrySvg(), 'bottom:' + (128 + 56 * n + 26) + 'px;animation-delay:' + cherry.delay + 'ms'));
    return box;
  }

  function balloons(layer, howMany) {
    for (var i = 0; i < howMany; i++) {
      var size = 0.7 + Math.random() * 0.6;
      layer.appendChild(el('ic-balloon', '<div class="ic-balloon-sway" style="animation-delay:-' + Math.round(Math.random() * 1500) + 'ms">' + balloonSvg(pick(BALLOONS)) + '</div>',
        'left:' + Math.round(4 + Math.random() * 88) + '%;animation-delay:' + Math.round(Math.random() * 1800) + 'ms;animation-duration:' + Math.round(3200 + Math.random() * 1600)
        + 'ms;--ic-size:' + size.toFixed(2)));
    }
  }

  var build = {
    drop: function (layer) {
      layer.appendChild(tower(3, function (i) { return { cls: 'ic-drop', delay: 250 + i * 620 }; }));
    },
    sides: function (layer) {
      var t = tower(4, function (i) { return { cls: i === 4 ? 'ic-drop' : (i % 2 ? 'ic-from-right' : 'ic-from-left'), delay: 200 + i * 520 }; });
      t.firstChild.className += ' ic-wobble';
      layer.appendChild(t);
    },
    bounce: function (layer) {
      layer.appendChild(tower(1, function (i) { return i === 0 ? { cls: 'ic-bounce', delay: 100 } : { cls: 'ic-drop', delay: 1900 }; }));
    },
    truck: function (layer) {
      layer.appendChild(el('ic-truck ic-drive', '<div class="ic-bob">' + truckSvg() + '</div>'));
    },
    truckstop: function (layer) {
      layer.appendChild(el('ic-truck ic-pull-up', '<div class="ic-bob">' + truckSvg() + '</div>'));
    },
    party: function (layer) {
      layer.appendChild(el('ic-bunting', buntingSvg()));
      for (var i = 0; i < 40; i++) {
        layer.appendChild(el('ic-confetti', '', 'left:' + Math.round(Math.random() * 100) + '%;background:' + pick(BALLOONS)
          + ';animation-delay:' + Math.round(Math.random() * 2600) + 'ms,' + Math.round(Math.random() * -900) + 'ms;animation-duration:' + Math.round(2200 + Math.random() * 1600) + 'ms,'
          + Math.round(500 + Math.random() * 700) + 'ms'));
      }
      var scene = el('ic-feast');
      scene.appendChild(el('ic-guest ic-guest-left', '<span>🐉</span>'));
      scene.appendChild(el('ic-guest ic-guest-right', '<span>🦄</span>'));
      [70, 215, 360].forEach(function (left, n) {
        scene.appendChild(el('ic-sundae', sundaeSvg(), 'left:' + left + 'px;animation-delay:' + (800 + n * 380) + 'ms'));
      });
      scene.appendChild(el('ic-table', tableSvg()));
      layer.appendChild(scene);
    }
  };

  /**
   * Throw the party. options.best: the round was a best time or won a trophy (fireworks for sure, and other words);
   * options.scene: one of SCENES, to see a particular one (otherwise one at random, never the same twice running).
   */
  window.levelParty = function (options) {
    options = options || {};
    if (ending) { ending(); }
    var still = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var scene = SCENES.indexOf(options.scene) >= 0 ? options.scene : pick(SCENES.filter(function (s) { return s !== lastScene; }));
    lastScene = scene;

    var layer = el('ic-party' + (still ? ' ic-still' : ''));
    layer.setAttribute('aria-hidden', 'true');
    // Scenes are drawn for a window about 760 px tall and 420 px wide; smaller ones get them smaller.
    layer.style.setProperty('--ic-scale', Math.min(1, window.innerHeight / 760, window.innerWidth / 420).toFixed(2));
    var truck = scene === 'truck' || scene === 'truckstop' || scene === 'party';      // the scenes that always have balloons
    if (still) {
      layer.appendChild(tower(3, function () { return { cls: '', delay: 0 }; }));
    } else {
      if (truck || Math.random() < 0.6) { balloons(layer, truck ? 9 : 7); }
      build[scene](layer);
    }
    layer.appendChild(el('ic-message', '<span></span>')).firstChild.textContent = pick(options.best ? BEST_MESSAGES : MESSAGES);
    document.body.appendChild(layer);
    var timers = [];
    if (!still && typeof celebrate === 'function') {
      if (FIREWORKS_AT[scene] !== undefined) {
        timers.push(setTimeout(celebrate, FIREWORKS_AT[scene]));
        if (options.best) { celebrate(); }                      // a best time: from the start as well
      } else if (options.best || Math.random() < 0.4) {
        celebrate();
      }
    }
    function gone() {
      timers.forEach(clearTimeout);
      document.removeEventListener('pointerdown', gone, true);
      document.removeEventListener('keydown', gone, true);
      layer.remove();
      Array.prototype.forEach.call(document.querySelectorAll('canvas.fireworks'), function (c) { c.remove(); });
      if (ending === gone) { ending = null; }
    }
    ending = gone;
    // A click or a key ends it and still does what it was for: the listeners only watch.
    document.addEventListener('pointerdown', gone, true);
    document.addEventListener('keydown', gone, true);
    var length = still ? 2600 : LENGTH_MS;
    timers.push(setTimeout(function () { layer.classList.add('ic-out'); }, length - 450));
    timers.push(setTimeout(function () {
      // Left to itself it goes quietly: the fireworks still in the air finish on their own.
      timers.forEach(clearTimeout);
      document.removeEventListener('pointerdown', gone, true);
      document.removeEventListener('keydown', gone, true);
      layer.remove();
      if (ending === gone) { ending = null; }
    }, length));
    return scene;
  };
  window.levelParty.scenes = SCENES;
})();
