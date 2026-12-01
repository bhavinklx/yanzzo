$.sidebarMenu = function (menu) {
  var animationSpeed = 250;

  $(menu).on("click", "li a", function (e) {
    var $this = $(this);
    var checkElement = $this.next();

    if (checkElement.is(".treeview-menu") && checkElement.is(":visible")) {
      checkElement.slideUp(animationSpeed, function () {
        checkElement.removeClass("menu-open");
      });
      checkElement.parent("li").removeClass("active");
    } else if (checkElement.is(".treeview-menu") && !checkElement.is(":visible")) {
      var parent = $this.parents("ul").first();
      var ul = parent.find("ul:visible").slideUp(animationSpeed);
      ul.removeClass("menu-open");
      var parent_li = $this.parent("li");

      checkElement.slideDown(animationSpeed, function () {
        checkElement.addClass("menu-open");
        parent.find("li.active").removeClass("active");
        parent_li.addClass("active");
      });
    }

    if (checkElement.is(".treeview-menu")) {
      e.preventDefault();
    }
  });
};
$.sidebarMenu($(".sidebar-menu"));

// Custom Sidebar JS
jQuery(function ($) {
  function bindPinnedHover() {
    $("#sidebar").off(".pinHover").on("mouseenter.pinHover", function () {
      if ($(".page-wrapper").hasClass("pinned")) {
        $(".page-wrapper").addClass("sidebar-hovered");
      }
    }).on("mouseleave.pinHover", function () {
      $(".page-wrapper").removeClass("sidebar-hovered");
    });
  }

  // Restore sidebar pinned state
  if (window.localStorage && localStorage.getItem("yanzzo_admin_sidebar_pinned") === "1" && $(window).width() > 768) {
    $(".page-wrapper").addClass("pinned");
    bindPinnedHover();
  }

  // Toggle sidebar (mobile)
  $(".toggle-sidebar").on("click", function () {
    $(".page-wrapper").toggleClass("toggled");
  });

  // Pin sidebar on click (desktop)
  $(".pin-sidebar").on("click", function () {
    if ($(".page-wrapper").hasClass("pinned")) {
      $(".page-wrapper").removeClass("pinned sidebar-hovered");
      $("#sidebar").off(".pinHover");
      if (window.localStorage) localStorage.setItem("yanzzo_admin_sidebar_pinned", "0");
    } else {
      $(".page-wrapper").addClass("pinned");
      bindPinnedHover();
      if (window.localStorage) localStorage.setItem("yanzzo_admin_sidebar_pinned", "1");
    }
  });

  // Toggle sidebar overlay
  $("#overlay").on("click", function () {
    $(".page-wrapper").toggleClass("toggled");
  });

  // Responsive sidebar resets
  $(window).on("resize", function () {
    var w = $(window).width();
    if (w <= 768) {
      $(".page-wrapper").removeClass("pinned sidebar-hovered");
    } else {
      $(".page-wrapper").removeClass("toggled");
    }
  });

  $(".day-sorting .btn").on("click", function () {
    $(".day-sorting .btn").removeClass("btn-primary");
    $(this).addClass("btn-primary");
  });

  // Initialize Bootstrap Tooltips & Popovers
  [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]')).map(function (el) {
    return new bootstrap.Tooltip(el);
  });

  [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]')).map(function (el) {
    return new bootstrap.Popover(el);
  });
});
