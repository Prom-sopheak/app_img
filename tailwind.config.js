/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./index.html",
    "./src/**/*.{vue,js,ts,jsx,tsx}",
  ],
  theme: {
    extend: {
      fontFamily: {
        // កំណត់ហ្វុន Khmer fonts ជាហ្វុនចម្បង - សំខាន់សម្រាប់ការបង្ហាញអក្សរខ្មែរឱ្យត្រឹមត្រូវ
        sans: ['Noto Sans Khmer', 'Kantumruy Pro', 'Battambang', 'sans-serif'],
        khmer: ['Noto Sans Khmer', 'Kantumruy Pro', 'Battambang', 'sans-serif'],
        'khmer-heading': ['Koulen', 'Bayon', 'Noto Sans Khmer', 'sans-serif'],
      },
      colors: {
        // អ្នកអាចបន្ថែមពណ៌ដែលអ្នកប្រើញឹកញាប់នៅទីនេះ
        primary: {
          50: '#eff6ff',
          100: '#dbeafe',
          200: '#bfdbfe',
          300: '#93c5fd',
          400: '#60a5fa',
          500: '#3b82f6',
          600: '#2563eb', // ពណ៌ Blue-600 ដែលប្រើក្នុង Project
          700: '#1d4ed8',
          800: '#1e40af',
          900: '#1e3a8a',
        },
      },
      borderRadius: {
        // កម្រិតភាពកោងពិសេសសម្រាប់ Card Design របស់អ្នក
        '4xl': '2rem',
        '5xl': '2.5rem',
      },
    },
  },
  plugins: [],
}