/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './app/Livewire/**/*.php',
        './app/Http/Livewire/**/*.php',
        './packages/*/src/views/**/*.blade.php',
        './packages/*/src/livewire/**/*.php',
        './packages/*/src/livewire/**/*.blade.php',
        // Livewire tự sinh HTML pagination với class Tailwind khi
        // pagination_theme = 'tailwind' — phải quét để CSS có sẵn các class đó.
        './vendor/livewire/livewire/src/Features/SupportPagination/views/*.blade.php',
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                serif: ['"Noto Serif Display"', 'Georgia', 'serif'],
            },
            colors: {
                brand: {
                    50: '#faf6f0',
                    100: '#f5ebe0',
                    200: '#e5dec9',
                    300: '#d4a373',
                    400: '#a08055',
                    500: '#8b5e34',
                    600: '#6f4a2b',
                    700: '#4a2c11',
                    800: '#3d2914',
                    900: '#1a1512',
                },
            },
        },
    },
    plugins: [],
};
