/* =====================================================================
   Fleur — vanilla JavaScript (no jQuery, no plugins)
   One function per feature. Guard clauses. Reduced-motion aware.
   ===================================================================== */
(function () {
  "use strict";

  var prefersReduced = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  var money = function (n) {
    n = Number(n) || 0;
    return "Rp " + n.toLocaleString("id-ID");
};

  /* ---------------------------------------------------------- Sticky nav */
  function initStickyNav() {
    var nav = document.querySelector(".site-nav");
    if (!nav) return;
    var onScroll = function () {
      nav.classList.toggle("scrolled", window.scrollY > 30);
    };
    onScroll();
    window.addEventListener("scroll", onScroll, { passive: true });
  }

  /* ---------------------------------------------------------- Mobile nav */
  function initMobileNav() {
    var toggle = document.querySelector(".nav-toggle");
    var links = document.querySelector(".nav-links");
    var backdrop = document.querySelector(".nav-backdrop");
    if (!toggle || !links) return;

    var setOpen = function (open) {
      links.classList.toggle("open", open);
      if (backdrop) backdrop.classList.toggle("open", open);
      toggle.setAttribute("aria-expanded", open ? "true" : "false");
      document.body.style.overflow = open ? "hidden" : "";
    };
    toggle.addEventListener("click", function () {
      setOpen(!links.classList.contains("open"));
    });
    if (backdrop) backdrop.addEventListener("click", function () { setOpen(false); });
    links.querySelectorAll("a").forEach(function (a) {
      a.addEventListener("click", function () { setOpen(false); });
    });
    document.addEventListener("keydown", function (e) {
      if (e.key === "Escape") setOpen(false);
    });
  }

  /* ------------------------------------------------------ Scroll reveal */
  function initReveal() {
    var items = document.querySelectorAll(".reveal");
    if (!items.length) return;
    if (prefersReduced || !("IntersectionObserver" in window)) {
      items.forEach(function (el) { el.classList.add("in"); });
      return;
    }
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add("in");
          io.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12, rootMargin: "0px 0px -8% 0px" });
    items.forEach(function (el) { io.observe(el); });
  }

  /* ------------------------------------------------------------ Count-up */
  function initCountUp() {
    var nums = document.querySelectorAll("[data-count]");
    if (!nums.length) return;
    if (prefersReduced || !("IntersectionObserver" in window)) {
      nums.forEach(function (el) { el.textContent = el.getAttribute("data-count") + (el.getAttribute("data-suffix") || ""); });
      return;
    }
    var run = function (el) {
      var target = parseFloat(el.getAttribute("data-count"));
      var suffix = el.getAttribute("data-suffix") || "";
      var dur = 1400, start = null;
      var step = function (ts) {
        if (!start) start = ts;
        var p = Math.min((ts - start) / dur, 1);
        var eased = 1 - Math.pow(1 - p, 3);
        el.textContent = Math.round(target * eased) + suffix;
        if (p < 1) requestAnimationFrame(step);
      };
      requestAnimationFrame(step);
    };
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) { run(entry.target); io.unobserve(entry.target); }
      });
    }, { threshold: 0.6 });
    nums.forEach(function (el) { io.observe(el); });
  }

  /* ------------------------------------------------ Occasion / tag filter */
  function initFilter() {
    var bars = document.querySelectorAll("[data-filter-bar]");
    bars.forEach(function (bar) {
      var targetSel = bar.getAttribute("data-filter-bar");
      var grid = document.querySelector(targetSel);
      if (!grid) return;
      var btns = bar.querySelectorAll(".filter-btn");
      btns.forEach(function (btn) {
        btn.addEventListener("click", function () {
          btns.forEach(function (b) { b.classList.remove("active"); b.setAttribute("aria-pressed", "false"); });
          btn.classList.add("active");
          btn.setAttribute("aria-pressed", "true");
          var val = btn.getAttribute("data-filter");
          grid.querySelectorAll("[data-occasion]").forEach(function (card) {
            var show = val === "all" || card.getAttribute("data-occasion") === val;
            card.style.display = show ? "" : "none";
          });
        });
      });
    });
  }

  /* --------------------------------------------------------- Cart drawer */
  function initCart() {
    var drawer = document.querySelector(".cart-drawer");
    var overlay = document.querySelector(".cart-overlay");
    var itemsWrap = document.querySelector(".cart-items");
    var totalEl = document.querySelector("[data-cart-total]");
    var countEls = document.querySelectorAll(".cart-count");

    if (!drawer || !itemsWrap) return;

    var token = document.querySelector('meta[name="csrf-token"]').content;

    var cart = {};

    // Mengambil data keranjang dari Laravel
    var loadCart = function () {
      fetch("/cart/data")
        .then(response => response.json())
        .then(data => {
          cart = data;
          render();
        });
    };

    // Menampilkan keranjang
    var render = function () {
      var items = Object.values(cart);

      var count = items.reduce(function (total, item) {
        return total + item.quantity;
      }, 0);

      var total = items.reduce(function (sum, item) {
        return sum + item.price * item.quantity;
      }, 0);

      countEls.forEach(function (el) {
        el.textContent = count;
        el.style.display = count ? "" : "none";
      });

      if (totalEl) totalEl.textContent = money(Number(total));

      if (items.length === 0) {
        itemsWrap.innerHTML =
          '<div class="cart-empty">' +
          '<p>Keranjang belanja masih kosong.</p>' +
          '</div>';
        return;
      }

      var html = "";

      Object.keys(cart).forEach(function (id) {
        var item = cart[id];

        var image = item.image
          ? "/storage/" + item.image
          : "/assetsUser/img/bouquet-stock.jpg";

        html += `
                <div class="cart-item">
                    <img src="${image}" width="64" height="64">

                    <div>
                        <h4>${item.name}</h4>

                        <div class="ci-price">
                            ${money(Number(item.price))}
                        </div>

                        <div class="qty">
                            <button type="button" data-dec="${id}">−</button>

                            <span>${item.quantity}</span>

                            <button type="button" data-inc="${id}">+</button>
                        </div>
                    </div>

                    <button type="button"
                        class="ci-remove"
                        data-remove="${id}">
                        Hapus
                    </button>
                </div>
            `;
      });

      itemsWrap.innerHTML = html;
    };

    // Mengirim permintaan ke Laravel
   var sendRequest = function (url, method, data = {}) {
  return fetch(url, {
    method: method,
    headers: {
      "Content-Type": "application/json",
      "Accept": "application/json",
      "X-CSRF-TOKEN": token
    },
    body: method === "GET" ? null : JSON.stringify(data)
  }).then(async response => {

    const result = await response.json();

    if (!response.ok || result.success === false) {
      throw new Error(
        result.message || "Terjadi kesalahan pada keranjang."
      );
    }

    return result;
  });
};

    // Membuka keranjang
    var open = function () {
      drawer.classList.add("open");

      if (overlay) overlay.classList.add("open");

      drawer.setAttribute("aria-hidden", "false");
      document.body.style.overflow = "hidden";
    };

    // Menutup keranjang
    var close = function () {
      drawer.classList.remove("open");

      if (overlay) overlay.classList.remove("open");

      drawer.setAttribute("aria-hidden", "true");
      document.body.style.overflow = "";
    };

    // Menambahkan produk
    document.querySelectorAll(".add-btn").forEach(function (btn) {
      btn.addEventListener("click", function () {

        sendRequest("/cart/add", "POST", {
          id: btn.getAttribute("data-id")
        })
          .then(function () {
            return sendRequest("/cart/data", "GET");
          })
          .then(function (data) {
            cart = data;
            render();
            open();
          })
          .catch(error => alert(error.message));

      });
    });

    // Mengubah jumlah dan menghapus produk
    itemsWrap.addEventListener("click", function (e) {

      var button = e.target.closest("button");

      if (!button) return;

      var id = button.dataset.inc ||
        button.dataset.dec ||
        button.dataset.remove;

      if (!id) return;

      if (button.hasAttribute("data-remove")) {

        sendRequest("/cart/remove/" + id, "DELETE")
          .then(() => loadCart());

      } else {

        var quantity = cart[id].quantity;

        if (button.hasAttribute("data-inc")) {
          quantity++;
        } else {
          quantity--;
        }

        if (quantity < 1) {
          sendRequest("/cart/remove/" + id, "DELETE")
            .then(() => loadCart());
        } else {
sendRequest("/cart/update/" + id, "PATCH", {
  quantity: quantity
})
.then(() => loadCart())
.catch(error => alert(error.message));
        }
      }
    });

    // Tombol buka keranjang
    document.querySelectorAll("[data-cart-open]").forEach(function (btn) {
      btn.addEventListener("click", function (e) {
        e.preventDefault();
        loadCart();
        open();
      });
    });

    // Tombol tutup keranjang
    var closeBtn = drawer.querySelector(".cart-close");

    if (closeBtn) closeBtn.addEventListener("click", close);

    if (overlay) overlay.addEventListener("click", close);

    document.addEventListener("keydown", function (e) {
      if (e.key === "Escape") close();
    });

    loadCart();
  }

  /* ----------------------------------------------------- Gallery lightbox */
  function initLightbox() {
    var triggers = Array.prototype.slice.call(document.querySelectorAll("[data-lightbox]"));
    var box = document.querySelector(".lightbox");
    if (!triggers.length || !box) return;

    var imgEl = box.querySelector("img");
    var capEl = box.querySelector("figcaption");
    var current = 0;
    var lastFocus = null;

    var show = function (i) {
      current = (i + triggers.length) % triggers.length;
      var t = triggers[current];
      var full = t.getAttribute("data-full") || (t.querySelector("img") && t.querySelector("img").src);
      var cap = t.getAttribute("data-caption") || "";
      imgEl.src = full;
      imgEl.alt = cap;
      capEl.textContent = cap;
    };
    var open = function (i) {
      lastFocus = document.activeElement;
      show(i);
      box.classList.add("open");
      box.setAttribute("aria-hidden", "false");
      document.body.style.overflow = "hidden";
      box.querySelector(".lb-close").focus();
    };
    var close = function () {
      box.classList.remove("open");
      box.setAttribute("aria-hidden", "true");
      document.body.style.overflow = "";
      if (lastFocus) lastFocus.focus();
    };

    triggers.forEach(function (t, i) {
      t.addEventListener("click", function (e) { e.preventDefault(); open(i); });
    });
    box.querySelector(".lb-close").addEventListener("click", close);
    box.querySelector(".lb-prev").addEventListener("click", function () { show(current - 1); });
    box.querySelector(".lb-next").addEventListener("click", function () { show(current + 1); });
    box.addEventListener("click", function (e) { if (e.target === box) close(); });
    document.addEventListener("keydown", function (e) {
      if (!box.classList.contains("open")) return;
      if (e.key === "Escape") close();
      else if (e.key === "ArrowLeft") show(current - 1);
      else if (e.key === "ArrowRight") show(current + 1);
    });
  }

  /* ------------------------------------------------ Shop advanced filters */
  function initShopFilters() {
    var grid = document.querySelector("[data-shop-grid]");
    if (!grid) return;
    var cards = Array.prototype.slice.call(grid.querySelectorAll(".product-card"));
    var occInputs = document.querySelectorAll("[data-shop-occasion]");
    var colInputs = document.querySelectorAll("[data-shop-color]");
    var priceInputs = document.querySelectorAll("[data-shop-price]");
    var sortSel = document.querySelector("[data-shop-sort]");
    var countEl = document.querySelector("[data-shop-count]");
    var emptyEl = grid.querySelector(".empty-note");

    var checked = function (list) {
      return Array.prototype.slice.call(list)
        .filter(function (i) { return i.checked; })
        .map(function (i) { return i.value; });
    };

    var inPrice = function (price, ranges) {
      if (!ranges.length) return true;
      return ranges.some(function (r) {
        var parts = r.split("-");
        var min = parseFloat(parts[0]);
        var max = parts[1] === "plus" ? Infinity : parseFloat(parts[1]);
        return price >= min && price <= max;
      });
    };

    var apply = function () {
      var occ = checked(occInputs);
      var col = checked(colInputs);
      var pr = checked(priceInputs);
      var visible = 0;
      cards.forEach(function (card) {
        var cardOcc = (card.getAttribute("data-occasion") || "").split(" ");
        var cardCol = card.getAttribute("data-color") || "";
        var cardPrice = parseFloat(card.getAttribute("data-price"));
        var ok = (!occ.length || occ.some(function (o) { return cardOcc.indexOf(o) > -1; })) &&
          (!col.length || col.indexOf(cardCol) > -1) &&
          inPrice(cardPrice, pr);
        card.style.display = ok ? "" : "none";
        if (ok) visible++;
      });
      if (countEl) countEl.textContent = visible;
      if (emptyEl) emptyEl.hidden = visible !== 0;
      sortCards();
    };

    var sortCards = function () {
      if (!sortSel) return;
      var mode = sortSel.value;
      var shown = cards.filter(function (c) { return c.style.display !== "none"; });
      shown.sort(function (a, b) {
        var pa = parseFloat(a.getAttribute("data-price"));
        var pb = parseFloat(b.getAttribute("data-price"));
        if (mode === "price-low") return pa - pb;
        if (mode === "price-high") return pb - pa;
        if (mode === "name") return a.getAttribute("data-name").localeCompare(b.getAttribute("data-name"));
        return (+a.getAttribute("data-order")) - (+b.getAttribute("data-order"));
      });
      shown.forEach(function (c) { grid.appendChild(c); });
    };

    [occInputs, colInputs, priceInputs].forEach(function (list) {
      Array.prototype.slice.call(list).forEach(function (i) { i.addEventListener("change", apply); });
    });
    if (sortSel) sortSel.addEventListener("change", sortCards);

    var clearBtn = document.querySelector("[data-shop-clear]");
    if (clearBtn) clearBtn.addEventListener("click", function () {
      [occInputs, colInputs, priceInputs].forEach(function (list) {
        Array.prototype.slice.call(list).forEach(function (i) { i.checked = false; });
      });
      apply();
    });

    // Mobile filter drawer
    var panel = document.querySelector(".shop-filters");
    var openBtn = document.querySelector("[data-filters-open]");
    if (panel && openBtn) {
      openBtn.addEventListener("click", function () { panel.classList.toggle("open"); });
      var cl = panel.querySelector("[data-filters-close]");
      if (cl) cl.addEventListener("click", function () { panel.classList.remove("open"); });
    }

    apply();
  }

  /* --------------------------------------------------------- Form validate */
  function initForms() {
    document.querySelectorAll("[data-validate]").forEach(function (form) {
      var msg = form.querySelector(".form-msg");
      form.addEventListener("submit", function (e) {
        e.preventDefault();
        var email = form.querySelector('input[type="email"]');
        var ok = email && /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim());
        if (!ok) {
          if (msg) { msg.textContent = "Please enter a valid email address."; msg.style.color = "#ffe0e0"; }
          if (email) email.focus();
          return;
        }
        if (msg) { msg.textContent = "Thank you — fresh blooms are on their way to your inbox."; msg.style.color = "#fff"; }
        form.reset();
      });
    });
  }

  /* ---------------------------------------------------------------- Init */
  function init() {
    initStickyNav();
    initMobileNav();
    initReveal();
    initCountUp();
    initFilter();
    initCart();
    initLightbox();
    initShopFilters();
    initForms();
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", init);
  } else {
    init();
  }
})();
