# Classes

Every account belongs to one class, its **home class** (`class_members`). A
class has a name, a class code, students and teachers. Classes exist so that
a teacher can run their own group: make the accounts, hand out the
passwords, and see a leaderboard of just their students.

## Teachers

Who teaches which class is a table of its own (`class_teachers`, migration
009): a person can teach several classes, and does not have to belong to a
class they teach. Anyone who teaches at least one class is a teacher
everywhere:

- never counted as a student (the 40-student limit) and never managed as one;
- left off every leaderboard, and so off the trophies for places on them
  (their own times and bests are still kept);
- listed at sign-in under their home class and under every class they teach.

Everyone else is a student of their home class. Someone taken off the last
class they taught is a student of their home class again.

## Parents

A parent is an account whose grade is "Parent" (14, `UserManagement::PARENT_GRADE`).
Like an account whose grade is "Teacher" it is on no leaderboard, is not counted
as a student and may open every section and level, but it has no power over a
class: it cannot add anyone or set a password.

- A teacher of a class adds a parent the way they add a student ("Who is it?" on
  `/manage/class.php`), then opens the parent's page (`/manage/student_edit.php`)
  and uses "Add a child" (a dialog with the class's students; "Remove" asks first;
  both post to `manage/parent_child_ajax.php`, `ClassManagement::addChild()` /
  `removeChild()`, table `parent_children`, migration 012). A
  child of a class the teacher does not teach is neither theirs to link nor to unlink.
- A teacher can be a parent too: an account whose grade is "Teacher", or that teaches a class, has the same
  "Children" card on its page (an admin fills it in for someone who teaches a class, since a teacher cannot
  change another teacher), and gets "My Children" once it has a child.
- The same link is made from the other side: a student's page has a "Parents" card with "Add a parent" and
  "Remove". The dialog finds any parent or teacher in the system by name, whatever their class
  (`manage/parent_search_ajax.php`, `ClassManagement::searchParents()`), or takes the name and password of a
  parent who has no account yet, who is then made in the student's class and linked. Linking and unlinking
  need only the right to manage the student (a teacher of the student's class, or an admin), not the parent.
- A parent's header has "My Children" (`/manage/children.php`): everything each
  child has done, with times, a tab per child, the child who played most
  recently first (`LightningUI::workHtml()`, `LightningManagement::lastRoundAt()`).
- A teacher sees the same about any student of the class from "History" on the
  roster (`/manage/student_history.php`). Who may see whose work is
  `ClassManagement::canSeeWorkOf()`: yourself, an admin, a teacher of your class, your parent.
- An admin turns a teacher into a parent on the teacher's page (the names under
  "Teachers" are links for an admin): `ClassManagement::makeParent()` takes them
  off every class they teach and sets their grade to "Parent". Making a parent a
  teacher again sets it back to "Teacher".

## What a student is given

On a student's page a teacher chooses "Default lightning", "Default puzzles" and
"Default algebra": which lightning game, which Puzzle Game set and which algebra
course the student's header and front page lead to, in place of what their grade
gives them (`users.lightning_course`, `puzzle_curriculum`, `algebra_course`,
migration 012; `UserManagement::setDefaults()`). The puzzle set chosen comes
first and the grade's own sets stay open.

## A strong password before changing anything

Teachers, parents and admins can see and change children's accounts, and most
passwords are short ones a teacher typed. So an account cannot send a form on the
class, parent or admin pages until it has set a strong password (at least 10
characters, with a letter and a number) through a link sent to its email address:

- `Application::init()` stops every POST under `/manage/` and `/admin/` from an
  account without `users.strong_password_at` (migration 013) and sends the person
  to `/profile/strong_password.php`; those pages also carry a notice with the link.
- That page emails the password-reset link (to the account's address; an account
  with none types one, which becomes its address). `reset_password.php` takes only
  a strong password and sets the mark.
- Changing to a weaker password later, or having a teacher set one, clears the mark.
- Looking at pages, playing the games and a person's own picture are not affected.

## Who can do what

| | Admin | Teacher of the class | Student |
|---|---|---|---|
| Make, rename or delete a class (Admin → Classes) | yes | no | no |
| Add or remove a teacher of a class; move someone to another class | yes | no | no |
| Add a student to the class | yes | yes | no |
| Add a brand-new teacher account to the class | yes | yes | no |
| Change a student's name, grade or password | yes | any class they teach | no |
| Delete an account | yes | no | no |

A teacher cannot change another teacher or an admin (they change themselves
on their profile page), and cannot touch a class they do not teach. Only an
admin can make an existing account a teacher of a class.

A class holds 40 students (`ClassManagement::MAX_STUDENTS`). A password set
by a teacher needs at least 4 characters. A class can be deleted once nobody
belongs to it and nobody teaches it.

