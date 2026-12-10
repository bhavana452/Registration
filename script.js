
const form = document.getElementById("registrationForm");
const othersCheck = document.getElementById("othersCheck");
const otherBox = document.getElementById("otherBox");
const otherActivity = document.getElementById("otherActivity");

othersCheck.addEventListener("change", function () {
    otherBox.classList.toggle("hidden", !this.checked);
    otherActivity.required = this.checked;
});

form.addEventListener("submit", function (e) {
    

    const activities = document.querySelectorAll(
        'input[name="activities[]"]:checked'
    );

    if (activities.length === 0) {
        alert("Please select at least one activity.");
        return;
    }

    if (!/^[0-9]{10}$/.test(document.getElementById("contact").value)) {
        alert("Please enter a valid 10-digit contact number.");
        return;
    }

    if (othersCheck.checked && !otherActivity.value.trim()) {
        alert("Please specify your other activity.");
        return;
    }

    
});
