<?php
// Admin: the properties of one class (its name and its code), or with no
// ?id= a new class. Evaluates to admin/classes_eval.php. A class's people are
// on manage/class.php.
require_once __DIR__ . '/../partials.php';
require_once __DIR__ . '/../lib/ClassManagement.php';
require_once __DIR__ . '/../lib/SiteResolver.php';
require_once __DIR__ . '/../lib/PuzzleGameSkills.php';
Application::init();
require_admin();

$msg = $_GET['msg'] ?? null;
$err = $_GET['err'] ?? null;
$id = (int)($_GET['id'] ?? 0);
$class = $id > 0 ? ClassManagement::findById($id) : null;

if ($id > 0 && $class === null) {
    header('Location: /admin/classes.php?err=' . urlencode('That class is not there any more.'));
    exit;
}
$isNew = $class === null;
// What was typed, when the form comes back with an error.
$name = (string)($_GET['name'] ?? ($class['name'] ?? ''));
$code = (string)($_GET['code'] ?? ($class['code'] ?? ''));
$main = SiteResolver::mainHost();
$host = $isNew ? '' : ClassManagement::hostFor($class);
$people = 0;
if (!$isNew) {
    foreach (ClassManagement::listClasses() as $c) {
        if ((int)$c['id'] === $id) {
            $people = (int)$c['student_count'] + (int)$c['teacher_count'];
        }
    }
}

header_html($isNew ? 'Add a class' : 'Edit ' . $class['name']);
?>
<div class="page-head">
  <h2><?= $isNew ? 'Add a class' : 'Edit ' . h($class['name']) ?></h2>
  <a class="button" href="/admin/classes.php">All classes</a>
</div>
<?php if ($msg): ?><p class="flash"><?=h($msg)?></p><?php endif; ?>
<?php if ($err): ?><p class="error"><?=h($err)?></p><?php endif; ?>

<div class="card">
  <form method="post" action="/admin/classes_eval.php" class="stack">
    <input type="hidden" name="csrf" value="<?=h(csrf_token())?>">
    <input type="hidden" name="action" value="<?= $isNew ? 'create' : 'update' ?>">
    <?php if (!$isNew): ?><input type="hidden" name="id" value="<?= $id ?>"><?php endif; ?>
    <label>Name
      <input type="text" name="name" value="<?=h($name)?>" maxlength="<?= ClassManagement::MAX_NAME_CHARS ?>" required <?= $isNew ? 'autofocus' : '' ?>>
    </label>
    <label>Class code <span class="hint">letters and digits, at least 3. It is also the class's address: code HACKLEY1 is at hackley1.<?=h($main)?><?= $isNew ? '. Leave it empty to make one from the name' : '' ?></span>
      <input type="text" name="code" value="<?=h($code)?>" maxlength="<?= ClassManagement::MAX_CODE_CHARS ?>" <?= $isNew ? '' : 'required' ?> autocapitalize="characters" spellcheck="false" style="max-width:260px">
    </label>
    <?php $curriculum = (string)($_GET['curriculum'] ?? ($class['curriculum'] ?? '')); ?>
    <label>Puzzle Game <span class="hint">which puzzles this class's students get. "By each student's grade" looks at the grade on each account (1st: First grade puzzles; 2nd: Second grade puzzles; 3rd: Third grade puzzles; K and 4th to 6th: 4th–6th Grade Puzzles, with the Pre-AMC8 Puzzles and AMC 8–10 as well for 6th; 7th and up: AMC 8–10)</span>
      <select name="curriculum" style="max-width:320px">
        <option value="" <?= $curriculum === '' ? 'selected' : '' ?>>By each student's grade</option>
        <?php foreach (PuzzleGameSkills::CURRICULA as $cid => $c): ?>
          <option value="<?=h($cid)?>" <?= $curriculum === $cid ? 'selected' : '' ?>><?=h($c['title'])?></option>
        <?php endforeach; ?>
      </select>
    </label>
    <?php if ($host !== ''): ?>
      <p class="small">Its address now: <a href="https://<?=h($host)?>/"><?=h($host)?></a>. Changing the code changes the address, and links to the old one stop working, so tell the class if you do.</p>
    <?php endif; ?>
    <div class="actions">
      <button type="submit" class="button primary"><?= $isNew ? 'Add the class' : 'Save' ?></button>
      <?php if (!$isNew): ?><a class="button" href="/manage/class.php?class_id=<?= $id ?>">Open the class</a><?php endif; ?>
      <a class="button" href="/admin/classes.php">Cancel</a>
    </div>
  </form>
</div>

<?php if (!$isNew): ?>
<div class="card">
  <h3>Delete this class</h3>
  <?php if ($people > 0): ?>
    <p class="small">This class has <?= $people === 1 ? '1 person' : $people . ' people' ?> in it. Move them to another class first (open that class and use "Move someone into this class"); a class can be deleted once it is empty.</p>
  <?php else: ?>
    <form method="post" action="/admin/classes_eval.php">
      <input type="hidden" name="csrf" value="<?=h(csrf_token())?>">
      <input type="hidden" name="action" value="delete">
      <input type="hidden" name="id" value="<?= $id ?>">
      <button type="submit" class="button danger" data-confirm="Delete the class &quot;<?=h($class['name'])?>&quot;?">Delete the class</button>
    </form>
  <?php endif; ?>
</div>
<?php endif; ?>
<?php footer_html();
