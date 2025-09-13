/** @type {import('tailwindcss').Config} */

module.exports = {
    content: ["./*.php"],
    theme: {
        extend: {
            colors: {
                'custom-dark': '#ff3737',
            },
            boxShadow: {
                'custom-dark': '0 4px 6px -1px rgba(255, 55, 55, 0.3), 0 2px 4px -2px rgba(255, 55, 55, 0.2)',
            },
        },
    },
    plugins: [],
};
