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
//   tall       the impossible tower: ten scoops, leaning further and further, then straight again
//   juggle     the unicorn juggles three scoops and tosses them onto the cone the dragon is holding
//   catch      a scoop falls and the cone dashes in to catch it at the last moment
//   sprinkles  chocolate sauce pours over a scoop, then sprinkles rain down and stick
//   melt       a scoop melts and drips until a snowflake swoops past and freezes it bigger than before
//   parade     the truck leads a parade: an ice cream cart and two smaller and smaller trucks
//   balloon    a hot-air balloon that is a scoop over a cone floats up and away, shedding sprinkles
//   rocket     a cone shakes, lifts off scoop first and is gone
//   train      a little train crosses, a scoop of another flavour on every car
//   dragon     the dragon cheers with fire and melts the cone; the unicorn brings another
//   penguins   penguins slide past on their bellies, each balancing a cone
//   lick       the dragon takes one lick and the scoop spins like a top
//   sundae     a big sundae is built: scoops into the glass, wafers, cream and a cherry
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
  var SCENES = ['drop', 'sides', 'bounce', 'truck', 'truckstop', 'party', 'tall', 'juggle', 'catch', 'sprinkles', 'melt', 'parade', 'balloon', 'rocket', 'train', 'dragon', 'penguins', 'lick', 'sundae'];
  // The scenes that always have balloons going up as well.
  var WITH_BALLOONS = ['truck', 'truckstop', 'party', 'parade', 'train', 'penguins'];
  var LENGTH_MS = 5200;
  // The scenes that always end in fireworks, and when (ms in): as the cherry lands, as the last scoop pops, as the
  // sundaes arrive. The others have them now and then, from the start; a best time always has them.
  var FIREWORKS_AT = { drop: 2300, bounce: 2500, truckstop: 2500, party: 1500, tall: 2700, juggle: 3600, 'catch': 1700, sprinkles: 2800, melt: 2500, rocket: 2300, dragon: 3400, lick: 3300, sundae: 3100 };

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

  function sauceSvg() {
    return '<svg viewBox="0 0 130 100" width="130" height="100" aria-hidden="true">'
      + '<path d="M22 44 A53 53 0 0 1 108 44 Q112 60 104 58 Q98 50 92 62 Q86 80 80 60 Q74 48 66 64 Q60 86 54 62 Q48 50 40 60 Q34 72 28 56 Q22 50 22 44 Z" fill="#6b3f22"/>'
      + '<path d="M40 22 Q56 10 76 14" fill="none" stroke="#fff" stroke-width="4" stroke-linecap="round" opacity=".35"/></svg>';
  }

  function flameSvg() {
    return '<svg viewBox="0 0 60 80" width="60" height="80" aria-hidden="true">'
      + '<path d="M30 80 Q4 50 14 26 Q20 38 24 30 Q24 12 34 0 Q36 18 46 28 Q58 46 30 80 Z" fill="#ff9a3c"/>'
      + '<path d="M30 72 Q16 52 24 38 Q28 44 31 36 Q34 44 38 46 Q44 58 30 72 Z" fill="#ffe066"/></svg>';
  }

  function wheelSvg(x, y, r) {
    return '<g transform="translate(' + x + ' ' + y + ')"><g class="ic-wheel-turn"><circle r="' + r + '" fill="#2b2b33"/><circle r="' + (r * 0.48).toFixed(1) + '" fill="#d9dce3"/>'
      + '<path d="M0 -' + (r * 0.48).toFixed(1) + 'V' + (r * 0.48).toFixed(1) + 'M-' + (r * 0.48).toFixed(1) + ' 0H' + (r * 0.48).toFixed(1) + '" stroke="#8d93a1" stroke-width="2.5"/></g></g>';
  }

  // A cart under a striped umbrella, pushed along.
  function cartSvg() {
    return '<svg viewBox="0 0 170 200" width="170" height="200" aria-hidden="true">'
      + '<path d="M80 60 V122" stroke="#17372b" stroke-width="4"/>'
      + '<path d="M8 64 Q80 -22 152 64 Z" fill="#ff8fab" stroke="#17372b" stroke-width="3" stroke-linejoin="round"/>'
      + '<path d="M44 64 Q62 4 80 2 Q98 4 116 64 Z" fill="#fff"/><path d="M8 64 Q80 -22 152 64 Z" fill="none" stroke="#17372b" stroke-width="3" stroke-linejoin="round"/>'
      + '<rect x="22" y="118" width="116" height="52" rx="9" fill="#fff6e5" stroke="#17372b" stroke-width="3"/>'
      + '<rect x="23.5" y="140" width="113" height="14" fill="#9be3c0"/>'
      + '<path d="M70 126 h20 l-10 20 z" fill="#e9b872"/><circle cx="80" cy="124" r="9" fill="#ff8fab"/>'
      + '<path d="M138 128 L162 104" stroke="#17372b" stroke-width="5" stroke-linecap="round"/>'
      + wheelSvg(50, 178, 19) + wheelSvg(110, 178, 19) + '</svg>';
  }

  // The engine faces right: cab at the back, chimney at the front, puffing.
  function engineSvg() {
    return '<svg viewBox="0 -40 210 210" width="210" height="210" aria-hidden="true">'
      + '<circle class="ic-puff" cx="150" cy="18" r="12" fill="#fff" stroke="rgba(0,0,0,.15)" stroke-width="2"/>'
      + '<circle class="ic-puff" cx="150" cy="18" r="9" fill="#fff" stroke="rgba(0,0,0,.15)" stroke-width="2" style="animation-delay:-.45s"/>'
      + '<rect x="138" y="36" width="24" height="38" rx="3" fill="#17372b"/><rect x="132" y="30" width="36" height="10" rx="4" fill="#17372b"/>'
      + '<rect x="70" y="70" width="118" height="62" rx="22" fill="#ff8fab" stroke="#17372b" stroke-width="3"/>'
      + '<rect x="18" y="36" width="66" height="96" rx="9" fill="#8fa8ff" stroke="#17372b" stroke-width="3"/>'
      + '<rect x="30" y="48" width="42" height="34" rx="5" fill="#bfe6ff" stroke="#17372b" stroke-width="2"/>'
      + '<path d="M188 110 l18 24 h-24 z" fill="#ffd166" stroke="#17372b" stroke-width="2.5" stroke-linejoin="round"/>'
      + '<circle cx="196" cy="88" r="6" fill="#ffd166" stroke="#17372b" stroke-width="2"/>'
      + wheelSvg(48, 142, 24) + wheelSvg(108, 146, 20) + wheelSvg(158, 146, 20) + '</svg>';
  }

  function trainCarSvg(colour) {
    return '<svg viewBox="0 0 130 170" width="130" height="170" aria-hidden="true">'
      + '<circle cx="65" cy="62" r="38" fill="' + colour + '" stroke="rgba(0,0,0,.18)" stroke-width="2.5"/>'
      + '<ellipse cx="52" cy="46" rx="11" ry="6" fill="#fff" opacity=".45" transform="rotate(-30 52 46)"/>'
      + '<path d="M130 118 h14" stroke="#17372b" stroke-width="4"/>'
      + '<path d="M10 90 h110 l-8 44 h-94 z" fill="#fff6e5" stroke="#17372b" stroke-width="3" stroke-linejoin="round"/>'
      + '<path d="M14 104 h102" stroke="#ff8fab" stroke-width="7"/>'
      + wheelSvg(38, 146, 17) + wheelSvg(92, 146, 17) + '</svg>';
  }

  // A hot-air balloon: a scoop for the balloon, a cone for the basket.
  function airBalloonSvg(colour) {
    var id = 'ic-waffle-' + (++count);
    return '<svg viewBox="0 0 220 340" width="220" height="340" aria-hidden="true">'
      + '<defs><pattern id="' + id + '" width="10" height="10" patternUnits="userSpaceOnUse" patternTransform="rotate(35)">'
      + '<rect width="10" height="10" fill="#e9b872"/><path d="M0 0H10M0 0V10" stroke="#c98f45" stroke-width="2"/></pattern></defs>'
      + '<path d="M58 150 L86 252 M162 150 L134 252 M110 156 V252" stroke="#8a8a8a" stroke-width="2"/>'
      + '<g transform="translate(6 2) scale(1.6)"><path d="M12 64 A53 53 0 0 1 118 64 Q124 66 122 76 Q118 88 106 82 Q98 96 84 86 Q74 98 62 86 Q50 98 40 86 Q28 96 22 82 Q8 88 6 76 Q4 66 12 64 Z"'
      + ' fill="' + colour + '" stroke="rgba(0,0,0,.18)" stroke-width="1.8"/><ellipse cx="44" cy="34" rx="15" ry="8" fill="#fff" opacity=".45" transform="rotate(-30 44 34)"/></g>'
      + '<path d="M78 254 h64 l-32 82 z" fill="url(#' + id + ')" stroke="#b97f3a" stroke-width="3" stroke-linejoin="round"/>'
      + '<rect x="72" y="246" width="76" height="14" rx="7" fill="#f0c98a" stroke="#b97f3a" stroke-width="3"/></svg>';
  }

  function glassSvg() {
    return '<svg viewBox="0 0 260 300" width="260" height="300" aria-hidden="true">'
      + '<path d="M20 110 h220 q0 100 -84 112 v48 h44 q10 0 10 12 v8 h-160 v-8 q0 -12 10 -12 h44 v-48 q-84 -12 -84 -112 z" fill="#dff3ff" fill-opacity=".8" stroke="#7fb6d6" stroke-width="4" stroke-linejoin="round"/>'
      + '<path d="M44 128 q6 54 40 72" fill="none" stroke="#fff" stroke-width="7" stroke-linecap="round" opacity=".8"/></svg>';
  }

  function creamSvg() {
    return '<svg viewBox="0 0 110 80" width="110" height="80" aria-hidden="true">'
      + '<path d="M8 70 q-10 -22 14 -26 q-6 -20 18 -22 q4 -20 22 -20 q14 0 16 18 q22 0 18 22 q22 6 12 28 z" fill="#fffdf5" stroke="rgba(0,0,0,.18)" stroke-width="2.5" stroke-linejoin="round"/></svg>';
  }

  function waferSvg() {
    return '<svg viewBox="0 0 26 120" width="26" height="120" aria-hidden="true"><rect x="2" y="2" width="22" height="116" rx="6" fill="#e9b872" stroke="#b97f3a" stroke-width="3"/>'
      + '<path d="M2 24 h22 M2 46 h22 M2 68 h22 M2 90 h22" stroke="#c98f45" stroke-width="2.5"/></svg>';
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
      inner.appendChild(el('ic-piece ' + arrive.cls, scoopSvg(flavours[i % flavours.length]), 'bottom:' + (128 + 56 * i) + 'px;animation-delay:' + arrive.delay + 'ms'));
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
    },
    tall: function (layer) {
      var t = tower(10, function (i) { return { cls: 'ic-drop', delay: 150 + i * 210 }; });
      t.className += ' ic-tall';
      t.firstChild.className += ' ic-lean';
      layer.appendChild(t);
    },
    juggle: function (layer) {
      var t = tower(3, function (i) { return i < 3 ? { cls: 'ic-juggle', delay: i * 430 } : { cls: 'ic-drop', delay: 3700 }; });
      t.appendChild(el('ic-char ic-hopper', '<span>🦄</span>', 'left:-345px;bottom:70px'));
      t.appendChild(el('ic-char', '<span>🐉</span>', 'left:118px;bottom:0'));
      layer.appendChild(t);
    },
    'catch': function (layer) {
      var t = tower(1, function (i) { return i === 0 ? { cls: 'ic-drop ic-slow', delay: 150 } : { cls: 'ic-drop', delay: 2100 }; });
      t.querySelector('.ic-cone-piece').className += ' ic-dash';
      layer.appendChild(t);
    },
    sprinkles: function (layer) {
      var t = tower(1, function (i) { return i === 0 ? { cls: 'ic-with-cone', delay: 0 } : { cls: 'ic-drop', delay: 2700 }; });
      var inner = t.firstChild;
      inner.insertBefore(el('ic-piece ic-sauce', sauceSvg(), 'bottom:128px'), inner.lastChild);
      for (var i = 0; i < 28; i++) {
        var angle = (18 + Math.random() * 144) * Math.PI / 180, far = 14 + Math.random() * 34;
        inner.insertBefore(el('ic-sprinkle', '', 'left:' + Math.round(62 + far * Math.cos(angle)) + 'px;bottom:' + Math.round(166 + far * Math.sin(angle)) + 'px;background:'
          + pick(BALLOONS) + ';rotate:' + Math.round(Math.random() * 180) + 'deg;animation-delay:' + Math.round(1400 + Math.random() * 1100) + 'ms'), inner.lastChild);
      }
      layer.appendChild(t);
    },
    melt: function (layer) {
      var t = tower(1, function (i) { return i === 0 ? { cls: 'ic-with-cone ic-melting', delay: 0 } : { cls: 'ic-drop', delay: 3300 }; });
      for (var i = 0; i < 7; i++) {
        t.firstChild.appendChild(el('ic-drip', '', 'left:' + Math.round(18 + Math.random() * 88) + 'px;animation-delay:' + Math.round(450 + Math.random() * 1300) + 'ms'));
      }
      [[-40, 250], [128, 262], [40, 300]].forEach(function (at, n) {
        t.firstChild.appendChild(el('ic-sparkle', '✨', 'left:' + at[0] + 'px;bottom:' + at[1] + 'px;animation-delay:' + (2450 + n * 160) + 'ms'));
      });
      layer.appendChild(t);
      layer.appendChild(el('ic-snow', '❄️'));
    },
    parade: function (layer) {
      var row = el('ic-row');
      row.appendChild(el('ic-row-inner',
        '<div class="ic-mini ic-bob" style="width:90px;animation-delay:-.1s">' + truckSvg() + '</div>'
        + '<div class="ic-mini ic-bob" style="width:170px;animation-delay:-.2s">' + truckSvg() + '</div>'
        + '<div class="ic-bob" style="animation-delay:-.05s">' + cartSvg() + '</div>'
        + '<div class="ic-bob">' + truckSvg() + '</div>'));
      layer.appendChild(row);
    },
    balloon: function (layer) {
      for (var i = 0; i < 26; i++) {
        layer.appendChild(el('ic-confetti ic-small', '', 'left:' + Math.round(15 + Math.random() * 70) + '%;top:30vh;background:' + pick(BALLOONS)
          + ';animation-delay:' + Math.round(700 + Math.random() * 2600) + 'ms,' + Math.round(Math.random() * -900) + 'ms;animation-duration:' + Math.round(1800 + Math.random() * 1200) + 'ms,'
          + Math.round(500 + Math.random() * 700) + 'ms'));
      }
      layer.appendChild(el('ic-air', '<div class="ic-air-sway">' + airBalloonSvg(pick(FLAVOURS)) + '</div>'));
    },
    rocket: function (layer) {
      var t = tower(2, function () { return { cls: 'ic-with-cone', delay: 0 }; });
      t.className += ' ic-rocket';
      t.firstChild.className += ' ic-launch';
      t.firstChild.insertBefore(el('ic-flame', flameSvg()), t.firstChild.firstChild);
      layer.appendChild(t);
    },
    train: function (layer) {
      var cars = '';
      some(FLAVOURS, 5).forEach(function (colour, n) { cars += '<div class="ic-bob" style="animation-delay:-' + (n * 70) + 'ms">' + trainCarSvg(colour) + '</div>'; });
      var row = el('ic-row ic-train');
      row.appendChild(el('ic-row-inner', cars + '<div class="ic-bob">' + engineSvg() + '</div>'));
      layer.appendChild(row);
    },
    dragon: function (layer) {
      var t = tower(2, function () { return { cls: 'ic-with-cone', delay: 0 }; });
      t.firstChild.className += ' ic-burn';
      t.appendChild(el('ic-puddle', ''));
      t.appendChild(el('ic-char ic-flip ic-roar', '<span>🐉</span>', 'left:-330px;bottom:60px'));
      [800, 1000, 1200].forEach(function (delay) { t.appendChild(el('ic-fire', '🔥', 'animation-delay:' + delay + 'ms')); });
      var gift = el('ic-gift');
      gift.appendChild(tower(2, function () { return { cls: '', delay: 0 }; }));
      gift.appendChild(el('ic-char', '<span>🦄</span>', 'left:118px;bottom:40px'));
      t.appendChild(gift);
      layer.appendChild(t);
    },
    penguins: function (layer) {
      var birds = '';
      for (var i = 0; i < 5; i++) {
        birds += '<div class="ic-penguin" style="animation-delay:-' + (i * 110) + 'ms"><span class="ic-penguin-cone">🍦</span><span class="ic-penguin-bird">🐧</span></div>';
      }
      var row = el('ic-row ic-slide-past');
      row.appendChild(el('ic-row-inner', birds));
      layer.appendChild(row);
    },
    lick: function (layer) {
      var t = tower(1, function (i) { return i === 0 ? { cls: 'ic-with-cone ic-spinner', delay: 0 } : { cls: 'ic-drop', delay: 3200 }; });
      t.appendChild(el('ic-tongue', ''));
      t.appendChild(el('ic-char ic-flip ic-lean-in', '<span>🐉</span>', 'left:-300px;bottom:130px'));
      layer.appendChild(t);
    },
    sundae: function (layer) {
      var box = el('ic-bigsundae'), c = some(FLAVOURS, 3);
      var put = function (cls, html, left, bottom, delay) { box.appendChild(el('ic-piece ' + cls, html, 'left:' + left + 'px;bottom:' + bottom + 'px;animation-delay:' + delay + 'ms')); };
      put('ic-pop-up ic-wafer ic-wafer-left', waferSvg(), 52, 236, 1900);
      put('ic-pop-up ic-wafer ic-wafer-right', waferSvg(), 182, 236, 2050);
      put('ic-drop', scoopSvg(c[0]), 8, 168, 500);
      put('ic-drop', scoopSvg(c[1]), 122, 168, 950);
      put('ic-drop', scoopSvg(c[2]), 65, 226, 1400);
      put('ic-drop ic-cream', creamSvg(), 75, 300, 2300);
      put('ic-drop ic-cherry', cherrySvg(), 110, 356, 2800);
      put('ic-rise ic-glass', glassSvg(), 0, 0, 0);
      layer.appendChild(box);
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
    var truck = WITH_BALLOONS.indexOf(scene) >= 0;
    if (still) {
      layer.appendChild(tower(3, function () { return { cls: '', delay: 0 }; }));
    } else {
      if (truck || (scene !== 'balloon' && Math.random() < 0.5)) { balloons(layer, truck ? 9 : 7); }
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
