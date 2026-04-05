# 🗄️ សំរាប់ Database Setup ស្សរា្នក XAMPP

## 📋 ស្ថានភាពបច្ចុប្បន្ន Status

✅ **API Backend** មាននៅក្នុង `/api` folder:
- `db.php` - Database connection
- `users.php` - User management (login, register)
- `products.php` - Product CRUD operations
- `migrations.sql` - Table structure

❌ **Vue Frontend** ​ប្រើ **Mock Data** (localStorage) - មិនមែនដែលតភ្ជាប់ API រហូតដល់ឥឡូវនេះ

---

## 🔧 ជំហានដំឡើង Database

### 1️⃣ បង្កើត Database ក្នុង phpMyAdmin

**វិធីសាស្ត្រ 1: ប្រើ phpMyAdmin UI**
1. បើក `http://localhost/phpmyadmin`
2. ចូលលេខលេខគណនីរបស់អ្នក (ប្រើ username: `root`, មិនមានលេខសម្ងាត់)
3. ចូលទៅ "SQL" tab
4. ចម្លងកូដពី `migrations.sql` ហើយ paste វាក្នុង SQL editor
5. ដុច "Go" ដើម្បីបង្កើត database

**វិធីសាស្ត្រ 2: ប្រើ MySQL CLI**
```bash
# បើកឧបករណ៍បង្រួមលេខ Windows
mysql -u root -p < "c:\xampp\htdocs\app3\app2\app\api\migrations.sql"
# (press Enter when asked for password - មិនទាន់មានលេខកូដ)
```

---

## 📦 XAMPP Database Connection Settings

ឯកសារ: `app/api/db.php`

```php
$DB_HOST = '127.0.0.1';     // ក្នុងស្ថানីយ
$DB_NAME = 'my_vue_store';  // Database name
$DB_USER = 'root';          // ឈ្មោះប្រើប្រាស់ XAMPP
$DB_PASS = '';              // លេខសម្ងាត់ (ទទេតាម default)
```

---

## 🚀 ដឹងថាតើវាដំណើរការឬក្នុង

### ពិនិត្យ Database Connection

1. បែងចែក XAMPP Apache និង MySQL
2. ចូលទៅ URL រាប់ៗលើ:
```
http://localhost/app/api/products.php
```

✅ ប្រសិនបើលើក JSON list រឺ ដើម្បីវាដំណើរការ
❌ ប្រសិនបើវាបង្ហាញកំហុស - ពិនិត្យ XAMPP MySQL status

---

## 🔗 Vue Frontend Integration (TODO)

បច្ចុប្បន្ននេះ Vue app ប្រើ **mock data**។ ដើម្បីតភ្ជាប់ក្រោយទៀត:

### ជំហាន 1: បង្កើត API Service
```javascript
// src/services/api.js
export const API_URL = 'http://localhost/app/api';

export async function fetchProducts() {
  const res = await fetch(`${API_URL}/products.php`);
  return res.json();
}

export async function loginUser(email, password) {
  const res = await fetch(`${API_URL}/users.php`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ 
      action: 'login', 
      email, 
      password 
    })
  });
  return res.json();
}

export async function registerUser(name, email, password, phone) {
  const res = await fetch(`${API_URL}/users.php`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ 
      action: 'register', 
      name, 
      email, 
      password, 
      phone,
      role: 'customer'
    })
  });
  return res.json();
}
```

### ជំហាន 2: ប្រើក្នុង Vue Components
```javascript
// ឧ. ក្នុង App.vue
import { fetchProducts, loginUser } from './services/api'

const loadProducts = async () => {
  try {
    products.value = await fetchProducts();
  } catch (error) {
    console.error('Error loading products:', error);
  }
}

// ហៅក្នុង onMounted
onMounted(() => {
  loadProducts();
})
```

---

## ✅ Checklist

- [ ] MySQL រត់ក្នុង XAMPP
- [ ] Database `my_vue_store` បង្កើតរួចហើយ
- [ ] ដូរ `/api/db.php` ឧបករណ៍ប៉ុន្តែជម្រើស (ប្រសិនបើប្រើឈ្មោះប្រើប្រាស់ផ្សេង)
- [ ] API endpoints ដំណើរការ (ពិនិត្យថាផ្តល់ JSON)
- [ ] Vue app បង្ហាញលម្អិត products ពី database (ប្រសិនបើ integrated)

---

## 🆘 Troubleshooting

**Error: "Database connection failed"**
- ✓ XAMPP MySQL រត់ឬ?
- ✓ Database `my_vue_store` មាន?
- ✓ Username/password ត្រឹមត្រូវ?

**Error: "Unknown database 'my_vue_store'"**
- រត់ migrations.sql ក្នុង phpMyAdmin ឬ MySQL CLI

**CORS Error ពេលដែល Vue ចូលទៅ API**
- ​ត្រូវបាន CORS headers ក្នុង `api/db.php`:
```php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');
```
