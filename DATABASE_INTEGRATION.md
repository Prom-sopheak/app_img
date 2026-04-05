# 📖 Vue App + Database Integration Guide

## 📊 ស្ថានភាពបច្ចុប្បន្ន

✅ Backend API ready (users, products endpoints)
✅ Database migrations prepared
✅ CORS headers configured
✅ API service layer created (`src/services/api.js`)

❌ Vue components still using mock data

---

## 🔗 ដូរលេខ Mock Data → Real Database

### ឯកសារក្នុងផ្សំ: `src/App.vue`

#### ដាច់ចេញ 1: Import API Service
```javascript
// នៅក្នុង <script setup>
import { productAPI } from './services/api'
import { onMounted } from 'vue'

// ​ដូរលេខ function
const loadProducts = async () => {
  try {
    products.value = await productAPI.getAll()
    showNotice('បានផ្ទុកលម្អិត')
  } catch (error) {
    showNotice('បរាជ័យក្នុងការផ្ទុក')
  }
}

// ហៅក្នុង onMounted
onMounted(() => {
  loadProducts()
})
```

#### ដាច់ចេញ 2: ប្រើក្នុង Login
```javascript
import { userAPI } from './services/api'

// ក្នុង handleLoginSuccess - រក្សាក្នុង localStorage ដែរ
const handleLoginSuccess = async (credentials) => {
  try {
    const result = await userAPI.login(credentials.email, credentials.password)
    if (result.success) {
      userSession.value = result.user
      currentView.value = result.user.role === 'admin' ? 'admin' : 'store'
    }
  } catch (error) {
    showNotice('Login failed')
  }
}
```

---

## 🚀 ការ Integration ដីមួយ ដីមួយ

### ផ្នែក 1: LoadProducts (ចាបបាទ)
```javascript
// src/App.vue

import { ref, computed, watch, onMounted } from 'vue'
import { productAPI } from './services/api'

// ​ក្នុង <script setup>
const products = ref([])

onMounted(async () => {
  try {
    const data = await productAPI.getAll()
    products.value = data
  } catch (error) {
    console.error('Failed to load products:', error)
    // fallback to mock data
  }
})
```

### ផ្នែក 2: User Login (ចាបបាទ)
```javascript
// src/views/LoginView.vue

import { userAPI } from '../services/api'

const handleLogin = async () => {
  error.value = ''
  try {
    // ​ព្យាយាម​ database login ម្ដង
    const result = await userAPI.login(loginData.value.username, loginData.value.password)
    if (result.success) {
      emit('loginSuccess', {
        role: result.user.role,
        user: result.user
      })
    } else {
      error.value = 'Invalid credentials'
    }
  } catch (e) {
    // fallback to mock credentials
    if (loginData.value.username === 'admin' && loginData.value.password === '123456') {
      emit('loginSuccess', {
        role: 'admin',
        user: { name: 'Admin Account', phone: '012 345 678', address: 'ភ្នំពេញ' }
      })
    } else {
      error.value = 'Invalid credentials'
    }
  }
}
```

### ផ្នែក 3: Product Actions (Admin)
```javascript
// src/views/AdminDashboard.vue

import { productAPI } from '../services/api'

const saveProduct = async (product) => {
  try {
    if (product.id) {
      // កែប្រែ
      await productAPI.update(product.id, product)
    } else {
      // បង្កើតថ្មី
      const result = await productAPI.create(product)
      product.id = result.id
    }
    showNotice('បានរក្សា')
  } catch (error) {
    showNotice('Error saving product')
  }
}

const deleteProduct = async (index) => {
  try {
    const product = products.value[index]
    if (product.id) {
      await productAPI.delete(product.id)
    }
    products.value.splice(index, 1)
    showNotice('បានលុប')
  } catch (error) {
    showNotice('Error deleting product')
  }
}
```

---

## ✅ Checklist នៃលម្អិត

### Database Setup
- [ ] XAMPP MySQL running
- [ ] Database `my_vue_store` created
- [ ] Tables created (users, products, orders, order_items)
- [ ] CORS headers added to `db.php`

### Vue Integration
- [ ] API service file created (`src/services/api.js`)
- [ ] Import API in App.vue
- [ ] Load products on mount
- [ ] Update login handler
- [ ] Test CORS connection

### Testing
- [ ] Open DevTools → Network → Check API calls
- [ ] Products load from database
- [ ] Login works with database credentials
- [ ] CRUD operations work

---

## 🧪 ការស៊ីលនៃការស៊ីលម៉ាកម៌
​
### 1️⃣ Start XAMPP
```
XAMPP Control Panel → Start Apache & MySQL
```

### 2️⃣ Create Database
```
Open http://localhost/phpmyadmin
Paste migrations.sql content and run
```

### 3️⃣ Test API
```
Open http://localhost/app/api/products.php
Should see JSON array of products
```

### 4️⃣ Test Vue App
```
npm run dev
Open http://localhost:5173
Check console for API calls
```

---

## 🛠️ Troubleshooting

| Error | Solution |
|-------|----------|
| "Failed to fetch" | XAMPP not running, check db.php connection |
| "CORS error" | Add CORS headers to db.php (done) |
| "Unknown column" | Run migrations.sql again |
| "Access denied" | Check DB username/password in db.php |
| "Empty products" | Check if database has data |

---

## 📝 Next Steps

1. **Test current setup** - Verify API works
2. **Migrate Login** - Connect to database users
3. **Migrate Products** - Load from database
4. **Migrate Orders** - Save orders to database
5. **Add error handling** - Graceful fallbacks
6. **Add loading states** - Better UX

