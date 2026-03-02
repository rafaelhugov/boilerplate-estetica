\# Blueprint: Premium Aesthetics Landing Page \& Admin (Laravel/Filament)



\## 👤 Developer Profile

\- \*\*Lead Developer:\*\* Rafael Hugo (https://github.com/rafaelhugov)

\- \*\*Environments:\*\* Development on Windows (Local), Production/Testing on Pop!\_OS (Work) \& Hostinger (hPanel).



\## 🎯 Project Goal

Create a generic, high-end Boilerplate for "Pharmacist Estheticians" (starting with clients Sâmula Dágila and Mábilla Moraes). The system must be dynamic, allowing clients to manage content via an administrative panel.



\## 🛠 Tech Stack \& Requirements

\- \*\*Framework:\*\* Laravel 11 (PHP 8.2+)

\- \*\*Admin Panel:\*\* FilamentPHP v3 (Visual, intuitive, and luxury-oriented).

\- \*\*Frontend:\*\* Tailwind CSS (Clean, Minimalist, Serif Headings).

\- \*\*Image Handling:\*\* Intervention Image library for auto-resize (1200px max) and `.webp` conversion.

\- \*\*VCS:\*\* Clean Git repository structure with a detailed `.gitignore`.



---



\## 🗄️ Database \& Core Models



\### 1. Model: `Setting` (Singleton Style)

\- `site\\\_name`, `primary\\\_color` (hex), `secondary\\\_color`, `whatsapp\\\_number`, `logo\\\_path`, `favicon`.



\### 2. Model: `Section` (Content Management)

\- `slug` (hero, about, bio), `title`, `subtitle`, `body\\\_text`, `image\\\_path`, `is\\\_visible`.



\### 3. Model: `Service`

\- `name`, `description`, `icon`, `image\\\_path`, `order`.



\### 4. Model: `Transformation` (Before \& After)

\- `procedure\\\_title`, `before\\\_image\\\_path`, `after\\\_image\\\_path`, `description`.



---



\## 🎨 Frontend UI (Landing Page Blade)

\- \*\*Responsive Navigation:\*\* Smooth scroll to sections.

\- \*\*Hero Section:\*\* Big typography, high-quality professional photo, and "Schedule via WhatsApp" button.

\- \*\*Authority Section:\*\* Professional bio highlighting the "Pharmacist" expertise.

\- \*\*Interactive Gallery:\*\* Grid of services and a comparison slider for "Before \& After" results.

\- \*\*Conversion focus:\*\* Floating WhatsApp button for mobile.



---



\## ⚙️ Development \& Deployment Instructions (Hostinger Ready)



\### Environment Management:

\- \*\*IMPORTANT:\*\* Generate a complete `.env.example` with all keys needed (App, DB, Filesystem).

\- \*\*Cross-Platform:\*\* Ensure paths are compatible with both Windows (`\\\\` and `/`) and Linux (Pop!\_OS).



\### Deployment Script/Steps:

1\. Provide a `deploy-hostinger.sh` or instructions for:

   - `php artisan storage:link` (Critical for image visibility).

   - Linking `public` folder to `public\\\_html`.

   - Creating the first Filament Admin user.



---



\## 🚀 Final Output Instruction

Generate a clean folder structure. All image uploads must be directed to `storage/app/public` to ensure compatibility with the `storage:link` command on Hostinger.

