/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    './*.html',
    './services/*.html',
    './city/*.html',
    './assets/js/*.js',
  ],
  theme: {
    extend: {
      colors: {
        primary:   '#7C3AED',
        'primary-d': '#6D28D9',
        'primary-l': '#8B5CF6',
        charcoal:  '#1f1f1f',
      },
    },
  },
  plugins: [],
}
