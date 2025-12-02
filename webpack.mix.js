const mix = require('laravel-mix');

/*
 |--------------------------------------------------------------------------
 | Mix Asset Management
 |--------------------------------------------------------------------------
 |
 | Mix provides a clean, fluent API for defining some Webpack build steps
 | for your Laravel applications. By default, we are compiling the CSS
 | file for the application as well as bundling up all the JS files.
 |
 */

 mix.styles([ 'public/assets/css/vendors/bootstrap.css',
 'public/assets/css/style.css',
 'public/assets/css/color-1.css',
 'public/assets/css/responsive.css' ],
 'public/assets/css/styles.css').version();
