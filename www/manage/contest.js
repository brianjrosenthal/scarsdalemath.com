// The team competition wizard (manage/contest.php). Every form in it is sent
// to manage/contest_ajax.php without leaving the page; the answer is the
// wizard's next step, which takes the place of what is inside #contest-wizard.
// An error is shown at the top of the wizard and nothing else changes.
(function () {
  var wizard = document.getElementById('contest-wizard');
  if (!wizard) { return; }
  var busy = false;

  function showError(message) {
    var box = wizard.querySelector('[data-contest-error]');
    if (!box) { alert(message); return; }
    box.textContent = message;
    box.hidden = false;
    box.scrollIntoView({ block: 'nearest' });
  }

  wizard.addEventListener('submit', function (event) {
    var form = event.target;
    if (!form.matches('[data-contest-form]')) { return; }
    event.preventDefault();
    if (busy) { return; }
    var asker = event.submitter && event.submitter.getAttribute('data-contest-ask');
    if (asker && !window.confirm(asker)) { return; }
    busy = true;
    wizard.classList.add('busy');
    // getAttribute: the form has a field called "action", which hides form.action
    fetch(form.getAttribute('action'), { method: 'POST', body: new FormData(form), credentials: 'same-origin', headers: { 'Accept': 'application/json' } })
      .then(function (response) { return response.json(); })
      .then(function (answer) {
        if (answer && answer.ok) {
          wizard.innerHTML = answer.html;
        } else {
          showError((answer && answer.error) || 'That did not work. Try again.');
        }
      })
      .catch(function () { showError('Could not reach the site. Check your connection and try again.'); })
      .then(function () { busy = false; wizard.classList.remove('busy'); });
  });

  wizard.addEventListener('click', function (event) {
    // "Add another team": one more empty name box.
    var add = event.target.closest('[data-contest-add-team]');
    if (!add) { return; }
    var list = wizard.querySelector('[data-contest-teams]');
    var rows = list.querySelectorAll('[data-contest-team]');
    if (rows.length >= parseInt(add.getAttribute('data-max'), 10)) { return; }
    var row = rows[rows.length - 1].cloneNode(true);
    row.querySelector('input[type="hidden"]').value = '0';
    var name = row.querySelector('input[type="text"]');
    name.value = '';
    list.appendChild(row);
    name.focus();
  });

  wizard.addEventListener('change', function (event) {
    // "Show teachers": their rows in the list of who is on each team.
    if (!event.target.matches('[data-contest-show-teachers]')) { return; }
    wizard.querySelectorAll('[data-contest-teacher]').forEach(function (row) { row.hidden = !event.target.checked; });
  });
})();
