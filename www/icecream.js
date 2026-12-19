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
//   sundae     a big sundae is built: scoops into the glass, wafers, cream and a cherry
//   crack      a cone is thrown at the screen from behind it: the glass cracks, and the sprinkles fly off as fireworks
//   firebreath dragons fly by, and the big one breathes a flame with the words written in it
//   unicorn    a unicorn gallops across and the words appear behind it, over a rainbow
//   rainbows   rainbows grow out of every corner and edge
//   gingerbread gingerbread men and women run about between gingerbread houses
//   pinata     a piñata swings, is hit, and candy flies everywhere
//   zoo        zoo animals pop up, hopping, each with a thumbs up
//
// with a few words of congratulation on top, often balloons going up, and
// fireworks (celebrate(), in main.js) to finish most of them. Nothing here can be clicked: a click,
// a tap or a key anywhere ends it at once and does what it would have done
// anyway, so someone in a hurry is not held up. Control-Shift-2 is a secret that starts one, as often as it is pressed, once a level is over. Everything is drawn here as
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
  var SCENES = ['drop', 'sides', 'bounce', 'truck', 'truckstop', 'party', 'tall', 'juggle', 'catch', 'sprinkles', 'melt', 'parade', 'balloon', 'rocket', 'train', 'dragon', 'penguins', 'sundae',
    'crack', 'firebreath', 'unicorn', 'rainbows', 'gingerbread', 'pinata', 'zoo'];
  // The scenes that always have balloons going up as well.
  var WITH_BALLOONS = ['truck', 'truckstop', 'party', 'parade', 'train', 'penguins', 'gingerbread', 'zoo'];
  // The scenes that never have them: they need the window to themselves.
  var NO_BALLOONS = ['balloon', 'crack', 'firebreath', 'unicorn', 'pinata'];
  var LENGTH_MS = 5200;
  // The scenes that always end in fireworks, and when (ms in): as the cherry lands, as the last scoop pops, as the
  // sundaes arrive. The others have them now and then, from the start; a best time always has them.
  var FIREWORKS_AT = { drop: 2300, bounce: 2500, truckstop: 2500, party: 1500, tall: 2700, juggle: 3600, 'catch': 1700, sprinkles: 2800, melt: 2500, rocket: 2300, dragon: 3400, sundae: 3100,
    crack: 2450, unicorn: 3000, rainbows: 2800, pinata: 1550, zoo: 1900 };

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

  // A dragon drawn here (the emoji one differs from device to device and cannot flap): it faces right, and its
  // mouth is at about (282, 64) of its 300 by 200 box.
  function dragonSvg(colour, belly) {
    var dark = '#17372b', spikes = '';
    [[196, 84, -38], [208, 66, -30], [178, 100, -48], [150, 82, 0], [124, 82, 0], [100, 88, 12]].forEach(function (s) {
      spikes += '<path d="M-8 0 L0 -17 L8 0 Z" fill="#ffb37a" stroke="' + dark + '" stroke-width="2" stroke-linejoin="round" transform="translate(' + s[0] + ' ' + s[1] + ') rotate(' + s[2] + ')"/>';
    });
    return '<svg viewBox="0 0 300 200" width="300" height="200" aria-hidden="true">'
      + '<path d="M86 124 Q44 132 24 100" fill="none" stroke="' + dark + '" stroke-width="24" stroke-linecap="round"/>'
      + '<path d="M8 110 L16 76 L42 96 Z" fill="#ffb37a" stroke="' + dark + '" stroke-width="2.5" stroke-linejoin="round"/>'
      + '<path d="M86 124 Q44 132 24 100" fill="none" stroke="' + colour + '" stroke-width="18" stroke-linecap="round"/>'
      + '<path d="M182 108 Q208 86 218 62" fill="none" stroke="' + dark + '" stroke-width="38" stroke-linecap="round"/>'
      + spikes
      + '<ellipse cx="116" cy="152" rx="12" ry="17" fill="' + colour + '" stroke="' + dark + '" stroke-width="3"/>'
      + '<ellipse cx="166" cy="152" rx="12" ry="17" fill="' + colour + '" stroke="' + dark + '" stroke-width="3"/>'
      + '<ellipse cx="140" cy="120" rx="62" ry="38" fill="' + colour + '" stroke="' + dark + '" stroke-width="3"/>'
      + '<path d="M182 108 Q208 86 218 62" fill="none" stroke="' + colour + '" stroke-width="32" stroke-linecap="round"/>'
      + '<ellipse cx="146" cy="134" rx="42" ry="20" fill="' + belly + '"/>'
      + '<path d="M212 34 L204 12 L224 26 Z M232 30 L236 8 L246 28 Z" fill="#fff1c9" stroke="' + dark + '" stroke-width="2.5" stroke-linejoin="round"/>'
      + '<ellipse cx="232" cy="52" rx="34" ry="25" fill="' + colour + '" stroke="' + dark + '" stroke-width="3"/>'
      + '<ellipse cx="260" cy="60" rx="24" ry="16" fill="' + colour + '" stroke="' + dark + '" stroke-width="3"/>'
      + '<path d="M238 44 Q250 50 244 70" fill="none" stroke="' + colour + '" stroke-width="9"/>'
      + '<circle cx="273" cy="54" r="2.6" fill="' + dark + '"/>'
      + '<circle cx="230" cy="44" r="10" fill="#fff" stroke="' + dark + '" stroke-width="2.5"/><circle cx="233" cy="45" r="4.5" fill="' + dark + '"/><circle cx="235" cy="43" r="1.5" fill="#fff"/>'
      + '<path d="M246 68 Q262 78 280 66" fill="none" stroke="' + dark + '" stroke-width="3" stroke-linecap="round"/>'
      + '<path class="ic-wing" d="M138 104 Q118 26 58 8 Q78 38 66 58 Q92 52 96 76 Q118 72 138 104 Z" fill="#ffb37a" stroke="' + dark + '" stroke-width="3" stroke-linejoin="round"/></svg>';
  }

  // The flame the words are written in: its point is on the left, at the dragon's mouth. Stretched to its box.
  // A whole unicorn, facing right: rainbow tail and mane, golden horn, and four legs that each turn at the hip
  // (.ic-leg-back / .ic-leg-front in icecream.css), so it can gallop.
  function unicornSvg() {
    var dark = '#17372b', rainbow = ['#ff5e7e', '#ff9a3c', '#ffd166', '#7bdc6b', '#4db6ff', '#c86bff'];
    var leg = function (x, back, far) {
      return '<g transform="translate(' + x + ' 138)"><g class="ic-leg ' + (back ? 'ic-leg-back' : 'ic-leg-front') + (far ? ' ic-leg-far' : '') + '">'
        + '<path d="M-9 -6 L-8 66 Q-8 74 0 74 Q8 74 8 66 L9 -6 Z" fill="' + (far ? '#ddd6ee' : '#fff') + '" stroke="' + dark + '" stroke-width="3" stroke-linejoin="round"/>'
        + '<path d="M-9.5 60 L9.5 60 L9.5 68 Q9.5 76 0 76 Q-9.5 76 -9.5 68 Z" fill="' + (far ? '#a45bd6' : '#c86bff') + '" stroke="' + dark + '" stroke-width="3" stroke-linejoin="round"/>'
        + '</g></g>';
    };
    var tail = '<path d="M80 112 Q34 100 22 150" fill="none" stroke="' + dark + '" stroke-width="30" stroke-linecap="round"/>';
    [['#ff7eb6', 24], ['#c86bff', 15.5], ['#4db6ff', 7]].forEach(function (t) {
      tail += '<path d="M80 112 Q34 100 22 150" fill="none" stroke="' + t[0] + '" stroke-width="' + t[1] + '" stroke-linecap="round"/>';
    });
    var mane = '';
    [[176, 100, 12], [181, 84, 13], [188, 67, 13], [196, 50, 13], [206, 35, 13]].forEach(function (m, i) {
      mane += '<circle cx="' + m[0] + '" cy="' + m[1] + '" r="' + m[2] + '" fill="' + rainbow[(i + 1) % 6] + '" stroke="' + dark + '" stroke-width="3"/>';
    });
    return '<svg viewBox="0 -30 300 250" width="300" height="250" aria-hidden="true">'
      + tail
      + leg(112, true, true) + leg(170, false, true)
      + leg(96, true, false) + leg(186, false, false)
      + '<path d="M186 108 Q208 86 218 60" fill="none" stroke="' + dark + '" stroke-width="42" stroke-linecap="round"/>'
      + '<ellipse cx="140" cy="122" rx="66" ry="38" fill="#fff" stroke="' + dark + '" stroke-width="3"/>'
      + '<path d="M186 108 Q208 86 218 60" fill="none" stroke="#fff" stroke-width="36" stroke-linecap="round"/>'
      + '<path d="M96 146 Q140 164 186 144" fill="none" stroke="#ece6f7" stroke-width="7" stroke-linecap="round"/>'
      + mane
      + '<path d="M236 36 L258 -22 L252 38 Z" fill="#ffd166" stroke="' + dark + '" stroke-width="3" stroke-linejoin="round"/>'
      + '<path d="M243.5 17 L254 20 M249 2 L255.5 4" fill="none" stroke="#e59a1f" stroke-width="3" stroke-linecap="round"/>'
      + '<path d="M210 36 L206 8 L228 28 Z" fill="#fff" stroke="' + dark + '" stroke-width="3" stroke-linejoin="round"/>'
      + '<path d="M213 30 L211 17 L221 27 Z" fill="#ffc2e0"/>'
      + '<ellipse cx="232" cy="52" rx="32" ry="24" fill="#fff" stroke="' + dark + '" stroke-width="3"/>'
      + '<ellipse cx="258" cy="62" rx="22" ry="15" fill="#fff" stroke="' + dark + '" stroke-width="3"/>'
      + '<path d="M240 46 Q250 52 245 70" fill="none" stroke="#fff" stroke-width="9"/>'
      + '<circle cx="222" cy="30" r="11" fill="' + rainbow[0] + '" stroke="' + dark + '" stroke-width="3"/>'
      + '<circle cx="242" cy="64" r="6.5" fill="#ff9fc6" opacity=".7"/>'
      + '<circle cx="271" cy="58" r="2.4" fill="' + dark + '"/>'
      + '<circle cx="236" cy="47" r="6.5" fill="' + dark + '"/><circle cx="238" cy="45" r="2.2" fill="#fff"/>'
      + '<path d="M229 41 L225 37 M233 39 L231 34" fill="none" stroke="' + dark + '" stroke-width="2.2" stroke-linecap="round"/>'
      + '<path d="M252 71 Q263 78 275 68" fill="none" stroke="' + dark + '" stroke-width="3" stroke-linecap="round"/></svg>';
  }

  function fireSvg() {
    var shape = 'M0 60 Q40 20 110 14 Q130 -4 160 10 Q200 -8 240 8 Q290 -6 320 12 Q370 6 380 30 Q404 44 388 60 Q404 78 380 92 Q370 114 320 108 Q290 126 240 112 Q200 128 160 110 Q130 124 110 106 Q40 100 0 60 Z';
    return '<svg viewBox="-4 -10 412 140" preserveAspectRatio="none" aria-hidden="true">'
      + '<path d="' + shape + '" fill="#ff8a2a" stroke="#e3263f" stroke-width="4" vector-effect="non-scaling-stroke"/>'
      + '<path d="' + shape + '" fill="#ffe066" transform="translate(44 12) scale(.86 .8)"/></svg>';
  }

  // Cracks in the glass, from the middle of the window out past its corners: different every time.
  function crackSvg() {
    var rays = [], lines = '', rings = '', n = 11;
    for (var i = 0; i < n; i++) {
      var angle = (i + Math.random() * 0.7) * 2 * Math.PI / n, r = 0, points = [[0, 0]];
      while (r < 820) {
        r += 55 + Math.random() * 90;
        angle += (Math.random() - 0.5) * 0.3;
        points.push([Math.round(r * Math.cos(angle)), Math.round(r * Math.sin(angle))]);
      }
      rays.push(points);
      lines += '<path class="ic-crack-line" pathLength="1" d="M' + points.map(function (p) { return p[0] + ' ' + p[1]; }).join('L') + '"/>';
      if (points.length > 4) {                                      // a short crack branching off
        var from = points[2], off = angle + (Math.random() < 0.5 ? 0.7 : -0.7), far = 70 + Math.random() * 90;
        lines += '<path class="ic-crack-line" pathLength="1" d="M' + from[0] + ' ' + from[1] + 'L' + Math.round(from[0] + far * Math.cos(off)) + ' ' + Math.round(from[1] + far * Math.sin(off)) + '"/>';
      }
    }
    [1, 2, 3].forEach(function (k) {
      for (var i = 0; i < n; i++) {
        var a = rays[i][k], b = rays[(i + 1) % n][k];
        if (a && b && Math.random() < 0.75) { rings += '<path class="ic-crack-ring" d="M' + a[0] + ' ' + a[1] + 'L' + b[0] + ' ' + b[1] + '"/>'; }
      }
    });
    return '<svg viewBox="-500 -500 1000 1000" preserveAspectRatio="xMidYMid slice" aria-hidden="true">'
      + '<g fill="none" stroke="rgba(23,55,43,.45)" stroke-width="6" stroke-linejoin="round">' + lines + rings + '</g>'
      + '<g fill="none" stroke="#fff" stroke-width="2.5" stroke-linejoin="round">' + lines + rings + '</g></svg>';
  }

  function splatSvg(colour) {
    return '<svg viewBox="0 0 300 260" width="300" height="260" aria-hidden="true">'
      + '<path d="M150 20 Q180 -6 196 38 Q250 14 246 70 Q300 84 262 128 Q306 176 244 186 Q250 250 194 220 Q170 268 138 226 Q90 262 82 204 Q20 214 46 158 Q-10 128 44 96 Q22 36 84 50 Q104 2 150 20 Z"'
      + ' fill="' + colour + '" stroke="rgba(0,0,0,.18)" stroke-width="3"/>'
      + '<ellipse cx="104" cy="84" rx="26" ry="13" fill="#fff" opacity=".45" transform="rotate(-30 104 84)"/></svg>';
  }

  function rainbowSvg() {
    var arcs = '';
    ['#ff5e7e', '#ff9a3c', '#ffd166', '#7bdc6b', '#4db6ff', '#c86bff'].forEach(function (colour, i) {
      var r = 94 - i * 9;
      arcs += '<path class="ic-arc" pathLength="1" d="M' + (100 - r) + ' 104 A' + r + ' ' + r + ' 0 0 1 ' + (100 + r) + ' 104" fill="none" stroke="' + colour + '" stroke-width="9.6" style="animation-delay:inherit"/>';
    });
    return '<svg viewBox="0 0 200 104" aria-hidden="true">' + arcs + '</svg>';
  }

  function gingerHouseSvg() {
    var drops = '', dots = '', colours = BALLOONS;
    for (var i = 0; i < 7; i++) { drops += '<path d="M' + (24 + i * 23) + ' 212 a9 10 0 0 1 18 0 z" fill="' + colours[i % colours.length] + '" stroke="rgba(0,0,0,.2)" stroke-width="1.5"/>'; }
    [[58, 76], [78, 56], [100, 76], [122, 56], [142, 76], [100, 44]].forEach(function (at, i) {
      dots += '<circle cx="' + at[0] + '" cy="' + at[1] + '" r="6" fill="' + colours[(i + 2) % colours.length] + '" stroke="rgba(0,0,0,.2)" stroke-width="1.5"/>';
    });
    return '<svg viewBox="0 0 200 222" aria-hidden="true">'
      + '<rect x="132" y="22" width="24" height="46" fill="#a9652f" stroke="#7a4a22" stroke-width="3"/><rect x="128" y="16" width="32" height="10" rx="5" fill="#fff"/>'
      + '<rect x="30" y="100" width="140" height="112" fill="#c27a3e" stroke="#7a4a22" stroke-width="3"/>'
      + '<path d="M12 108 L100 18 L188 108 Z" fill="#a9652f" stroke="#7a4a22" stroke-width="3" stroke-linejoin="round"/>' + dots
      + '<path d="M16 104 L100 20 L184 104" fill="none" stroke="#fff" stroke-width="11" stroke-linecap="round" stroke-linejoin="round"/>'
      + '<path d="M22 110 q8 12 16 0 q8 12 16 0 M146 110 q8 12 16 0 q8 12 16 0" fill="none" stroke="#fff" stroke-width="5" stroke-linecap="round"/>'
      + '<rect x="84" y="146" width="32" height="66" rx="16" fill="#e3263f" stroke="#fff" stroke-width="4"/><circle cx="108" cy="182" r="3" fill="#ffd166"/>'
      + '<rect x="42" y="124" width="30" height="30" rx="5" fill="#ffe9a8" stroke="#fff" stroke-width="4"/><path d="M57 124 v30 M42 139 h30" stroke="#fff" stroke-width="3"/>'
      + '<rect x="128" y="124" width="30" height="30" rx="5" fill="#ffe9a8" stroke="#fff" stroke-width="4"/><path d="M143 124 v30 M128 139 h30" stroke="#fff" stroke-width="3"/>'
      + drops + '</svg>';
  }

  // A gingerbread man, or a gingerbread woman: a skirt of icing and a bow in place of the bow tie.
  function gingerSvg(woman) {
    var limbs = 'M50 50 V88 M38 58 L13 46 M62 58 L87 46 M43 88 L30 118 M57 88 L70 118';
    return '<svg viewBox="0 0 100 132" aria-hidden="true">'
      + '<path d="' + limbs + '" fill="none" stroke="#7a4a22" stroke-width="25" stroke-linecap="round" stroke-linejoin="round"/>'
      + '<circle cx="50" cy="26" r="22" fill="#7a4a22"/>'
      + '<path d="' + limbs + '" fill="none" stroke="#c27a3e" stroke-width="19" stroke-linecap="round" stroke-linejoin="round"/>'
      + '<path d="M50 54 V86" stroke="#c27a3e" stroke-width="30" stroke-linecap="round"/>'
      + '<circle cx="50" cy="26" r="19.5" fill="#c27a3e"/>'
      + '<path d="M15 38 l7 15 M85 38 l-7 15 M23 108 l15 6 M77 108 l-15 6" stroke="#fff" stroke-width="3.5" stroke-linecap="round"/>'
      + (woman
        ? '<path d="M36 66 H64 L78 96 q-7 7 -14 0 q-7 7 -14 0 q-7 7 -14 0 q-7 7 -14 0 Z" fill="#ff8fab" stroke="#fff" stroke-width="3" stroke-linejoin="round"/>'
          + '<path d="M50 7 l-15 -8 v16 z M50 7 l15 -8 v16 z" fill="#ff5e7e" stroke="#fff" stroke-width="2" stroke-linejoin="round"/><circle cx="50" cy="7" r="4" fill="#fff"/>'
        : '<circle cx="50" cy="66" r="4" fill="#e3263f"/><circle cx="50" cy="80" r="4" fill="#4db6ff"/>'
          + '<path d="M50 50 l-11 -6 v12 z M50 50 l11 -6 v12 z" fill="#e3263f" stroke="#fff" stroke-width="2" stroke-linejoin="round"/>')
      + '<circle cx="42" cy="22" r="3.2" fill="#17372b"/><circle cx="58" cy="22" r="3.2" fill="#17372b"/>'
      + '<circle cx="36" cy="31" r="3.5" fill="#ff8fab" opacity=".7"/><circle cx="64" cy="31" r="3.5" fill="#ff8fab" opacity=".7"/>'
      + '<path d="M41 31 q9 9 18 0" fill="none" stroke="#fff" stroke-width="3.2" stroke-linecap="round"/></svg>';
  }

  // A donkey piñata in stripes of paper, facing right.
  function pinataSvg() {
    var c = BALLOONS, out = '', n = 0;
    var block = function (x, y, w, h, rows) {
      var s = '';
      for (var i = 0; i < rows; i++) { s += '<rect x="' + x + '" y="' + (y + i * h / rows) + '" width="' + w + '" height="' + (h / rows) + '" fill="' + c[(n++) % c.length] + '"/>'; }
      return s + '<rect x="' + x + '" y="' + y + '" width="' + w + '" height="' + h + '" rx="5" fill="none" stroke="#17372b" stroke-width="3"/>';
    };
    out += block(44, 124, 18, 44, 3) + block(72, 124, 18, 44, 3) + block(112, 124, 18, 44, 3) + block(140, 124, 18, 44, 3);
    out += block(128, 40, 32, 46, 3) + block(36, 78, 130, 50, 4) + block(124, 22, 64, 32, 2);
    return '<svg viewBox="0 0 200 172" width="200" height="172" aria-hidden="true">'
      + '<path d="M132 24 L128 0 L146 20 Z M152 24 L158 0 L168 22 Z" fill="' + c[1] + '" stroke="#17372b" stroke-width="3" stroke-linejoin="round"/>'
      + '<path d="M38 84 Q14 92 16 120" fill="none" stroke="' + c[4] + '" stroke-width="8" stroke-linecap="round"/>'
      + out + '<circle cx="170" cy="34" r="4" fill="#17372b"/><path d="M172 46 q8 3 12 -3" fill="none" stroke="#17372b" stroke-width="2.5" stroke-linecap="round"/></svg>';
  }

  // The face of a zoo animal, smiling. Drawn here so that they all smile, which the emoji ones do not.
  var ANIMALS = {
    lion: { fur: '#f2b24a', light: '#ffe6b8', ears: 'round', mane: true },
    tiger: { fur: '#ff9a3c', light: '#fff1dc', ears: 'round', stripes: '#3b2a20' },
    zebra: { fur: '#ffffff', light: '#e9e9ee', ears: 'point', stripes: '#2b2b33' },
    giraffe: { fur: '#ffd166', light: '#fff1c9', ears: 'point', spots: true },
    panda: { fur: '#ffffff', light: '#ffffff', ears: 'round', earFill: '#2b2b33', patches: true },
    monkey: { fur: '#9a6238', light: '#f3d2a8', ears: 'side', mask: true },
    elephant: { fur: '#a9b4c6', light: '#c9d2e0', ears: 'big', trunk: true },
    hippo: { fur: '#b79ad6', light: '#d9c6ee', ears: 'round', wide: true },
    bear: { fur: '#a9703f', light: '#e8c9a0', ears: 'round' }
  };
  function animalSvg(kind) {
    var a = ANIMALS[kind], dark = '#17372b', out = '', line = ' stroke="' + dark + '" stroke-width="3"';
    var earFill = a.earFill || a.fur;
    if (a.mane) { out += '<circle cx="60" cy="64" r="50" fill="#c9792b"' + line + ' stroke-dasharray="14 5"/>'; }
    if (a.ears === 'round') { out += '<circle cx="27" cy="29" r="15" fill="' + earFill + '"' + line + '/><circle cx="93" cy="29" r="15" fill="' + earFill + '"' + line + '/>'; }
    if (a.ears === 'side') { out += '<circle cx="16" cy="62" r="14" fill="' + a.light + '"' + line + '/><circle cx="104" cy="62" r="14" fill="' + a.light + '"' + line + '/>'; }
    if (a.ears === 'big') { out += '<ellipse cx="17" cy="58" rx="19" ry="29" fill="' + a.fur + '"' + line + '/><ellipse cx="103" cy="58" rx="19" ry="29" fill="' + a.fur + '"' + line + '/>'; }
    if (a.ears === 'point') { out += '<path d="M30 40 L14 14 L44 26 Z M90 40 L106 14 L76 26 Z" fill="' + a.fur + '"' + line + ' stroke-linejoin="round"/>'; }
    if (a.spots) { out += '<path d="M48 26 V8 M72 26 V8"' + line + ' stroke-width="6" stroke-linecap="round"/><circle cx="48" cy="8" r="6" fill="#a9652f"' + line + '/><circle cx="72" cy="8" r="6" fill="#a9652f"' + line + '/>'; }
    out += '<circle cx="60" cy="64" r="41" fill="' + a.fur + '"' + line + '/>';
    if (a.stripes) { out += '<path d="M60 25 v13 M46 28 l3 11 M74 28 l-3 11 M21 58 h12 M22 71 h11 M99 58 h-12 M98 71 h-11" stroke="' + a.stripes + '" stroke-width="5" stroke-linecap="round"/>'; }
    if (a.spots) { out += '<circle cx="32" cy="50" r="6" fill="#c98f45"/><circle cx="88" cy="50" r="6" fill="#c98f45"/><circle cx="60" cy="32" r="6" fill="#c98f45"/><circle cx="27" cy="74" r="5" fill="#c98f45"/><circle cx="93" cy="74" r="5" fill="#c98f45"/>'; }
    if (a.mask) { out += '<path d="M60 36 Q44 26 34 44 Q24 64 34 84 Q46 102 60 102 Q74 102 86 84 Q96 64 86 44 Q76 26 60 36 Z" fill="' + a.light + '"/>'; }
    if (a.patches) { out += '<ellipse cx="43" cy="56" rx="11" ry="13" fill="#2b2b33" transform="rotate(20 43 56)"/><ellipse cx="77" cy="56" rx="11" ry="13" fill="#2b2b33" transform="rotate(-20 77 56)"/>'; }
    // the eyes, the cheeks
    out += '<circle cx="44" cy="56" r="5.5" fill="' + (a.patches ? '#fff' : dark) + '"/><circle cx="76" cy="56" r="5.5" fill="' + (a.patches ? '#fff' : dark) + '"/>'
      + '<circle cx="' + (a.patches ? 44 : 46) + '" cy="' + (a.patches ? 56 : 54) + '" r="' + (a.patches ? 3 : 1.8) + '" fill="' + (a.patches ? dark : '#fff') + '"/>'
      + '<circle cx="' + (a.patches ? 76 : 78) + '" cy="' + (a.patches ? 56 : 54) + '" r="' + (a.patches ? 3 : 1.8) + '" fill="' + (a.patches ? dark : '#fff') + '"/>'
      + '<circle cx="30" cy="72" r="6" fill="#ff8fab" opacity=".6"/><circle cx="90" cy="72" r="6" fill="#ff8fab" opacity=".6"/>';
    if (a.trunk) {
      out += '<path d="M40 82 Q50 96 62 90" fill="none"' + line + ' stroke-linecap="round"/>'
        + '<path d="M60 66 Q60 96 70 104 Q80 110 86 100" fill="none" stroke="' + dark + '" stroke-width="20" stroke-linecap="round"/>'
        + '<path d="M60 66 Q60 96 70 104 Q80 110 86 100" fill="none" stroke="' + a.fur + '" stroke-width="14" stroke-linecap="round"/>';
    } else if (a.wide) {
      out += '<ellipse cx="60" cy="86" rx="37" ry="22" fill="' + a.light + '"' + line + '/><circle cx="48" cy="76" r="3" fill="' + dark + '"/><circle cx="72" cy="76" r="3" fill="' + dark + '"/>'
        + '<path d="M38 88 Q60 108 82 88" fill="none"' + line + ' stroke-linecap="round"/>';
    } else {
      if (!a.mask) { out += '<ellipse cx="60" cy="82" rx="23" ry="17" fill="' + a.light + '"/>'; }
      out += '<ellipse cx="60" cy="73" rx="7" ry="4.5" fill="' + dark + '"/><path d="M60 77 v5 M43 80 Q60 100 77 80" fill="none"' + line + ' stroke-linecap="round"/>';
    }
    return '<svg viewBox="0 -4 120 124" aria-hidden="true">' + out + '</svg>';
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
    },
    crack: function (layer) {
      var colour = pick(['#ff8fab', '#9be3c0', '#8fa8ff', '#ffe066', '#ffb37a']);
      layer.appendChild(el('ic-crack', crackSvg()));
      var hit = el('ic-smash');
      hit.appendChild(el('ic-splat', splatSvg(colour)));
      hit.appendChild(el('ic-smash-cone', '<div class="ic-smash-scoop">' + scoopSvg(colour) + '</div><div class="ic-smash-wafer">' + coneSvg() + '</div>'));
      for (var i = 0; i < 44; i++) {
        var angle = Math.random() * 2 * Math.PI, from = Math.random() * 105, far = 26 + Math.random() * 34;
        hit.appendChild(el('ic-spark', '<i style="background:' + pick(BALLOONS) + ';rotate:' + Math.round(Math.random() * 180) + 'deg"></i>',
          'left:' + Math.round(from * Math.cos(angle)) + 'px;top:' + Math.round(from * Math.sin(angle) * 0.85) + 'px;--dx:' + (far * Math.cos(angle)).toFixed(1) + 'vmin;--dy:'
          + (far * Math.sin(angle)).toFixed(1) + 'vmin;animation-delay:' + Math.round(900 + Math.random() * 250) + 'ms'));
      }
      layer.appendChild(hit);
    },
    firebreath: function (layer, words) {
      [['#8fa8ff', '#dfe6ff', 46, 300, 0.42], ['#ff8fab', '#ffe1e9', 62, 1500, 0.55], ['#c86bff', '#f0dcff', 8, 2500, 0.36]].forEach(function (d) {
        layer.appendChild(el('ic-flyby', '<div class="ic-dragon ic-hover" style="transform-origin:0 0;scale:' + d[4] + '">' + dragonSvg(d[0], d[1]) + '</div>',
          'top:' + d[2] + 'vh;animation-delay:' + d[3] + 'ms'));
      });
      var visit = el('ic-breath');
      var inner = el('ic-breath-inner', '<div class="ic-dragon ic-hover">' + dragonSvg('#5cc46a', '#d9f2a5') + '</div><div class="ic-flame-words">' + fireSvg() + '<b></b></div>');
      inner.querySelector('b').textContent = words;
      visit.appendChild(inner);
      layer.appendChild(visit);
      return true;                                                // the words are in the flame
    },
    unicorn: function (layer, words) {
      var box = el('ic-message ic-drawn', '<div class="ic-draw-box"><span></span><div class="ic-trail"></div><div class="ic-pen"><div class="ic-unicorn">' + unicornSvg() + '</div></div></div>');
      box.querySelector('span').textContent = words;
      [12, 30, 50, 70, 88].forEach(function (left, n) {
        box.firstChild.appendChild(el('ic-glint', '✨', 'left:' + left + '%;top:' + (n % 2 ? -34 : 62) + 'px;animation-delay:' + (1000 + left * 20) + 'ms'));
      });
      layer.appendChild(box);
      return true;
    },
    rainbows: function (layer) {
      // Where the middle of each rainbow's foot is (% of the window), how wide it is (vmin), how it is turned, and when.
      [[50, 100, 96, 0, 0], [0, 100, 64, 45, 250], [100, 100, 64, -45, 500], [0, 0, 58, 135, 800], [100, 0, 58, -135, 1050],
        [0, 50, 44, 90, 1350], [100, 50, 44, -90, 1550], [50, 0, 50, 180, 1800]].forEach(function (r) {
        layer.appendChild(el('ic-rainbow', rainbowSvg(), 'left:' + r[0] + '%;top:' + r[1] + '%;width:' + r[2] + 'vmin;rotate:' + r[3] + 'deg;animation-delay:' + r[4] + 'ms'));
      });
    },
    gingerbread: function (layer) {
      var runner = function (i) {
        var left = i % 2 === 1;
        return el('ic-runner' + (left ? ' ic-run-left' : ''), '<div class="ic-jog" style="animation-delay:-' + (i * 90) + 'ms">' + gingerSvg(i % 3 !== 0) + '</div>',
          'bottom:' + [6, 54, 2, 40, 14, 60][i] + 'px;width:' + [92, 70, 84, 66, 96, 62][i] + 'px;animation-duration:' + [2600, 3300, 2200, 3600, 2900, 3100][i]
          + 'ms;animation-delay:' + [0, 300, 900, 1300, 1700, 600][i] + 'ms');
      };
      [1, 3, 5].forEach(function (i) { layer.appendChild(runner(i)); });          // these three run behind the houses
      [14, 50, 86].forEach(function (left, n) {
        layer.appendChild(el('ic-house', gingerHouseSvg(), 'left:' + left + '%;animation-delay:' + (n * 160) + 'ms'));
      });
      [0, 2, 4].forEach(function (i) { layer.appendChild(runner(i)); });
    },
    pinata: function (layer) {
      layer.appendChild(el('ic-pinata', '<div class="ic-pinata-swing"><div class="ic-rope"></div><div class="ic-pinata-body">' + pinataSvg() + '</div></div>'));
      layer.appendChild(el('ic-stick', '<div></div>'));
      var sweets = ['🍬', '🍭', '🍫', '🍬', '🍭', '🧁', '🍩', '🍪', '🍦'];
      for (var i = 0; i < 48; i++) {
        layer.appendChild(el('ic-candy', '<span style="animation-delay:inherit;animation-duration:inherit">' + pick(sweets) + '</span>',
          '--dx:' + Math.round(-50 + Math.random() * 100) + 'vw;--up:' + Math.round(2 + Math.random() * 30) + 'vh;--spin:' + Math.round(-500 + Math.random() * 1000)
          + 'deg;font-size:' + Math.round(30 + Math.random() * 30) + 'px;animation-delay:' + Math.round(1500 + Math.random() * 180) + 'ms;animation-duration:' + Math.round(1700 + Math.random() * 1200) + 'ms'));
      }
    },
    zoo: function (layer) {
      var row = el('ic-zoo');
      some(Object.keys(ANIMALS), 6).forEach(function (animal, n) {
        row.appendChild(el('ic-animal', '<div class="ic-animal-hop" style="animation-delay:' + (700 + n * 130) + 'ms">' + animalSvg(animal)
          + '<b style="animation-delay:' + (500 + n * 150) + 'ms"><i style="animation-delay:-' + (n * 90) + 'ms">👍</i></b></div>', 'animation-delay:' + (n * 150) + 'ms'));
      });
      layer.appendChild(row);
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
    // The dragon and its flame of words are about 900 px across.
    layer.style.setProperty('--ic-fit', Math.min(1.5, window.innerWidth / 900).toFixed(2));
    var truck = WITH_BALLOONS.indexOf(scene) >= 0;
    var words = pick(options.best ? BEST_MESSAGES : MESSAGES), said = false;
    if (still) {
      layer.appendChild(tower(3, function () { return { cls: '', delay: 0 }; }));
    } else {
      if (truck || (NO_BALLOONS.indexOf(scene) < 0 && Math.random() < 0.5)) { balloons(layer, truck ? 9 : 7); }
      said = build[scene](layer, words);                          // true: the scene has shown the words itself
    }
    if (!said) { layer.appendChild(el('ic-message', '<span></span>')).firstChild.textContent = words; }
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
    function gone(e) {
      // The secret keys start another party themselves (below), and a key held down is not a second press.
      if (e && e.type === 'keydown' && (e.repeat || isSecretKey(e))) { return; }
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

  // A secret: Control-Shift-2 throws a party picked at random, and again each time it is pressed, the one before
  // making way. Only where a level has just ended (a game's result is showing) and on the admin's preview page:
  // while a round is being played it does nothing, since it would be a distraction there.
  function secretAllowed() {
    return !!document.querySelector('[data-lt-result]:not([hidden]), [data-pg-result]:not([hidden]), [data-party]');
  }
  function isSecretKey(e) {
    return e.ctrlKey && e.shiftKey && !e.altKey && !e.metaKey && (e.code === 'Digit2' || e.key === '2' || e.key === '@');   // with Shift down the 2 key says "@" on many keyboards
  }
  document.addEventListener('keydown', function (e) {
    if (!isSecretKey(e) || !secretAllowed()) { return; }
    e.preventDefault();
    if (!e.repeat) { window.levelParty(); }
  }, true);
})();
