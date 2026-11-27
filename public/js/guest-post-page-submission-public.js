(function ($) {
  "use strict";

  /**
   * All of the code for your public-facing JavaScript source
   * should reside in this file.
   *
   * Note: It has been assumed you will write jQuery code here, so the
   * $ function reference has been prepared for usage within the scope
   * of this function.
   *
   * This enables you to define handlers, for when the DOM is ready:
   *
   * $(function() {
   *
   * });
   *
   * When the window is loaded:
   *
   * $( window ).load(function() {
   *
   * });
   *
   * ...and/or other possibilities.
   *
   * Ideally, it is not considered best practise to attach more than a
   * single DOM-ready or window-load handler for a particular page.
   * Although scripts in the WordPress core, Plugins and Themes may be
   * practising this, we should strive to set a better example in our own work.
   */

  $(document).ready(function ($) {
    // Submit posts
    jQuery("#gpps-post-page").submit(function (e) {
      e.preventDefault();
      var form_data = jQuery(this).serialize();
      jQuery.post(
        gpps_post_submission.ajax_url,
        {
          action: "gpps_post_submit",
          nonce: gpps_post_submission.post_nonce,
          data: form_data,
        },
        function (response) {
          jQuery(".gpps-success-message")
            .html(response)
            .css("display", "block");
          jQuery(".guest-post-page-post-form").hide();
        }
      );
    });

    /**
     * Image ad uploader
     */
    $(document).on("click", "#gpps_posts_image", function (e) {
      e.preventDefault();

      var button = $(this);
      var file_frame;
      window.formfield = "";
      if (file_frame) {
        file_frame.open();
        return;
      }
      file_frame = wp.media.frames.file_frame = wp.media({
        id: "gpps_image_wp_media",
        title: "Select or Upload Image",
        button: {
          text: "Insert this media",
        },
        library: {
          type: "image",
        },
        multiple: false, 
      });
      file_frame.on("select", function () {
        var selection = file_frame.state().get("selection");
        selection.each(function (attachment, index) {
          attachment = attachment.toJSON();
          if (0 === index) {
            $("#gpps_posts_image_id").val(attachment.id);
            var new_image =
              '<img width="' +
              attachment.width +
              '" height="' +
              attachment.height +
              '" title="' +
              attachment.title +
              '" alt="' +
              attachment.alt +
              '" src="' +
              attachment.url +
              '" id="gpps-image-previews"/>';
            $("#gpps-image-preview").html(new_image);
          }
        });
      });
      file_frame.open();
    });
  });
})(jQuery);
