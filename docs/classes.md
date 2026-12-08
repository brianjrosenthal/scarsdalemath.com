# Classes

Every account belongs to one class. A class has a name, a class code, students
and one or more teachers. Classes exist so that a teacher can run their own
group: make the accounts, hand out the passwords, and see a leaderboard of
just their students.

## Who can do what

| | Admin | Teacher of the class | Student |
|---|---|---|---|
| Make, rename or delete a class (Admin → Classes) | yes | no | no |
| Say who teaches a class; move someone to another class | yes | no | no |
| Add a student to the class | yes | yes | no |
| Add another teacher to the class | yes | yes | no |
| Change a student's name, grade or password | yes | their own class | no |
| Delete an account | yes | no | no |

A teacher cannot change another teacher or an admin (they change themselves
on their profile page), and cannot touch another class. A teacher teaches the
class they are in; one person cannot be in two classes.

A class holds 40 students (`ClassManagement::MAX_STUDENTS`); teachers are not
counted. A password set by a teacher needs at least 4 characters.

## Where things are

| What | Where |
|---|---|
| Tables `classes`, `class_members` (migration 007); site names unique per class, not overall (migration 008) | `www/db_migrations/007_classes.sql`, `008_site_names_per_class.sql`, `www/schema.sql` |
| All SQL for those tables; who may manage whom; `scopeSql()` | `www/lib/ClassManagement.php` |
| Accounts made and changed by teachers | `UserManagement::createInClass()`, `updateStudent()`, `setStudentPassword()` |
| Admin → Classes: the list of classes (no editing on it) | `www/admin/classes.php` |
| A class's properties (name, code; the place for new fields), a new class, and deleting one | `www/admin/class_edit.php`, `classes_eval.php` |
| A class's page: its students and teachers ("My Class" for a teacher; an admin opens any class from Admin → Classes). Adding people, names, grades, passwords; and for admins only, who is a teacher and moving an account in from another class | `www/manage/class.php`, `class_eval.php` |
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

Every leaderboard shows only the class of whoever is looking: the lightning,
puzzle-game and algebra boards (`LightningManagement::boards()`), the puzzle
points board (`LeaderboardManagement::standings()`), a person's place, and
the trophies for places. They all add `ClassManagement::scopeSql()` to their
queries. The team board is the exception: teams are still site-wide.

Not narrowed to the class (yet): the list of everyone's puzzle sites, another
child's site and history page, and teams.

## Before the migration, and people in no class

Until migration 007 is applied `ClassManagement::isAvailable()` is false:
login lists everyone and the boards show everyone, as before. Someone in no
class (an account made outside these pages) is listed under the first class
at login and sees everyone on the boards; Admin → Classes shows them as
"(no class)" so they can be placed.
