const colors = require('tailwindcss/colors')

module.exports = {
    darkMode: 'class',
    purge: [
        './resources/**/*.blade.php',
    ],
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './vendor/wire-elements/modal/src/ModalComponent.php',
        './vendor/filament/**/*.blade.php',
    ],

    safelist: [
        'sm:max-w-sm',
        'sm:max-w-md',
        'md:max-w-lg',
        'md:max-w-xl',
        'lg:max-w-2xl',
        'lg:max-w-3xl',
        'xl:max-w-4xl',
        'xl:max-w-5xl',
        '2xl:max-w-6xl',
        '2xl:max-w-7xl'
    ],
    theme: {
        extend: {
            colors: {
                danger: colors.rose,
                primary: colors.blue,
                success: colors.green,
                warning: colors.yellow,
            },height: {
                post_image_xl: "calc((((100vw * 2)/3) * 9)/32)",
                post_image_lg: "calc((((100vw * 4)/5) * 9)/32)",
                post_image: "calc((100vw * 9)/32)",
                admin_master: "94vh",
            },
        },
    },
}
