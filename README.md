# HKGLI Forum

A Laravel-based forum application.

---

## Quick Start

Follow these steps to set up and run the project locally.

### 1. Clone the repository

```bash
git clone https://github.com/LynnPoon/hkgli-forum.git
cd hkgli-forum
```

### 2. Install PHP dependencies

```bash
composer install
```

### 3. Set up your environment file

```bash
cp .env.example .env
```

Then, open `.env` and update any necessary values, e.g., database credentials:

```env
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### 4. Generate the application key

```bash
php artisan key:generate
```

-   This sets the `APP_KEY` in your `.env` file, which Laravel uses for encryption and sessions.

### 5. Run database migrations and seeders

```bash
php artisan migrate:fresh --seed
```

### 6. Serve the application locally

```bash
php artisan serve
```

## Screenshots

![Screenshot 1](https://github.com/user-attachments/assets/17b42818-9221-4dac-8d4d-4e59a0e1c9d0)
![Screenshot 2](https://github.com/user-attachments/assets/0dd5660e-3180-4b1c-a28d-56d7f921e6e8)
![Screenshot 3](https://github.com/user-attachments/assets/df20a5d0-7475-48a3-a8c4-7d06fe16d5d0)
![Screenshot 4](https://github.com/user-attachments/assets/211f1de3-b917-4ece-b867-3e9f0ddf42a7)
![Screenshot 5](https://github.com/user-attachments/assets/f103db7e-2467-445f-b7ef-a1a8e9166e25)
![Screenshot 6](https://github.com/user-attachments/assets/b8da8d19-4bb3-4847-aa4c-153dc5c1a39e)
![Screenshot 7](https://github.com/user-attachments/assets/0d7605c1-6a5b-4782-8ab1-4a11dbe4d8fa)
