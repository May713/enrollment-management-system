const mix = require('laravel-mix');

/*
 |--------------------------------------------------------------------------
 | Mix Asset Management
 |--------------------------------------------------------------------------
 |
 | Mix provides a clean, fluent API for defining some Webpack build steps
 | for your Laravel application. By default, we are compiling the Sass
 | file for the application as well as bundling up all the JS files.
 |
 */


 mix.scripts([
    'public/js/jquery/jquery.min.js',
    'public/js/jquery/select-2.min.js',
    'public/js/jquery/jquery-ui.min.js',
    'public/js/jquery/jquery.ui.touch-punch-improved.js',
    'public/js/toastr.min.js',
    'public/js/sweetalert2@10.js',
    'public/js/alertify.min.js',
    'public/js/moment.min.js',
    'public/js/daterangepicker.min.js',
    'public/js/app.js',
    'public/js/lab-sent.js',
    'public/js/bootstrap/popper.min.js',
    'public/js/scrollbar/perfect-scrollbar.jquery.min.js',
    'public/js/scrollbar/sparkline.js',
    'public/js/scrollbar/waves.js',
    'public/js/sidebar/sidebarmenu.js',
    'public/js/bootstrap/bootstrap.min.js',
    'public/js/sidebar/custom.min.js',
    'public/js/home/moment.min.js',
    'public/js/user.js',
    'public/summernote/summernote-bs4.js',
    'public/js/text-editor.js',
    'public/js/announcement-report.js',
    'public/js/dynamic-report/base-column/base-column.js'
], 'public/js/all.js');

mix.styles([
    'resources/css/app.css',
    'public/css/app.css',
    'public/css/select-2.min.css',
    'public/css/toastr.min.css',
    'public/css/style.min.css',
    'public/css/common.css',
    'public/css/login.css',
    'public/css/daterange-picker.css',
    'public/css/themify-icons.css',
    'public/summernote/summernote-bs4.min.css',
], 'public/css/all.css');

mix.sass('resources/sass/app.scss', 'public/css/all.css');

