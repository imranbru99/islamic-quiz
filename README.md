# Deenquiz

Deenquiz asks one question in fiqh, seerah, or Quran, stores the answer, and the age for which the question is fair.

![List in Deenquiz](docs/screenshots/list.svg)

![Form in Deenquiz](docs/screenshots/form.svg)

![Pocket view of Deenquiz](docs/screenshots/pocket.svg)

Deenquiz is a Islam desk for **Islamic Quiz**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Quiz** and **Households**.

## The work this week

3 December 2026 is 23 Jumada al-Thani 1448 on the Umm al-Qura table published by Islamic Relief, and Rajab begins around 10 December. Ramadan 1447 was kept in February and March 2026. Ramadan 1448 is expected to start on the evening of 7 February 2027, still subject to local moon sighting. Prayer times follow the method a city actually uses: Umm al-Qura, Muslim World League, ISNA, Egyptian, or Karachi.

In Deenquiz, that week is not a banner. You open **Quiz** and write **Question** while the date is still true. Deenquiz asks one question in fiqh, seerah, or Quran, stores the answer, and the age for which the question is fair.

## Screens

The three pictures are this product. The list shows saved quiz rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## What the desk stores

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Question | `question_text` | string | written by the steward |
| Topic | `topic` | select | fiqh, seerah, quran, aqeedah |
| Answer | `answer_line` | string | written by the steward |
| Age | `age_band` | select | child, youth, adult |
| Points | `points` | int | written by the steward |
| Teacher checked | `checked` | bool | written by the steward |
| Explanation | `explanation` | text | written by the steward |

**Question.** On the Quiz form this is the string a steward fills for Deenquiz. A saved example from the seeder looks like: Question 1.

**Topic.** On the Quiz form this is the select a steward fills for Deenquiz. A saved example from the seeder looks like: fiqh.

**Answer.** On the Quiz form this is the string a steward fills for Deenquiz. A saved example from the seeder looks like: Answer 1.

**Age.** On the Quiz form this is the select a steward fills for Deenquiz. A saved example from the seeder looks like: child.

**Points.** On the Quiz form this is the int a steward fills for Deenquiz. A saved example from the seeder looks like: 3.

**Teacher checked.** On the Quiz form this is the bool a steward fills for Deenquiz. A saved example from the seeder looks like: yes.

**Explanation.** On the Quiz form this is the text a steward fills for Deenquiz. A saved example from the seeder looks like: Notes for explanation on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Three saved rows

| Question | Topic | Answer | Age | Points | Teacher checked | Explanation |
| --- | --- | --- | --- | --- | --- | --- |
| Question 1 | fiqh | Answer 1 | child | 3 | yes | Notes for explanation on record 1. |
| Question 2 | seerah | Answer 2 | youth | 7 | no | Notes for explanation on record 2. |
| Question 3 | quran | Answer 3 | adult | 11 | yes | Notes for explanation on record 3. |

The seeder writes these three rows, plus three people on the households desk, so the admin is not an empty shell the first time you sign in.

## People beside the record

**Households** keeps the people around the practice: name, role, masjid, a way to reach them, whether they are active, and a short note. Roles for this faith are household, imam, teacher, student, guest. A record in Quiz can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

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
2. Sign in. The dashboard counts quiz rows and households.
3. Open **Quiz**. Edit a seeded row or create one.
4. Fill Question, Topic, Answer, Age, Points, Teacher checked, Explanation.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Households** and check that the people on the rota are still marked active.

## Honest limits

Moon sighting can move Ramadan, Shawwal, and Dhul Hijjah by a day. Calculation methods for salah differ by city. This desk stores the method and the time you used. It does not issue a fatwa.

Deenquiz does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## What can be added later

- Export `deen_cards` when a household asks for its own copy.
- Remind stewards the day before a dated **Topic** falls due.
- Let two people edit the same Deenquiz row without overwriting each other’s last note.
- Keep a weekly digest that lists open quiz rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

