# Task Distribution Plan

**Team Name:** Project Loriel
**Repository:** book-management-system
**Project:** Book Management System (PHP 8, MySQL 8, Docker)

## Members and Tasks

| Member name | Role | Assigned tasks / features | Branch name(s) | Target date |
|---|---|---|---|---|
| Adona | Project Lead / Repo Maintainer, QA / Documentation | Repo setup and branch protection, Issues and Projects board, review and merge PRs. Categories (add / list). Test all features, file bug Issues, write README (setup steps, screenshots, member list, Merge Conflict Log) | `feature/categories`, `docs/readme` | ____ |
| Agase | Database Engineer, DevOps / Docker Engineer | `database/init.sql` (tables and seed data), `config/db.php`. Dockerfile, `docker-compose.yml`, `.env.example`, one-command setup | `feature/database-schema`, `feature/docker-setup` | ____ |
| Abiad | Backend Developer | Add book, List books, Search / filter (title, author, category) | `feature/add-book`, `feature/list-books`, `feature/search-filter` | ____ |
| Alvarado | Backend Developer | Edit book, Delete book (with confirmation prompt) | `feature/edit-book`, `feature/delete-book` | ____ |
| Alcaria | Frontend / UI Developer | Page layout and navigation, CSS styling, forms and tables design, form validation | `feature/ui-layout`, `feature/form-validation` | ____ |

## Team Agreements

- **Branch naming:** `feature/<short-name>`, `fix/<short-name>`, `docs/<short-name>` (example: `feature/add-book`)
- **Commit message format:** short verb-first message (example: `Add search by author on book list`)
- **Review rule:** every Pull Request needs at least 1 approval from another member before merging
- **No one pushes directly to `main`**
- **PR description:** include `Closes #<issue-number>` and a screenshot if the change is visible
- **Database queries:** PDO prepared statements only
- **Secrets:** never commit `.env`; only commit `.env.example`
- **Workflow per task:** pick an Issue, move it to In Progress, create a branch from updated `main`, commit small changes, push, open a PR, request review, merge after approval, move the card to Done
- **Communication:** (group chat name / meeting schedule)

## Who Reviews Whose PRs

| Author | Reviewer |
|---|---|
| Adona | Agase |
| Agase | Abiad |
| Abiad | Alvarado |
| Alvarado | Alcaria |
| Alcaria | Adona |

## Merge Conflict Exercise

- **Planned file:** `src/index.php` (the page title / `<h1>`)
- **Members involved:** Alcaria and Abiad
- **Resolved by:** the second member whose PR shows the conflict
- **Documentation:** screenshots in the README under "Merge Conflict Log"