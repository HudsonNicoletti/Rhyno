(function ($) {

  $("body")
  .delegate("form[role='AjaxForm']", "submit", function () {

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
  })
  .delegate("select[checkbox]", "change", function (e) {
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
  })
  .delegate("[data-download]", "click", function (e) {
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
            maskup();
          }
        });
        return false;
      });
    });
  }

  if($(".progress-bar").length)
  {
    $(".progress-bar").loading();
  }

  if($('.datepicker').length)
  {
    datepikr();
  }

  if($("[data-mask]").length)
  {
    maskup();
  }

  function datepikr(){
    $('.datepicker').pickadate({
    	selectMonths: true,
    	selectYears: 15,
      format: 'mm/dd/yyyy'
    });
  }

  function maskup()
  {
    let $this    = $("[data-mask]"),
        mask     = $this.data("mask"),
        reverse  = $this.data("mask-reverse")
    $this.mask(mask,{
      "reverse" : reverse
    })
  }

})(jQuery);
