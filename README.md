# Teamtask

Teamtask assigns a task to a person, with a due date and a blocked flag.

![List of Team Tasks records in Teamtask](docs/screenshots/list.svg)

![New Team tasks form in Teamtask](docs/screenshots/form.svg)

![Pocket view of Teamtask](docs/screenshots/pocket.svg)

Teamtask is the Team Tasks for a person in Accra. The only working list in the admin is **Team tasks**. Records live in `team_tasks`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Teamtask when they need task written down before the day moves on. Teamtask assigns a task to a person, with a due date and a blocked flag. The city on the home page is Accra because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Team tasks, and add a row. Each row is one team tasks entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Teamtask screens, not a shared mock. The list shows saved rows. The form shows a new team tasks entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Task, Owner, Due, Blocked.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Task | `task` | string | free value |
| Owner | `owner` | string | free value |
| Due | `due_on` | date | free value |
| Blocked | `blocked` | bool | free value |

- **Task** (`task`) is the string a person fills when they are working in Teamtask. On the Team tasks screen it is not optional decoration. Example: Task 1.
- **Owner** (`owner`) is the string a person fills when they are working in Teamtask. On the Team tasks screen it is not optional decoration. Example: Owner 1.
- **Due** (`due_on`) is the date a person fills when they are working in Teamtask. On the Team tasks screen it is not optional decoration. Example: 2026-12-02.
- **Blocked** (`blocked`) is the bool a person fills when they are working in Teamtask. On the Team tasks screen it is not optional decoration. Example: yes.

## A worked week

| Task | Owner | Due | Blocked |
| --- | --- | --- | --- |
| Task 1 | Owner 1 | 2026-12-02 | yes |
| Task 2 | Owner 2 | 2026-12-03 | no |
| Task 3 | Owner 3 | 2026-12-04 | yes |

Read the first row as a real entry a person in Accra would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Bring it up locally

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## The admin hour

1. Open `/admin` and sign in.
2. The dashboard counts how many team tasks rows exist.
3. Open **Team tasks**.
4. Create a row. Start with **Task**.
5. Fill Owner, Due, Blocked.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Teamtask does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on team tasks.

## Road ahead

- Export the `team_tasks` table when a person asks for their own copy.
- Remind Accra users the day before a dated **Owner** falls due.
- Let two people share one Teamtask login without overwriting each other's last edit.
- Add a quiet weekly email that lists open team tasks rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

