let emailElems;
let textElems;
let textAreaElems;

// @ts-ignore
$(document).ready(function () {
  // @ts-ignore
  emailElems = $("input[type='email']");
  // @ts-ignore
  textElems = $("input[type='text']");
  // @ts-ignore
  textAreaElems = $("textarea");

  emailElems.keyup(validateEmail);
  emailElems.focus(validateEmail);

  textElems.keyup(validateEmpty);
  textElems.focus(validateEmpty);

  textAreaElems.keyup(validateEmpty);
  textAreaElems.focus(validateEmpty);
});

const validateEmail = ({ target }) => {
  const { value: email, id: elemId } = target;

  const isValidEmail = isEmailValid(email);

  const elem = emailElems.filter(`#${elemId}`);

  if (email && !isValidEmail) {
    elem.addClass("border border-rose-500 focus:border-rose-500");
  } else {
    elem.removeClass("border-rose-500 focus:border-rose-500");
  }
};

const validateEmpty = ({ target }) => {
  const { value, id } = target;

  const isValueEmpty = isEmpty(value);

  let elem = textElems.filter(`#${id}`);

  if (elem.length === 0) {
    elem = textAreaElems.filter(`#${id}`);
  }

  if (isValueEmpty) {
    elem.addClass("border border-rose-500 focus:border-rose-500");
  } else {
    elem.removeClass("border-rose-500 focus:border-rose-500");
  }
};

const isEmpty = (value) => {
  return value.length === 0;
};

const isEmailValid = (email) => {
  const pattern = /^\w+@[a-zA-Z_]+?\.[a-zA-Z]{2,3}$/g;

  return pattern.test(email);
};

const onFormSubmit = (ev) => {
  ev.preventDefault();

  // @ts-ignore
  let form = $("form");

  if (ev.target.id) {
    // @ts-ignore
    form = $(`#${ev.target.id}`);
  }

  // @ts-ignore
  const thanks = form.siblings();

  thanks.addClass("flex");
  thanks.removeClass("hidden");

  form.addClass("hidden");
  form.removeClass("flex");
};
