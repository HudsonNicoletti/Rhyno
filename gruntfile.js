module.exports = function(grunt){
    grunt.initConfig({

        concat: {
          options: {
            separator: ';',
          },
          target: {
           files: [
             { dest:  'public/assets/manager/js/main.js', src: 'public/assets/manager/js/compiled/*.js' }
           ]
          }
        }
    });

    grunt.loadNpmTasks('grunt-contrib-concat');
    grunt.registerTask('default', ['concat']);
}
