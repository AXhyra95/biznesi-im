! function(e) {
    var a = {};

    function n(t) {
        if (a[t]) return a[t].exports;
        var r = a[t] = {
            i: t,
            l: !1,
            exports: {}
        };
        return e[t].call(r.exports, r, r.exports, n), r.l = !0, r.exports
    }
    n.m = e, n.c = a, n.d = function(e, a, t) {
        n.o(e, a) || Object.defineProperty(e, a, {
            enumerable: !0,
            get: t
        })
    }, n.r = function(e) {
        "undefined" != typeof Symbol && Symbol.toStringTag && Object.defineProperty(e, Symbol.toStringTag, {
            value: "Module"
        }), Object.defineProperty(e, "__esModule", {
            value: !0
        })
    }, n.t = function(e, a) {
        if (1 & a && (e = n(e)), 8 & a) return e;
        if (4 & a && "object" == typeof e && e && e.__esModule) return e;
        var t = Object.create(null);
        if (n.r(t), Object.defineProperty(t, "default", {
                enumerable: !0,
                value: e
            }), 2 & a && "string" != typeof e)
            for (var r in e) n.d(t, r, function(a) {
                return e[a]
            }.bind(null, r));
        return t
    }, n.n = function(e) {
        var a = e && e.__esModule ? function() {
            return e.default
        } : function() {
            return e
        };
        return n.d(a, "a", a), a
    }, n.o = function(e, a) {
        return Object.prototype.hasOwnProperty.call(e, a)
    }, n.p = "/", n(n.s = 0)
}({
    0: function(e, a, n) {
        n(1), n(98), n(110), e.exports = n(112)
    },
    1: function(e, a, n) {
        "use strict";
        feather.replace(), $((function() {
            var e, a = {
                    cursoropacitymin: 0,
                    cursoropacitymax: .8,
                    zindex: 892
                },
                n = null,
                t = function(n) {
                    var t = $("body");
                    n ? (t.addClass("sidebar-mini"), t.removeClass("sidebar-show"), e.remove(), e = null, $(".main-sidebar .sidebar-menu > li").each((function() {
                        var e = $(this);
                        e.find("> .dropdown-menu").length ? (e.find("> .dropdown-menu").hide(), e.find("> .dropdown-menu").prepend('<li class="dropdown-title pt-3">' + e.find("> a").text() + "</li>")) : (e.find("> a").attr("data-toggle", "tooltip"), e.find("> a").attr("data-original-title", e.find("> a").text()), $("[data-toggle='tooltip']").tooltip({
                            placement: "right"
                        }))
                    }))) : (t.removeClass("sidebar-mini"), $(".main-sidebar").css({
                        overflow: "hidden"
                    }), setTimeout((function() {
                        $(".main-sidebar").niceScroll(a), e = $(".main-sidebar").getNiceScroll()
                    }), 500), $(".main-sidebar .sidebar-menu > li > ul .dropdown-title").remove(), $(".main-sidebar .sidebar-menu > li > a").removeAttr("data-toggle"), $(".main-sidebar .sidebar-menu > li > a").removeAttr("data-original-title"), $(".main-sidebar .sidebar-menu > li > a").removeAttr("title"))
                };
            $(document).on("click", ".fullscreen-btn", (function(e) {
                document.fullscreenElement || document.mozFullScreenElement || document.webkitFullscreenElement || document.msFullscreenElement ? document.exitFullscreen ? document.exitFullscreen() : document.msExitFullscreen ? document.msExitFullscreen() : document.mozCancelFullScreen ? document.mozCancelFullScreen() : document.webkitExitFullscreen && document.webkitExitFullscreen() : document.documentElement.requestFullscreen ? document.documentElement.requestFullscreen() : document.documentElement.msRequestFullscreen ? document.documentElement.msRequestFullscreen() : document.documentElement.mozRequestFullScreen ? document.documentElement.mozRequestFullScreen() : document.documentElement.webkitRequestFullscreen && document.documentElement.webkitRequestFullscreen(Element.ALLOW_KEYBOARD_INPUT)
            }));
            var r = function() {
                var a = setInterval((function() {
                    null != e && e.resize()
                }), 10);
                setTimeout((function() {
                    clearInterval(a)
                }), 600)
            };
            $(".menu-toggle").on("click", (function(e) {
                $(this).toggleClass("toggled")
            })), $.each($(".main-sidebar .sidebar-menu li.active"), (function(e, a) {
                var n = $(a).find("a:eq(0)");
                n.addClass("toggled"), n.next().show()
            })), $("[data-toggle='sidebar']").click((function() {
                var e = $("body");
                return $(window).outerWidth() <= 1024 ? (e.removeClass("search-show search-gone"), e.hasClass("sidebar-gone") ? (e.removeClass("sidebar-gone"), e.addClass("sidebar-show")) : (e.addClass("sidebar-gone"), e.removeClass("sidebar-show")), r()) : (e.removeClass("search-show search-gone"), e.hasClass("sidebar-mini") ? t(!1) : t(!0)), !1
            }));
            var s = function() {
                $(".main-sidebar").length && ($(".main-sidebar").niceScroll(a), e = $(".main-sidebar").getNiceScroll(), $(".main-sidebar .sidebar-menu li a.has-dropdown").off("click").on("click", (function() {
                    return $(this).parent().find("> .dropdown-menu").slideToggle(500, (function() {
                        return r(), !1
                    })), !1
                })))
            };
            s();
            var i = function() {
                var i = $(window),
                    o = $("body").attr("class") || "",
                    d = o.trim().length > 0 ? o.split(" ") : "";
                if (d.length > 0 && d.forEach((function(e) {
                        -1 != e.indexOf("layout-") && (n = e)
                    })), i.outerWidth() <= 1024) {
                    if ($("body").hasClass("sidebar-mini") && (t(!1), $(".main-sidebar").niceScroll(a), e = $(".main-sidebar").getNiceScroll()), $("body").addClass("sidebar-gone"), $("body").removeClass("layout-2 layout-3 sidebar-mini sidebar-show"), $("body").off("click").on("click", (function(e) {
                            ($(e.target).hasClass("sidebar-show") || $(e.target).hasClass("search-show")) && ($("body").removeClass("sidebar-show"), $("body").addClass("sidebar-gone"), $("body").removeClass("search-show"), r())
                        })), r(), "layout-3" == n) {
                        var l = $(".navbar-secondary").attr("class"),
                            c = $(".navbar-secondary");
                        c.attr("data-nav-classes", l), c.removeAttr("class"), c.addClass("main-sidebar");
                        var u = $(".main-sidebar");
                        u.find(".container").addClass("sidebar-wrapper").removeClass("container"), u.find(".navbar-nav").addClass("sidebar-menu").removeClass("navbar-nav"), u.find(".sidebar-menu .nav-item.dropdown.show a").click(), u.find(".sidebar-brand").remove(), u.find(".sidebar-menu").before($("<div>", {
                            class: "sidebar-brand"
                        }).append($("<a>", {
                            href: $(".navbar-brand").attr("href")
                        }).html($(".navbar-brand").html()))), setTimeout((function() {
                            e = u.niceScroll(a), e = u.getNiceScroll()
                        }), 700), s(), $(".main-wrapper").removeClass("container")
                    }
                } else {
                    $("body").removeClass("sidebar-gone sidebar-show"), n && $("body").addClass(n);
                    var m = $(".main-sidebar").attr("data-nav-classes"),
                        b = $(".main-sidebar");
                    if ("layout-3" == n && b.hasClass("main-sidebar")) {
                        b.find(".sidebar-menu li a.has-dropdown").off("click"), b.find(".sidebar-brand").remove(), b.removeAttr("class"), b.addClass(m);
                        var f = $(".navbar-secondary");
                        f.find(".sidebar-wrapper").addClass("container").removeClass("sidebar-wrapper"), f.find(".sidebar-menu").addClass("navbar-nav").removeClass("sidebar-menu"), f.find(".dropdown-menu").hide(), f.removeAttr("style"), f.removeAttr("tabindex"), f.removeAttr("data-nav-classes"), $(".main-wrapper").addClass("container")
                    } else "layout-2" == n ? $("body").addClass("layout-2") : r()
                }
            };
            i(), $(window).resize(i), $("[data-toggle='search']").click((function() {
                var e = $("body");
                e.hasClass("search-gone") ? (e.addClass("search-gone"), e.removeClass("search-show")) : (e.removeClass("search-gone"), e.addClass("search-show"))
            })), $("[data-toggle='tooltip']").tooltip(), $(".notification-toggle").dropdown(), $(".notification-toggle").parent().on("shown.bs.dropdown", (function() {
                $(".dropdown-list-icons").niceScroll({
                    cursoropacitymin: .3,
                    cursoropacitymax: .8,
                    cursorwidth: 7
                })
            })), $(".message-toggle").dropdown(), $(".message-toggle").parent().on("shown.bs.dropdown", (function() {
                $(".dropdown-list-message").niceScroll({
                    cursoropacitymin: .3,
                    cursoropacitymax: .8,
                    cursorwidth: 7
                })
            })), $("[data-dismiss]").each((function() {
                var e = $(this),
                    a = e.data("dismiss");
                e.click((function() {
                    return $(a).fadeOut((function() {
                        $(a).remove()
                    })), !1
                }))
            })), $("[data-tab]").each((function() {
                var e = $(this);
                e.click((function() {
                    if (!e.hasClass("active")) {
                        $('[data-tab-group="' + e.data("tab") + '"]');
                        var a = $('[data-tab-group="' + e.data("tab") + '"].active'),
                            n = $(e.attr("href"));
                        $('[data-tab="' + e.data("tab") + '"]').removeClass("active"), e.addClass("active"), n.addClass("active"), a.removeClass("active")
                    }
                    return !1
                }))
            })), $(".needs-validation").submit((function() {
                var e = $(this);
                !1 === e[0].checkValidity() && (event.preventDefault(), event.stopPropagation()), e.addClass("was-validated")
            })), $("[data-width]").each((function() {
                $(this).css({
                    width: $(this).data("width")
                })
            })), $("[data-height]").each((function() {
                $(this).css({
                    height: $(this).data("height")
                })
            }))
        }))
    },
    110: function(e, a) {},
    112: function(e, a) {},
    98: function(e, a) {}
});