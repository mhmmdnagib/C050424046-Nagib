/**
 * Tailwind config: expose semantic color names that map to CSS variables.
 */
module.exports = {
  content: [
    './resources/views/**/*.blade.php',
    './resources/js/**/*.js',
    './resources/css/**/*.css'
  ],
  theme: {
    extend: {
      colors: {
        primary: 'var(--color-primary)',
        'primary-600': 'var(--color-primary-600)',
        secondary: 'var(--color-secondary)',
        accent: 'var(--color-accent)',
        surface: 'var(--color-surface)',
        bg: 'var(--color-bg)',
        muted: 'var(--color-muted)'
      }
    }
  },
  plugins: []
}
