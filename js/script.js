$(function () {
  $(".nav-links a").hover(
    function () { $(this).css("opacity", "0.85"); },
    function () { $(this).css("opacity", "1"); }
  );

  $("#registrationForm").on("submit", function (event) {
    const name = $("#fullName").val().trim();
    const email = $("#email").val().trim();
    const phone = $("#phone").val().trim();
    const dob = $("#dob").val();
    const validName = /^[a-zA-Z .'-]{3,}$/.test(name);
    const validEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    const validPhone = /^[0-9]{10}$/.test(phone);
    const validDob = dob && new Date(dob + "T00:00:00") <= new Date();

    let message = "";
    if (!validName) message = "Please enter a valid full name (at least 3 characters).";
    else if (!validEmail) message = "Please enter a valid email address.";
    else if (!validPhone) message = "Phone number must contain exactly 10 digits.";
    else if (!validDob) message = "Please select a valid date of birth.";
    else if (!$("#gender").val() || !$("#course").val() || !$("#year").val()) message = "Please select gender, course and year of study.";
    else if (!$("#city").val().trim() || $("#address").val().trim().length < 5) message = "Please enter your city and a complete address.";
    else if (!$("input[name='terms']").is(":checked")) message = "Please confirm that the information provided is correct.";

    $("#formMessage").text(message);
    if (message) {
      event.preventDefault();
      $(".form-card").get(0).scrollIntoView({ behavior: "smooth", block: "start" });
    }
  });
});