/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    './*.html',
    './*.php',
    './includes/*.php',
    './services/*.html',
    './services/*.php',
    './city/*.html',
    './city/*.php',
    './assets/js/*.js',
  ],
  theme: {
    extend: {
      colors: {
        primary:   '#DC2626',
        'primary-d': '#B91C1C',
        'primary-l': '#EF4444',
        charcoal:  '#0F172A',
      },
    },
  },
  plugins: [],
}
