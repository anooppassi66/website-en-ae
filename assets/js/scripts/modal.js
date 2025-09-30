// @ts-ignore
$(document).ready(function () {
  // @ts-ignore
  const elems = $("[data-id^='key-people-']");
  // @ts-ignore
  const backdropElem = $("#backdrop");
  console.log(elems);
  elems.on("click", (event) => {
    event.stopPropagation();
    const id = event.target.getAttribute("data-id");
    if (id) {
      showModal(id);
    }
  });

  // Add cancel event
  // @ts-ignore
  const cancelElems = $("[aria-role='cancel']");
  cancelElems.on("click", hideModal);

  // Add backdrop event
  // @ts-ignore
  backdropElem.on("click", hideModal);
});

const showModal = (id) => {
  // @ts-ignore
  const backdropElem = $("#backdrop");
  // @ts-ignore
  const modalElem = $(`#${id}`);
  // @ts-ignore
  const bodyElem = $("body");

  // Show backdrop
  backdropElem.removeClass("hidden");

  // Show modal
  modalElem.removeClass("hidden");
  bodyElem.addClass("overflow-hidden");
};

function hideModal() {
  // @ts-ignore
  const backdropElem = $("#backdrop");
  // @ts-ignore
  const modalElem = $("[aria-role='modal']");
  // @ts-ignore
  const bodyElem = $("body");

  backdropElem.addClass("hidden");
  modalElem.addClass("hidden");
  bodyElem.removeClass("overflow-hidden");

  const downloadMenu = $("#downloadMenu");

  // @ts-ignore
  const menu = $("#menu");

  menu && menu.addClass("w-0");
  menu && menu.removeClass("w-full");
}
