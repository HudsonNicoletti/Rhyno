!function (i) {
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
}(jQuery);