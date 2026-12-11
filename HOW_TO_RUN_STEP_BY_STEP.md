# 🚀 Super Simple Guide to Run the Permit System Project!

## Machan, ithu thaan perfectly simple guide for you. Chinnapillaingalukku kooda puriyum (Even a child can understand this)! 😎

Follow these steps exactly one by one, and your project will run perfectly.

---

### 🛠️ Step 1: What do you need first? (Prerequisites)
Make sure you have these 3 things installed on your computer:
1. **XAMPP** or **Laragon** (For PHP and MySQL Database).
2. **Composer** (To install PHP packages). Download from [getcomposer.org](https://getcomposer.org/).
3. **Node.js** (To install frontend packages). Download from [nodejs.org](https://nodejs.org/).

---

### 📂 Step 2: Open the Project
1. Open your terminal (Command Prompt, PowerShell, or VS Code Terminal).
2. Make sure you are inside your project folder. It should look like this:
   ```bash
   cd d:\New-GllePermitSystem\port-entry-permit\port-entry-permit
   ```

---

### 📦 Step 3: Install the Magic Packages
Run these two commands one by one to download all the files the project needs:

1. **First, install PHP Packages:**
   ```bash
   composer install
   ```
2. **Next, install Frontend (Node) Packages:**
   ```bash
   npm install
   ```

---

### ⚙️ Step 4: Setup the Environment (.env file)
The project needs a secret `.env` file to know your settings.

1. **Copy the example file to make a real one:**
   *(If you are on Windows CMD/PowerShell)*
   ```bash
   copy .env.example .env
   ```
   *(If you are on Mac/Linux/GitBash)*
   ```bash
   cp .env.example .env
   ```

2. **Generate a secret lock key for your project:**
   ```bash
   php artisan key:generate
   ```

---

### 🗄️ Step 5: Connect the Database
1. Open XAMPP and click **Start** for both **Apache** and **MySQL**.
2. Go to your browser and open [http://localhost/phpmyadmin](http://localhost/phpmyadmin).
3. Click on "New" to create a new database.
4. Name the database **exactly** like this:
   👉 `port_entry_permit`
5. Click **Create**.

---

### 🏗️ Step 6: Build the Tables (Migrations)
Now let's tell Laravel to create all the tables inside that database you just made.

Run this command in your terminal:
```bash
php artisan migrate
```
*(If it asks "Would you like to create the database?", type `yes` and hit Enter).*

---

### 👑 Step 7: Create the Boss User (Admin)
You need an admin account to log into the system. The system already has a command for this!

Run this command and enter a password when prompted:
```bash
php artisan user:create-admin admin@example.com
```

Use the email address you supplied and the password you entered.

---

### 🏃‍♂️ Step 8: Start the Engines! (Final Step)
You need to run TWO commands to start the project. 
*(Tip: Open two separate terminal windows in VS Code for this).*

**Terminal 1:** (Starts the PHP backend)
```bash
php artisan serve
```

**Terminal 2:** (Starts the Vite CSS/JS frontend)
```bash
npm run dev
```

---

### 🎉 YOU ARE DONE!
Open your favorite browser (like Chrome) and go to:
👉 **[http://localhost:8000](http://localhost:8000)**

Log in using the administrator account you created. 
Project is running perfectly! 🎈
