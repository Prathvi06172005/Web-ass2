$(function () {
  $("#application-form").on("submit", function (event) {
    const requiredFields = ["#fullName", "#email", "#phone", "#program"];
    let formIsValid = true;

    $(".error").removeClass("error");
    $(".error-message").text("");

    requiredFields.forEach(function (selector) {
      const element = $(selector);
      if (!element.val()) {
        element.addClass("error");
        formIsValid = false;
      }
    });

    if (!formIsValid) {
      event.preventDefault();
      $(".error-message").text("Please fill in the highlighted fields.");
    }
  });
});


