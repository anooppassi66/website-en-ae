document.addEventListener("DOMContentLoaded", function () {
  // Fetch the tab elements
  // @ts-ignore
  const tabElems = $("[role='tab']");

  tabElems.on("click", (event) => {
    if (!event.target.classList.contains("active-tab")) {
      tabElems.toggleClass("active-tab");

      // @ts-ignore
      const tabContentElems = $("[data-tab-id]");
      tabContentElems.toggleClass("hidden");
    }
  });
});
