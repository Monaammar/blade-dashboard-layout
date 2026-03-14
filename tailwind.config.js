/** @type {import('tailwindcss').Config} */
export default {
  // تفعيل الـ Dark Mode عن طريق إضافة class="dark" للـ html أو body
  darkMode: 'class', 
  
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],

  theme: {
    extend: {
      colors: {
        // الألوان المستخرجة من تصميم Figma الخاص بكِ
        brand: {
          orange: '#FF8000',
        },
        sidebar: {
          light: '#F2F2F2',
          dark: '#1A1A1A',
          border: '#E5E5E5',
        },
        text: {
          main: '#0D0D0D',     // اللون الأسود الأساسي (Figma: #0D0D0D)
          muted: '#737373',    // الرمادي للأيقونات/النصوص العادية
          sub: '#666666',      // لون العناصر الفرعية (Sub-menu)
          darkMuted: '#A3A3A3' // رمادي مخصص للوضع الليلي
        }
      },
      // إضافة مقاسات العرض الخاصة بالـ Sidebars
      width: {
        'sidebar-main': '229px',
        'sidebar-nav': '76px',
      }
    },
  },

  plugins: [],
}