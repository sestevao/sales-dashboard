# SalesDash - Sales Dashboard & E-Commerce Platform

SalesDash is a modern, all-in-one platform designed to bridge the gap between e-commerce management and sales analytics. Built with the TALL stack philosophy (tailored for Vue/Inertia), it provides a seamless experience for both administrators and customers.

![Dashboard Preview](https://via.placeholder.com/800x400?text=SalesDash+Preview)

## 🚀 Tech Stack

- **Backend**: [Laravel 11](https://laravel.com)
- **Frontend**: [Vue.js 3](https://vuejs.org) with Composition API
- **Glue**: [Inertia.js](https://inertiajs.com) (SPA feel without the API complexity)
- **Styling**: [Tailwind CSS](https://tailwindcss.com)
- **Database**: SQLite (default) / MySQL
- **Icons**: Heroicons

## ✨ Key Features

### 1. Interactive Dashboard
- **Real-time Metrics**: Track Total Revenue, Recent Sales, and Active Visitors.
- **Visual Analytics**: Interactive charts for revenue trends and visitor insights.
- **Customization**: Toggle widget visibility based on user preferences.

### 2. Product Management
- **Full CRUD**: Create, Read, Update, and Delete products.
- **Image Support**: Upload and manage product images with automatic storage handling.
- **Inventory Tracking**: Stock management with status indicators (Active, Out of Stock).

### 3. Customer Shop Frontend
- **Product Catalog**: Browse available products with a clean, grid-based layout.
- **Smart Filtering**: Search by name and filter by category instantly.
- **Shopping Cart**: Real-time cart management (Add, Remove, Update Quantity).
- **Checkout Flow**: Secure order placement with stock validation and database transactions.

### 4. User Experience
- **Dark Mode**: Fully supported system-wide dark/light theme switching.
- **Responsive Design**: Mobile-first approach for management on the go.
- **Settings**: Personalized application configuration (Notifications, Appearance).

## 🛠️ Installation & Setup

Follow these steps to get the project running on your local machine.

### Prerequisites
- PHP 8.2+
- Node.js & NPM
- Composer

### Steps

1.  **Clone the Repository**
    ```bash
    git clone https://github.com/yourusername/sales-dashboard.git
    cd sales-dashboard
    ```

2.  **Install Dependencies**
    ```bash
    composer install
    npm install
    ```

3.  **Environment Setup**
    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

4.  **Database Setup**
    Configure your database in `.env` (defaults to SQLite).
    ```bash
    touch database/database.sqlite
    php artisan migrate --seed
    ```

5.  **Link Storage**
    Required for product images.
    ```bash
    php artisan storage:link
    ```

6.  **Start Development Servers**
    Open two terminal tabs:
    ```bash
    # Tab 1: Laravel Server
    php artisan serve
    ```
    ```bash
    # Tab 2: Vite Dev Server
    npm run dev
    ```

## 🔐 Default Credentials (Seeder)

If you ran the seeder, you can log in with:
- **Email**: `admin@example.com`
- **Password**: `password`

## 📂 Project Structure

- `app/Models`: Eloquent models (Product, Order, OrderItem, etc.).
- `app/Http/Controllers`: Backend logic (ShopController, ProductController, etc.).
- `resources/js/Pages`: Vue.js page components (Dashboard, Shop/Index, Welcome).
- `resources/js/Components`: Reusable UI components (ApplicationLogo, Toggle, Modal).

## 🤝 Contributing

1.  Fork the repository.
2.  Create a feature branch (`git checkout -b feature/amazing-feature`).
3.  Commit your changes (`git commit -m 'Add amazing feature'`).
4.  Push to the branch (`git push origin feature/amazing-feature`).
5.  Open a Pull Request.

## 📄 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
