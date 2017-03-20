module.exports = function(grunt){
  grunt.initConfig({

    sass: {
      dist: {
        options: {
          style: 'compressed'   // nested, compact, compressed, expanded.
        },
        files: {
          '../public/assets/manager/styles/main.css': 'styles/main.sass',
        }
      }
    },

    postcss: {
      options: {
        map: true,
        processors: [
          require('autoprefixer-core')({
            browsers: ['last 2 versions']
          })
        ]
      },
      dist: {
        src: '../public/assets/manager/styles/*.css'
      }
    },

    rucksack: {
      compile: {
        files: {
          '../public/assets/manager/styles/main.css': '../public/assets/manager/styles/main.css'
        }
      }
    },

    cssmin: {
      options: {
          keepSpecialComments: 0
      },
      target: {
        files: {
          '../public/assets/manager/styles/main.css': ['../public/assets/manager/styles/main.css']
        }
      }
    },

    uglify: {
      my_target: {
        files: {
          '../public/assets/manager/scripts/app.min.js': ['scripts/app.js']
        }
      }
    },

    watch: {
      sass:
      {
        files: ['styles/*.sass','styles/*/*.sass'],
        tasks: ['sass','rucksack','postcss:dist','cssmin'],
        options: {
          livereload: true,
        }
      },
      js:
      {
        files: ['scripts/*.js','scripts/*/*.js'],
        tasks: ['uglify'],
        options: {
          livereload: true,
        }
      },
      html:
      {
        files: [
          '../apps/*/controllers/*.php',
          '../apps/*/views/*.phtml',
          '../apps/*/views/*/*.phtml',
        ],
        options: {
          livereload: true,
        }
      }
    },

  });

  grunt.loadNpmTasks('grunt-contrib-concat');
  grunt.loadNpmTasks('grunt-contrib-watch');
  grunt.loadNpmTasks('grunt-contrib-uglify');
  grunt.loadNpmTasks('grunt-contrib-sass');
  grunt.loadNpmTasks('grunt-contrib-cssmin');
  grunt.loadNpmTasks('grunt-rucksack');
  grunt.loadNpmTasks('grunt-postcss');
  grunt.registerTask('default', ['watch']);
}
