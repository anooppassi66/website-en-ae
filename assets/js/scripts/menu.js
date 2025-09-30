document.addEventListener("DOMContentLoaded", function () {
  // Fetch the burger, menu & backdrop elements
  // @ts-ignore
  const burger = $("#menu-trigger");
  // @ts-ignore
  const menu = $("#menu");
  // @ts-ignore
  const backdrop = $("#backdrop");
  // @ts-ignore
  const body = $("body");
  // @ts-ignore
  const download = $("#download");
  // @ts-ignore
  const downloadMenu = $("#downloadMenu");

  if (burger && menu) {
    burger.on("click", toggleClasses.bind(null, menu, backdrop, body));
    // menu.on("click", toggleClasses.bind(null, menu, backdrop, body));
  }

  if (backdrop) {
    backdrop.on("click", hide.bind(null, backdrop, body));
  }

  if (download && downloadMenu) {
    download.on("click", (ev) => {
      ev.stopPropagation();
      backdrop.removeClass("hidden");
      body.addClass("overflow-hidden");
      downloadMenu.removeClass("hidden");
    });
  }
});

function toggleClasses(menu, backdrop, body) {
  menu && menu.toggleClass("w-full");
  menu && menu.toggleClass("w-0");
  backdrop && backdrop.toggleClass("hidden");
  body && body.toggleClass("overflow-hidden");
}

function hide(backdrop, body) {
  backdrop && backdrop.addClass("hidden");
  body && body.removeClass("overflow-hidden");

  hideDownloadModal();
}

function hideDownloadModal(ev) {
  ev && ev.stopPropagation();
  // @ts-ignore
  const backdropElem = $("#backdrop");
  // @ts-ignore
  const modalElem = $("[aria-role='modal']");
  // @ts-ignore
  const bodyElem = $("body");
  // @ts-ignore
  const downloadMenu = $("#downloadMenu");

  // @ts-ignore
  const menu = $("#menu");

  backdropElem && backdropElem.addClass("hidden");
  modalElem && modalElem.addClass("hidden");
  bodyElem && bodyElem.removeClass("overflow-hidden");
  menu && menu.addClass("w-0");
  menu && menu.removeClass("w-full");
  downloadMenu && downloadMenu.addClass("hidden");
}


function showSubmenu(ev, submenuId) {
  ev && ev.stopPropagation();

  // @ts-ignore
  const submenuEl = $(`[data-submenu=${submenuId}]`);
  // Hide all submenu
  // @ts-ignore
  const allMenus = $(`[data-submenu]`);
  allMenus.addClass("hidden");
  allMenus.removeClass("flex");
  if (submenuEl) {
    submenuEl.addClass("flex");
    submenuEl.removeClass("hidden");
  }
}