# Submittly — AI-Assisted Academic Assignment & Grading System

**Submittly** is a web application designed to simplify and automate university assignment submission, evaluation, and feedback. Traditional manual grading is time-consuming, prone to inconsistency across large classes, and makes detecting plagiarism or AI-generated content difficult. By integrating **Laravel**, **Filament**, **n8n**, and **OpenAI**, Submittly delivers a transparent, rubric-driven, and integrity-aware grading workflow.

---

## Academic Information

* **Institution:** The World Islamic Sciences and Education University (W.I.S.E) — Faculty of Information Technology
* **Semester:** Semester I (2025/2026)
* **Supervisor:** Dr. Malik Al-Momani
* **Team Members:**
  * Aya Yahia — Software Engineering
  * Wasan Alzagateet — Software Engineering
  * Eman Zuaiter — Computer Science

---

## Main Actors & Roles

* **Students:** Submit assignments in supported formats before deadlines, track submission status, and view finalized grades with detailed feedback reports.
* **Instructors:** Create courses and assignments, configure grading methods (AI or Manual) and evaluation rubrics (totalling 100 points), and review, modify, and approve AI-generated grades before publishing final results.
* **Administrators:** Manage users, courses, and enrollments, and monitor platform-wide activity through analytical dashboards.
* **AI Engine (n8n + OpenAI):** Automatically evaluates submitted work after deadlines using predefined rubrics, checks for peer similarity/plagiarism and AI-generated content, and writes structured feedback back to the database.

---

## Key Features

* **Role-Based Dashboards:** Dedicated interfaces and analytics for Administrators, Instructors, and Students built with Filament v3 (`/admin`).
* **Course & Assignment Management:** Create courses by semester, enroll students, attach assignment instructions, and support multiple assignment types (including MCQ and file-based submissions).
* **Rubric-Based Automated Grading:** Instructors define weighted criteria totaling 100 points; submissions are evaluated strictly against each rubric criterion.
* **Academic Integrity Checks:**
  * **Peer Similarity Detection:** Cosine similarity comparison across student submissions to flag potential plagiarism.
  * **AI-Generated Content Detection:** Automated detection integrated into the evaluation workflow.
* **Detailed Feedback Reports:** Structured JSON feedback highlighting strengths, line-referenced errors, improvement suggestions, and per-criterion score breakdowns.
* **Human-in-the-Loop Grade Approval:** Instructors can review AI-generated scores and feedback, adjust grades, add notes, and finalize results.

---

## Technology Stack

* **Backend:** PHP `^8.1`, Laravel `^10.10`
* **Admin & UI Panels:** Filament `^3.3`, Livewire, Tailwind CSS, Vite, FullCalendar
* **Database:** MySQL
* **Workflow Automation:** n8n (`n8n/submittly.json`)
* **AI & External Tools (via n8n):** OpenAI (`gpt-4o`), LanguageTool, Newton Math API, Wikipedia Tool, Sapling AI Content Detector, Claude API

---

## How the Laravel ↔ n8n Integration Works

1. The scheduled command `app:check-assignments-due` (`app/Console/Commands/CheckAssignmentsDue.php`, configured in `app/Console/Kernel.php`) checks for AI-enabled assignments whose `due_date` has passed.
2. It dispatches the `SendAssignmentToAI` job (`app/Jobs/SendAssignmentToAI.php`), which sends a `POST` request containing `assignment_id` to `N8N_AUTO_GRADING_WEBHOOK` (`config/services.php`).
3. The n8n workflow (`n8n/submittly.json`) executes the following pipeline:
   * Fetches assignment details, rubrics, and student submissions from MySQL.
   * Downloads each submission PDF from Laravel storage and extracts its text.
   * Analyzes rubric criteria to determine required checks (language, similarity, AI detection, student comparison).
   * Runs pairwise cosine similarity across submissions when peer comparison is enabled.
   * Evaluates each submission using the OpenAI `gpt-4o` LangChain agent and attached tools, returning structured JSON feedback and `ai_score`.
   * Updates `graded_at`, `ai_score`, `ai_feedback`, and `final_score` in the `submissions` table.

---

## How to Run the Project Locally

### Prerequisites

* **XAMPP** (or Laragon / any environment providing **PHP >= 8.1** and **MySQL**)
* **Composer** (PHP dependency manager)
* **Node.js & npm** (for building frontend assets with Vite)
* **n8n** (local via Docker/npm or n8n Cloud) & an **OpenAI API Key** (required only if you want to run the AI automated grading workflow)

### 1. Start MySQL & Create the Database

1. Open **XAMPP Control Panel** and start **Apache** and **MySQL**.
2. Open `http://localhost/phpmyadmin` and create a new empty MySQL database named `submittly`.

### 2. Laravel & Filament Setup

```bash
# 1. Clone the repository
git clone https://github.com/emanzuaiter/Submittly-.git
cd Submittly-

# 2. Install PHP dependencies (Laravel & Filament)
composer install

# 3. Install frontend dependencies and build assets
npm install
npm run build

# 4. Create environment file and generate app key
cp .env.example .env
php artisan key:generate
```

Update `.env` with your MySQL database credentials and n8n webhook URL:

```env
DB_DATABASE=submittly
DB_USERNAME=root
DB_PASSWORD=

N8N_WEBHOOK_URL=http://localhost:5678/webhook/8cc893f6-20a1-4e96-b30d-0ff318d067d1
N8N_AUTO_GRADING_WEBHOOK=http://localhost:5678/webhook/8cc893f6-20a1-4e96-b30d-0ff318d067d1
```

Run database migrations, link storage (for assignment and submission files), and start the application:

```bash
php artisan migrate
php artisan storage:link
php artisan serve
```

Open the application in your browser at:

```text
http://127.0.0.1:8000/admin
```

To trigger the automated due-date check locally:

```bash
php artisan app:check-assignments-due
# or run the Laravel scheduler continuously:
php artisan schedule:work
```

### 3. n8n Workflow Setup (AI Grading Engine)

1. Open your **n8n** instance and create a new workflow.
2. Choose **Import from File** and select [`n8n/submittly.json`](n8n/submittly.json).
3. Configure your credentials inside n8n:
   * **MySQL Account:** Connect to your local/server `submittly` database.
   * **OpenAI API Account:** Add your OpenAI API key.
   * *(Optional)* Configure API keys for Sapling AI Detector / Anthropic if enabled in your workflow nodes.
4. Update the file download URL in the **HTTP Request** node if your Laravel server runs on a different host/port (currently `http://host.docker.internal:8000/storage/...`).
5. **Activate** the workflow and copy its **Production Webhook URL** into `N8N_AUTO_GRADING_WEBHOOK` and `N8N_WEBHOOK_URL` in `.env`.

---

## Documentation

The complete graduation project documentation—including the problem statement, literature review, Scrum methodology, system design diagrams (DFD, Use Case, ERD, Activity, and Relational Model), testing results, and evaluation—is available here:

* [`docs/Submittly-Graduation-Project.pdf`](docs/Submittly-Graduation-Project.pdf)

---

## Project Structure

* `app/` — Laravel models, controllers, Filament resources/pages/widgets, jobs, and console commands
* `config/` — Application & third-party service configuration (`services.php` for n8n webhook)
* `database/` — Migrations, factories, and seeders
* `docs/` — Full graduation project documentation PDF (`Submittly-Graduation-Project.pdf`)
* `n8n/submittly.json` — Exported n8n automated grading & integrity check workflow
* `resources/views/` — Blade views for submission pages and grading reports
* `routes/` — Web and API route definitions
