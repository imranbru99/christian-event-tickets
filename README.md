# Pewticket

Pewticket holds a seat for a church night, the price asked, and whether the ticket was scanned when the door opened.

![List in Pewticket](docs/screenshots/list.svg)

![Form in Pewticket](docs/screenshots/form.svg)

![Pocket view of Pewticket](docs/screenshots/pocket.svg)

Pewticket is a Christianity desk for **Christian Event Tickets**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Tickets** and **Households**.

## The work this week

Thursday 3 December 2026 sits in the first week of Advent. Western churches that use the Revised Common Lectionary began Year B on Advent Sunday, 29 November. The Immaculate Conception is 8 December, and Christmas Day is 25 December. Many Orthodox churches keep the Nativity on 7 January 2027.

In Pewticket, that week is not a banner. You open **Tickets** and write **Event** while the date is still true. Pewticket holds a seat for a church night, the price asked, and whether the ticket was scanned when the door opened.

## Screens

The three pictures are this product. The list shows saved tickets rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## What the desk stores

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Event | `event_name` | string | written by the steward |
| Holder | `holder_name` | string | written by the steward |
| Night | `event_on` | date | written by the steward |
| Price | `price` | decimal | written by the steward |
| Scanned | `scanned` | bool | written by the steward |
| Seat | `seat_code` | string | written by the steward |
| Door note | `door_note` | text | written by the steward |

**Event.** On the Tickets form this is the string a steward fills for Pewticket. A saved example from the seeder looks like: Event 1.

**Holder.** On the Tickets form this is the string a steward fills for Pewticket. A saved example from the seeder looks like: Holder 1.

**Night.** On the Tickets form this is the date a steward fills for Pewticket. A saved example from the seeder looks like: 2026-12-02.

**Price.** On the Tickets form this is the decimal a steward fills for Pewticket. A saved example from the seeder looks like: 18.50.

**Scanned.** On the Tickets form this is the bool a steward fills for Pewticket. A saved example from the seeder looks like: yes.

**Seat.** On the Tickets form this is the string a steward fills for Pewticket. A saved example from the seeder looks like: Seat 1.

**Door note.** On the Tickets form this is the text a steward fills for Pewticket. A saved example from the seeder looks like: Notes for door note on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Three saved rows

| Event | Holder | Night | Price | Scanned | Seat | Door note |
| --- | --- | --- | --- | --- | --- | --- |
| Event 1 | Holder 1 | 2026-12-02 | 18.50 | yes | Seat 1 | Notes for door note on record 1. |
| Event 2 | Holder 2 | 2026-12-03 | 36.50 | no | Seat 2 | Notes for door note on record 2. |
| Event 3 | Holder 3 | 2026-12-04 | 54.50 | yes | Seat 3 | Notes for door note on record 3. |

The seeder writes these three rows, plus three people on the households desk, so the admin is not an empty shell the first time you sign in.

## People beside the record

**Households** keeps the people around the practice: name, role, ministry, a way to reach them, whether they are active, and a short note. Roles for this faith are member, deacon, elder, minister, visitor. A record in Tickets can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## A steward's hour

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts tickets rows and households.
3. Open **Tickets**. Edit a seeded row or create one.
4. Fill Event, Holder, Night, Price, Scanned, Seat, Door note.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Households** and check that the people on the rota are still marked active.

## Honest limits

Western Advent and many Orthodox dates do not fall on the same day. The record stores the feast you are actually keeping.

Pewticket does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## What can be added later

- Export `event_tickets` when a household asks for its own copy.
- Remind stewards the day before a dated **Holder** falls due.
- Let two people edit the same Pewticket row without overwriting each other’s last note.
- Keep a weekly digest that lists open tickets rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

