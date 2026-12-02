# Quizleaf

Quizleaf stores a question, the answer, a wrong choice, and the topic.

![List of Quiz Maker records in Quizleaf](docs/screenshots/list.svg)

![New Quiz form in Quizleaf](docs/screenshots/form.svg)

![Pocket view of Quizleaf](docs/screenshots/pocket.svg)

Quizleaf is the Quiz Maker for a person in Colombo. The only working list in the admin is **Quiz**. Records live in `quiz_items`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Quizleaf when they need question written down before the day moves on. Quizleaf stores a question, the answer, a wrong choice, and the topic. The city on the home page is Colombo because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Quiz, and add a row. Each row is one quiz maker entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Quizleaf screens, not a shared mock. The list shows saved rows. The form shows a new quiz entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Question, Answer, A wrong choice, Topic.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Question | `question` | string | free value |
| Answer | `answer` | string | free value |
| A wrong choice | `wrong` | string | free value |
| Topic | `topic` | string | free value |

- **Question** (`question`) is the string a person fills when they are working in Quizleaf. On the Quiz screen it is not optional decoration. Example: Question 1.
- **Answer** (`answer`) is the string a person fills when they are working in Quizleaf. On the Quiz screen it is not optional decoration. Example: Answer 1.
- **A wrong choice** (`wrong`) is the string a person fills when they are working in Quizleaf. On the Quiz screen it is not optional decoration. Example: A wrong choice 1.
- **Topic** (`topic`) is the string a person fills when they are working in Quizleaf. On the Quiz screen it is not optional decoration. Example: Topic 1.

## A worked week

| Question | Answer | A wrong choice | Topic |
| --- | --- | --- | --- |
| Question 1 | Answer 1 | A wrong choice 1 | Topic 1 |
| Question 2 | Answer 2 | A wrong choice 2 | Topic 2 |
| Question 3 | Answer 3 | A wrong choice 3 | Topic 3 |

Read the first row as a real entry a person in Colombo would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many quiz rows exist.
3. Open **Quiz**.
4. Create a row. Start with **Question**.
5. Fill Answer, A wrong choice, Topic.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Quizleaf does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on quiz maker.

## Road ahead

- Export the `quiz_items` table when a person asks for their own copy.
- Remind Colombo users the day before a dated **Answer** falls due.
- Let two people share one Quizleaf login without overwriting each other's last edit.
- Add a quiet weekly email that lists open quiz rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

