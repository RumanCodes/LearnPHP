/** @type {import('tailwindcss').Config} */
module.exports = {
  content: {
    files: ["./*.php", "./**/*.php"],
    extract: {
      // Extract from any HTML/PHP element
    }
  },
  safelist: [
    // Force include custom colors
    'primary', 'primary-light', 'primary-dark',
    'text-primary', 'bg-primary', 'border-primary',
    'accent', 'text-accent', 'bg-accent', 'border-accent',
    'code', 'text-code', 'bg-code',
  ],
  theme: {
    extend: {
      fontFamily: {
        sans: ['Inter', 'system-ui', 'sans-serif'],
        mono: ['Fira Code', 'monospace'],
      },
      colors: {
        primary: {
          DEFAULT: '#3B82F6',
          light: '#60A5FA',
          dark: '#1D4ED8',
        },
        accent: '#10B981',
        code: '#1E293B',
      }
    }
  },
  plugins: [],
}