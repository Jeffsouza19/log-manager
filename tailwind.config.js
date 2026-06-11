/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {
      colors: {
        danger: '#FFE9E9',
        success: '#E8FBE8',
        warning: '#FFF3DD',
      },
    },
  },
  safelist: [
    'bg-danger',
    'bg-success',
    'bg-warning',
  ],
  plugins: [],
}
