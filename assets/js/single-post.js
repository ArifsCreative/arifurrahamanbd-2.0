(function () {
  const bar = document.getElementById("spReadingProgress");
  const content = document.getElementById("spPostContent");
  if (!bar || !content) return;

  function updateProgress() {
    const viewport = window.innerHeight || document.documentElement.clientHeight;

    // total scrollable area inside the content section
    const total = content.scrollHeight - viewport;

    // how far we scrolled relative to the top of content
    const scrolled = window.scrollY - (content.offsetTop - 20);

    const pct = total > 0 ? Math.min(100, Math.max(0, (scrolled / total) * 100)) : 0;
    bar.style.width = pct + "%";
  }

  window.addEventListener("scroll", updateProgress, { passive: true });
  window.addEventListener("resize", updateProgress);
  updateProgress();
})();
