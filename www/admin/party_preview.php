<?php
// A preview of the end-of-level party (icecream.js, icecream.css): a button
// for each scene, to see them before and after they are put in the games.
// Admins only. Nothing is saved.
require_once __DIR__ . '/../partials.php';
Application::init();
require_admin();

$scenes = [
    'drop' => ['Scoops drop', 'Three scoops fall onto a cone, then a cherry.'],
    'sides' => ['Scoops from both sides', 'Four scoops are thrown in from left and right, and the tower wobbles.'],
    'bounce' => ['Bouncing scoop', 'One scoop bounces across and lands on the cone.'],
    'truck' => ['Truck rolls by', 'The ice cream truck drives past with balloons.'],
    'truckstop' => ['Truck pulls up', 'The truck stops, scoops pop onto its roof, and it drives off.'],
    'party' => ['Ice cream party', 'Bunting, a table where sundaes pop up, a dragon and a unicorn hopping, and confetti.'],
    'sundae' => ['Building a sundae', 'Scoops drop into a big glass, then wafers, cream and a cherry.'],
    'tall' => ['The impossible tower', 'Ten scoops stack up, leaning further and further, then it stands straight.'],
    'juggle' => ['Scoop juggling', 'The unicorn juggles three scoops and tosses them onto the dragon\'s cone.'],
    'catch' => ['The catch', 'A scoop falls and the cone dashes in to catch it.'],
    'sprinkles' => ['Sprinkle storm', 'Chocolate sauce pours over a scoop, then sprinkles rain down.'],
    'melt' => ['Melt and freeze', 'A scoop melts and drips until a snowflake swoops by and freezes it bigger.'],
    'parade' => ['Ice cream parade', 'The truck leads a cart and two smaller and smaller trucks.'],
    'balloon' => ['Hot-air balloon', 'A scoop-and-cone balloon floats up and away, shedding sprinkles.'],
    'rocket' => ['Ice cream rocket', 'A cone shakes, lifts off and is gone.'],
    'train' => ['Scoop train', 'A little train crosses with a scoop on every car.'],
    'dragon' => ['The dragon\'s mistake', 'The dragon cheers with fire and melts the cone; the unicorn brings a new one.'],
    'penguins' => ['Penguin delivery', 'Penguins slide past on their bellies, each balancing a cone.'],
    'crack' => ['Cracked screen', 'A cone is thrown at the screen from behind it; the glass cracks and the sprinkles shoot off as fireworks.'],
    'firebreath' => ['Dragon fire', 'Dragons fly by, and the big one breathes a flame with the words inside it.'],
    'unicorn' => ['The unicorn\'s words', 'A whole unicorn, legs and tail and all, gallops across and the words appear behind it, over a rainbow.'],
    'rainbows' => ['Rainbows everywhere', 'Rainbows grow out of every corner and edge.'],
    'gingerbread' => ['Gingerbread village', 'Gingerbread men and women run about between gingerbread houses.'],
    'pinata' => ['Piñata', 'A piñata swings, is hit, and candy flies everywhere.'],
    'zoo' => ['Zoo cheer', 'Zoo animals pop up and hop, each with a thumbs up.'],
];

header_html('End-of-level party');
echo ApplicationUI::cssLink('/icecream.css');
?>
<div class="page-head"><h2>End-of-level party</h2></div>
<p>What plays when a level is finished. Each lasts about five seconds; a click or a key anywhere ends it early. The words, the flavours, the balloons and the fireworks are picked at random each time, so press a button more than once.</p>
<div class="card">
  <h3>The scenes</h3>
  <div class="table-scroll"><table class="list">
    <tbody>
      <?php foreach ($scenes as $id => [$name, $what]): ?>
        <tr>
          <td><b><?=h($name)?></b><br><span class="small"><?=h($what)?></span></td>
          <td class="row-actions">
            <button type="button" class="button primary" data-party="<?=h($id)?>">Play</button>
            <button type="button" class="button" data-party="<?=h($id)?>" data-best="1">Play as a new best</button>
          </td>
        </tr>
      <?php endforeach; ?>
      <tr>
        <td><b>Surprise me</b><br><span class="small">One at random, as the games will do.</span></td>
        <td class="row-actions"><button type="button" class="button primary" data-party="">Play</button></td>
      </tr>
    </tbody>
  </table></div>
  <p class="small">The scoop scenes, "Truck pulls up" and the party always finish with fireworks; "Truck rolls by" and "Scoops from both sides" have them some of the time. "As a new best" has them from the start and uses the words for a best time. If your device is set to reduce motion, you get a cone and the words, standing still.</p>
</div>
<?= ApplicationUI::jsScript('/icecream.js') ?>
<script>
// Start a moment after the click, so that the click itself does not end the party it started.
document.querySelectorAll('[data-party]').forEach(function (button) {
  button.addEventListener('click', function () {
    setTimeout(function () {
      levelParty({ scene: button.getAttribute('data-party'), best: button.hasAttribute('data-best') });
    }, 50);
  });
});
</script>
<?php footer_html(); ?>
