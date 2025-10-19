"use strict";
jQuery(document).ready(function (e) {
    e(".event-countdown-counter").each(function (a, s) {
        var t = e(s),
            r = t.data("date");
        t.countdown(r, function (a) {
            e(this).html(a.strftime('<div class="counter-item"><span class="counter-label">Days</span><span class="single-cont">%D</span></div><div class="counter-item"><span class="counter-label">Hr</span><span class="single-cont">%H</span></div><div class="counter-item"><span class="counter-label">Min</span><span class="single-cont">%M</span></div><div class="counter-item"><span class="counter-label">Sec</span><span class="single-cont">%S</span></div>'))
        })
    });
});
