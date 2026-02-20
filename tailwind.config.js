/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
        './resources/**/*.vue',
    ],
    theme: {
    extend: {
        backdropBlur: {
        'glass': '20px',
      },
      fontFamily: {
        judson: ['"Judson"', 'serif'],
        poppins: ['Poppins', 'sans-serif'],
      },
    },
  },
    plugins: [],
}
