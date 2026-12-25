const localStorefront = ["localhost", "127.0.0.1"].includes(location.hostname) && location.port === "3000";

function siteBase() {
  if (localStorefront) return "http://127.0.0.1:8000/";
  const path = location.pathname;
  if (path.endsWith("/index.html")) return path.slice(0, -"index.html".length);
  if (path.endsWith("/")) return path;
  if (!/\.[a-z0-9]+$/i.test(path)) return path + "/";
  return path.replace(/\/[^/]*$/, "/");
}

const BASE = siteBase();
const API = BASE + "api";
const MEDIA = BASE.replace(/\/$/, "");

function mediaUrl(path) {
  if (!path) return "";
  if (/^https?:\/\//i.test(path)) return path;
  if (path.startsWith("/")) return MEDIA + path;
  return BASE + path;
}

const state = {
  business: null,
  products: [],
  gallery: [],
  portfolio: [],
  category: "All",
  galleryCategory: "All",
  portfolioCategory: "All",
};

function esc(value) {
  return String(value ?? "")
    .replaceAll("&", "&amp;")
    .replaceAll("<", "&lt;")
    .replaceAll(">", "&gt;")
    .replaceAll('"', "&quot;");
}

function waLink(productName) {
  const business = state.business;
  const number = business?.whatsapp || "917043358593";
  const text = productName
    ? `Hello ${business?.name || "Amit Vikram Enterprises"}, I want to enquire about ${productName}.`
    : business?.whatsapp_text || "Hello Amit Vikram Enterprises, I would like to enquire about hardware.";
  return `https://wa.me/${number}?text=${encodeURIComponent(text)}`;
}

function applyBusiness(business) {
  const setText = (id, value) => {
    const node = document.getElementById(id);
    if (node && value) node.textContent = value;
  };
  const setHref = (id, value) => {
    const node = document.getElementById(id);
    if (node && value) node.href = value;
  };

  setText("hero-title", business.headline);
  setText("hero-lede", business.lede);
  setText("hero-eyebrow", `${business.tagline} · Since ${business.established}`);
  setText("hero-meta", business.short_address || business.address);
  setText("top-address", business.short_address || business.address);
  setText("stamp-city", business.city);
  setText("band-place", business.city ? `Trade counter in ${business.city}` : "");
  setText("top-hours", business.hours);
  setText("band-hours", business.hours.replace(/^Monday – Sunday, /, ""));
  setText("band-phone", business.phone_display);
  setText("band-gst", business.dealers);
  setText("visit-address", business.address);
  const head = (business.branches || []).find((branch) => branch.id === "head");
  const other = (business.branches || []).find((branch) => branch.demo);
  if (head) {
    setText("head-role", head.role);
    setText("head-title", head.title);
    setText("visit-address", head.address);
    setText("footer-address", `${head.role} · ${head.address}`);
  }
  if (other) {
    setText("branch-role", other.role);
    setText("branch-title", other.title);
    setText("branch-address", other.address);
    setText("branch-hours", other.hours);
    setText("footer-branch", `${other.role} · ${other.address}`);
    setHref("branch-directions", other.map_link);
  }
  setText("visit-phone", business.phone_display);
  setText("visit-phone-alt", business.phone_alt_display);
  setText("visit-landline", business.landline);
  setText("visit-email", business.email);
  setText("visit-hours", business.hours);
  setText("visit-proprietor", business.dealers ? `Authorised dealer for ${business.dealers}` : "");
  setText("footer-address", business.address);
  setText("footer-meta", business.dealers ? `Authorised dealer · ${business.dealers}` : business.tagline);
  const mail = document.getElementById("visit-email");
  if (mail) {
    mail.closest("li").hidden = !business.email;
  }

  setHref("nav-call", business.tel_url);
  setHref("hero-call", business.tel_url);
  setHref("visit-call", business.tel_url);
  setHref("dock-call", business.tel_url);
  setHref("visit-phone", business.tel_url);
  setHref("visit-phone-alt", business.tel_alt_url);
  setHref("visit-email", business.mail_url);
  setHref("directions", business.map_link);
  setHref("hero-wa", business.whatsapp_url);
  setHref("visit-wa", business.whatsapp_url);
  setHref("promo-wa", waLink());
  setHref("float-wa", business.whatsapp_url);
  setHref("dock-wa", business.whatsapp_url);

  const hero = document.getElementById("hero-image");
  if (hero && business.banner_image) {
    hero.src = mediaUrl(business.banner_image);
  }
  document.title = business.seo_title || "Tee Elbow Distributors in Ankleshwar GIDC | Amit Vikram Enterprise";
}

function renderCategories() {
  const grid = document.getElementById("category-grid");
  const categories = state.business?.categories || [];
  if (!categories.length) {
    grid.innerHTML = '<p class="status">Departments will appear when the shop API is running.</p>';
    return;
  }
  grid.innerHTML = categories.map((category, index) => {
    const count = state.products.filter((product) => product.category === category.name).length;
    const active = state.category === category.name ? "is-active" : "";
    return `<button type="button" class="${active}" data-category="${esc(category.name)}">
      <span class="index">${String(index + 1).padStart(2, "0")}</span>
      <strong>${esc(category.name)}</strong>
      <span>${esc(category.blurb)} · ${count}</span>
    </button>`;
  }).join("");
}

function renderFilters() {
  const names = ["All", ...(state.business?.categories || []).map((category) => category.name)];
  document.getElementById("filters").innerHTML = names.map((name) => {
    const active = state.category === name ? "is-active" : "";
    return `<button type="button" class="${active}" data-category="${esc(name)}">${esc(name)}</button>`;
  }).join("");
}

function renderProducts() {
  const grid = document.getElementById("product-grid");
  const visible = state.products.filter((product) => state.category === "All" || product.category === state.category);
  if (!state.products.length) {
    grid.innerHTML = '<p class="status">The product list could not be loaded. Refresh the page, or call the counter.</p>';
    return;
  }
  if (!visible.length) {
    grid.innerHTML = '<p class="status">Nothing in this department right now.</p>';
    return;
  }
  grid.innerHTML = visible.map((product) => `
    <article class="card">
      <button class="card-media" type="button" data-product="${product.id}">
        <img src="${esc(mediaUrl(product.image_url))}" alt="${esc(product.name)}">
        ${product.featured ? '<span class="badge">Counter pick</span>' : ""}
        ${product.in_stock ? "" : '<span class="stock">Ask us</span>'}
      </button>
      <div class="card-body">
        <p class="kicker">${esc(product.category)} · ${esc(product.sku)}</p>
        <h3>${esc(product.name)}</h3>
        <p class="desc">${esc(product.description)}</p>
        <div class="card-foot">
          <p class="kicker">${product.in_stock ? "At the counter" : "Ask for the next lot"}</p>
          <a class="text-link" href="${esc(waLink(product.name))}" target="_blank" rel="noopener">WhatsApp</a>
        </div>
      </div>
    </article>
  `).join("");

  const select = document.getElementById("product-select");
  const current = select.value;
  select.innerHTML = '<option value="">General enquiry</option>' + state.products.map((product) =>
    `<option value="${esc(product.name)}">${esc(product.name)}</option>`
  ).join("");
  select.value = current;
}

function renderGallery() {
  const names = ["All", ...new Set(state.gallery.map((item) => item.category))];
  document.getElementById("gallery-filters").innerHTML = names.map((name) => {
    const active = state.galleryCategory === name ? "is-active" : "";
    return `<button type="button" class="${active}" data-gallery="${esc(name)}">${esc(name)}</button>`;
  }).join("");

  const grid = document.getElementById("gallery-grid");
  const visible = state.gallery.filter((item) => state.galleryCategory === "All" || item.category === state.galleryCategory);
  if (!state.gallery.length) {
    grid.innerHTML = '<p class="status">The gallery could not be loaded. Refresh the page, or call the counter.</p>';
    return;
  }
  grid.innerHTML = visible.map((item) => `
    <button class="shot${item.category === "Certificates" ? " is-certificate" : ""}" type="button" data-gallery-id="${item.id}">
      <img src="${esc(mediaUrl(item.image_url))}" alt="${esc(item.caption || item.title)}">
      <span class="caption">
        <strong>${esc(item.title)}</strong>
        <span>${esc(item.caption || item.category)}</span>
      </span>
    </button>
  `).join("");
}

function openPortfolio(id) {
  const item = state.portfolio.find((entry) => entry.id === Number(id));
  if (!item) return;
  document.getElementById("viewer-image").src = mediaUrl(item.image_url);
  document.getElementById("viewer-image").alt = item.title;
  document.getElementById("viewer-caption").textContent = `${item.title} — ${item.summary}`;
  document.getElementById("viewer").showModal();
}

function openProduct(id) {
  const product = state.products.find((item) => item.id === Number(id));
  if (!product) return;
  document.getElementById("dialog-image").src = mediaUrl(product.image_url);
  document.getElementById("dialog-image").alt = product.name;
  document.getElementById("dialog-kicker").textContent = `${product.category} · ${product.sku}`;
  document.getElementById("dialog-title").textContent = product.name;
  document.getElementById("dialog-copy").textContent = product.description;
  document.getElementById("dialog-stock").textContent = product.in_stock ? "In stock at the counter. Ask on WhatsApp for the size you need." : "Call or WhatsApp to check the next lot.";
  const link = document.getElementById("dialog-wa");
  link.href = waLink(product.name);
  document.getElementById("product-dialog").showModal();
}

function renderPortfolio() {
  const names = ["All", ...new Set(state.portfolio.map((item) => item.category))];
  document.getElementById("portfolio-filters").innerHTML = names.map((name) => {
    const active = state.portfolioCategory === name ? "is-active" : "";
    return `<button type="button" class="${active}" data-portfolio="${esc(name)}">${esc(name)}</button>`;
  }).join("");

  const grid = document.getElementById("portfolio-grid");
  const visible = state.portfolio.filter((item) => state.portfolioCategory === "All" || item.category === state.portfolioCategory);
  if (!state.portfolio.length) {
    grid.innerHTML = '<p class="status">The portfolio could not be loaded. Refresh the page, or call the counter.</p>';
    return;
  }
  grid.innerHTML = visible.map((item, index) => {
    const lead = state.portfolioCategory === "All" && index === 0 ? " is-lead" : "";
    const fit = item.image_fit === "cover" ? "fit-cover" : "fit-contain";
    return `
      <article class="work${lead}">
        <button class="work-media" type="button" data-portfolio-id="${item.id}">
          <img class="${fit}" src="${esc(mediaUrl(item.image_url))}" alt="${esc(item.title)}">
        </button>
        <div class="work-body">
          <p class="kicker">${esc(item.category)} · ${esc(item.place)} · ${esc(item.year_label)}</p>
          <h3>${esc(item.title)}</h3>
          <p class="desc">${esc(item.summary)}</p>
          <a class="text-link" href="${esc(waLink(item.title))}" target="_blank" rel="noopener">Ask on WhatsApp</a>
        </div>
      </article>
    `;
  }).join("");
}

function openGallery(id) {
  const item = state.gallery.find((entry) => entry.id === Number(id));
  if (!item) return;
  document.getElementById("viewer-image").src = mediaUrl(item.image_url);
  document.getElementById("viewer-image").alt = item.caption || item.title;
  document.getElementById("viewer-caption").textContent = `${item.title} — ${item.caption || item.category}`;
  document.getElementById("viewer").showModal();
}

function chooseCategory(name, scroll) {
  state.category = name;
  renderCategories();
  renderFilters();
  renderProducts();
  if (scroll) {
    document.getElementById("products").scrollIntoView({ behavior: "smooth" });
  }
}

function bindChrome() {
  const toggle = document.querySelector(".nav-toggle");
  const links = document.getElementById("nav-links");
  toggle.addEventListener("click", () => {
    const open = links.classList.toggle("is-open");
    toggle.setAttribute("aria-expanded", open ? "true" : "false");
  });
  document.querySelectorAll("[data-show-map]").forEach((button) => {
    button.addEventListener("click", () => showBranch(button.dataset.showMap));
  });

  links.addEventListener("click", (event) => {
    if (event.target.closest("a")) {
      links.classList.remove("is-open");
      toggle.setAttribute("aria-expanded", "false");
    }
  });

  document.getElementById("category-grid").addEventListener("click", (event) => {
    const button = event.target.closest("[data-category]");
    if (button) chooseCategory(button.dataset.category, true);
  });
  document.getElementById("filters").addEventListener("click", (event) => {
    const button = event.target.closest("[data-category]");
    if (button) chooseCategory(button.dataset.category, false);
  });
  document.getElementById("gallery-filters").addEventListener("click", (event) => {
    const button = event.target.closest("[data-gallery]");
    if (!button) return;
    state.galleryCategory = button.dataset.gallery;
    renderGallery();
  });
  document.getElementById("product-grid").addEventListener("click", (event) => {
    const button = event.target.closest("[data-product]");
    if (button) openProduct(button.dataset.product);
  });
  document.getElementById("gallery-grid").addEventListener("click", (event) => {
    const button = event.target.closest("[data-gallery-id]");
    if (button) openGallery(button.dataset.galleryId);
  });
  document.getElementById("portfolio-filters").addEventListener("click", (event) => {
    const button = event.target.closest("[data-portfolio]");
    if (!button) return;
    state.portfolioCategory = button.dataset.portfolio;
    renderPortfolio();
  });
  document.getElementById("portfolio-grid").addEventListener("click", (event) => {
    const button = event.target.closest("[data-portfolio-id]");
    if (button) openPortfolio(button.dataset.portfolioId);
  });
  document.querySelectorAll("[data-close]").forEach((button) => {
    button.addEventListener("click", () => button.closest("dialog").close());
  });
}

function bindForm() {
  const form = document.getElementById("enquiry-form");
  const status = document.getElementById("form-status");
  form.addEventListener("submit", async (event) => {
    event.preventDefault();
    status.className = "form-status";
    status.textContent = "Sending…";
    const submit = form.querySelector('button[type="submit"]');
    submit.disabled = true;
    const payload = Object.fromEntries(new FormData(form).entries());
    try {
      const response = await fetch(`${API}/enquiries`, {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
          Accept: "application/json",
        },
        body: JSON.stringify(payload),
      });
      const body = await response.json().catch(() => ({}));
      if (!response.ok) {
        const first = body.errors ? Object.values(body.errors)[0]?.[0] : body.message;
        status.classList.add("is-error");
        status.textContent = first || "Could not send the enquiry.";
        return;
      }
      form.reset();
      status.classList.add("is-ok");
      status.textContent = body.message || "Enquiry received.";
    } catch (error) {
      status.classList.add("is-error");
      status.textContent = "The shop API is not reachable. Call or WhatsApp instead.";
    } finally {
      submit.disabled = false;
    }
  });
}

