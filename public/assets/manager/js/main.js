;
(function ($) {
	$.fn.loading = function () {
		var DEFAULTS = {
			backgroundColor: '#b3cef6',
			progressColor: '#4b86db',
			percent: 75,
			duration: 2000
		};

		$(this).each(function () {
			var $target = $(this);

			var opts = {
				backgroundColor: $target.data('color') ? $target.data('color').split(',')[0] : DEFAULTS.backgroundColor,
				progressColor: $target.data('color') ? $target.data('color').split(',')[1] : DEFAULTS.progressColor,
				percent: $target.data('percent') ? $target.data('percent') : DEFAULTS.percent,
				duration: $target.data('duration') ? $target.data('duration') : DEFAULTS.duration
			};
			// console.log(opts);

			$target.append('<div class="background"></div><div class="rotate"></div><div class="left"></div><div class="right"></div><div class=""><span>' + opts.percent + '%</span></div>');

			$target.find('.background').css('background-color', opts.backgroundColor);
			$target.find('.left').css('background-color', opts.backgroundColor);
			$target.find('.rotate').css('background-color', opts.progressColor);
			$target.find('.right').css('background-color', opts.progressColor);

			var $rotate = $target.find('.rotate');
			setTimeout(function () {
				$rotate.css({
					'transition': 'transform ' + opts.duration + 'ms linear',
					'transform': 'rotate(' + opts.percent * 3.6 + 'deg)'
				});
			}, 1);

			if (opts.percent > 50) {
				var animationRight = 'toggle ' + opts.duration / opts.percent * 50 + 'ms step-end';
				var animationLeft = 'toggle ' + opts.duration / opts.percent * 50 + 'ms step-start';
				$target.find('.right').css({
					animation: animationRight,
					opacity: 1
				});
				$target.find('.left').css({
					animation: animationLeft,
					opacity: 0
				});
			}
		});
	};
})(jQuery);;!function (t) {
  t(document).ready(function () {
    t(".button-collapse").sideNav(), t("select").material_select(), t(".datepicker").pickadate({ selectYears: 20 }), t(".slimscroll").each(function () {
      var e = t(this),
          a = {};t.extend(a, e.data()), e.slimScroll(a);
    }), t("pre").each(function () {
      var e = t(this),
          a = e.children("code").eq(0);e.addClass("prettyprint"), e.addClass(a.attr("class")), e.attr("data-language", a.attr("class")), e.html(a.html().trim());
    }), t("pre").length > 0 && prettyPrint();
  });
}(jQuery);;(function ($) {

  $("body").delegate("form[role='AjaxForm']", "submit", function () {

    var $this = $(this),
        action = $this.attr("action"),
        method = $this.attr("method"),
        inputs = $this.find("input:not(:file):not(:submit):not(:checkbox) , textarea, select, input:hidden, input:checked"),
        files = $this.find("input:file"),
        flags = {},
        content = new FormData();

    //  Loop & append inputs
    for (let i = 0; i < inputs.length; ++i) {
      content.append($(inputs[i]).attr("name"), $(inputs[i]).val()); // Add all fields automatic
    }

    //  Loop & append files with file data
    if (files.length) {
      for (let i = 0; i < files.length; ++i) {
        if (files[i].files[i] != undefined) {
          content.append(files.eq(i).attr("name"), files[i].files[i], files[i].files[i].name); // add files if exits
        }
      }
    }

    //  Submit data
    $.ajax({
      url: action, //  Action  ( PHP SCRIPT )
      type: method, //  Method
      data: content, //  Data Created
      processData: false, //  Tell jQuery not to process the data
      contentType: false, //  Tell jQuery not to set contentType
      dataType: "json", //  Accept JSON response
      cache: false, //  Disale Cashing,
      success: function (response) {
        // Redirect
        if (response.redirect) {
          Materialize.toast(response.title, response.time, response.toast, function () {
            document.location = response.redirect;
          });
        } else {
          Materialize.toast(response.title, response.time, response.toast);
        }

        return false;
      },
      error: function () {
        Materialize.toast(response.title, response.time, response.toast);
      }
    });

    return false;
  }).delegate(".input-field label", "click", function (e) {
    $(this).parent().find("input:checkbox").click();
  }).delegate("select[checkbox]", "change", function (e) {
    let checkbox = $(this).attr("checkbox"),
        chs = $("input:checkbox[name='" + checkbox + "']");
    $.ajax({
      url: $(this).data("ajax"),
      type: "POST",
      data: { 'content': $(this).val() },
      success: function (response) {
        chs.removeAttr("checked");
        response.data.forEach(function (val) {
          chs.filter("[value='" + val + "']").attr("checked", true);
        });
      }
    });
  }).delegate("[data-href]", "click", function (e) {
    document.location = $(this).data("href");
  }).delegate("[data-download]", "click", function (e) {
    $.ajax({
      url: "/request/file/" + $(this).data("download"),
      type: "GET",
      success: function (response) {
        if (response) {
          if (response.redirect) {
            Materialize.toast(response.title, response.time, response.toast, function () {
              document.location = response.redirect;
            });
          } else {
            Materialize.toast(response.title, response.time, response.toast);
          }
        }
        return false;
      },
      error: function () {
        Materialize.toast(response.title, response.time, response.toast);
      }
    });
  });

  let $ModalTrigger = $('[data-ajax]');

  /********************************
  Modal Templating
  ********************************/
  if ($ModalTrigger.length) {
    $ModalTrigger.each(function () {
      const $this = $(this);

      $this.on("click", function () {
        $.ajax({
          url: $(this).data("ajax"),
          type: "GET",
          processData: false,
          contentType: false,
          dataType: "json",
          cache: false,
          success: function (response) {
            $('#modal-results').html(response.data);
            $('select').material_select(); // fixing select
            $('#dynamic-modal').openModal();
            datepikr();
          }
        });
        return false;
      });
    });
  }

  if ($(".progress-bar").length) {
    $(".progress-bar").loading();
  }

  if ($('.datepicker').length) {
    datepikr();
  }

  function datepikr() {
    $('.datepicker').pickadate({
      selectMonths: true,
      selectYears: 15,
      format: 'mm/dd/yyyy'
    });
  }
})(jQuery);;!function (t) {
  t(document).ready(function () {
    var e = document.getElementById("range-input");noUiSlider.create(e, { start: [20, 80], connect: !0, step: 1, range: { min: 0, max: 100 }, format: wNumb({ decimals: 0 }) }), t("input#input_text, textarea#textarea1").characterCounter();
  });
}(jQuery);;!function (a) {
  a.fn.dataTableExt.oStdClasses.sPageButton = "btn-flat small waves-effect", a(document).ready(function () {
    a(".datatable").each(function () {
      var e = a(this);e.DataTable({ fnInitComplete: function (a, t) {
          var l = e.parents(".dataTables_wrapper").eq(0);l.find(".dataTables_length").addClass("input-field"), l.find(".dataTables_length label select").prependTo(l.find(".dataTables_length")), l.find(".dataTables_length select").material_select(), l.find(".dataTables_filter").addClass("input-field"), l.find(".dataTables_filter").addClass("without-search-bar"), l.find(".dataTables_filter label input").prependTo(l.find(".dataTables_filter"));
        }, language: { lengthMenu: "Per page: _MENU_" }, dom: "<'row no-gutter'	<'col s12 m2'l>	<'col s12 offset-m6 m4'f>><''tr><'row no-gutter'	<'col s12 m4'i>	<'col s12 m8'p>>" });
    });
  });
}(jQuery);;!function (l) {
  l(document).ready(function () {
    l(".slider").slider({ full_width: !0 }), l(".carousel.carousel-slider").carousel({ full_width: !0 }), l(".carousel").carousel();
  });
}(jQuery);;!function (a) {
  a(".modal-trigger").leanModal();
}(jQuery);;!function (e) {
  e(document).ready(function () {
    var e = [{ selector: "#staggered-test", offset: 50, callback: function () {
        Materialize.toast("This is our ScrollFire Demo!", 1500);
      } }, { selector: "#staggered-test", offset: 205, callback: function () {
        Materialize.toast("Please continue scrolling!", 1500);
      } }, { selector: "#staggered-test", offset: 500, callback: function () {
        Materialize.showStaggeredList("#staggered-test");
      } }];Materialize.scrollFire(e);
  });
}(jQuery);;!function (i) {
  i.fn.Lock = function (c) {
    var s = { zIndex: "9995", background: "rgba(249,249,249,1)", size: "medium" },
        c = c || {};i.extend(s, c);var l = "";return l += '<div class="preloader-wrapper active">', l += '	<div class="spinner-layer spinner-blue">', l += '		<div class="circle-clipper left">', l += '			<div class="circle"></div>', l += "		</div>", l += '		<div class="gap-patch">', l += '			<div class="circle"></div>', l += "		</div>", l += '		<div class="circle-clipper right">', l += '			<div class="circle"></div>', l += "		</div>", l += "	</div>", l += '	<div class="spinner-layer spinner-red">', l += '		<div class="circle-clipper left">', l += '			<div class="circle"></div>', l += "		</div>", l += '		<div class="gap-patch">', l += '			<div class="circle"></div>', l += "		</div>", l += '		<div class="circle-clipper right">', l += '			<div class="circle"></div>', l += "		</div>", l += "	</div>", l += '	<div class="spinner-layer spinner-yellow">', l += '		<div class="circle-clipper left">', l += '			<div class="circle"></div>', l += "		</div>", l += '		<div class="gap-patch">', l += '			<div class="circle"></div>', l += "		</div>", l += '		<div class="circle-clipper right">', l += '			<div class="circle"></div>', l += "		</div>", l += "	</div>", l += '	<div class="spinner-layer spinner-green">', l += '		<div class="circle-clipper left">', l += '			<div class="circle"></div>', l += "		</div>", l += '		<div class="gap-patch">', l += '			<div class="circle"></div>', l += "		</div>", l += '		<div class="circle-clipper right">', l += '			<div class="circle"></div>', l += "		</div>", l += "	</div>", l += "</div>", this.each(function () {
      var c = i(this);if (0 === c.find(".lock").length) {
        var d = i("<div>", { "class": "lock valign-wrapper", css: { display: "none", position: c.is(i("body")) ? "fixed" : "absolute", zIndex: s.zIndex, top: "0px", right: "0px", bottom: "0px", left: "0px", cursor: "wait", background: s.background } }),
            e = i("<div>", { "class": "valign center", css: { width: "100%" } });e.html(l), d.html(e), c.prepend(d), e.find(".preloader-wrapper").addClass(s.size);
      }c.find(".lock").stop().fadeIn(400);
    });
  }, i.fn.Unlock = function () {
    return this.each(function () {
      var c = i(this);c.find(".lock").stop().fadeOut(300, function () {
        i(this).remove();
      });
    });
  };
}(jQuery);;!function (c) {
  c.randomID = function (c, t) {
    c = c || 10, t = t || "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789";for (var e = "", n = 0; c > n; n++) {
      var o = Math.floor(Math.random() * t.length);e += t.substring(o, o + 1);
    }return e;
  }, c.isValidSelector = function (t) {
    try {
      c(t);
    } catch (e) {
      return !1;
    }return !0;
  }, c(document).ready(function () {
    c(".scrollToTop").click(function () {
      return c("html, body").animate({ scrollTop: 0 }, 300), !1;
    }), c(document).on("click", ".classToggle", function () {
      var t = c(this),
          e = c(t.data("target")),
          n = t.data("class");e.hasClass(n) ? e.removeClass(n) : e.addClass(n);
    }), c(document).on("click", ".checkAll", function () {
      var t = c(this),
          e = c(t.data("target"));e.prop("checked", !0);
    }), c(document).on("click", ".checkNone", function () {
      var t = c(this),
          e = c(t.data("target"));e.prop("checked", !1);
    }), c(document).on("change", ".checkToggle", function () {
      var t = c(this),
          e = c(t.data("target"));t.is(":checked") ? e.prop("checked", !0) : e.prop("checked", !1);
    });
  });
}(jQuery);console.clear();