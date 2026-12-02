# Holydates

Holydates schedules a public observance, names the tradition hosting it, the hall, and whether guests from other traditions are invited.

![List in Holydates](docs/screenshots/list.svg)

![Form in Holydates](docs/screenshots/form.svg)

![Pocket view of Holydates](docs/screenshots/pocket.svg)

Holydates is a Multi-faith desk for **Religious Event Planner**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Events** and **Circle**.

## The practice

The first week of December 2026 holds Advent, Hanukkah from sunset on 4 December, and Bodhi Day on 8 December. Ramadan 1448 is expected in February 2027, subject to moon sighting. Each row in this desk keeps the tradition's own calendar beside the Gregorian date.

In Holydates, that week is not a banner. You open **Events** and write **Event** while the date is still true. Holydates schedules a public observance, names the tradition hosting it, the hall, and whether guests from other traditions are invited.

## Visuals

The three pictures are this product. The list shows saved events rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## Fields

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Event | `event_name` | string | written by the steward |
| Host tradition | `tradition` | string | written by the steward |
| When | `meets_on` | datetime | written by the steward |
| Hall | `hall_name` | string | written by the steward |
| Other traditions invited | `guests_invited` | bool | written by the steward |
| Expected | `expected` | int | written by the steward |
| Plan | `plan` | text | written by the steward |

**Event.** On the Events form this is the string a steward fills for Holydates. A saved example from the seeder looks like: Event 1.

**Host tradition.** On the Events form this is the string a steward fills for Holydates. A saved example from the seeder looks like: Host tradition 1.

**When.** On the Events form this is the datetime a steward fills for Holydates. A saved example from the seeder looks like: 2026-12-02 07:30.

**Hall.** On the Events form this is the string a steward fills for Holydates. A saved example from the seeder looks like: Hall 1.

**Other traditions invited.** On the Events form this is the bool a steward fills for Holydates. A saved example from the seeder looks like: yes.

**Expected.** On the Events form this is the int a steward fills for Holydates. A saved example from the seeder looks like: 3.

**Plan.** On the Events form this is the text a steward fills for Holydates. A saved example from the seeder looks like: Notes for plan on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Seeded records

| Event | Host tradition | When | Hall | Other traditions invited | Expected | Plan |
| --- | --- | --- | --- | --- | --- | --- |
| Event 1 | Host tradition 1 | 2026-12-02 07:30 | Hall 1 | yes | 3 | Notes for plan on record 1. |
| Event 2 | Host tradition 2 | 2026-12-03 08:30 | Hall 2 | no | 7 | Notes for plan on record 2. |
| Event 3 | Host tradition 3 | 2026-12-04 09:30 | Hall 3 | yes | 11 | Notes for plan on record 3. |

The seeder writes these three rows, plus three people on the circle desk, so the admin is not an empty shell the first time you sign in.

## The circle

**Circle** keeps the people around the practice: name, role, community, a way to reach them, whether they are active, and a short note. Roles for this faith are member, guide, host, student, guest. A record in Events can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Run

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## Admin walk

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts events rows and circle.
3. Open **Events**. Edit a seeded row or create one.
4. Fill Event, Host tradition, When, Hall, Other traditions invited, Expected, Plan.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Circle** and check that the people on the rota are still marked active.

## Kept local

Traditions are not merged into one liturgy. A row names its tradition and its own date.

Holydates does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Ahead

- Export `holy_events` when a household asks for its own copy.
- Remind stewards the day before a dated **Host tradition** falls due.
- Let two people edit the same Holydates row without overwriting each other’s last note.
- Keep a weekly digest that lists open events rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

