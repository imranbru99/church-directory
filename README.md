# Flockbook

Flockbook lists a household, the ministry they serve, and whether their phone number may be printed in the parish book.

![List in Flockbook](docs/screenshots/list.svg)

![Form in Flockbook](docs/screenshots/form.svg)

![Pocket view of Flockbook](docs/screenshots/pocket.svg)

Flockbook is a Christianity desk for **Church Directory**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Directory** and **Households**.

## The practice

Thursday 3 December 2026 sits in the first week of Advent. Western churches that use the Revised Common Lectionary began Year B on Advent Sunday, 29 November. The Immaculate Conception is 8 December, and Christmas Day is 25 December. Many Orthodox churches keep the Nativity on 7 January 2027.

In Flockbook, that week is not a banner. You open **Directory** and write **Household** while the date is still true. Flockbook lists a household, the ministry they serve, and whether their phone number may be printed in the parish book.

## Visuals

The three pictures are this product. The list shows saved directory rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## Fields

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Household | `household` | string | written by the steward |
| Ministry | `ministry` | string | written by the steward |
| Joined | `joined_on` | date | written by the steward |
| May print number | `printable` | bool | written by the steward |
| Adults | `adults` | int | written by the steward |
| Status | `status` | select | member, attender, homebound |
| Pastoral note | `pastoral` | text | written by the steward |

**Household.** On the Directory form this is the string a steward fills for Flockbook. A saved example from the seeder looks like: Household 1.

**Ministry.** On the Directory form this is the string a steward fills for Flockbook. A saved example from the seeder looks like: Ministry 1.

**Joined.** On the Directory form this is the date a steward fills for Flockbook. A saved example from the seeder looks like: 2026-12-02.

**May print number.** On the Directory form this is the bool a steward fills for Flockbook. A saved example from the seeder looks like: yes.

**Adults.** On the Directory form this is the int a steward fills for Flockbook. A saved example from the seeder looks like: 3.

**Status.** On the Directory form this is the select a steward fills for Flockbook. A saved example from the seeder looks like: member.

**Pastoral note.** On the Directory form this is the text a steward fills for Flockbook. A saved example from the seeder looks like: Notes for pastoral note on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Seeded records

| Household | Ministry | Joined | May print number | Adults | Status | Pastoral note |
| --- | --- | --- | --- | --- | --- | --- |
| Household 1 | Ministry 1 | 2026-12-02 | yes | 3 | member | Notes for pastoral note on record 1. |
| Household 2 | Ministry 2 | 2026-12-03 | no | 7 | attender | Notes for pastoral note on record 2. |
| Household 3 | Ministry 3 | 2026-12-04 | yes | 11 | homebound | Notes for pastoral note on record 3. |

The seeder writes these three rows, plus three people on the households desk, so the admin is not an empty shell the first time you sign in.

## The circle

**Households** keeps the people around the practice: name, role, ministry, a way to reach them, whether they are active, and a short note. Roles for this faith are member, deacon, elder, minister, visitor. A record in Directory can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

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
2. Sign in. The dashboard counts directory rows and households.
3. Open **Directory**. Edit a seeded row or create one.
4. Fill Household, Ministry, Joined, May print number, Adults, Status, Pastoral note.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Households** and check that the people on the rota are still marked active.

## Kept local

Western Advent and many Orthodox dates do not fall on the same day. The record stores the feast you are actually keeping.

Flockbook does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Ahead

- Export `household_cards` when a household asks for its own copy.
- Remind stewards the day before a dated **Ministry** falls due.
- Let two people edit the same Flockbook row without overwriting each other’s last note.
- Keep a weekly digest that lists open directory rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