## Which class you are looking at

`ClassManagement::viewingClassId()`: the class whose address you are on, if
it is yours (your home class, one you teach, or any class for an admin);
otherwise your home class. A teacher of two classes therefore sees each
class's leaderboards by going to its address, with no second sign-in.
"My Class" ("My Classes" for someone who teaches several) opens the class of
the address you are on, and links to the others.

## Where things are

| What | Where |
|---|---|
| Tables `classes`, `class_members` (migration 007) and `class_teachers` (009); site names unique per class, not overall (008) | `www/db_migrations/007_classes.sql`, `008_site_names_per_class.sql`, `009_class_teachers.sql`, `www/schema.sql` |
| All SQL for those tables; who may manage whom; `scopeSql()` | `www/lib/ClassManagement.php` |
| Accounts made and changed by teachers | `UserManagement::createInClass()`, `updateStudent()`, `setStudentPassword()` |
| Admin → Classes: the list of classes (no editing on it) | `www/admin/classes.php` |
| A class's properties (name, code; the place for new fields), a new class, and deleting one | `www/admin/class_edit.php`, `classes_eval.php` |
| A class's page: its students and teachers ("My Class" for a teacher; an admin opens any class from Admin → Classes). Adding people; and for admins only, who teaches it and moving an account in from another class | `www/manage/class.php`, `class_eval.php` |
| One student: name, grade, password (and for an admin, making them a teacher) | `www/manage/student_edit.php` |
| The box that finds an account by typing a name (admin pages), in place of a list of everyone | `ApplicationUI::userPickerHtml()`, `www/admin/user_search_eval.php`, "user picker" in `www/main.js` |
| The class step of signing in | `www/login.php`, `UserManagement::listForLogin($classId)` |

## Accounts a teacher makes

They have a first name, a last name, a grade and a password, and no email.
They can sign in straight away, get a puzzle site like every account, and
choose their picture the first time they sign in. "Forgot your password?"
cannot help them (there is no email to send to): their teacher sets a new
one on My Class.

## A class's own address

A class's code is also its address: code `HACKLEY1` is at
`hackley1.icecreammath.com` (`ClassManagement::hostFor()`, `findByHost()`).
The whole site answers there exactly as on the main host (the games, the
leaderboards, Manage); two things are particular to it:

- **Signing in** there lists only that class's people and asks nothing else.
- **A child's site** is at `hackley1.icecreammath.com/eve/`: "eve" there
  means the Eve of that class. A site's name is unique within its class, not
  across the site (migration 008; `SiteManagement::findBySlug($slug, $classId)`,
  `slugTakenInClassOf()`). Moving someone to a class where their name is
  taken renames their site ("eve-2").

Every link to a child's site goes to its class's address
(`SiteResolver::basePathFor()`), and a site asked for on the main host is
redirected there (`SitePages`). On the main host a bare `/eve/` means the only
site of that name, or of several the one in the viewer's class, else the one
in the first class. The old per-child hostnames (`eve.icecreammath.com`) are
redirected the same way.

A sign-in is shared between the main host and every class address (one
cookie for the whole domain), so moving between them never signs anyone out.

The addresses need the wildcard route on the Cloudflare Worker
(docs/deployment.md). `define('CLASS_DOMAINS', false);` in `config.local.php`
switches them off. A class code cannot be a name with another job (`www`,
`mail`, `admin`...). Changing a code changes the address.

## Signing in

On a class's address, the login form lists that class. On the main host it
asks which class (a list), remembers the answer in a cookie (`login_class`),
and goes to that class's address; a link to a child's site picks that child's
class, and with only one class the question is skipped. Where classes have no
addresses (local development, or `CLASS_DOMAINS` off) the class is picked and
the names listed on the one login form.

## Leaderboards

Every leaderboard shows only the students of the class being looked at (above), and never a teacher: the lightning,
puzzle-game and algebra boards (`LightningManagement::boards()`), the puzzle
points board (`LeaderboardManagement::standings()`), a person's place, and
the trophies for places. They all add `ClassManagement::scopeSql()` to their
queries. Team competitions are inside a class too (`docs/team-contests.md`).

Not narrowed to the class (yet): the list of everyone's puzzle sites, another
child's site and history page.

## Before the migration, and people in no class

Until migration 007 is applied `ClassManagement::isAvailable()` is false:
login lists everyone and the boards show everyone, as before. Someone in no
class (an account made outside these pages) is listed under the first class
at login and sees every student on the boards. Until migration 009 is applied
teachers are read from the old tick (`class_members.is_teacher`), one class
each, and adding someone as a teacher of a second class is refused; Admin → Classes shows them as
"(no class)" so they can be placed.