function showBranch(id) {
  const card = document.querySelector(`[data-branch="${id}"]`);
  const branch = (state.business?.branches || []).find((item) => item.id === id);
  document.querySelectorAll("[data-branch]").forEach((item) => {
    item.classList.toggle("is-selected", item.dataset.branch === id);
  });
  const frame = document.getElementById("map");
  const embed = branch?.map_embed || card?.dataset.map;
  if (frame && embed) frame.src = embed;
}

function bindDepth() {
  const fine = window.matchMedia("(hover: hover) and (pointer: fine)").matches;
  const reduce = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  if (!fine || reduce) return;
  let current = null;
  document.addEventListener("pointermove", (event) => {
    const card = event.target.closest(".card, .work, .shot, .category-grid button");
    if (card !== current) {
      if (current) current.style.transform = "";
      current = card;
    }
    if (!card) return;
    const rect = card.getBoundingClientRect();
    const x = (event.clientX - rect.left) / rect.width - 0.5;
    const y = (event.clientY - rect.top) / rect.height - 0.5;
    card.style.transform = `rotateX(${(-y * 7).toFixed(2)}deg) rotateY(${(x * 8).toFixed(2)}deg) translateY(-6px)`;
  });
}

function mountMap(embedUrl) {
  const frame = document.getElementById("map");
  if (!frame) return;
  const src = embedUrl || "https://maps.google.com/maps?q=Asian+Trade+Centre,+Asian+Paint+Cross+Road,+GIDC,+Ankleshwar+393002&z=16&hl=en&output=embed";
  if (frame.getAttribute("src") !== src) frame.src = src;
}

async function boot() {
  bindChrome();
  bindForm();
  bindDepth();
  mountMap();
  try {
    const [business, products, gallery, portfolio] = await Promise.all([
      fetch(`${API}/business`).then((response) => response.json()),
      fetch(`${API}/products`).then((response) => response.json()),
      fetch(`${API}/gallery`).then((response) => response.json()),
      fetch(`${API}/portfolio`).then((response) => response.json()),
    ]);
    state.business = business;
    state.products = Array.isArray(products) ? products : [];
    state.gallery = Array.isArray(gallery) ? gallery : [];
    state.portfolio = Array.isArray(portfolio) ? portfolio : [];
    applyBusiness(business);
    mountMap(business.map_embed);
    renderCategories();
    renderFilters();
    renderProducts();
    renderGallery();
    renderPortfolio();
  } catch (error) {
    document.getElementById("category-grid").innerHTML = '<p class="status">The shop list could not be loaded. Refresh the page, or call the counter.</p>';
    renderProducts();
    renderGallery();
    renderPortfolio();
  }
}

boot();
