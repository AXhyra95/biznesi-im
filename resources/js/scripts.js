"use strict";

feather.replace();

// Global
$(function () {

	let sidebar_nicescroll_opts = {
		cursoropacitymin: 0,
		cursoropacitymax: 0.8,
		zindex: 892
	},
	now_layout_class = null;
	
	//Vendos ose jo mini sidebar
	var toggle_sidebar_mini = function (mini) {
		let body = $("body");

		if (!mini) {
			body.removeClass("sidebar-mini");
			$(".main-sidebar").css({
				overflow: "hidden"
			});
			
			setTimeout(function () {
				$(".main-sidebar").niceScroll(sidebar_nicescroll_opts);
				sidebar_nicescroll = $(".main-sidebar").getNiceScroll();
			}, 500);
			$(".main-sidebar .sidebar-menu > li > ul .dropdown-title").remove();
			$(".main-sidebar .sidebar-menu > li > a").removeAttr("data-toggle");
			$(".main-sidebar .sidebar-menu > li > a").removeAttr(
				"data-original-title"
			);
			$(".main-sidebar .sidebar-menu > li > a").removeAttr("title");
		} else {
			body.addClass("sidebar-mini");
			body.removeClass("sidebar-show");
			sidebar_nicescroll.remove();
			sidebar_nicescroll = null;
			$(".main-sidebar .sidebar-menu > li").each(function () {
				let me = $(this);

				if (me.find("> .dropdown-menu").length) {
					me.find("> .dropdown-menu").hide();
					me.find("> .dropdown-menu").prepend(
						'<li class="dropdown-title pt-3">' + me.find("> a").text() + "</li>"
					);
				} else {
					me.find("> a").attr("data-toggle", "tooltip");
					me.find("> a").attr("data-original-title", me.find("> a").text());
					$("[data-toggle='tooltip']").tooltip({
						placement: "right"
					});
				}
			});
		}
	};

	//Kalon Faqen ne full screen
	$(document).on("click", ".fullscreen-btn", function (e) {
		if (
			!document.fullscreenElement && // alternative standard method
			!document.mozFullScreenElement &&
			!document.webkitFullscreenElement &&
			!document.msFullscreenElement
		) {
			// current working methods
			if (document.documentElement.requestFullscreen) {
				document.documentElement.requestFullscreen();
			} else if (document.documentElement.msRequestFullscreen) {
				document.documentElement.msRequestFullscreen();
			} else if (document.documentElement.mozRequestFullScreen) {
				document.documentElement.mozRequestFullScreen();
			} else if (document.documentElement.webkitRequestFullscreen) {
				document.documentElement.webkitRequestFullscreen(
				Element.ALLOW_KEYBOARD_INPUT
				);
			}
		} else {
			if (document.exitFullscreen) {
				document.exitFullscreen();
			} else if (document.msExitFullscreen) {
				document.msExitFullscreen();
			} else if (document.mozCancelFullScreen) {
				document.mozCancelFullScreen();
			} else if (document.webkitExitFullscreen) {
				document.webkitExitFullscreen();
			}
		}
	});

	var sidebar_nicescroll;
	var update_sidebar_nicescroll = function () {
		let a = setInterval(function () {
		if (sidebar_nicescroll != null) sidebar_nicescroll.resize();
		}, 10);

		setTimeout(function () {
		clearInterval(a);
		}, 600);
	};
	
	$('.menu-toggle').on('click', function (e) {
		var $this = $(this);
		$this.toggleClass('toggled');

	});

	$.each($('.main-sidebar .sidebar-menu li.active'), function (i, val) {
		var $activeAnchors = $(val).find('a:eq(0)');

		$activeAnchors.addClass('toggled');
		$activeAnchors.next().show();
	});

	$("[data-toggle='sidebar']").click(function () {
		var body = $("body"),
		w = $(window);

		if (w.outerWidth() <= 1024) {
		body.removeClass("search-show search-gone");
		if (body.hasClass("sidebar-gone")) {
			body.removeClass("sidebar-gone");
			body.addClass("sidebar-show");
		} else {
			body.addClass("sidebar-gone");
			body.removeClass("sidebar-show");
		}

		update_sidebar_nicescroll();
		} else {
		body.removeClass("search-show search-gone");
		if (body.hasClass("sidebar-mini")) {
			toggle_sidebar_mini(false);
		} else {
			toggle_sidebar_mini(true);
		}
		}

		return false;
	});

	var sidebar_dropdown = function () {
		if ($(".main-sidebar").length) {
			$(".main-sidebar").niceScroll(sidebar_nicescroll_opts);
			sidebar_nicescroll = $(".main-sidebar").getNiceScroll();

			$(".main-sidebar .sidebar-menu li a.has-dropdown")
				.off("click")
				.on("click", function () {
				var me = $(this);

				me.parent()
					.find("> .dropdown-menu")
					.slideToggle(500, function () {
					update_sidebar_nicescroll();
					return false;
					});
				return false;
				});
		}
	};

	sidebar_dropdown();

	var toggleLayout = function () {
		var w = $(window),
		layout_class = $("body").attr("class") || "",
		layout_classes =
			layout_class.trim().length > 0 ? layout_class.split(" ") : "";

		if (layout_classes.length > 0) {
		layout_classes.forEach(function (item) {
			if (item.indexOf("layout-") != -1) {
			now_layout_class = item;
			}
		});
		}

		if (w.outerWidth() <= 1024) {
		if ($("body").hasClass("sidebar-mini")) {
			toggle_sidebar_mini(false);
			$(".main-sidebar").niceScroll(sidebar_nicescroll_opts);
			sidebar_nicescroll = $(".main-sidebar").getNiceScroll();
		}

		$("body").addClass("sidebar-gone");
		$("body").removeClass("layout-2 layout-3 sidebar-mini sidebar-show");
		$("body")
			.off("click")
			.on("click", function (e) {
			if (
				$(e.target).hasClass("sidebar-show") ||
				$(e.target).hasClass("search-show")
			) {
				$("body").removeClass("sidebar-show");
				$("body").addClass("sidebar-gone");
				$("body").removeClass("search-show");

				update_sidebar_nicescroll();
			}
			});

		update_sidebar_nicescroll();

		if (now_layout_class == "layout-3") {
			let nav_second_classes = $(".navbar-secondary").attr("class"),
			nav_second = $(".navbar-secondary");

			nav_second.attr("data-nav-classes", nav_second_classes);
			nav_second.removeAttr("class");
			nav_second.addClass("main-sidebar");

			let main_sidebar = $(".main-sidebar");
			main_sidebar
			.find(".container")
			.addClass("sidebar-wrapper")
			.removeClass("container");
			main_sidebar
			.find(".navbar-nav")
			.addClass("sidebar-menu")
			.removeClass("navbar-nav");
			main_sidebar.find(".sidebar-menu .nav-item.dropdown.show a").click();
			main_sidebar.find(".sidebar-brand").remove();
			main_sidebar.find(".sidebar-menu").before(
			$("<div>", {
				class: "sidebar-brand"
			}).append(
				$("<a>", {
				href: $(".navbar-brand").attr("href")
				}).html($(".navbar-brand").html())
			)
			);
			setTimeout(function () {
			sidebar_nicescroll = main_sidebar.niceScroll(sidebar_nicescroll_opts);
			sidebar_nicescroll = main_sidebar.getNiceScroll();
			}, 700);

			sidebar_dropdown();
			$(".main-wrapper").removeClass("container");
		}
		} else {
		$("body").removeClass("sidebar-gone sidebar-show");
		if (now_layout_class) $("body").addClass(now_layout_class);

		let nav_second_classes = $(".main-sidebar").attr("data-nav-classes"),
			nav_second = $(".main-sidebar");

		if (
			now_layout_class == "layout-3" &&
			nav_second.hasClass("main-sidebar")
		) {
			nav_second.find(".sidebar-menu li a.has-dropdown").off("click");
			nav_second.find(".sidebar-brand").remove();
			nav_second.removeAttr("class");
			nav_second.addClass(nav_second_classes);

			let main_sidebar = $(".navbar-secondary");
			main_sidebar
			.find(".sidebar-wrapper")
			.addClass("container")
			.removeClass("sidebar-wrapper");
			main_sidebar
			.find(".sidebar-menu")
			.addClass("navbar-nav")
			.removeClass("sidebar-menu");
			main_sidebar.find(".dropdown-menu").hide();
			main_sidebar.removeAttr("style");
			main_sidebar.removeAttr("tabindex");
			main_sidebar.removeAttr("data-nav-classes");
			$(".main-wrapper").addClass("container");
		} else if (now_layout_class == "layout-2") {
			$("body").addClass("layout-2");
		} else {
			update_sidebar_nicescroll();
		}
		}
	};

	toggleLayout();

	$(window).resize(toggleLayout);

	$("[data-toggle='search']").click(function () {
		var body = $("body");

		if (body.hasClass("search-gone")) {
		body.addClass("search-gone");
		body.removeClass("search-show");
		} else {
		body.removeClass("search-gone");
		body.addClass("search-show");
		}
	});

	// tooltip
	$("[data-toggle='tooltip']").tooltip();

	$(".notification-toggle").dropdown();
	$(".notification-toggle").parent().on("shown.bs.dropdown", function () {
		$(".dropdown-list-icons").niceScroll({
			cursoropacitymin: 0.3,
			cursoropacitymax: 0.8,
			cursorwidth: 7
		});
	});

	$(".message-toggle").dropdown();
	$(".message-toggle").parent().on("shown.bs.dropdown", function () {
		$(".dropdown-list-message").niceScroll({
			cursoropacitymin: 0.3,
			cursoropacitymax: 0.8,
			cursorwidth: 7
		});
	});

	// Dismiss function
	$("[data-dismiss]").each(function () {
		var me = $(this),
		target = me.data("dismiss");

		me.click(function () {
		$(target).fadeOut(function () {
			$(target).remove();
		});
		return false;
		});
	});

	// Custom Tab
	$("[data-tab]").each(function () {
		var me = $(this);

		me.click(function () {
		if (!me.hasClass("active")) {
			var tab_group = $('[data-tab-group="' + me.data("tab") + '"]'),
			tab_group_active = $(
				'[data-tab-group="' + me.data("tab") + '"].active'
			),
			target = $(me.attr("href")),
			links = $('[data-tab="' + me.data("tab") + '"]');

			links.removeClass("active");
			me.addClass("active");
			target.addClass("active");
			tab_group_active.removeClass("active");
		}
		return false;
		});
	});

	// Bootstrap 4 Validation
	$(".needs-validation").submit(function () {
		var form = $(this);
		if (form[0].checkValidity() === false) {
		event.preventDefault();
		event.stopPropagation();
		}
		form.addClass("was-validated");
	});

	// Width attribute
	$("[data-width]").each(function () {
		$(this).css({
		width: $(this).data("width")
		});
	});

	// Height attribute
	$("[data-height]").each(function () {
		$(this).css({
		height: $(this).data("height")
		});
	});

});
