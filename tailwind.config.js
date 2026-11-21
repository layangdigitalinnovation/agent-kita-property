/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './resources/**/*.blade.php',
        './resources/**/*.js',
    ],
    theme: {
        extend: {
            colors: {
                brand: {
                    red: '#dc2626', // Primary AKP Brand Red
                    'red-hover': '#b91c1c',
                    'red-dark': '#991b1b',
                    'red-light': '#fef2f2',
                    blue: '#dc2626', // Primary brand accent mapped to red
                    blue2: '#b91c1c',
                    primary: '#dc2626',
                    'primary-hover': '#b91c1c',
                    navy: '#01276e', // AKP Navy Blue from logo
                    'navy-dark': '#0a192f',
                    ink: '#1e293b',
                    muted: '#64748b',
                    line: '#e2e8f0',
                    soft: '#f8fafc', // Softest gray/red-tint background
                },
            },
            fontFamily: {
                sans: ['"Plus Jakarta Sans"', 'Segoe UI', 'Arial', 'sans-serif'],
            },
            boxShadow: {
                card: '0 6px 16px rgba(17,36,79,.07)',
                soft: '0 4px 20px -2px rgba(0,0,0,0.04)',
                'soft-hover': '0 12px 30px -4px rgba(0,0,0,0.08)',
            },
            borderRadius: {
                card: '16px',
            },
        },
    },
    plugins: [],
};
