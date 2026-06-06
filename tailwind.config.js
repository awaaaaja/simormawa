/** @type {import('tailwindcss').Config} */
export default {
  content: [
    './resources/**/*.blade.php',
    './resources/**/*.js',
    './resources/**/*.vue',
    './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
  ],
  theme: {
    extend: {
      colors: {
        primary: {
          50: '#eef7ff',
          100: '#d9edff',
          500: '#0b80ff',
          600: '#0069d9',
          700: '#0055b3',
          900: '#062b55',
        },
        navy: '#071527',
        soft: '#f5f8fc',
      },
      fontFamily: {
        sans: ['Inter', 'ui-sans-serif', 'system-ui'],
      },
      boxShadow: {
        soft: '0 18px 60px rgba(7, 21, 39, 0.10)',
        glow: '0 24px 80px rgba(11, 128, 255, 0.25)',
      },
    },
  },
  plugins: [],
}
