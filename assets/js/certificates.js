(function () {
  const modal = document.getElementById("certsModal");
  if (!modal) return;

  const imgEl = document.getElementById("certsModalImg");
  const titleEl = document.getElementById("certsModalTitle");
  const issuerEl = document.getElementById("certsModalIssuer");
  const dateEl = document.getElementById("certsModalDate");
  const linkEl = document.getElementById("certsModalLink");

  const cards = Array.from(document.querySelectorAll(".certs .cert-card"));
  let currentIndex = 0;

  function openModal(index) {
    currentIndex = Math.max(0, Math.min(cards.length - 1, index));
    const card = cards[currentIndex];
    if (!card) return;

    const data = card.dataset;

    const src = data.certImg || "";
    imgEl.src = src || "";
    imgEl.alt = data.certTitle || "Certificate";

    titleEl.textContent = data.certTitle || "";
    issuerEl.textContent = data.certIssuer || "";
    dateEl.textContent = data.certDate || "";

    // Hide dot/meta parts if missing
    const hasIssuer = !!data.certIssuer;
    const hasDate = !!data.certDate;
    issuerEl.style.display = hasIssuer ? "" : "none";
    dateEl.style.display = hasDate ? "" : "none";
    const dot = modal.querySelector(".certs-modal__dot");
    dot.style.display = (hasIssuer && hasDate) ? "" : "none";

    // Credential link
    const url = data.certUrl || "";
    if (url && url !== "#") {
      linkEl.href = url;
      linkEl.style.display = "";
    } else {
      linkEl.style.display = "none";
    }

    modal.classList.add("is-open");
    modal.setAttribute("aria-hidden", "false");
    document.documentElement.style.overflow = "hidden"; // lock scroll
  }

  function closeModal() {
    modal.classList.remove("is-open");
    modal.setAttribute("aria-hidden", "true");
    document.documentElement.style.overflow = "";
    // optional: clear src to stop loading
    // imgEl.src = "";
  }

  function next() {
    openModal((currentIndex + 1) % cards.length);
  }

  function prev() {
    openModal((currentIndex - 1 + cards.length) % cards.length);
  }

  // Clicking a card opens modal (prevent navigating away)
  cards.forEach((card, idx) => {
    card.addEventListener("click", (e) => {
      e.preventDefault();
      openModal(idx);
    });
  });

  // View all button opens first item
  document.addEventListener("click", (e) => {
    const btn = e.target.closest('[data-certs-open="all"]');
    if (btn) {
      e.preventDefault();
      openModal(0);
    }

    if (e.target.closest("[data-certs-close]")) {
      e.preventDefault();
      closeModal();
    }

    if (e.target.closest("[data-certs-next]")) {
      e.preventDefault();
      next();
    }

    if (e.target.closest("[data-certs-prev]")) {
      e.preventDefault();
      prev();
    }
  });

  // Keyboard controls
  document.addEventListener("keydown", (e) => {
    if (!modal.classList.contains("is-open")) return;

    if (e.key === "Escape") closeModal();
    if (e.key === "ArrowRight") next();
    if (e.key === "ArrowLeft") prev();
  });
})();
