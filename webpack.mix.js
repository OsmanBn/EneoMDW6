let mix = require('laravel-mix');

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

mix
  .js('resources/js/app.js', 'public/js/app_vue.js')
  .copy('resources/plugins/datatables/dataTables.bootstrap.js', 'public/plugins/datatables/')
  .copy('resources/plugins/datatables/dataTables.responsive.min.js', 'public/plugins/datatables/')
  .copy('resources/plugins/datatables/jquery.dataTables.min.js', 'public/plugins/datatables/')
  .copy('resources/plugins/magnific-popup/dist/jquery.magnific-popup.min.js', 'public/plugins/magnific-popup/dist/')
  .copy('resources/plugins/magnific-popup/dist/magnific-popup.css', 'public/plugins/magnific-popup/dist/')
  .copy('resources/plugins/datatables/jquery.dataTables.min.css', 'public/plugins/datatables/')
  .copy('resources/plugins/datatables/responsive.bootstrap.min.css', 'public/plugins/datatables/')
  .combine(
    [

      'resources/lib/js/detect.js',
      'resources/lib/js/fastclick.js',
      'resources/lib/js/jquery.slimscroll.js',
      'resources/lib/js/jquery.blockUI.js',
      'resources/lib/js/waves.js',
      'resources/lib/js/wow.min.js',
      'resources/lib/js/jquery.nicescroll.js',
      'resources/lib/js/jquery.scrollTo.min.js',
      'resources/lib/js/jquery.core.js',
      'resources/lib/js/jquery.app.js',
    ],
    'public/js/app.js')
  .less('resources/less/app.less', 'public/css')
  .options({
    processCssUrls: false
  });
/*.copy('resources/images/!*.*', 'public/images')
.copy('resources/images/big/!*.*', 'public/images/big')
.copy('resources/images/brand/!*.*', 'public/images/brand')
.copy('resources/images/email/!*.*', 'public/images/email')
.copy('resources/images/gallery/!*.*', 'public/images/gallery')
.copy('resources/images/products/!*.*', 'public/images/products')
.copy('resources/images/small/!*.*', 'public/images/small')
.copy('resources/images/users/!*.*', 'public/images/users');
*/