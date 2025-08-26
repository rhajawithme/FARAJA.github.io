// script.js

// Example: Confirm before removing an item from cart
function confirmRemove() {
    return confirm("Are you sure you want to remove this item?");
}

// Example: Simple form validation (extra layer, backend still validates!)
document.addEventListener("DOMContentLoaded", () => {
    const forms = document.querySelectorAll("form");
    forms.forEach(form => {
        form.addEventListener("submit", (e) => {
            const inputs = form.querySelectorAll("input[required], textarea[required]");
            let valid = true;
            inputs.forEach(input => {
                if (!input.value.trim()) {
                    input.style.border = "2px solid red";
                    valid = false;
                } else {
                    input.style.border = "1px solid #ccc";
                }
            });
            if (!valid) {
                e.preventDefault();
                alert("Please fill all required fields.");
            }
        });
    });
});
