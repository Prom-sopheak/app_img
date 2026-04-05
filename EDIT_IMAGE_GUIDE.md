# Guide: Edit Products and Add Image Links

## Steps to Edit a Product:

### 1. Login as Admin
- Username: `admin`
- Password: `123456`

### 2. Go to Admin Dashboard
- You should automatically see the admin panel
- Look for the product list showing all products

### 3. Click Edit (Pencil Icon)
- Find the product you want to edit
- Click the **Edit** button (pencil icon) on the right side

### 4. Edit Product Details in Modal
The modal will show:
- **Category** - Choose from: សម្លៀកបំពាក់ (Clothes), ស្បែកជើង (Shoes), នាឡិកា (Watches)
- **Product Name** - Edit the name
- **Price** - Edit the price in USD
- **Image URL** - Add the image link
- **Image Preview** - See the image live in the preview box

### 5. Add Image URL (Full Link)
**Important:** The image URL must be a complete link starting with `https://`

#### Examples of Valid URLs:
```
https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=800&auto=format&fit=crop&q=80
https://via.placeholder.com/500x500?text=Product+Image
```

#### Invalid URLs (won't work):
```
images.unsplash.com/photo...  ❌ Missing https://
/uploads/image.jpg             ❌ Relative path
```

### 6. See Live Preview
- As you type the URL, the preview box will update
- If image loads successfully, you'll see it in the preview
- If image fails to load, the preview will show a placeholder

### 7. Save Changes
- Click **រក្សាទុកផលិតផល** (Save Product) button
- You should see a success message
- The product will be updated immediately

## Troubleshooting:

### Issue: Image doesn't load in preview
- ✓ Check the URL starts with `https://`
- ✓ Check the URL is not broken
- ✓ Try a different image URL from Unsplash or another source
- ✓ Use: `https://via.placeholder.com/500x500?text=Test` for testing

### Issue: Can't click edit button
- ✓ Make sure you're logged in as admin
- ✓ Make sure you're on the admin dashboard page

### Issue: Changes don't save
- ✓ Check browser console for errors (F12 key)
- ✓ Make sure the price is a valid number
- ✓ Make sure the product name is not empty

### Issue: Image link works elsewhere but not in your app
- ✓ Some servers block images from other domains
- ✓ Try using a different image from Unsplash:
  - Go to https://unsplash.com
  - Click on any image
  - Right-click > Copy image address
  - Paste that URL in the Image URL field

## Sample Product URLs for Testing:

```
https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=800&auto=format&fit=crop&q=80
https://images.unsplash.com/photo-1519744792095-2f2205e87b6f?w=800&auto=format&fit=crop&q=80
https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=800&auto=format&fit=crop&q=80
https://images.unsplash.com/photo-1518444023366-15d0b1658b6f?w=800&auto=format&fit=crop&q=80
```

## Tips:

✅ Always use high-quality image URLs  
✅ Test the URL in a new browser tab first  
✅ Keep image URLs under 200 characters  
✅ Use HTTPS URLs only (not HTTP)  
✅ Save after making changes - don't close without saving!
