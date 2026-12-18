document.addEventListener("DOMContentLoaded", () => {
  document.querySelectorAll("img[data-avatar-fallback]").forEach((image) => {
    const showInitials = () => {
      if (!image.isConnected) return;
      const fallback = document.createElement("span");
      fallback.className = `${image.className} avatar-fallback`;
      fallback.setAttribute("aria-hidden", "true");
      fallback.textContent = image.dataset.avatarFallback || "?";
      image.replaceWith(fallback);
    };
    image.addEventListener("error", showInitials, { once: true });
    if (image.complete && image.naturalWidth === 0) showInitials();
  });

  const toggle = document.querySelector("[data-menu-toggle]");
  const nav = document.querySelector("[data-nav]");
  toggle?.addEventListener("click", () => {
    const open = toggle.getAttribute("aria-expanded") !== "true";
    toggle.setAttribute("aria-expanded", String(open));
    nav?.classList.toggle("nav-open", open);
  });
  nav?.querySelectorAll("a").forEach((link) => link.addEventListener("click", () => {
    toggle?.setAttribute("aria-expanded", "false");
    nav.classList.remove("nav-open");
  }));
  const userToggle = document.querySelector("[data-user-toggle]");
  userToggle?.addEventListener("click", () => {
    const open = userToggle.getAttribute("aria-expanded") !== "true";
    userToggle.setAttribute("aria-expanded", String(open));
    userToggle.closest(".user-menu")?.classList.toggle("open", open);
  });
  document.addEventListener("click", (event) => {
    if (!event.target.closest(".user-menu")) {
      userToggle?.setAttribute("aria-expanded", "false");
      userToggle?.closest(".user-menu")?.classList.remove("open");
    }
  });
  document
    .querySelectorAll("[data-dismiss]")
    .forEach((button) =>
      button.addEventListener("click", () =>
        button.closest(".alert")?.remove(),
      ),
    );
  document.querySelectorAll("[data-password]").forEach((button) =>
    button.addEventListener("click", () => {
      const field = document.getElementById(button.dataset.password);
      if (!field) return;
      field.type = field.type === "password" ? "text" : "password";
      button.textContent = field.type === "password" ? "Show" : "Hide";
      button.setAttribute(
        "aria-label",
        field.type === "password" ? "Show password" : "Hide password",
      );
    }),
  );
  document.querySelectorAll("[data-share-url]").forEach((button) =>
    button.addEventListener("click", async () => {
      const shareUrl = new URL(button.dataset.shareUrl, window.location.href).toString();
      try {
        if (navigator.share) {
          await navigator.share({
            title: button.dataset.shareTitle || document.title,
            url: shareUrl,
          });
        } else if (navigator.clipboard?.writeText) {
          await navigator.clipboard.writeText(shareUrl);
          const original = button.textContent;
          button.textContent = "✓ Copied";
          window.setTimeout(() => (button.textContent = original), 1800);
        } else {
          window.prompt("Copy this question link:", shareUrl);
        }
      } catch (error) {
        if (error.name !== "AbortError") {
          button.textContent = "Copy unavailable";
          window.setTimeout(() => (button.textContent = "↗ Share"), 1800);
        }
      }
    }),
  );
  document.querySelectorAll("[data-confirm]").forEach((form) =>
    form.addEventListener("submit", (event) => {
      if (!window.confirm(form.dataset.confirm)) event.preventDefault();
    }),
  );
  document.querySelectorAll("[data-ajax-vote]").forEach((form) =>
    form.addEventListener("submit", async (event) => {
      event.preventDefault();
      const submitter = event.submitter;
      if (!submitter || submitter.disabled) return;

      const controls = form.closest(".vote-rail, .vote-inline");
      const scope = form.closest(".question-card, .answer-card, .detail-main");
      const feedback = document.createElement("span");
      feedback.className = "vote-feedback";
      feedback.setAttribute("role", "status");
      controls?.querySelector(".vote-feedback")?.remove();
      controls?.append(feedback);
      const formData = new FormData(form);
      if (submitter.name) formData.set(submitter.name, submitter.value);
      submitter.disabled = true;
      controls?.setAttribute("aria-busy", "true");

      try {
        const response = await fetch(form.action || window.location.href, {
          method: "POST",
          body: formData,
          headers: {
            Accept: "application/json",
            "X-Requested-With": "XMLHttpRequest",
          },
          credentials: "same-origin",
        });
        const result = await response.json();
        if (!response.ok || !result.ok) {
          throw new Error(result.error || "Your vote could not be saved.");
        }

        const score = scope?.querySelector("[data-vote-score]");
        if (score) score.textContent = String(result.score);
        controls?.querySelectorAll('button[name="value"]').forEach((button) => {
          button.classList.toggle("voted", Number(button.value) === result.my_vote);
        });
        feedback.textContent = "Vote saved.";
        window.setTimeout(() => feedback.remove(), 1800);
      } catch (error) {
        feedback.textContent = error instanceof Error
          ? error.message
          : "Your vote could not be saved. Check your connection and try again.";
      } finally {
        submitter.disabled = false;
        controls?.removeAttribute("aria-busy");
      }
    }),
  );
  document.querySelectorAll("[data-count]").forEach((counter) => {
    const field = document.getElementById(counter.dataset.count);
    if (!field) return;
    const update = () => {
      counter.textContent = `${field.value.length} / ${field.maxLength}`;
    };
    field.addEventListener("input", update);
    update();
  });
  const backToTop = document.querySelector("[data-back-to-top]");
  backToTop?.addEventListener("click", () => window.scrollTo({ top: 0, behavior: "smooth" }));

  if ("IntersectionObserver" in window && !window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
    const observer = new IntersectionObserver((entries, currentObserver) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        entry.target.classList.add("is-visible");
        currentObserver.unobserve(entry.target);
      });
    }, { threshold: 0.12, rootMargin: "0px 0px -24px 0px" });
    document.querySelectorAll(".support-card,.contact-card,.category-card,.side-card,.answer-card,.moderation-card").forEach((card) => {
      card.classList.add("reveal-on-scroll");
      observer.observe(card);
    });
  }
  const searchInput = document.querySelector(
    '.nav-search input[type="search"]',
  );
  document.addEventListener("keydown", (event) => {
    if ((event.metaKey || event.ctrlKey) && event.key.toLowerCase() === "k") {
      event.preventDefault();
      searchInput?.focus();
    }
  });
});
