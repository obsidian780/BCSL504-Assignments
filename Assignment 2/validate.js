$(function () {
    const form = $("#registration");
    function validate(input) {
        const value = input.value.trim();
        let error = "";
        if (input.type === "checkbox" && !input.checked) {
            error = "Please confirm your details.";
        } else if (input.required && !value) {
            error = "This field is required.";
        } else if (input.id === "phone" && !/^[6-9]\d{9}$/.test(value)) {
            error = "Enter a 10-digit Indian mobile number.";
        } else if (input.id === "email" && (input.validity.typeMismatch || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value))) {
            error = "Enter a valid email address.";
        } else if (["name", "city"].includes(input.id) && !/^\p{L}[\p{L}\p{M} .’'-]*$/u.test(value)) {
            error = "Use letters, spaces, periods, apostrophes or hyphens.";
        } else if (input.id === "college" && !/\p{L}/u.test(value)) {
            error = "Enter a college or organisation name.";
        }
        $("#" + input.id + "-error").text(error);
        $(input).attr("aria-invalid", Boolean(error));
        return !error;
    }
    form.on("submit", function (event) {
        let firstError;
        form.find("input,select").each(function () {
            if (!validate(this) && !firstError) firstError = this;
        });
        if (firstError) {
            event.preventDefault();
            firstError.focus();
        }
    });
    form.on("input change", "input,select", function () {
        if ($(this).attr("aria-invalid") === "true") validate(this);
    });
    form.prop("noValidate", true);
});
