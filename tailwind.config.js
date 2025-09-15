/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    screens: {
      sm: '480px',
      md: '550px',
      lg: '976px',
      xl: '1440px'
    },
    extend: {
      boxshadow: {
        'inset-sm': 'inset 0px 0px 4px 2px rgba(0, 0, 0, 0.3)'
      }
    },
  },
  plugins: [
    require('daisyui'),
  ],
}

