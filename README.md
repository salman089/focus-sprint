# 🌌 Focus Sprint

A strict, distraction-free productivity application built with Laravel and Livewire designed to defeat decision paralysis. 

![Focus Sprint Showcase](link-to-your-main-screenshot-here.jpg)

## 🧠 The Philosophy
Traditional to-do lists fail because they overwhelm the user with choices, leading to decision fatigue. Focus Sprint solves this using **UI constraints**. 

Users load their tasks into a queue, but the application only ever reveals **one task at a time**. You cannot see the next item until the current one is completed. If you choose to skip a task, the application forces you to log a justification, creating a psychological layer of accountability.

## 🛠️ Tech Stack (TALL)
* **Framework:** Laravel 13.x (PHP)
* **Frontend UI:** Livewire 3 / Blade
* **Reactivity & Timer:** Alpine.js
* **Styling:** Tailwind CSS (Deep Space Glassmorphism Theme)
* **Database:** SQLite / MySQL

## ✨ Core Features
* **Strict Task Sequencing:** Database queries strictly enforce a `limit(1)` on pending tasks based on user-defined sort order.
* **Accountability History:** A dedicated log showing completed tasks versus skipped tasks, including the user's logged skip reasons.
* **Integrated Flow State:** Built-in Alpine.js Pomodoro timer that dynamically injects an autoplaying YouTube iframe for background Lo-Fi beats without refreshing the server.
* **Premium Glass UI:** Fully responsive design utilizing Tailwind's `backdrop-blur` utilities, custom CSS grid layouts, and dynamic state-based styling.

## 🚀 Setup & Installation

### Prerequisites
* PHP 8.2+
* Composer
* Node.js & NPM

### Local Development
1. Clone the repository:
    git clone [https://github.com/salman089/focus-sprint.git](https://github.com/salman089/focus-sprint.git)  
    cd focus-sprint

2. Install PHP dependencies:
    composer install  

3. Install and compile frontend assets:
    npm install  
    npm run build

4. Environment Setup:
    cp .env.example .env  
    php artisan key:generate

5. Configure your .env database settings, then run migrations:
    php artisan migrate

6. Serve the application:
    npm run dev
