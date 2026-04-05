# 💾 Order History - localStorage Persistence

## ✅ Features Added

1. **Auto-Save Orders to localStorage**
   - ពេលដែលបង្កើត order ថ្មី → រក្សាទុក
   - ពេលដែលកែប្រែ order → រក្សាទុក
   - ពេលដែលលុប order → លុបចេញ

2. **Auto-Load Orders on App Start**
   - ពេលដែលបើក app → Load orders ពី localStorage
   - ពេលដែល refresh ឬ logout ដែលចូលលេងវិញ → orders នៅយូរ

3. **Remember Me + Order History**
   - User credentials រក្សាទុក
   - Orders រក្សាទុក
   - ពេល user login វិញ → ឃើញ orders ចាស់ដែរ

---

## 🧪 How to Test

### Test 1: Add Order & Refresh
```
1. Login ឬ ចូល Store
2. ទិញទំនិញ
3. Confirm Order
4. Press F5 (refresh page)
✅ Orders នឹងនៅតែយូរ!
```

### Test 2: Logout & Login Again
```
1. ទិញទំនិញ
2. ដុច Logout
3. Close tab (optional)
4. Login វិញ
✅ ឃើញ orders ដែលបានទិញ!
```

### Test 3: Delete Order
```
1. ទិញទំនិញ
2. ចូលទៅ "ប្រវត្តិការទិញ"
3. ដុច Delete button
4. Refresh page
✅ Order លុបក្ដាច់ក្រោយ refresh!
```

---

## 📦 What Gets Saved to localStorage

```javascript
// localStorage keys:
1. "rememberMe" - user credentials
   {
     username: "user",
     password: "123456",
     role: "user",
     user: { name: "សុខ", phone: "098...", address: "..." }
   }

2. "orderHistory" - array of orders
   [
     {
       date: "2026-01-16 10:30:00",
       customer: { name: "សុខ", phone: "098...", address: "..." },
       items: [ { name: "អាវ", quantity: 2, price: 12.99 } ],
       total: 25.98,
       status: "pending"
     },
     ...
   ]
```

---

## 🔍 Check localStorage in Browser

**Open DevTools (F12):**
1. Go to "Application" or "Storage" tab
2. Click "Local Storage"
3. Select `http://localhost:5173`
4. See keys: `rememberMe`, `orderHistory`

**Or in Console:**
```javascript
// View all orders
console.log(JSON.parse(localStorage.getItem('orderHistory')))

// View user session
console.log(JSON.parse(localStorage.getItem('rememberMe')))

// Clear all data (if needed)
localStorage.clear()
```

---

## 🛠️ Technical Details

**Modified Files:**
- `src/App.vue`
  - Added `saveOrdersToStorage()` function
  - Added `watch(orderHistory)` to auto-save
  - Updated `confirmOrder()` to save
  - Updated `deleteOrder` event to save
  - Updated `updateOrder` event to save

**Data Flow:**
```
Order Created → confirmOrder() → saveOrdersToStorage() → localStorage
Refresh Page → initializeFromStorage() → Load from localStorage
Delete Order → emit deleteOrder → saveOrdersToStorage() → Update localStorage
Update Order → emit updateOrder → saveOrdersToStorage() → Update localStorage
```

---

## ⚠️ Notes

- localStorage stores ~5-10MB on most browsers
- Each order ~500 bytes, so ~10,000 orders max
- Data persists even after browser close
- Data is per-domain (different sites = different storage)
- Clearing browser cache = loses localStorage

---

## 🚀 Next Steps (Optional)

To migrate to real database:
1. Create `orders` table in MySQL
2. Add `saveOrder()` API endpoint
3. Replace localStorage with fetch() calls
4. Keep localStorage as fallback/cache

For now: **localStorage persistence is working! ✅**
