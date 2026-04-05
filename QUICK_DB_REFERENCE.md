# 🎯 Database Setup Quick Reference

## ⚡ ដាច់ចេញលឿន

### 1️⃣ Verify XAMPP Status
```bash
# Windows Command Prompt (Admin)
ping 127.0.0.1  # Should work
```

### 2️⃣ Create Database ក្នុង phpMyAdmin
```url
http://localhost/phpmyadmin
```
- Login: username=`root` (no password)
- Copy content from `app/api/migrations.sql`
- Paste in SQL tab → Execute

### 3️⃣ Test API
```bash
# Open in browser
http://localhost/app/api/products.php

# Should return JSON like:
# [
#   {"id":1,"name":"អាវយឺត...","category":"clothes",...},
#   ...
# ]
```

### 4️⃣ Run Vue App
```bash
cd app/my-vue-store
npm install  # if needed
npm run dev
```

---

## 📂 File Locations

```
app/
├── api/
│   ├── db.php              ← Database connection config
│   ├── users.php           ← Login/Register endpoints
│   ├── products.php        ← Product CRUD endpoints
│   ├── migrations.sql      ← Table creation SQL
│   └── README.md
├── my-vue-store/
│   ├── src/
│   │   ├── services/
│   │   │   └── api.js      ← NEW: API client library
│   │   ├── views/
│   │   │   ├── LoginView.vue
│   │   │   ├── AdminDashboard.vue
│   │   │   ├── StoreView.vue
│   │   │   └── UserHistory.vue
│   │   └── App.vue         ← Main app (connect API here)
│   └── vite.config.js
├── SETUP_DATABASE.md       ← Detailed setup guide
└── DATABASE_INTEGRATION.md ← Integration guide
```

---

## 🔌 Connection Details

**Database Configuration:**
- Host: `127.0.0.1`
- Database: `my_vue_store`
- Username: `root`
- Password: _(empty)_
- Port: `3306` (default)

**API Base URL:**
```
http://localhost/app/api
```

**Endpoints:**
- `GET /products.php` - Get all products
- `POST /products.php` - Create product
- `PUT /products.php` - Update product
- `DELETE /products.php?id=X` - Delete product
- `POST /users.php` - Login/Register (body: action, email, password)
- `GET /users.php` - Get all users (admin only)

---

## 🎨 API Service Usage

**In Vue components:**
```javascript
import { productAPI, userAPI } from '@/services/api'

// Load products
const products = await productAPI.getAll()

// Create product
await productAPI.create({ name: 'Item', price: 10, ... })

// Update product
await productAPI.update(productId, { name: 'New Name', ... })

// Delete product
await productAPI.delete(productId)

// Login
const user = await userAPI.login('email@test.com', 'password')

// Register
const result = await userAPI.register('Name', 'email@test.com', 'password', '012345')

// Update profile
await userAPI.updateProfile(userId, 'New Name', '012345', imageUrl)
```

---

## 🐛 Debug Checklist

```
☐ XAMPP MySQL running? (Control Panel)
☐ Apache running? (Control Panel)
☐ Database created? (phpmyadmin)
☐ API responds? (http://localhost/app/api/products.php)
☐ No CORS errors? (Browser console)
☐ Vue service imported? (src/services/api.js)
☐ Database has data? (phpMyAdmin → my_vue_store tables)
```

---

## 💾 Sample Data

**Default Admin (from migrations.sql):**
- Email: `admin@example.com`
- Password: `admin123` (hash)
- Role: `admin`

**Sample Products:**
- ID 1: អាវយឺតដៃខ្លី - $15.00
- ID 2: ខោខូវប៊យ - $25.50

---

## 📡 Network Debugging

**In Browser DevTools (F12):**

1. Open Network tab
2. Filter: `XHR`
3. Make API request
4. Check:
   - **Status**: Should be 200
   - **Response**: Valid JSON
   - **Headers**: Check CORS headers

**Common Issues:**

```
❌ 500 Internal Server Error
   → Check db.php connection settings

❌ 404 Not Found
   → Check API file paths

❌ CORS Error
   → Add CORS headers to db.php (done)

❌ Empty Response
   → Check if database tables have data
```

---

## 🚀 Next Integrations

1. **Login** → Use database credentials
2. **Products** → Load from database
3. **Orders** → Save to orders table
4. **User Profile** → Update in users table
5. **Admin Panel** → Manage products in database

---

**Status: ✅ Backend Ready | ⏳ Frontend Integration Pending**
