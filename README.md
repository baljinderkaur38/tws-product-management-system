## **Laravel Test Task: Role-Based Product Management System **


* **Role-Based Access Control (RBAC):** Powered by `spatie/laravel-permission`.
    * **Admin:** Full access (Create, Edit, Delete products & Manage User Roles).
    * **Manager:** Can view and edit products.
    * **Customer:** Read-only access to product inventory.
    * **Modern UI:** Built with Tailwind CSS and Vite.
##  Tech Stack
* **Framework:** Laravel 11.x / 12.x
* **Frontend:** Tailwind CSS, Blade, Vite
* **Database:** MySQL / SQLite
* **Auth:** Laravel Breeze
## Installation & Setup 
1. Clone the repository:
git clone <your-repo-url>
cd <project-folder>
2. Install Dependencies:
composer install
npm install
3. Environment Setup:
cp .env.example .env
php artisan key:generate
4. Database Migration & Seeding:
php artisan migrate --seed
5. npm run build
6. Link Storage (For Product Images):
php artisan storage:link
7. Run the Server:
php artisan serve

## Credentials (Default)
Admin: admin@tws.com / AdminTWS151
Manager: test@tws.com / ManagerTWS151
Customer: test@tws.com / TestTWS151