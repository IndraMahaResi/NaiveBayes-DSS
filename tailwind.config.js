/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {
      colors: {
        cream: '#F5F5DC',
        brown: '#8B4513',
        'light-brown': '#D2691E',
        'dark-cream': '#F0EAD6',
      },
    },
  },
  plugins: [],
}
