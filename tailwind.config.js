/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./*.php",
    "./pages/*.php",
    "./includes/*.php",
    "./api/*.php",
    "./assets/js/*.js"
  ],
  theme: {
    extend: {
      fontFamily: {
        'poppins': ['Poppins', 'sans-serif'],
        'inter': ['Inter', 'sans-serif']
      },
      colors: {
        'resort-blue': '#667eea',
        'resort-purple': '#764ba2',
        'resort-green': '#4ade80',
        'resort-sand': '#f5f5dc',
        'resort-ocean': '#1e40af'
      }
    },
  },
  plugins: [],
}
