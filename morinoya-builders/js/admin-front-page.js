(function ($) {
  $(function () {
    $(".morinoya-media-select").on("click", function (event) {
      event.preventDefault();

      const $button = $(this);
      const $field = $button.closest(".morinoya-media-field");
      const $input = $field.find(".morinoya-media-url");
      const $preview = $field.find(".morinoya-media-preview");

      const frame = wp.media({
        title: "画像を選択",
        button: {
          text: "この画像を使う",
        },
        multiple: false,
      });

      frame.on("select", function () {
        const attachment = frame.state().get("selection").first().toJSON();

        if (!attachment || !attachment.url) {
          return;
        }

        $input.val(attachment.url);
        $preview.empty().append(
          $("<img>", {
            src: attachment.url,
            alt: "",
          }).css({
            maxWidth: "180px",
            height: "auto",
          })
        );
      });

      frame.open();
    });

    $(".morinoya-media-clear").on("click", function (event) {
      event.preventDefault();

      const $field = $(this).closest(".morinoya-media-field");
      $field.find(".morinoya-media-url").val("");
      $field.find(".morinoya-media-preview").empty();
    });
  });
})(jQuery);
