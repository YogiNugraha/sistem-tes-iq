/**
 * Custom JS for Modern AdminLTE Theme
 * Adds interactive touches and fixes
 */

$(document).ready(function () {
  console.log("Modern AdminLTE Custom JS Loaded.");

  // Auto-dismiss alerts after 5 seconds to keep the UI clean
  window.setTimeout(function () {
    $(".alert-dismissible:not(.no-auto-dismiss)")
      .fadeTo(500, 0)
      .slideUp(500, function () {
        $(this).remove();
      });
  }, 5000);

  // Initialize tooltips globally with a slight delay
  if ($('[data-toggle="tooltip"]').length > 0) {
    $('[data-toggle="tooltip"]').tooltip({
      trigger: "hover",
      delay: { show: 300, hide: 100 },
    });
  }

  // Enhance file inputs if bs-custom-file-input is present
  if (typeof bsCustomFileInput !== "undefined") {
    bsCustomFileInput.init();
  }

  // Optional: Add simple ripple effect to buttons
  $(".btn").on("mousedown", function (e) {
    var $self = $(this);
    if ($self.is(".btn-disabled")) return;

    var offset = $self.offset();
    var x = e.pageX - offset.left;
    var y = e.pageY - offset.top;

    var $ripple = $('<span class="ripple-calm"></span>');
    $ripple.css({
      top: y,
      left: x,
    });

    $self.append($ripple);

    setTimeout(function () {
      $ripple.remove();
    }, 600);
  });
});

/* Ripple CSS injected via JS just for this effects */
/* Alternatively, this could be in custom-styles.css, but nice to keep self-contained if just for this interaction */
const style = document.createElement("style");
style.innerHTML = `
  .btn { position: relative; overflow: hidden; }
  .ripple-calm {
    position: absolute;
    background: rgba(255, 255, 255, 0.3);
    border-radius: 50%;
    transform: scale(0);
    animation: ripple-anim 0.6s linear;
    width: 100px;
    height: 100px;
    margin-left: -50px;
    margin-top: -50px;
    pointer-events: none;
  }
  @keyframes ripple-anim {
    to {
      transform: scale(4);
      opacity: 0;
    }
  }
`;
document.head.appendChild(style);
