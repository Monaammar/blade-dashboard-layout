Markdown
# Laravel Sidebar Task - Dashboard UI

A professional, responsive, and interactive Dashboard UI built with **Laravel 12**, **Tailwind CSS**, and **Alpine.js**. This project follows Figma design specifications with full support for Dark Mode and Mobile responsiveness.

## 🚀 Key Features

* **Blade Layout System**: Implemented using a master layout (`app.blade.php`) and reusable components.
* **Dual Sidebar System**: Features a persistent Mini Sidebar for quick actions and an expandable Main Sidebar for detailed navigation.
* **Mobile Responsive**: Custom-built mobile header with a toggleable drawer menu for seamless mobile experience.
* **Dark Mode Support**: Fully integrated dark/light mode toggle with persistence using `localStorage`.
* **Active State Logic**: Intelligent routing that highlights the active menu item based on the current URL.
* **Interactive Components**: Smooth transitions and dropdowns powered by Alpine.js.

## 🛠️ Tech Stack

* **Framework**: Laravel 12
* **Styling**: Tailwind CSS
* **Interactivity**: Alpine.js
* **Icons**: Custom SVG icons integrated as Blade components.

## 📦 Installation & Setup

1. **Clone the repository:**
   ```bash
   git clone [your-repository-link]
Install dependencies:

Bash
composer install
npm install
Compile assets:

Bash
npm run dev
Serve the application:

Bash
php artisan serve
📂 Project Structure Highlights
resources/views/layouts/app.blade.php: The main entry point and layout shell.

resources/views/components/sidebar.blade.php: The reusable sidebar component.

resources/js/app.js: Configuration for Dark Mode and UI states.