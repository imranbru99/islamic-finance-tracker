# Halaledger

Halaledger separates a contract you accepted as halal, the profit, and any riba you refused to take.

![List in Halaledger](docs/screenshots/list.svg)

![Form in Halaledger](docs/screenshots/form.svg)

![Pocket view of Halaledger](docs/screenshots/pocket.svg)

Halaledger is a Islam desk for **Islamic Finance Tracker**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Finance** and **Households**.

## The work this week

3 December 2026 is 23 Jumada al-Thani 1448 on the Umm al-Qura table published by Islamic Relief, and Rajab begins around 10 December. Ramadan 1447 was kept in February and March 2026. Ramadan 1448 is expected to start on the evening of 7 February 2027, still subject to local moon sighting. Prayer times follow the method a city actually uses: Umm al-Qura, Muslim World League, ISNA, Egyptian, or Karachi.

In Halaledger, that week is not a banner. You open **Finance** and write **Contract** while the date is still true. Halaledger separates a contract you accepted as halal, the profit, and any riba you refused to take.

## Screens

The three pictures are this product. The list shows saved finance rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## What the desk stores

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Contract | `contract_name` | string | written by the steward |
| Signed | `signed_on` | date | written by the steward |
| Profit | `profit` | decimal | written by the steward |
| Riba refused | `riba_refused` | bool | written by the steward |
| Type | `contract_type` | select | murabaha, musharakah, mudarabah, ijara, cash |
| Scholar consulted | `scholar` | string | written by the steward |
| Terms | `terms` | text | written by the steward |

**Contract.** On the Finance form this is the string a steward fills for Halaledger. A saved example from the seeder looks like: Contract 1.

**Signed.** On the Finance form this is the date a steward fills for Halaledger. A saved example from the seeder looks like: 2026-12-02.

**Profit.** On the Finance form this is the decimal a steward fills for Halaledger. A saved example from the seeder looks like: 18.50.

**Riba refused.** On the Finance form this is the bool a steward fills for Halaledger. A saved example from the seeder looks like: yes.

**Type.** On the Finance form this is the select a steward fills for Halaledger. A saved example from the seeder looks like: murabaha.

**Scholar consulted.** On the Finance form this is the string a steward fills for Halaledger. A saved example from the seeder looks like: Scholar consulted 1.

**Terms.** On the Finance form this is the text a steward fills for Halaledger. A saved example from the seeder looks like: Notes for terms on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Three saved rows

| Contract | Signed | Profit | Riba refused | Type | Scholar consulted | Terms |
| --- | --- | --- | --- | --- | --- | --- |
| Contract 1 | 2026-12-02 | 18.50 | yes | murabaha | Scholar consulted 1 | Notes for terms on record 1. |
| Contract 2 | 2026-12-03 | 36.50 | no | musharakah | Scholar consulted 2 | Notes for terms on record 2. |
| Contract 3 | 2026-12-04 | 54.50 | yes | mudarabah | Scholar consulted 3 | Notes for terms on record 3. |

The seeder writes these three rows, plus three people on the households desk, so the admin is not an empty shell the first time you sign in.

## People beside the record

**Households** keeps the people around the practice: name, role, masjid, a way to reach them, whether they are active, and a short note. Roles for this faith are household, imam, teacher, student, guest. A record in Finance can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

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
2. Sign in. The dashboard counts finance rows and households.
3. Open **Finance**. Edit a seeded row or create one.
4. Fill Contract, Signed, Profit, Riba refused, Type, Scholar consulted, Terms.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Households** and check that the people on the rota are still marked active.

## Honest limits

Moon sighting can move Ramadan, Shawwal, and Dhul Hijjah by a day. Calculation methods for salah differ by city. This desk stores the method and the time you used. It does not issue a fatwa.

Halaledger does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## What can be added later

- Export `halal_contracts` when a household asks for its own copy.
- Remind stewards the day before a dated **Signed** falls due.
- Let two people edit the same Halaledger row without overwriting each other’s last note.
- Keep a weekly digest that lists open finance rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

