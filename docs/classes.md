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
| Tables `classes`, `class_members` (migration 007) | `www/db_migrations/007_classes.sql`, `www/schema.sql` |
| All SQL for those tables; who may manage whom; `scopeSql()` | `www/lib/ClassManagement.php` |
| Accounts made and changed by teachers | `UserManagement::createInClass()`, `updateStudent()`, `setStudentPassword()` |
| Admin → Classes: make, rename, delete classes only (no people on it) | `www/admin/classes.php`, `classes_eval.php` |
| A class's page: its students and teachers ("My Class" for a teacher; an admin opens any class from Admin → Classes). Adding people, names, grades, passwords; and for admins only, who is a teacher and moving an account in from another class | `www/manage/class.php`, `class_eval.php` |
| The class step of signing in | `www/login.php`, `UserManagement::listForLogin($classId)` |

## Accounts a teacher makes

They have a first name, a last name, a grade and a password, and no email.
They can sign in straight away, get a puzzle site like every account, and
choose their picture the first time they sign in. "Forgot your password?"
cannot help them (there is no email to send to): their teacher sets a new
one on My Class.

## Signing in

The login form asks for the class first (a list; each class also has a code,
`classes.code`, for when it is typed instead), then lists that class's people.
The class is remembered in a cookie (`login_class`). A link to a child's site
picks that child's class. With only one class the question is skipped.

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
