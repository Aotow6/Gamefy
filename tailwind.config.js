import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import typography from '@tailwindcss/typography';

export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.vue',
        './resources/js/**/*.js',
    ],
    theme: {
        extend: {
            fontFamily: { sans: ['"Space Grotesk"', ...defaultTheme.fontFamily.sans] },
            colors: {
                game: {
                    // Light backgrounds
                    light:   '#f0edea',
                    white:   '#ffffff',
                    // Dark elements (navbar, sidebar, dark cards)
                    dark:    '#1a1b1f',
                    'dark-2':'#23252b',
                    'dark-3':'#2d3038',
                    // Borders
                    border:       '#e0ddd8',
                    'border-dark':'#2d3038',
                    // Endfield yellow
                    yellow:       '#e8d000',
                    'yellow-light':'#f5e84d',
                    'yellow-dark': '#c4b000',
                    // Text on light bg
                    text:   '#1a1b1f',
                    'text-2':'#555558',
                    muted:  '#9a9898',
                    // Text on dark bg
                    'on-dark':  '#f0edea',
                    'on-dark-2':'#a8a5a0',
                    // Status
                    green:  '#3ab070',
                    danger: '#e04040',
                    orange: '#e07820',
                }
            },
            animation: {
                'fade-in':  'fadeIn 0.3s ease-out',
                'slide-up': 'slideUp 0.25s ease-out',
                'slide-in': 'slideIn 0.2s ease-out',
            },
            keyframes: {
                fadeIn:  { '0%': { opacity: '0' }, '100%': { opacity: '1' } },
                slideUp: { '0%': { opacity: '0', transform: 'translateY(12px)' }, '100%': { opacity: '1', transform: 'translateY(0)' } },
                slideIn: { '0%': { opacity: '0', transform: 'translateX(-8px)' }, '100%': { opacity: '1', transform: 'translateX(0)' } },
            }
        },
    },
    plugins: [forms, typography],
};