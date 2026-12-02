# Amalhabit

Amalhabit checks one daily amal, the streak you are keeping, and the day that streak broke.

![List in Amalhabit](docs/screenshots/list.svg)

![Form in Amalhabit](docs/screenshots/form.svg)

![Pocket view of Amalhabit](docs/screenshots/pocket.svg)

Amalhabit is a Islam desk for **Islamic Habit Tracker**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Amal** and **Households**.

## The work this week

3 December 2026 is 23 Jumada al-Thani 1448 on the Umm al-Qura table published by Islamic Relief, and Rajab begins around 10 December. Ramadan 1447 was kept in February and March 2026. Ramadan 1448 is expected to start on the evening of 7 February 2027, still subject to local moon sighting. Prayer times follow the method a city actually uses: Umm al-Qura, Muslim World League, ISNA, Egyptian, or Karachi.

In Amalhabit, that week is not a banner. You open **Amal** and write **Amal** while the date is still true. Amalhabit checks one daily amal, the streak you are keeping, and the day that streak broke.

## Screens

The three pictures are this product. The list shows saved amal rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## What the desk stores

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Amal | `amal_name` | string | written by the steward |
| Day | `checked_on` | date | written by the steward |
| Kept | `kept` | bool | written by the steward |
| Streak | `streak` | int | written by the steward |
| Streak broke | `broke` | bool | written by the steward |
| Category | `category` | select | salah, quran, dhikr, charity, character |
| Note | `note` | text | written by the steward |

**Amal.** On the Amal form this is the string a steward fills for Amalhabit. A saved example from the seeder looks like: Amal 1.

**Day.** On the Amal form this is the date a steward fills for Amalhabit. A saved example from the seeder looks like: 2026-12-02.

**Kept.** On the Amal form this is the bool a steward fills for Amalhabit. A saved example from the seeder looks like: yes.

**Streak.** On the Amal form this is the int a steward fills for Amalhabit. A saved example from the seeder looks like: 3.

**Streak broke.** On the Amal form this is the bool a steward fills for Amalhabit. A saved example from the seeder looks like: yes.

**Category.** On the Amal form this is the select a steward fills for Amalhabit. A saved example from the seeder looks like: salah.

**Note.** On the Amal form this is the text a steward fills for Amalhabit. A saved example from the seeder looks like: Notes for note on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Three saved rows

| Amal | Day | Kept | Streak | Streak broke | Category | Note |
| --- | --- | --- | --- | --- | --- | --- |
| Amal 1 | 2026-12-02 | yes | 3 | yes | salah | Notes for note on record 1. |
| Amal 2 | 2026-12-03 | no | 7 | no | quran | Notes for note on record 2. |
| Amal 3 | 2026-12-04 | yes | 11 | yes | dhikr | Notes for note on record 3. |

The seeder writes these three rows, plus three people on the households desk, so the admin is not an empty shell the first time you sign in.

## People beside the record

**Households** keeps the people around the practice: name, role, masjid, a way to reach them, whether they are active, and a short note. Roles for this faith are household, imam, teacher, student, guest. A record in Amal can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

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
2. Sign in. The dashboard counts amal rows and households.
3. Open **Amal**. Edit a seeded row or create one.
4. Fill Amal, Day, Kept, Streak, Streak broke, Category, Note.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Households** and check that the people on the rota are still marked active.

## Honest limits

Moon sighting can move Ramadan, Shawwal, and Dhul Hijjah by a day. Calculation methods for salah differ by city. This desk stores the method and the time you used. It does not issue a fatwa.

Amalhabit does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## What can be added later

- Export `amal_checks` when a household asks for its own copy.
- Remind stewards the day before a dated **Day** falls due.
- Let two people edit the same Amalhabit row without overwriting each other’s last note.
- Keep a weekly digest that lists open amal rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

