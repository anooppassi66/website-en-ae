// @ts-ignore
$(document).ready(function () {
  // @ts-ignore
  $("img[data-trigger='expand']").click(function (event) {
    const id = event.target.getAttribute("data-id");
    const staticID = `${id}Static`;

    // Hide the static row
    // @ts-ignore
    $(`#${staticID}`).toggleClass("hidden");
    // @ts-ignore
    $(`#${staticID}`).toggleClass("flex");

    // Show the content row
    // @ts-ignore
    $(`#${id}`).toggleClass("hidden");
    // @ts-ignore
    $(`#${id}`).toggleClass("flex");
  });

  // @ts-ignore
  $("img[data-trigger='collapse']").click(function (event) {
    const id = event.target.getAttribute("data-id");
    const staticID = `${id}Static`;

    // Hide the content row
    // @ts-ignore
    $(`#${id}`).toggleClass("hidden");
    // @ts-ignore
    $(`#${id}`).toggleClass("flex");

    // Show the static row
    // @ts-ignore
    $(`#${staticID}`).toggleClass("hidden");
    // @ts-ignore
    $(`#${staticID}`).toggleClass("flex");
  });
});

const toggleMenuAccordion = (id, isFullHeight = false) => {
  // Toggle icon
  // @ts-ignore
  const iconElem = $(`[data-icon='${id}']`);
  iconElem.toggleClass("rotate-180");

  // Toggle content
  // @ts-ignore
  const contentElem = $(`[data-content='${id}']`);
  contentElem.toggleClass(isFullHeight ? "h-full" : "h-72");
  contentElem.toggleClass("h-0");

  // Toggle header class
  // @ts-ignore
  const headerElem = $(`[data-header='${id}']`);
  if (headerElem) {
    headerElem.toggleClass("text-blue-light");
    headerElem.toggleClass("text-black");
  }
};

const toggleAccordion = (id) => {
  // Toggle icon
  // @ts-ignore
  const iconElem = $(`[data-icon='${id}']`);
  iconElem.toggleClass("rotate-180");

  // Toggle content
  // @ts-ignore
  const contentElem = $(`[accordian-data-content='${id}']`);
  contentElem.toggleClass("max-h-80 overflow-auto");
  contentElem.toggleClass("max-h-0 overflow-hidden");
};
