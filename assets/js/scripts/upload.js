function dropHandler(ev) {
  console.log("File(s) dropped");

  ev.preventDefault();

  if (ev.dataTransfer.items) {
    [...ev.dataTransfer.items].forEach((item, i) => {
      if (item.kind === "file") {
        const file = item.getAsFile();
        console.log(`File ${i}: ${file.name}`);
      }
    });
  } else {
    [...ev.dataTransfer.files].forEach((file, i) => {
      console.log(`File ${i}: ${file.name}`);
    });
  }
}

function handleUpload() {
  // @ts-ignore
  const resumeElem = $("[id='resume']");
  resumeElem.click();
}

function dragOverHandler(ev) {
  // @ts-ignore
  const dropzoneElem = $("[id='drop_zone']");
  dropzoneElem.addClass("bg-gray-50");

  ev.preventDefault();
}

function dragLeaveHandler(ev) {
  // @ts-ignore
  const dropzoneElem = $("[id='drop_zone']");
  dropzoneElem.removeClass("bg-gray-50");

  ev.preventDefault();
}
