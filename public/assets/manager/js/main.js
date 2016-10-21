// jQuery Mask Plugin v1.14.0
// github.com/igorescobar/jQuery-Mask-Plugin
(function (b) {
  "function" === typeof define && define.amd ? define(["jquery"], b) : "object" === typeof exports ? module.exports = b(require("jquery")) : b(jQuery || Zepto);
})(function (b) {
  var y = function (a, e, d) {
    var c = { invalid: [], getCaret: function () {
        try {
          var r,
              b = 0,
              e = a.get(0),
              d = document.selection,
              f = e.selectionStart;if (d && -1 === navigator.appVersion.indexOf("MSIE 10")) r = d.createRange(), r.moveStart("character", -c.val().length), b = r.text.length;else if (f || "0" === f) b = f;return b;
        } catch (g) {}
      }, setCaret: function (r) {
        try {
          if (a.is(":focus")) {
            var c,
                b = a.get(0);b.setSelectionRange ? (b.focus(), b.setSelectionRange(r, r)) : (c = b.createTextRange(), c.collapse(!0), c.moveEnd("character", r), c.moveStart("character", r), c.select());
          }
        } catch (e) {}
      }, events: function () {
        a.on("keydown.mask", function (c) {
          a.data("mask-keycode", c.keyCode || c.which);
        }).on(b.jMaskGlobals.useInput ? "input.mask" : "keyup.mask", c.behaviour).on("paste.mask drop.mask", function () {
          setTimeout(function () {
            a.keydown().keyup();
          }, 100);
        }).on("change.mask", function () {
          a.data("changed", !0);
        }).on("blur.mask", function () {
          n === c.val() || a.data("changed") || a.trigger("change");a.data("changed", !1);
        }).on("blur.mask", function () {
          n = c.val();
        }).on("focus.mask", function (a) {
          !0 === d.selectOnFocus && b(a.target).select();
        }).on("focusout.mask", function () {
          d.clearIfNotMatch && !p.test(c.val()) && c.val("");
        });
      }, getRegexMask: function () {
        for (var a = [], c, b, d, f, l = 0; l < e.length; l++) (c = g.translation[e.charAt(l)]) ? (b = c.pattern.toString().replace(/.{1}$|^.{1}/g, ""), d = c.optional, (c = c.recursive) ? (a.push(e.charAt(l)), f = { digit: e.charAt(l), pattern: b }) : a.push(d || c ? b + "?" : b)) : a.push(e.charAt(l).replace(/[-\/\\^$*+?.()|[\]{}]/g, "\\$&"));a = a.join("");f && (a = a.replace(new RegExp("(" + f.digit + "(.*" + f.digit + ")?)"), "($1)?").replace(new RegExp(f.digit, "g"), f.pattern));return new RegExp(a);
      }, destroyEvents: function () {
        a.off("input keydown keyup paste drop blur focusout ".split(" ").join(".mask "));
      }, val: function (c) {
        var b = a.is("input") ? "val" : "text";if (0 < arguments.length) {
          if (a[b]() !== c) a[b](c);b = a;
        } else b = a[b]();return b;
      }, getMCharsBeforeCount: function (a, c) {
        for (var b = 0, d = 0, f = e.length; d < f && d < a; d++) g.translation[e.charAt(d)] || (a = c ? a + 1 : a, b++);return b;
      }, caretPos: function (a, b, d, h) {
        return g.translation[e.charAt(Math.min(a - 1, e.length - 1))] ? Math.min(a + d - b - h, d) : c.caretPos(a + 1, b, d, h);
      }, behaviour: function (d) {
        d = d || window.event;c.invalid = [];var e = a.data("mask-keycode");if (-1 === b.inArray(e, g.byPassKeys)) {
          var m = c.getCaret(),
              h = c.val().length,
              f = c.getMasked(),
              l = f.length,
              k = c.getMCharsBeforeCount(l - 1) - c.getMCharsBeforeCount(h - 1),
              n = m < h;c.val(f);n && (8 !== e && 46 !== e && (m = c.caretPos(m, h, l, k)), c.setCaret(m));return c.callbacks(d);
        }
      }, getMasked: function (a, b) {
        var m = [],
            h = void 0 === b ? c.val() : b + "",
            f = 0,
            l = e.length,
            k = 0,
            n = h.length,
            q = 1,
            p = "push",
            u = -1,
            t,
            w;d.reverse ? (p = "unshift", q = -1, t = 0, f = l - 1, k = n - 1, w = function () {
          return -1 < f && -1 < k;
        }) : (t = l - 1, w = function () {
          return f < l && k < n;
        });for (; w();) {
          var x = e.charAt(f),
              v = h.charAt(k),
              s = g.translation[x];if (s) v.match(s.pattern) ? (m[p](v), s.recursive && (-1 === u ? u = f : f === t && (f = u - q), t === u && (f -= q)), f += q) : s.optional ? (f += q, k -= q) : s.fallback ? (m[p](s.fallback), f += q, k -= q) : c.invalid.push({ p: k,
            v: v, e: s.pattern }), k += q;else {
            if (!a) m[p](x);v === x && (k += q);f += q;
          }
        }h = e.charAt(t);l !== n + 1 || g.translation[h] || m.push(h);return m.join("");
      }, callbacks: function (b) {
        var g = c.val(),
            m = g !== n,
            h = [g, b, a, d],
            f = function (a, b, c) {
          "function" === typeof d[a] && b && d[a].apply(this, c);
        };f("onChange", !0 === m, h);f("onKeyPress", !0 === m, h);f("onComplete", g.length === e.length, h);f("onInvalid", 0 < c.invalid.length, [g, b, a, c.invalid, d]);
      } };a = b(a);var g = this,
        n = c.val(),
        p;e = "function" === typeof e ? e(c.val(), void 0, a, d) : e;g.mask = e;g.options = d;g.remove = function () {
      var b = c.getCaret();c.destroyEvents();c.val(g.getCleanVal());c.setCaret(b - c.getMCharsBeforeCount(b));return a;
    };g.getCleanVal = function () {
      return c.getMasked(!0);
    };g.getMaskedVal = function (a) {
      return c.getMasked(!1, a);
    };g.init = function (e) {
      e = e || !1;d = d || {};g.clearIfNotMatch = b.jMaskGlobals.clearIfNotMatch;g.byPassKeys = b.jMaskGlobals.byPassKeys;g.translation = b.extend({}, b.jMaskGlobals.translation, d.translation);g = b.extend(!0, {}, g, d);p = c.getRegexMask();!1 === e ? (d.placeholder && a.attr("placeholder", d.placeholder), a.data("mask") && a.attr("autocomplete", "off"), c.destroyEvents(), c.events(), e = c.getCaret(), c.val(c.getMasked()), c.setCaret(e + c.getMCharsBeforeCount(e, !0))) : (c.events(), c.val(c.getMasked()));
    };g.init(!a.is("input"));
  };b.maskWatchers = {};var A = function () {
    var a = b(this),
        e = {},
        d = a.attr("data-mask");a.attr("data-mask-reverse") && (e.reverse = !0);a.attr("data-mask-clearifnotmatch") && (e.clearIfNotMatch = !0);"true" === a.attr("data-mask-selectonfocus") && (e.selectOnFocus = !0);if (z(a, d, e)) return a.data("mask", new y(this, d, e));
  },
      z = function (a, e, d) {
    d = d || {};var c = b(a).data("mask"),
        g = JSON.stringify;a = b(a).val() || b(a).text();try {
      return "function" === typeof e && (e = e(a)), "object" !== typeof c || g(c.options) !== g(d) || c.mask !== e;
    } catch (n) {}
  };b.fn.mask = function (a, e) {
    e = e || {};var d = this.selector,
        c = b.jMaskGlobals,
        g = c.watchInterval,
        c = e.watchInputs || c.watchInputs,
        n = function () {
      if (z(this, a, e)) return b(this).data("mask", new y(this, a, e));
    };b(this).each(n);d && "" !== d && c && (clearInterval(b.maskWatchers[d]), b.maskWatchers[d] = setInterval(function () {
      b(document).find(d).each(n);
    }, g));return this;
  };b.fn.masked = function (a) {
    return this.data("mask").getMaskedVal(a);
  };b.fn.unmask = function () {
    clearInterval(b.maskWatchers[this.selector]);delete b.maskWatchers[this.selector];return this.each(function () {
      var a = b(this).data("mask");a && a.remove().removeData("mask");
    });
  };b.fn.cleanVal = function () {
    return this.data("mask").getCleanVal();
  };b.applyDataMask = function (a) {
    a = a || b.jMaskGlobals.maskElements;(a instanceof b ? a : b(a)).filter(b.jMaskGlobals.dataMaskAttr).each(A);
  };var p = { maskElements: "input,td,span,div",
    dataMaskAttr: "*[data-mask]", dataMask: !0, watchInterval: 300, watchInputs: !0, useInput: function (a) {
      var b = document.createElement("div"),
          d;a = "on" + a;d = a in b;d || (b.setAttribute(a, "return;"), d = "function" === typeof b[a]);return d;
    }("input"), watchDataMask: !1, byPassKeys: [9, 16, 17, 18, 36, 37, 38, 39, 40, 91], translation: { 0: { pattern: /\d/ }, 9: { pattern: /\d/, optional: !0 }, "#": { pattern: /\d/, recursive: !0 }, A: { pattern: /[a-zA-Z0-9]/ }, S: { pattern: /[a-zA-Z]/ } } };b.jMaskGlobals = b.jMaskGlobals || {};p = b.jMaskGlobals = b.extend(!0, {}, p, b.jMaskGlobals);
  p.dataMask && b.applyDataMask();setInterval(function () {
    b.jMaskGlobals.watchDataMask && b.applyDataMask();
  }, p.watchInterval);
});;;
(function ($) {
	$.fn.loading = function () {
		var DEFAULTS = {
			backgroundColor: '#b3cef6',
			progressColor: '#4b86db',
			percent: 0,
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

  function AjaxForm(form) {
    let $this = $(form),
        action = $this.attr("action"),
        method = $this.attr("method"),
        inputs = $this.find("input:not(:file):not(:submit):not(:checkbox) , textarea, select, input:hidden, input:checked"),
        files = $this.find("input:file"),
        flags = {},
        content = new FormData();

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

    $.ajax({
      url: action,
      type: method,
      data: content,
      processData: false,
      contentType: false,
      dataType: "json",
      cache: false,
      success: function (response) {

        Materialize.toast(response.title, response.time, response.toast, function () {
          response.redirect ? document.location = response.redirect : null;
        });

        return false;
      },
      error: function () {
        Materialize.toast(response.title, response.time, response.toast);
      }
    });
  }

  function currencyFormat(n, currency) {
    return currency + " " + n.toFixed(2).replace(/(\d)(?=(\d{3})+\.)/g, "$1.");
  }

  $("body").delegate("form[role='AjaxForm']", "submit", function () {
    AjaxForm(this);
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
  }).delegate("[data-disabler]", "click", function () {
    var $this = $(this),
        target = $this.data("disabler"),
        sib = $("[data-disable='" + target + "']");

    if ($this.is(":checked")) {
      sib.each(function (i) {
        $(this).removeAttr("disabled");
      });
    } else {
      sib.each(function (i) {
        $(this).prop('checked', false).attr("disabled", "disabled");
      });
    }
  }).delegate("[data-submit]", "click", function () {
    $(this).parent("form").submit();
  });

  if ($("[data-convert]").length) {

    $.ajax({
      url: "/currencyRates",
      type: "GET",
      success: function (r) {
        const currency = $("[data-convert]").eq(0).data('currency'),
              rate = r.rates[currency];

        $("[data-convert]").each(function () {
          const $this = $(this);
          $this.ready(function () {
            let value = $this.data("convert") / 100;

            if (!rate) {
              $this.attr("data-tooltip", currencyFormat(value, "$") + " " + r.base);
              $this.text(currencyFormat(value, "$") + " " + r.base);
            } else {
              $this.attr("data-tooltip", currencyFormat(value, "$") + " " + r.base);
              $this.text(currencyFormat(value * rate, "$") + " " + currency);
            }
          });
        });
      },
      error: function (r) {
        Materialize.toast(response.title, response.time, response.toast);
      }
    });
  }

  if (window.location.hash) {
    var title,
        time = 2200,
        toast = "error";
    switch (window.location.hash) {
      case "#card-error":
        title = "Sorry, there was a problem with your card.";
        break;
      case "#api-error":
        title = "Sorry, there was a problem with the API.";
        break;
      case "#error":
        title = "Sorry, there was an internal error.";
        break;
      case "#not-approved":
        title = "Sorry, there was a problem. Your request was not approved.";
        break;
      case "#success":
        title = "Processed successfully!";
        toast = "success";
        break;
    }
    Materialize.toast(title, time, toast);
  }

  const $ModalTrigger = $('[data-ajax]');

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
            maskup();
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

  if ($("[data-mask]").length) {
    maskup();
  }

  if ($(".stripe-toggle").length) {
    $(".stripe-toggle").on("click", function () {
      $(".stripe-button-el").trigger("click");
    });
  }

  function datepikr() {
    $('.datepicker').pickadate({
      selectMonths: true,
      selectYears: 15,
      format: 'mm/dd/yyyy'
    });
  }

  function maskup() {
    let $this = $("[data-mask]");

    $this.each(function () {
      let mask = $(this).data("mask"),
          reverse = $(this).data("mask-reverse");
      $(this).mask(mask, {
        "reverse": reverse
      });
    });
  }
})(jQuery);;!function (l) {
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
}(jQuery);