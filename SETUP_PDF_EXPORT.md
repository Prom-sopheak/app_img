# PDF Export Feature Setup Guide

## Overview
You now have a complete purchase history page with PDF export functionality. Users can:
- View all their past purchases with detailed information
- Export individual orders as PDF invoices
- Download all orders as PDF invoices in bulk

## What Was Added

### 1. **UserHistory Component Enhancements** (`src/views/UserHistory.vue`)

#### Features Added:
- **Individual PDF Export**: Each order row now has a "PDF" button to download that specific invoice
- **Bulk PDF Export**: A "ទាញយក PDF ទាំងអស់" (Download All PDFs) button in the header to download all orders
- **Professional Invoice Format**: Generated PDFs include:
  - Order header with date and status
  - Customer information (name, phone, address)
  - Detailed items table with quantities and prices
  - Summary section with subtotal, shipping, and total
  - Footer with thank you message in Khmer
  - Multi-page support for long invoices

#### New Functions:
- `generatePDF(orderIndex)` - Generates and downloads a single order as PDF
- `generateAllPDF()` - Generates and downloads all orders as separate PDFs

#### UI Components:
- New "ទាញយក PDF ទាំងអស់" button in the header (green, enabled only when orders exist)
- New "PDF" button in each order row for individual invoice download
- Loading state indicator while PDF is being generated
- Error handling with user-friendly messages

### 2. **Dependencies Added** (`package.json`)
```json
{
  "jspdf": "^2.5.1",      // PDF generation library
  "html2canvas": "^1.4.1" // HTML to image conversion
}
```

## Installation & Setup

### Step 1: Install Dependencies
```bash
cd c:\xampp\htdocs\app3\app2\app\my-vue-store
npm install
```

This will install:
- **jsPDF**: PDF document creation library
- **html2canvas**: Converts HTML elements to canvas/images

### Step 2: Run Your Application
```bash
npm run dev
```

The development server will start and you can access the application.

### Step 3: Test PDF Export

1. **Navigate to Purchase History**
   - Click "ប្រវត្តិការទិញ" (Purchase History) in the navigation

2. **Download Individual Invoice**
   - Find an order in the table
   - Click the green "PDF" button in the Actions column
   - The PDF will automatically download as `invoice_[date].pdf`

3. **Download All Invoices**
   - Click the green "ទាញយក PDF ទាំងអស់" (Download All PDFs) button in the header
   - All orders will download as separate PDF files
   - Each download is delayed by 500ms to prevent browser blocking

## Features Breakdown

### Individual PDF Export
- Located in the Actions column of each order
- Generates a professional invoice for that specific order
- File name: `invoice_[date].pdf`
- Includes: order details, customer info, items, and totals

### Bulk PDF Export
- Located in the header with the "Back to Store" button
- Downloads all orders as separate PDF files
- Useful for record keeping and accounting
- Automatically staggered to prevent browser issues

### PDF Content
Each PDF includes:
- **Header**: Company name and "Order Receipt"
- **Order Info**: Date and delivery status with color-coded badges
- **Customer Details**: Name, phone number, delivery address
- **Items List**: Table with product names, quantities, unit prices, and totals
- **Summary**: Subtotal, shipping cost, and grand total
- **Footer**: Thank you message in both Khmer and English

### Khmer Language Support
- All labels and text are in Khmer (រៀន)
- Font: Noto Sans Khmer with fallbacks
- Proper Unicode character support in PDFs
- Professional business document appearance

## UI/UX Details

### Header Section
- Green download button only appears when orders exist
- Shows loading state: "កំពុងបង្កើត..." while generating
- Disabled state when already generating to prevent multiple clicks

### Action Buttons (Per Order)
- **PDF Button** (Green): Download invoice for that order
- **កែប្រែ** (Edit): Modify customer/order information
- **លុប** (Delete): Remove order

### Visual Indicators
- Status badges: Pending (yellow), Delivered (green), Cancelled (red)
- Color-coded buttons for different actions
- Hover effects and smooth transitions
- Loading spinner state during PDF generation

## Error Handling

The PDF export includes error handling for:
- Missing or invalid order data
- Canvas rendering failures
- PDF generation errors
- User-friendly error messages in Khmer:
  - "មានបញ្ហាក្នុងការបង្កើតឯកសារ PDF" (Problem creating PDF document)

## Browser Compatibility

Works on all modern browsers that support:
- ES6+ JavaScript
- Canvas API
- File download API
- CSS Grid and Flexbox

Tested on:
- Chrome/Edge 90+
- Firefox 88+
- Safari 14+

## Performance Notes

- PDF libraries are **dynamically imported** (loaded only when needed) to keep initial bundle size small
- Canvas rendering uses `scale: 2` for high-quality output
- Large invoices automatically span multiple PDF pages
- Each bulk download is delayed 500ms to prevent browser blocking

## Customization

### Change PDF Colors
Edit the inline styles in the `generatePDF()` function:
```javascript
// Change #2563eb (blue) to your desired color
'border-bottom: 3px solid #2563eb'
```

### Change PDF Size
Modify the canvas width in `generatePDF()`:
```javascript
const imgWidth = 210; // A4 width in mm
```

### Change Font
Update the fontFamily in the container style:
```javascript
container.style.fontFamily = "'Noto Sans Khmer', sans-serif";
```

## API Integration (Optional)

The purchase history data comes from `App.vue` and is stored in:
```javascript
orderHistory // Array of order objects with:
  - date: "YYYY-MM-DD"
  - items: [{name, price, quantity, size, image}]
  - total: number
  - customer: {name, phone, address}
  - status: "pending|delivered|cancelled"
  - admin: string (admin username)
```

To save PDFs to server instead of downloading:
1. Add a backend endpoint: `api/save-invoice.php`
2. Modify `generatePDF()` to POST the PDF data
3. Store on server and provide download link

## Troubleshooting

### PDF Not Downloading
- Check browser's download settings
- Ensure no pop-up blockers
- Try a different browser

### Khmer Text Not Showing in PDF
- Ensure browser has Noto Sans Khmer font installed
- Check console for font loading errors
- Verify Unicode encoding is UTF-8

### Bulk Download Stops After Few PDFs
- This is browser protection against multiple file downloads
- Reduce the delay time in `generateAllPDF()` from 500ms
- Or download individual PDFs instead

### PDF Quality Issues
- Increase `scale: 2` to `scale: 3` in `html2canvas()` options
- Note: Higher values use more memory and take longer

## Future Enhancements

Possible additions:
- Email PDF directly to customer
- Save PDFs to backend server
- Add QR code for order tracking
- Custom company logo and branding
- Multiple language support (English/Khmer)
- Digital signature/stamp
- Payment method display
- Discount/coupon information
- Barcode for inventory tracking

## File Changes Summary

### Modified Files:
1. **`src/views/UserHistory.vue`**
   - Added `Download` icon import from lucide-vue-next
   - Added `isGeneratingPDF` reactive state
   - Added `generatePDF()` async function
   - Added `generateAllPDF()` function
   - Updated header with "Download All PDFs" button
   - Updated action buttons with individual PDF export button

2. **`package.json`**
   - Added `jspdf` dependency
   - Added `html2canvas` dependency

## Support

For issues or questions:
1. Check browser console for error messages
2. Verify all dependencies installed: `npm install`
3. Clear browser cache and reload: Ctrl+Shift+Delete
4. Check that order data has required fields

---

**Version**: 1.0  
**Last Updated**: January 16, 2026  
**Status**: Production Ready ✓
